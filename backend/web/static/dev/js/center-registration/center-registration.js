var CenterRegistrationController = (function ($) {
    return {
        summary: function () {
            CenterRegistrationController.Summary.init();
        },
        view: function () {
            CenterRegistrationController.View.init();
        },
        getState: function () {
            $('.country').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var countrycode = (elem.val()).toString();
                if (countrycode === "") {
                    $(".district,.state").val('');
                    $(".district,.state").trigger("chosen:updated");
                    return;
                }
                var encryptedcountrycode = CryptoJS.AES.encrypt(countrycode, encriptionKey).toString();
                $.ajax({type: 'post',
                    url: baseHttpPath + '/loc/get-state',
                    dataType: 'json',
                    data: {countrycode: encryptedcountrycode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.state').html(data.template);
                            $(".state").trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().ShowFlashMessages({type: 'error', message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                        $().showScreenLoader();
                    },
                    complete: function (jqXHR, textStatus) {
                        $().hideScreenLoader();
                    }
                });
            });
        },
        getDistrict: function () {
            $('.state').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var statecode = (elem.val()).toString();
                if (statecode === "") {
                    $(".district").val('');
                    $(".district").trigger("chosen:updated");
                    return;
                }
                var encryptedstatecode = CryptoJS.AES.encrypt(statecode, encriptionKey).toString();

                $.ajax({type: 'post',
                    url: baseHttpPath + '/loc/get-district',
                    dataType: 'json',
                    data: {statecode: encryptedstatecode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $(".district").html(data.template);
                            $(".district").trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $.fn.ShowFlashMessages({type: 'error', message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                        $.fn.showScreenLoader();
                    },
                    complete: function (jqXHR, textStatus) {
                        $.fn.hideScreenLoader();
                    }
                });
            });
        },
        bulkUpdateStatus: function (centers, type) {
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to change status?',
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button grey small'
                    }
                },
                callback: function (result) {
                    if (result == true) {
                        var url = baseHttpPath + '/ai/center-registration/bulk-status-update';

                        $.ajax({
                            type: 'POST',
                            url: url,
                            dataType: 'json',
                            data: {centers: centers, type: type, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    if (data.failedMessages.length <= 0) {
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Message',
                                            message: 'Records(s) status update successfully.',
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
                                    } else {
                                        var messages = 'Some Record(s) status update successfully.</br> Update status raise error below. </br>';
                                        for (var i in data.failedMessages) {
                                            messages += data.failedMessages[i] + '</br>';
                                        }
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Alert',
                                            message: messages,
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
                                    }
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
        },
        changeIsConsumed: function () {
            $('.isConsumed').on('change', function (e) {
                var elem = $(this);
                var isConsumedStatus = ($(this).val()).toString();
                var transactionId = elem.data('transaction_id');

                var encryptedisConsumedStatus = CryptoJS.AES.encrypt(isConsumedStatus, encriptionKey).toString();
                var encryptedtransactionId = CryptoJS.AES.encrypt(transactionId, encriptionKey).toString();

                var message = '<div class="form-group has-margin-top-20">' +
                        '<p class="form-conrol message"> Are you sure you want to change consumed status ?</p>' +
                        '</div>';

                bootbox.confirm({
                    title: "Change Consumed Status",
                    message: message,
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Change',
                            className: 'button blue small'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'button grey small'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/ai/center-registration/change-is-consumed',
                                data: {transactionId: encryptedtransactionId, isConsumedStatus: encryptedisConsumedStatus, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        window.location = window.location;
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
                        } else {
                            window.location = window.location;
                        }
                    }
                });
            });
        },
    };
}(jQuery));

CenterRegistrationController.Summary = (function ($) {
    var attachEvents = function () {
        CenterRegistrationController.getState();
        CenterRegistrationController.getDistrict();

        $('.triggerAction').on('click', function (e) {
            e.preventDefault();
            var elem = $(this);
            var centers = [];
            $('.checkboxMessages:checked').each(function () {
                centers.push(this.value);
            });

            if (centers.length <= 0) {
                $().General_ShowErrorMessage({message: "Oops! no records selected for perform this action."});
                return;
            }

            var selected = $('.selectAction :selected').val();
            CenterRegistrationController.bulkUpdateStatus(centers, selected);

        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

CenterRegistrationController.View = (function ($) {
    var attachEvents = function () {
        CenterRegistrationController.changeIsConsumed();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));