var AccountController = (function ($) {
    return {
        summary: function () {
            AccountController.Summary.init();
        }
    };
}(jQuery));


AccountController.Summary = (function ($) {
    var attachEvents = function () {

        $(".from_date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.to_date').datepicker('setStartDate', startDate);
        });

        $(".to_date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));