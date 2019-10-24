var RegionalCentreController = (function ($) {
    return {
        summary: function () {
            RegionalCentreController.Summary.init();
        },
        allocateStudent: function (){
            $('.js-allocateStudent').on('click', function (e) {
                e.preventDefault();
                var regionalCode = $(this).data('code');
                bootbox.confirm({
                    title: "Confirm",
                    message: 'Do you really want to allocate student to exam centre?',
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Yes',
                            className: 'c-button c-button-rounded c-button-info'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'c-button c-button-rounded c-button-inverse'
                        }
                    },
                    callback: function (result) {
                        if (result === true) {
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/regional-centre/allocate-student',
                                dataType: 'json',
                                data: {regionalCode: regionalCode, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Message',
                                            message: 'Student allocation completed successfully.',
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
                                    }else{
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Message',
                                            message: 'Oops !! something went wrong while allocating student to exam centres.',
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
                                    }
                                },
                                error: function (jqXHR, textStatus, errorThrown) {
                                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                                },
                                beforeSend: function (jqXHR, settings) {
                                    $().showScreenLoader();
                                },
                                complete: function (jqXHR, textStatus) {
                                    $().hideScreenLoader();
                                }
                            });
                        }
                    }
                });
            });
        }
    }
}(jQuery));

RegionalCentreController.Summary = (function ($) {
    var attachEvents = function () {
        LocationController.getState();
        LocationController.getDistrict();
        RegionalCentreController.allocateStudent();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));