var VerifierController = (function ($) {
    return {
        summary: function () {
            VerifierController.Summary.init();
        },
        approveDocument: function () {
            $('.approveDoc').on('click', function (e) {
                e.preventDefault();
                var elem = $(this); 
                var studentGuid = $(elem).closest('.action--block').data('guid');
                var mid = $(elem).closest('.action--block').data('mid');
                if (typeof studentGuid === 'undefined' || studentGuid === '') {
                    return;
                }
                if (typeof mid === 'undefined' || mid === '') {
                    return;
                }
                
                bootbox.confirm({
                    title: "Confirm",
                    message: "Do you really want to approve this document?",
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Yes',
                            className: 'button blue'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'button grey'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/modules/verifier/document',
                                dataType: 'json',
                                data: {studentGuid: studentGuid, mediaId: mid, approved: 1,  _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                            elem.next('.reject').remove();
                                            elem.text('Approved');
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
        },
        disApproveDocument: function () {
            $('.rejectDoc').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var studentGuid = $(elem).closest('.action--block').data('guid');
                var mid = $(elem).closest('.action--block').data('mid');
                if (typeof studentGuid === 'undefined' || studentGuid === '') {
                    return;
                }
                if (typeof mid === 'undefined' || mid === '') {
                    return;
                }
                $('#notificationModal').modal('show');
                $(".chzn-select").chosen({width: '100%'});
                
                var init = 0;
                $('.document--reason').on('change', function () {
                    var elem = $(this);
                    if (elem.val() > 0) {

                        var message = '';
                        if (init > 0) {
                            message += '\n';
                        }
                        message += $(".document--reason option:selected").text();
                        $('.reason').append(message);
                        if (init <= 0) {
                            init = 1;
                        }
                    }
                    elem.val('').trigger('chosen:updated');
                });
                
                $('.confirmMessage').on('click', function () {
                    var message = $('.reason').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Reason can not be empty.</p>' +
                                '</div>');
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/modules/verifier/document',
                        dataType: 'json',
                        data: {studentGuid: studentGuid, mediaId: mid, approved: 0, reason : message,  _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                elem.prev('.approve').remove();
                                elem.text('Rejected');
                            }
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            $().General_ShowErrorMessage({message: jqXHR.responseText});
                        },
                        beforeSend: function (jqXHR, settings) {
                            $('#notificationModal').modal('hide');
                            $().showScreenLoader();
                        },
                        complete: function (jqXHR, textStatus) {
                            $().hideScreenLoader();
                        }
                    });
                });
            });
        }
    };
}(jQuery));

VerifierController.Summary = (function ($) {
    var attachEvents = function () {
        VerifierController.approveDocument();
        VerifierController.disApproveDocument();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


