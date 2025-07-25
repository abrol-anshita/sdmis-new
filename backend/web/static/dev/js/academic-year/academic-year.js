
var AcademicYearController = (function ($) {
    return {
        createUpdate: function () {
            AcademicYearController.CreateUpdate.init();
        },
        fromDatePicker: function () {
            $(".from__date").datetimepicker({
                format:'DD-MM-YYYY'
                
            }).on('changeDate', function (selected) {
                var startDate = new Date(selected.date.valueOf());
                $('.to__date').datetimepicker('setStartDate', startDate);
            }).on('clearDate', function (selected) {
                $('.to__date').datetimepicker('setStartDate', null);
            });
        },
        toDatePicker: function () {
            $(".to__date").datetimepicker({
                format:'DD-MM-YYYY',
                maxDate: moment()
               
            }).on('changeDate', function (selected) {
                var endDate = new Date(selected.date.valueOf());
                $('.from__date').datetimepicker('setEndDate', endDate);
            }).on('clearDate', function (selected) {
                $('.from__date').datetimepicker('setEndDate', null);
            });
        }
    };
}(jQuery));

AcademicYearController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        AcademicYearController.fromDatePicker();
        AcademicYearController.toDatePicker();

    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));