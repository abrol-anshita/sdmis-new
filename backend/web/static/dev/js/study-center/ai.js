var AiController = (function ($) {
    return {
        createUpdate: function () {
            AiController.CreateUpdate.init();
        },
      
    };
}(jQuery));

AiController.CreateUpdate = (function ($) {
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




