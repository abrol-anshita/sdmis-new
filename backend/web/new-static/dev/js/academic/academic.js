
var AcademicController = (function ($) {
    return {
        createUpdate: function () {
            AcademicController.CreateUpdate.init();
        }
    };
}(jQuery));
AcademicController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        $(".from__date").datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.to__date').datepicker('setStartDate', startDate);
        }).on('clearDate', function (selected) {
            $('.to__date').datepicker('setStartDate', null);
        });

        $(".to__date").datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.from__date').datepicker('setEndDate', endDate);
        }).on('clearDate', function (selected) {
            $('.from__date').datepicker('setEndDate', null);
        });
        
        
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));