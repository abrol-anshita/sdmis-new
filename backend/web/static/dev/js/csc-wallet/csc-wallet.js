var CscWalletController = (function ($) {
    return {
        summary: function () {
            CscWalletController.Summary.init();
        }
    };
}(jQuery));

CscWalletController.Summary = (function ($) {
    var attachEvents = function () {
        $(".start__date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            var endDate = new Date(selected.date.valueOf());
            endDate.setMonth(endDate.getMonth() + 1);
            $('.end__date').datepicker('setStartDate', startDate);
            $('.end__date').datepicker('setEndDate', endDate);
        }).on('clearDate', function (selected) {
            $('.end__date').datepicker('setStartDate', null);
        });

        $(".end__date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.start__date').datepicker('setEndDate', endDate);
        }).on('clearDate', function (selected) {
            $('.start__date').datepicker('setEndDate', null);
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));