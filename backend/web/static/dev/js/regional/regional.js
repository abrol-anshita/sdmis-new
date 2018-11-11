var RegionalController = (function ($) {
    return {
        summary: function () {
            RegionalController.Summary.init();
        }
    };
}(jQuery));

RegionalController.Summary = (function ($) {
    var attachEvents = function () {
        ExamCenterController.getState();
        ExamCenterController.getDistrict();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


