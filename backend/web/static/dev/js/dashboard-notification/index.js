var DashboardNotificationController = (function ($) {
    return {
        summary: function () {
            DashboardNotificationController.Summary.init();
        }
        
    };
}(jQuery));

DashboardNotificationController.Summary = (function ($) {
    var attachEvents = function () {
        $('#dashboardnotification-type').change(function(){
            var dashboardnotificationType = $(this).val();
            if (dashboardnotificationType == 1) {
                $('#regionalBox').show();
                $('#aiBox').hide();
                $('#aviBox').hide();
                $('#aaBox').hide();
                $('#studentBox').hide();
            } else if (dashboardnotificationType == 2) {
                $('#regionalBox').hide();
                $('#aiBox').show();
                $('#aviBox').hide();
                $('#aaBox').hide();
                $('#studentBox').hide();
            } else if (dashboardnotificationType == 3) {
                $('#regionalBox').hide();
                $('#aiBox').hide();
                $('#aviBox').show();
                $('#aaBox').hide();
                $('#studentBox').hide();
            } else if (dashboardnotificationType == 4) {
                $('#regionalBox').hide();
                $('#aiBox').hide();
                $('#aviBox').hide();
                $('#aaBox').show();
                $('#studentBox').hide();
            } else if (dashboardnotificationType == 5) {
                $('#regionalBox').hide();
                $('#aiBox').hide();
                $('#aviBox').hide();
                $('#aaBox').hide();
                $('#studentBox').show();
            }
        });
        $('#dashboardnotification-type').trigger('change');
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


