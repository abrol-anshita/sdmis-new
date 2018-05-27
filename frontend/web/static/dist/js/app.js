$(function () {
    // tooltip
    $('[data-toggle="tooltip"]').tooltip();
    // Date picker
    $('.datePicker').datepicker({
        todayHighlight: true
    });
    // Choosen select
    $(".chzn-search").chosen({width: '100%'});
});