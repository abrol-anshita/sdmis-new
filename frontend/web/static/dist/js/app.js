$(function () {
    // tooltip
    $('[data-toggle="tooltip"]').tooltip();
    // Date picker
    $('.datePicker').datepicker({
        todayHighlight: true
    });
    // multi select
    $('.multiSelect').searchableOptionList({
        showSelectionBelowList: true,
        showSelectAll: true,
        texts: {
            selectNone: 'Deselect all' 
        }
    });
    
    // Choosen select
    $(".chznSearchSingle").chosen({width: '100%'});
    
    // Input disabled 
    $('.form-group.disabled').children('input').attr('readonly', 'true');
});