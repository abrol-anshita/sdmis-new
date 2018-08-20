var CommonStudentController = (function ($) {
    return {
        createUpdate: function () {
            CommonStudentController.CreateUpdate.init();
        }
    };
}(jQuery));

CommonStudentController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        AcademicYearController.fromDatePicker();
        AcademicYearController.toDatePicker();
        
        $('.reset').on('click', function() {
             $('.chzn-select').val('').trigger('chosen:updated');
        });

        $(".exam__fromDate").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.exam__toDate').datepicker('setStartDate', startDate);
        }).on('clearDate', function (selected) {
            $('.exam__toDate').datepicker('setStartDate', null);
        });
        
        $(".exam__toDate").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.exam__fromDate').datepicker('setEndDate', endDate);
        }).on('clearDate', function (selected) {
            $('.exam__fromDate').datepicker('setEndDate', null);
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));