#!/usr/bin/env swift
// TCC collector for MunkiReport — Swift port of scripts/tcc
// Parts adapted from https://github.com/carlashley/tccprofile

import Foundation
import SQLite3

private let version = "1.1.3"

private let authReasonMDMPolicy = 6
// Apple auth_value: 0=denied, 1=unknown, 2=allowed, 3=limited
// Module extension: 4 = MDM AllowStandardUserToSetSystemService
private let authValueDenied = 0
private let authValueAllowed = 2
private let authValueUserMayApprove = 4
private let mdmOverridesPath = "/Library/Application Support/com.apple.TCC/MDMOverrides.plist"

func darwinMajorVersion() -> Int {
    // Matches Python platform.release().split('.')[0]
    var uts = utsname()
    uname(&uts)
    let releaseStr = withUnsafePointer(to: &uts.release) {
        $0.withMemoryRebound(to: CChar.self, capacity: Int(_SYS_NAMELEN)) {
            String(cString: $0)
        }
    }
    if let major = releaseStr.split(separator: ".").first, let value = Int(major) {
        return value
    }
    return 0
}

func getTCCDatabasePaths() -> [String] {
    var paths: [String] = []

    let systemDB = "/Library/Application Support/com.apple.TCC/TCC.db"
    if FileManager.default.isReadableFile(atPath: systemDB)
        || FileManager.default.fileExists(atPath: systemDB) {
        paths.append(systemDB)
    }

    let process = Process()
    process.executableURL = URL(fileURLWithPath: "/usr/bin/dscl")
    process.arguments = [".", "-readall", "/Users", "NFSHomeDirectory"]
    let pipe = Pipe()
    process.standardOutput = pipe
    process.standardError = Pipe()
    do {
        try process.run()
        process.waitUntilExit()
    } catch {
        return paths
    }

    let data = pipe.fileHandleForReading.readDataToEndOfFile()
    guard let output = String(data: data, encoding: .utf8) else {
        return paths
    }

    for line in output.split(separator: "\n", omittingEmptySubsequences: false) {
        let lineStr = String(line)
        guard lineStr.contains("NFSHomeDirectory"), !lineStr.contains("/var/empty") else {
            continue
        }
        let home = lineStr.replacingOccurrences(of: "NFSHomeDirectory: ", with: "")
        let userDB = home + "/Library/Application Support/com.apple.TCC/TCC.db"
        if FileManager.default.fileExists(atPath: userDB) {
            // Match Python: prepend user DBs so system ends up last
            paths.insert(userDB, at: 0)
        }
    }

    return paths
}

struct TCCEntry {
    var dbpath: String
    var service: String
    var client: String
    var clientType: Int
    var authValue: Int?
    var allowed: Int?
    var promptCount: Int?
    var authReason: Int?
    var indirectObjectIdentifier: String?
    var lastModified: String?

    func asDictionary() -> [String: Any] {
        var dict: [String: Any] = [
            "dbpath": dbpath,
            "service": service,
            "client": client,
            "client_type": clientType
        ]
        if let authValue = authValue {
            dict["auth_value"] = authValue
        }
        if let allowed = allowed {
            dict["allowed"] = allowed
        }
        if let promptCount = promptCount {
            dict["prompt_count"] = promptCount
        }
        if let authReason = authReason {
            dict["auth_reason"] = authReason
        }
        if let indirect = indirectObjectIdentifier {
            dict["indirect_object_identifier"] = indirect
        }
        if let modified = lastModified {
            dict["last_modified"] = modified
        }
        return dict
    }
}

func allowedFromAuthValue(_ authValue: Int?) -> Int? {
    guard let authValue = authValue else { return nil }
    if authValue == authValueAllowed || authValue == 3 {
        return 1
    }
    if authValue == authValueUserMayApprove {
        return nil
    }
    return 0
}

func authValueFromMDMPayload(_ payload: [String: Any]) -> Int? {
    if let allowed = payload["Allowed"] as? Bool {
        return allowed ? authValueAllowed : authValueDenied
    }
    if let authorization = payload["Authorization"] as? String {
        if authorization == "Allow" { return authValueAllowed }
        if authorization == "Deny" { return authValueDenied }
        if authorization == "AllowStandardUserToSetSystemService" {
            return authValueUserMayApprove
        }
    }
    return nil
}

func clientTypeFromIdentifierType(_ identifierType: String?, client: String) -> Int {
    if identifierType == "path" || client.hasPrefix("/") {
        return 1
    }
    return 0
}

func processMDMOverrides() -> [TCCEntry] {
    var output: [TCCEntry] = []

    guard FileManager.default.fileExists(atPath: mdmOverridesPath),
          let data = try? Data(contentsOf: URL(fileURLWithPath: mdmOverridesPath)),
          let overrides = try? PropertyListSerialization.propertyList(from: data, options: [], format: nil) as? [String: Any]
    else {
        return output
    }

    for (client, servicesValue) in overrides {
        guard let services = servicesValue as? [String: Any] else { continue }

        for (service, payloadValue) in services {
            if service == "kTCCServiceUbiquity" || service == "kTCCServiceWillow" {
                continue
            }
            guard let payload = payloadValue as? [String: Any] else { continue }

            var nested: [(String, [String: Any])] = []
            for (key, value) in payload {
                guard let dict = value as? [String: Any] else { continue }
                if dict["Allowed"] != nil
                    || dict["Authorization"] != nil
                    || dict["AEReceiverIdentifier"] != nil {
                    nested.append((key, dict))
                }
            }

            let entries: [(String?, [String: Any])]
            if !nested.isEmpty {
                entries = nested.map { ($0.0, $0.1) }
            } else if payload["Allowed"] != nil || payload["Authorization"] != nil {
                entries = [(nil, payload)]
            } else {
                continue
            }

            for (receiverKey, entryPayload) in entries {
                let identifier = (entryPayload["Identifier"] as? String) ?? client
                let identifierType = entryPayload["IdentifierType"] as? String
                var indirect = (entryPayload["AEReceiverIdentifier"] as? String) ?? ""
                if indirect.isEmpty, let receiverKey = receiverKey {
                    indirect = receiverKey
                }
                if indirect == "UNUSED" {
                    indirect = ""
                }

                let authValue = authValueFromMDMPayload(entryPayload)
                output.append(
                    TCCEntry(
                        dbpath: "MDM",
                        service: service,
                        client: identifier,
                        clientType: clientTypeFromIdentifierType(identifierType, client: identifier),
                        authValue: authValue,
                        allowed: allowedFromAuthValue(authValue),
                        promptCount: nil,
                        authReason: authReasonMDMPolicy,
                        indirectObjectIdentifier: indirect,
                        lastModified: nil
                    )
                )
            }
        }
    }

    return output
}

final class TCCDatabaseReader {
    let path: String

    init(path: String) {
        self.path = (path as NSString).expandingTildeInPath
    }

    func readEntries(darwinVersion: Int) throws -> [TCCEntry] {
        if path.hasPrefix("/Library"), getuid() != 0 {
            fputs("You must be root to read \(path)\n", stderr)
            exit(1)
        }

        var db: OpaquePointer?
        guard sqlite3_open_v2(path, &db, SQLITE_OPEN_READONLY, nil) == SQLITE_OK else {
            fputs("Error: Unable to access TCC database! Does the MunkiReport have permission?\n", stderr)
            exit(1)
        }
        defer { sqlite3_close(db) }

        let columns = try columnNames(db: db)
        let hasAuthValue = columns.contains("auth_value")
            && columns.contains("auth_reason")
            && columns.contains("indirect_object_identifier")
            && columns.contains("last_modified")
        let hasMojave = columns.contains("allowed")
            && columns.contains("prompt_count")
            && columns.contains("indirect_object_identifier")
            && columns.contains("last_modified")

        let sql: String
        let isBigSurSchema: Bool
        if columns.contains("service"), columns.contains("client"), columns.contains("client_type"), hasAuthValue {
            sql = """
                SELECT service, client, client_type, auth_value, auth_reason,
                       indirect_object_identifier, last_modified FROM access
                """
            isBigSurSchema = true
        } else if columns.contains("service"), columns.contains("client"), columns.contains("client_type"), hasMojave {
            sql = """
                SELECT service, client, client_type, allowed, prompt_count,
                       indirect_object_identifier, last_modified FROM access
                """
            isBigSurSchema = false
        } else {
            sql = "SELECT service, client, client_type, allowed, prompt_count FROM access"
            isBigSurSchema = false
        }

        var statement: OpaquePointer?
        guard sqlite3_prepare_v2(db, sql, -1, &statement, nil) == SQLITE_OK else {
            throw NSError(domain: "TCC", code: 1, userInfo: [
                NSLocalizedDescriptionKey: "Failed to prepare query for \(path)"
            ])
        }
        defer { sqlite3_finalize(statement) }

        let dbpath = path.replacingOccurrences(
            of: "Library/Application Support/com.apple.TCC/TCC.db",
            with: ""
        )

        var results: [TCCEntry] = []
        while sqlite3_step(statement) == SQLITE_ROW {
            let service = stringColumn(statement, 0)
            if service == "kTCCServiceUbiquity" || service == "kTCCServiceWillow" {
                continue
            }

            let client = stringColumn(statement, 1)
            let clientType = Int(sqlite3_column_int(statement, 2))
            let rawDecision = Int(sqlite3_column_int(statement, 3))
            // Big Sur+: auth_value 0-3. Older: allowed boolean 0/1 → map to 0/2.
            let authValue = isBigSurSchema ? rawDecision : (rawDecision != 0 ? authValueAllowed : authValueDenied)
            let fourth = Int(sqlite3_column_int(statement, 4))

            var entry = TCCEntry(
                dbpath: dbpath,
                service: service,
                client: client,
                clientType: clientType,
                authValue: authValue,
                allowed: allowedFromAuthValue(authValue),
                promptCount: isBigSurSchema ? nil : fourth,
                authReason: isBigSurSchema ? fourth : nil,
                indirectObjectIdentifier: nil,
                lastModified: nil
            )

            if darwinVersion >= 18, sqlite3_column_count(statement) >= 7 {
                let indirect = stringColumn(statement, 5)
                entry.indirectObjectIdentifier = (indirect == "UNUSED") ? "" : indirect
                entry.lastModified = stringColumn(statement, 6)
            }

            results.append(entry)
        }

        return results
    }

    private func columnNames(db: OpaquePointer?) throws -> [String] {
        var statement: OpaquePointer?
        guard sqlite3_prepare_v2(db, "PRAGMA table_info(access)", -1, &statement, nil) == SQLITE_OK else {
            return []
        }
        defer { sqlite3_finalize(statement) }

        var names: [String] = []
        while sqlite3_step(statement) == SQLITE_ROW {
            names.append(stringColumn(statement, 1))
        }
        return names
    }

    private func stringColumn(_ statement: OpaquePointer?, _ index: Int32) -> String {
        guard let cString = sqlite3_column_text(statement, index) else {
            return ""
        }
        return String(cString: cString)
    }
}

func processDatabases(_ paths: [String], darwinVersion: Int) -> [[String: Any]] {
    var output: [[String: Any]] = []
    for path in paths where !path.isEmpty {
        do {
            let reader = TCCDatabaseReader(path: path)
            let entries = try reader.readEntries(darwinVersion: darwinVersion)
            output.append(contentsOf: entries.map { $0.asDictionary() })
        } catch {
            fputs("Error reading \(path): \(error.localizedDescription)\n", stderr)
        }
    }
    return output
}

func executableDirectory() -> String {
    let argv0 = CommandLine.arguments[0]
    let url = URL(fileURLWithPath: argv0).resolvingSymlinksInPath()
    return url.deletingLastPathComponent().path
}

func main() {
    // Keep version referenced so bumps stay intentional
    _ = version

    let darwin = darwinMajorVersion()
    if darwin < 13 {
        print("TCC module requires 10.9 or higher")
        exit(0)
    }

    let paths = getTCCDatabasePaths()
    var results = processDatabases(paths, darwinVersion: darwin)
    results.append(contentsOf: processMDMOverrides().map { $0.asDictionary() })

    let cacheDir = (executableDirectory() as NSString).appendingPathComponent("cache")
    let fm = FileManager.default
    if !fm.fileExists(atPath: cacheDir) {
        try? fm.createDirectory(atPath: cacheDir, withIntermediateDirectories: true)
    }

    let outputPlist = (cacheDir as NSString).appendingPathComponent("tcc.plist")
    let data = try! PropertyListSerialization.data(
        fromPropertyList: results,
        format: .xml,
        options: 0
    )
    try! data.write(to: URL(fileURLWithPath: outputPlist), options: .atomic)
}

main()
