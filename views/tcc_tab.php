<div id="tcc-tab"></div>

<h2><span data-i18n="tcc.tcc"></span></h2>
<div style="clear: both"></div>

<div id="tcc-tab-content">
    <style>
        #tcc-tab-content .nav-tabs > li > a {
            cursor: pointer;
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
        }
        #tcc-tab-content table.dataTable tr.tcc-group-header td {
            font-weight: bold;
            border-top-width: 2px;
        }
    </style>
    <ul class="nav nav-tabs">
        <li class="pull-right">
            <div id="tcc-filter-toolbar" class="btn-toolbar" role="toolbar" style="margin-top: 4px;">
                <div id="tcc-allowed-filter-group" class="btn-group btn-group-sm" role="group" aria-label="Allowed filter">
                    <a href="#" class="btn btn-primary active" data-filter="all" data-i18n="tcc.filter_all"></a>
                    <a href="#" class="btn btn-default" data-filter="allowed" data-i18n="tcc.filter_allowed"></a>
                    <a href="#" class="btn btn-default" data-filter="disallowed" data-i18n="tcc.filter_disallowed"></a>
                </div>
                <div id="tcc-active-toggle-item" class="btn-group btn-group-sm hide" role="group">
                    <a href="#" id="tcc-toggle-active" data-toggle="tooltip" data-placement="bottom" class="btn btn-default btn-sm" data-i18n="[title]tcc.show_active_tooltip">
                        <span data-i18n="tcc.show_active"></span>
                    </a>
                </div>
            </div>
        </li>
        <li class="active">
            <a data-toggle="tab" data-target="#tcc-managed-subtab" data-i18n="[title]tcc.tab_managed_tooltip">
                <span data-i18n="tcc.tab_managed"></span>
            </a>
        </li>
        <li>
            <a data-toggle="tab" data-target="#tcc-users-subtab" data-i18n="[title]tcc.tab_users_tooltip">
                <span data-i18n="tcc.tab_users"></span>
            </a>
        </li>
        <li>
            <a data-toggle="tab" data-target="#tcc-others-subtab" data-i18n="[title]tcc.tab_others_tooltip">
                <span data-i18n="tcc.tab_others"></span>
            </a>
        </li>
        <li>
            <a data-toggle="tab" data-target="#tcc-all-subtab" data-i18n="[title]tcc.tab_all_tooltip">
                <span data-i18n="tcc.tab_all"></span>
            </a>
        </li>
    </ul>
    <div class="tab-content" style="margin-top: 15px;">
        <div id="tcc-managed-subtab" class="tab-pane fade in active">
            <div id="tcc-msg-managed" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
            <div id="tcc-table-view-managed" class="row hide" style="padding-left: 15px; padding-right: 15px;">
                <table class="table table-striped table-condensed table-bordered" id="tcc-table-managed">
                    <thead>
                        <tr>
                            <th data-i18n="tcc.client"></th>
                            <th data-i18n="tcc.service"></th>
                            <th data-i18n="tcc.auth_value"></th>
                            <th data-i18n="tcc.auth_reason"></th>
                            <th data-i18n="tcc.indirect_object_identifier"></th>
                            <th data-i18n="tcc.dbpath"></th>
                            <th data-i18n="tcc.last_modified"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
        <div id="tcc-users-subtab" class="tab-pane fade">
            <div id="tcc-msg-users" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
            <div id="tcc-table-view-users" class="row hide" style="padding-left: 15px; padding-right: 15px;">
                <table class="table table-striped table-condensed table-bordered" id="tcc-table-users">
                    <thead>
                        <tr>
                            <th data-i18n="tcc.client"></th>
                            <th data-i18n="tcc.service"></th>
                            <th data-i18n="tcc.auth_value"></th>
                            <th data-i18n="tcc.auth_reason"></th>
                            <th data-i18n="tcc.indirect_object_identifier"></th>
                            <th data-i18n="tcc.dbpath"></th>
                            <th data-i18n="tcc.last_modified"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
        <div id="tcc-others-subtab" class="tab-pane fade">
            <div id="tcc-msg-others" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
            <div id="tcc-table-view-others" class="row hide" style="padding-left: 15px; padding-right: 15px;">
                <table class="table table-striped table-condensed table-bordered" id="tcc-table-others">
                    <thead>
                        <tr>
                            <th data-i18n="tcc.client"></th>
                            <th data-i18n="tcc.service"></th>
                            <th data-i18n="tcc.auth_value"></th>
                            <th data-i18n="tcc.auth_reason"></th>
                            <th data-i18n="tcc.indirect_object_identifier"></th>
                            <th data-i18n="tcc.dbpath"></th>
                            <th data-i18n="tcc.last_modified"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
        <div id="tcc-all-subtab" class="tab-pane fade">
            <div id="tcc-msg-all" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
            <div id="tcc-table-view-all" class="row hide" style="padding-left: 15px; padding-right: 15px;">
                <table class="table table-striped table-condensed table-bordered" id="tcc-table-all">
                    <thead>
                        <tr>
                            <th data-i18n="tcc.client"></th>
                            <th data-i18n="tcc.service"></th>
                            <th data-i18n="tcc.auth_value"></th>
                            <th data-i18n="tcc.auth_reason"></th>
                            <th data-i18n="tcc.indirect_object_identifier"></th>
                            <th data-i18n="tcc.dbpath"></th>
                            <th data-i18n="tcc.last_modified"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).on('appReady', function(){
    var allEntries = [];
    var hideInactiveEnabled = false;

    var $tccPane = $('#tcc-tab-content').closest('.tab-pane');
    $tccPane.find('#lister [data-toggle="tooltip"], #report_btn [data-toggle="tooltip"]')
        .tooltip('destroy')
        .tooltip({
            placement: 'bottom',
            container: 'body'
        });
    $('#tcc-tab-content .nav-tabs a[data-toggle="tab"]')
        .tooltip('destroy')
        .tooltip({
            placement: 'top',
            container: 'body'
        });
    $('#tcc-toggle-active')
        .tooltip('destroy')
        .tooltip({
            placement: 'bottom',
            container: 'body'
        });
    var allowedFilter = 'all';

    function updateActiveToggleVisibility(activeTarget) {
        var show = activeTarget === '#tcc-managed-subtab' ||
            activeTarget === '#tcc-all-subtab' ||
            activeTarget === '#tcc-users-subtab' ||
            activeTarget === '#tcc-others-subtab';
        $('#tcc-active-toggle-item').toggleClass('hide', !show);
    }

    $('#tcc-tab-content .nav-tabs a[data-toggle="tab"]').on('shown.bs.tab', function () {
        updateActiveToggleVisibility($(this).attr('data-target'));
    });

    function classifyTccEntry(entry) {
        var reason = parseInt(entry.auth_reason, 10);
        if (entry.dbpath === 'MDM' || reason === 6) {
            return 'managed';
        }
        if (reason === 2 || reason === 3) {
            return 'users';
        }
        return 'others';
    }

    function isManagedEntry(entry) {
        return entry.dbpath === 'MDM' || parseInt(entry.auth_reason, 10) === 6;
    }

    function parseAuthValue(entry) {
        if (entry.auth_value !== null && entry.auth_value !== undefined && entry.auth_value !== '') {
            var parsed = parseInt(entry.auth_value, 10);
            if (!isNaN(parsed)) {
                return parsed;
            }
        }
        // Legacy rows without auth_value: derive from allowed boolean
        if (parseInt(entry.allowed, 10) === 1) {
            return 2;
        }
        if (entry.allowed === 0 || entry.allowed === '0') {
            return 0;
        }
        return null;
    }

    // MDM AllowStandardUserToSetSystemService — policy mode, not a hard grant/deny
    function isUserMayApprove(entry) {
        return parseAuthValue(entry) === 4;
    }

    // Managed rows that actually decide access (Allow/Deny/Limited), not ASUTS
    function isDecisiveManaged(entry) {
        if (!isManagedEntry(entry)) {
            return false;
        }
        var authValue = parseAuthValue(entry);
        return authValue === 0 || authValue === 2 || authValue === 3;
    }

    // Restrictiveness rank for conflict resolution (lower = more restrictive)
    function authRestrictiveness(entry) {
        var authValue = parseAuthValue(entry);
        if (authValue === 0) {
            return 0; // deny
        }
        if (authValue === 3) {
            return 1; // limited
        }
        if (authValue === 2) {
            return 2; // allow
        }
        return 3; // unknown / ASUTS / missing — least decisive
    }

    function parseTimestamp(value) {
        var timestamp = parseInt(value, 10);
        return timestamp > 0 ? timestamp : 0;
    }

    function activeIdentityKey(entry) {
        return (entry.client || '') + '|' + (entry.service || '') + '|' + (entry.indirect_object_identifier || '');
    }

    function chooseManagedWinner(managedRows) {
        var winner = managedRows[0];

        for (var i = 1; i < managedRows.length; i++) {
            var candidate = managedRows[i];
            var winnerRank = authRestrictiveness(winner);
            var candidateRank = authRestrictiveness(candidate);

            // Apple PPPC docs: if multiple payloads conflict, use most restrictive.
            if (candidateRank < winnerRank) {
                winner = candidate;
                continue;
            }
            if (candidateRank > winnerRank) {
                continue;
            }

            // Prefer explicit MDM source rows when restrictiveness ties.
            if (candidate.dbpath === 'MDM' && winner.dbpath !== 'MDM') {
                winner = candidate;
                continue;
            }
            if (candidate.dbpath !== 'MDM' && winner.dbpath === 'MDM') {
                continue;
            }

            // Tie-break on newest row.
            if (parseTimestamp(candidate.last_modified) > parseTimestamp(winner.last_modified)) {
                winner = candidate;
            }
        }

        return winner;
    }

    function filterActiveRows(entries) {
        var grouped = {};
        var output = [];

        $.each(entries, function(index, entry) {
            var key = activeIdentityKey(entry);
            if (!grouped[key]) {
                grouped[key] = [];
            }
            grouped[key].push(entry);
        });

        $.each(grouped, function(key, rows) {
            var decisiveManaged = [];
            var asutsManaged = [];
            var nonManaged = [];

            $.each(rows, function(index, row) {
                if (isDecisiveManaged(row)) {
                    // Includes legacy rows: parseAuthValue maps allowed 0/1 → auth 0/2
                    decisiveManaged.push(row);
                } else if (isManagedEntry(row)) {
                    // ASUTS (4), unknown (1), or empty — posture only, do not override grants
                    asutsManaged.push(row);
                } else {
                    nonManaged.push(row);
                }
            });

            if (decisiveManaged.length) {
                // Hard MDM allow/deny/limited overrides non-managed rows
                output.push(chooseManagedWinner(decisiveManaged));
            } else if (nonManaged.length) {
                // Non-decisive MDM does not hide user/system grants
                output = output.concat(nonManaged);
                // Keep one policy posture row so admins still see MDM ASUTS/unknown
                if (asutsManaged.length) {
                    output.push(chooseManagedWinner(asutsManaged));
                }
            } else if (asutsManaged.length) {
                output.push(chooseManagedWinner(asutsManaged));
            } else {
                output = output.concat(rows);
            }
        });

        return output;
    }

    function filterByAllowed(entries, mode) {
        if (mode === 'allowed') {
            return $.grep(entries, function(entry) {
                var authValue = parseAuthValue(entry);
                return authValue === 2 || authValue === 3;
            });
        }
        if (mode === 'disallowed') {
            return $.grep(entries, function(entry) {
                return parseAuthValue(entry) === 0;
            });
        }
        return entries;
    }

    function buildGroups(entries) {
        var groups = {
            all: [],
            managed: [],
            users: [],
            others: []
        };

        $.each(entries, function(index, entry) {
            groups.all.push(entry);
            groups[classifyTccEntry(entry)].push(entry);
        });

        return groups;
    }

    function formatService(data, type) {
        if (type !== 'display' && type !== 'filter') {
            return data;
        }
        return i18n.t('tcc.' + data).replace('tcc.', '');
    }

    function formatAuthValue(data, type) {
        if (data === null || data === undefined || data === '') {
            return '';
        }
        var key = 'tcc.auth_value_' + data;
        var label = i18n.t(key);
        if (label === key) {
            label = data;
        }
        if (type === 'filter') {
            return label + ' ' + data;
        }
        if (type !== 'display') {
            return data;
        }
        var css = 'label-default';
        var value = String(data);
        if (value === '0') {
            css = 'label-success';
        } else if (value === '2') {
            css = 'label-danger';
        } else if (value === '3') {
            css = 'label-warning';
        } else if (value === '1' || value === '4') {
            css = 'label-info';
        }
        return $('<span/>').addClass('label ' + css).attr('title', data).text(label)[0].outerHTML;
    }

    function formatAuthReason(data, type) {
        // Show blank for 0/empty (no public Apple label for 0)
        if (data === null || data === undefined || data === '' || data === 0 || data === '0') {
            return '';
        }
        var authKey = 'tcc.auth_reason_' + data;
        var authLabel = i18n.t(authKey);
        if (authLabel === authKey) {
            authLabel = data;
        }
        if (type === 'filter') {
            // Search can match either code or translated reason text.
            return authLabel + ' ' + data;
        }
        if (type !== 'display') {
            return data;
        }
        return $('<span/>').attr('title', data).text(authLabel)[0].outerHTML;
    }

    function formatLastModified(data, type) {
        if (type !== 'display') {
            return data;
        }
        var timestamp = parseInt(data, 10);
        if (!(timestamp > 0)) {
            return '';
        }
        var date = new Date(timestamp * 1000);
        return '<span title="' + moment(date).fromNow() + '">' + moment(date).format('llll') + '</span>';
    }

    function shouldGroupByClient(api) {
        var order = api.order();
        return order && order.length > 0 && order[0][0] === 0;
    }

    // Flat rows + visual group headers (no RowGroup plugin)
    function insertClientGroupHeaders(api) {
        if (!shouldGroupByClient(api)) {
            return;
        }

        var rows = $(api.rows({ page: 'current' }).nodes());
        if (!rows.length) {
            return;
        }

        var pageData = api.rows({ page: 'current' }).data().toArray();
        var colspan = rows.eq(0).children('td').length;

        // Single forward pass: find group boundaries, then insert headers
        // (avoid nested rescans that were O(n²) per draw)
        var groups = [];
        var i = 0;
        while (i < pageData.length) {
            var client = pageData[i].client || '';
            var start = i;
            i += 1;
            while (i < pageData.length && (pageData[i].client || '') === client) {
                i += 1;
            }
            groups.push({ client: client, start: start, count: i - start });
        }

        // Insert from the end so earlier row indexes stay valid
        for (var g = groups.length - 1; g >= 0; g--) {
            var group = groups[g];
            rows.eq(group.start).before(
                '<tr class="tcc-group-header active">' +
                '<td class="active" colspan="' + colspan + '">' +
                $('<div/>').text(group.client + ' (' + group.count + ')').html() +
                '</td></tr>'
            );
        }
    }

    function formatTccTable(tableId, tableData) {
        return $('#' + tableId).DataTable({
            data: tableData,
            order: [[0, 'asc'], [1, 'asc']],
            autoWidth: false,
            columns: [
                { data: 'client', visible: false },
                { data: 'service', render: formatService },
                { data: 'auth_value', render: formatAuthValue },
                { data: 'auth_reason', render: formatAuthReason },
                { data: 'indirect_object_identifier' },
                { data: 'dbpath' },
                { data: 'last_modified', render: formatLastModified }
            ],
            drawCallback: function () {
                var api = this.api();
                var groupByClient = shouldGroupByClient(api);
                var clientColumn = api.column(0);
                var desiredClientVisible = !groupByClient;

                // Keep client column visible whenever grouping is off.
                if (clientColumn.visible() !== desiredClientVisible) {
                    clientColumn.visible(desiredClientVisible, false);
                    api.columns.adjust();
                }

                insertClientGroupHeaders(api);
            }
        });
    }

    function updateGroup(group, tableData) {
        var msgId = '#tcc-msg-' + group;
        var viewId = '#tcc-table-view-' + group;
        var tableId = '#tcc-table-' + group;
        var tableIdRaw = 'tcc-table-' + group;
        var tabSelector = '#tcc-tab-content .nav-tabs a[data-target="#tcc-' + group + '-subtab"]';
        var tableInstance;

        $(tabSelector + ' .badge').remove();
        $(tabSelector).append(' <span class="badge">' + tableData.length + '</span>');

        if ($.fn.DataTable.isDataTable(tableId)) {
            tableInstance = $(tableId).DataTable();
            tableInstance.clear();
            if (tableData.length) {
                tableInstance.rows.add(tableData);
            }
            tableInstance.draw();
        } else if (tableData.length) {
            tableInstance = formatTccTable(tableIdRaw, tableData);
            tableInstance.draw();
        }

        if (!tableData.length) {
            $(msgId).text(i18n.t('tcc.nodata'));
            $(viewId).addClass('hide');
            return;
        }

        $(msgId).text('');
        $(viewId).removeClass('hide');
    }

    function renderEntries(entries) {
        var groups = buildGroups(entries);

        updateGroup('all', groups.all);
        updateGroup('managed', groups.managed);
        updateGroup('users', groups.users);
        updateGroup('others', groups.others);
    }

    function applyCurrentFilters() {
        var entries = allEntries.slice();

        if (hideInactiveEnabled) {
            entries = filterActiveRows(entries);
        }
        entries = filterByAllowed(entries, allowedFilter);

        renderEntries(entries);
    }

    function updateAllowedFilterButtons() {
        // Same selected chrome as Sysmetrics / Storage System Volumes
        $('#tcc-allowed-filter-group a')
            .removeClass('btn-primary active')
            .addClass('btn-default');
        $('#tcc-allowed-filter-group a[data-filter="' + allowedFilter + '"]')
            .removeClass('btn-default')
            .addClass('btn-primary active');
    }

	$.getJSON(appUrl + '/module/tcc/get_tab_data/' + serialNumber, function(data){
        if (!data[0]) {
            $('#tcc-msg-all').text(i18n.t('no_data'));
            $('#tcc-msg-managed').text(i18n.t('no_data'));
            $('#tcc-msg-users').text(i18n.t('no_data'));
            $('#tcc-msg-others').text(i18n.t('no_data'));
            return;
        }

        var uniqueEntries = {};
        $.each(data, function(i, d) {
            var service = (d.service || '').replace('kTCCServiceSystemPolicy', '').replace('kTCCService', '');
            var indirect = d.indirect_object_identifier || '';
            var uniqueKey = (d.dbpath || '') + '|' + d.client + '|' + service + '|' + indirect;

            var mapped = {
                client: d.client,
                service: service,
                auth_value: d.auth_value,
                allowed: d.allowed,
                auth_reason: d.auth_reason,
                dbpath: d.dbpath,
                indirect_object_identifier: indirect,
                last_modified: d.last_modified
            };
            // Normalize Access for display/filters (legacy rows only have allowed)
            mapped.auth_value = parseAuthValue(mapped);
            if (!uniqueEntries[uniqueKey]) {
                uniqueEntries[uniqueKey] = mapped;
            } else if (parseTimestamp(d.last_modified) > parseTimestamp(uniqueEntries[uniqueKey].last_modified)) {
                uniqueEntries[uniqueKey] = mapped;
            }
        });

        allEntries = Object.keys(uniqueEntries).map(function(key) {
            return uniqueEntries[key];
        });

        $('#tcc-toggle-active').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            hideInactiveEnabled = !hideInactiveEnabled;
            $(this)
                .toggleClass('active btn-primary', hideInactiveEnabled)
                .toggleClass('btn-default', !hideInactiveEnabled)
                .blur();
            applyCurrentFilters();
        });

        $('#tcc-allowed-filter-group a').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            allowedFilter = $(this).data('filter');
            updateAllowedFilterButtons();
            $(this).blur();
            applyCurrentFilters();
        });

        // Toggle is available on all subtabs (Managed included) so MDM+TCC.db pairs can be collapsed.
        updateActiveToggleVisibility($('#tcc-tab-content .nav-tabs li.active a[data-toggle="tab"]').attr('data-target'));

        applyCurrentFilters();
	});
});
</script>
