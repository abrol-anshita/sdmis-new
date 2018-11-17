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
            
            //Set End Date
            var endDate  = new Date(startDate.setMonth(startDate.getMonth()+1));
            $('.to_date').datepicker('setEndDate', endDate);
            $('.to_date').val(moment(endDate).format('DD-MM-YYYY'));
            
            
        }).on('clearDate', function (selected) {
            $('.to_date').datepicker('setStartDate', null);
            $('.to_date').datepicker('setEndDate', null);
        });

        $(".to_date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.from_date').datepicker('setEndDate', endDate);
        }).on('clearDate', function (selected) {
            $('.from_date').datepicker('setEndDate', null);
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));