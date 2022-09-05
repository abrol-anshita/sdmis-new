var AccountController = (function ($) {
    return {
        summary: function () {
            AccountController.Summary.init();
        }
    };
}(jQuery));


AccountController.Summary = (function ($) {
    var attachEvents = function () {

        $(".from_date").datetimepicker({
            format:'DD-MM-YYYY'
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.to_date').datetimepicker('setStartDate', startDate);
        });

        $(".to_date").datetimepicker({
            format:'DD-MM-YYYY'
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));