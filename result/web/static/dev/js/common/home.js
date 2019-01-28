var HomeController = (function ($) {
    return {
        uploadResult: function () {
            $('#uploadPublicExam').uploadFile({
                onComplete: function () {
                    $.fn.ShowFlashMessages({
                        type: 'success',
                        message: 'Thank you for uploading your Public exam result file. It will process in the background and you will be notified once the process completes.'
                    });
                }
            });

            $('#onDemandPublicExam').uploadFile({
                onComplete: function () {
                    $.fn.ShowFlashMessages({
                        type: 'success',
                        message: 'Thank you for uploading your Public exam result file. It will process in the background and you will be notified once the process completes.'
                    });
                }
            });
        },
        dashboard: function () {
            HomeController.Dashboard.init();
        }
    };
}(jQuery));
HomeController.Dashboard = (function ($) {
    var attachEvents = function () {





    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));