
var BlockDateController = (function ($) {
    return {
        createUpdate: function () {
            BlockDateController.CreateUpdate.init();
        }
    };
}(jQuery));
BlockDateController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        $(".from__date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.to__date').datepicker('setStartDate', startDate);
        }).on('clearDate', function (selected) {
            $('.to__date').datepicker('setStartDate', null);
        });

        $(".to__date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.from__date').datepicker('setEndDate', endDate);
            $('.extension__date').datepicker('setStartDate', endDate);
        }).on('clearDate', function (selected) {
            $('.from__date').datepicker('setEndDate', null);
            $('.extension__date').datepicker('setEndDate', null);
        });
        
        $(".extension__date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));