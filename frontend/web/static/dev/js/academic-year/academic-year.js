
var AcademicYearController = (function ($) {
    return {
        createUpdate: function () {
            AcademicYearController.CreateUpdate.init();
        }
    };
}(jQuery));
AcademicYearController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        $('.from__date').datepicker({
            format: 'dd-mm-yyyy'
        });
        $('.to__date').datepicker({
            format: 'dd-mm-yyyy'
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));