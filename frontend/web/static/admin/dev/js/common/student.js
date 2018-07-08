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
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));