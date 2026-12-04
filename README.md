TCC Module
==============

Reports the TCC configuration on the client Mac.

Caveats
----
Starting with 10.14, Apple has restricted access to the TCC.db file used by this module. To use this module on 10.14 or newer, you must use a PPPC profile to allow full disk access for `/usr/bin/python` (not the recommended approach) or [code sign the tcc.py script](https://www.carlashley.com/media/pdfs/blogarchive.pdf) (Page 25 of the PDF).

[Rich Trouton also provides some instruction on code signing](https://derflounder.wordpress.com/2019/04/10/notarizing-automator-applications/#more-10229)

You can also use Jamf's Extension Attributes to generate the TCC cache file using the [https://github.com/tuxudo/jamf_tcc](https://github.com/tuxudo/jamf_tcc) module if you do not want to code sign the script.


Table Schema
----

* dbpath - VARCHAR(255) - Path of TCC.db entry is from (`/` system, `/Users/.../` user, or `MDM` for managed PPPC)
* service - VARCHAR(255) - Service name
* client - VARCHAR(255) - Bundle ID of client
* client_type - integer - Client type (`0` bundle ID, `1` path)
* auth_value - integer - Access decision: `0` denied, `1` unknown, `2` allowed, `3` limited (Apple TCC.db). Module extension: `4` = MDM `AllowStandardUserToSetSystemService` (user may approve; not a grant or deny)
* allowed - boolean - Derived grant flag for widgets (`1` when `auth_value` is 2 or 3; null for auth_value 4)
* prompt_count - INT(11) - Count of times prompted for access (pre-Big Sur TCC.db only)
* auth_reason - INT(11) - How access was set (Big Sur+ / MDM). `6` = MDM Policy
* indirect_object_identifier - VARCHAR(255) - Paired client ID
* last_modified - big int - Timestamp of last modification of entry

Managed (MDM PPPC) grants are read from `/Library/Application Support/com.apple.TCC/MDMOverrides.plist` in addition to the system and user `TCC.db` files.
