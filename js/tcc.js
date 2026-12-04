var formatTCC_service = function(col, row){

    var cell = $('td:eq('+col+')', row),
        value = cell.text();
    var label = i18n.t('tcc.'+value.replace("kTCCServiceSystemPolicy","").replace("kTCCService","")).replace("tcc.","");
    cell.empty().append($('<span/>').attr('title', value).text(label));
};

var formatTCCYesNo = function(col, row){

    var cell = $('td:eq('+col+')', row),
        value = cell.text()
    value = value == '1' ? '<span class="label label-danger">'+i18n.t('yes')+'</span>' :
        (value === '0' ? '<span class="label label-success">'+i18n.t('no')+'</span>' : '')
    cell.html(value)
};

var formatTCC_auth_value = function(col, row){

    var cell = $('td:eq('+col+')', row),
        value = cell.text();
    if (value === '' || value === null || value === undefined) {
        cell.html('');
        return;
    }
    var key = 'tcc.auth_value_' + value;
    var label = i18n.t(key);
    if (label === key) {
        label = value;
    }
    var css = 'label-default';
    if (value === '0') {
        css = 'label-success';
    } else if (value === '2') {
        css = 'label-danger';
    } else if (value === '3') {
        css = 'label-warning';
    } else if (value === '1' || value === '4') {
        css = 'label-info';
    }
    cell.empty().append($('<span/>').addClass('label ' + css).attr('title', value).text(label));
};

var formatTCC_auth_reason = function(col, row){

    var cell = $('td:eq('+col+')', row),
        value = cell.text();
    // Show blank for 0/empty (no public Apple label for 0)
    if (value === '' || value === null || value === '0') {
        cell.html('');
        return;
    }
    var key = 'tcc.auth_reason_' + value;
    var label = i18n.t(key);
    if (label === key) {
        label = value;
    }
    cell.empty().append($('<span/>').attr('title', value).text(label));
};
