var HomeController = (function ($) {
    return {
        uploadResult: function () {
            $('.datepicker').datepicker();
            $('#uploadPublicExam').uploadFile({
                beforeSend: function (file, xhr, formData) {
                    
                    var resultDate = $('#result_date').val();
                    var resultType = $('#result_type').val();
                    if (typeof resultDate === "undefined" || resultDate === "") {
                        $.fn.ShowFlashMessages({
                            type: 'error',
                            message: 'Result declared date can not be blank.'
                        });
                        throw 'Result declared date can not be blank.';
                    }
                    if (typeof resultType === "undefined" || resultType === "") {
                        $.fn.ShowFlashMessages({
                            type: 'error',
                            message: 'Please select a result type'
                        });
                        throw 'Result type can not be blank.';
                    }
                    
                    formData.append('date', resultDate);
                    formData.append('result_type', resultType);
                },
                onComplete: function () {
                    $.fn.ShowFlashMessages({
                        type: 'success',
                        message: 'Thank you for uploading your exam result file. It will process in the background and you will be notified once the process completes.'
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