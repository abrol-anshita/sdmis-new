var VerifierController = (function ($) {
    return {
        summary: function () {
            VerifierController.Summary.init();
        },
        verifyAdmission: function () {
            $('.verifyAdmission').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                var term = elem.html();
                var message;
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                var url = elem.closest('.action-btn').data('url');
                if (typeof url === 'undefined' || url === '') {
                    url = 'student';
                }
                var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();

                message = "Do you really want to "+ term +" ?";
                
                message += '<div class="form-group has-margin-top-20">'+
                                '<textarea class="form-conrol confirm-message" placeholder="Write a message..."></textarea>'+
                            '</div>';
                bootbox.confirm({
                    title: "Confirm",
                    message: message,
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
                            var message = $('.confirm-message').val();
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/'+url+'/verify-admission',
                                dataType: 'json',
                                data: {studentGuid: encryptedguid, message: message,  _csrf: yii.getCsrfToken()},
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
                        }
                    }
                });
            });
        },
        confirmAdmission: function () {
            $('.confirmAdmission, .provisionalConfirmAdmission').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                var term = elem.html();
                var url = elem.closest('.action-btn').data('url');
                var message;
                var status = elem.data('status');
                if (typeof url === 'undefined' || url === '') {
                    url = 'student';
                }
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                if(elem.hasClass('confirmAdmission')){
                    message = "Do you really want to confirm this admission ?";
                }else if(elem.hasClass('provisionalConfirmAdmission')){
                    message = "Do you really want to provisionally confirm this admission ?";
                }
                var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                // Show Enrollment Number and Study Center Information
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/' + url + '/allocate-center',
                    dataType: 'json',
                    data: {studentGuid: encryptedguid, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            
                            if(typeof data.studyCenter !== "undefined" && data.studyCenter !== "") {
                               message += "<br/><br/><strong>Study Center : </strong>"+data.studyCenter; 
                            }
                            
                            if(typeof data.enrollment !== "undefined" && data.enrollment !== "") {
                               message += "<br/><br/><strong>Enrollment : </strong>"+data.enrollment;   
                            }
                            
                            message += '<div class="form-group has-margin-top-20">'+
                                '<textarea class="form-conrol confirm-message" placeholder="Write a confirm message..."></textarea>'+
                            '</div>';
                            
                            bootbox.confirm({
                                title: "Confirm",
                                message: message,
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
                                    if (result == '1') {
                                        var message = $('.confirm-message').val();
                                        $.ajax({
                                            type: 'POST',
                                            url: baseHttpPath + '/' + url + '/verify-admission',
                                            dataType: 'json',
                                            data: {studentGuid: encryptedguid, message: message, status: status,  _csrf: yii.getCsrfToken()},
                                            success: function (data, textStatus, jqXHR) {
                                                if (data.success == "1") {
                                                    window.location = window.location;
                                                }
                                            },
                                            error: function (jqXHR, textStatus, errorThrown) {
                                                $().General_ShowErrorMessage({message: jqXHR.responseText});
                                            },
                                            complete: function (jqXHR, textStatus) {
                                                $().hideScreenLoader();
                                            }
                                        });
                                    }
                                }
                            });
                        }
                        else {
                            $().hideScreenLoader();
                            $().General_ShowErrorMessage({message: data.error}); 
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().hideScreenLoader();
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                       // $().showScreenLoader();
                    },
                });
            });
        },
        reApproveDocument: function () {
            $('.reApproveDoc').on('click', function (e) {
                e.preventDefault();
                var elem = $(this); 
                var studentGuid = $(elem).closest('.action--block').data('guid');
                var mid = $(elem).closest('.action--block').data('mid');
                var url = $(elem).closest('.action--block').data('url');
                if (typeof studentGuid === 'undefined' || studentGuid === '') {
                    return;
                }
                if (typeof mid === 'undefined' || mid === '') {
                    return;
                }
                if (typeof url === 'undefined' || url === '') {
                    return;
                }
                var encryptedguid = CryptoJS.AES.encrypt(studentGuid, encriptionKey).toString();
                bootbox.confirm({
                    title: "Confirm",
                    message: "Do you really want to re approve this document?",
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
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/' + url + '/document',
                                dataType: 'json',
                                data: {studentGuid: encryptedguid, mediaId: mid, approved: 1,   _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                            elem.next('.reject').remove();
                                            elem.removeClass('reApproveDoc').off();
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
        approveDocument: function () {
            $('.approveDoc').on('click', function (e) {
                e.preventDefault();
                var elem = $(this); 
                var studentGuid = $(elem).closest('.action--block').data('guid');
                var mid = $(elem).closest('.action--block').data('mid');
                var url = $(elem).closest('.action--block').data('url');
                if (typeof studentGuid === 'undefined' || studentGuid === '') {
                    return;
                }
                if (typeof mid === 'undefined' || mid === '') {
                    return;
                }
                if (typeof url === 'undefined' || url === '') {
                    return;
                }
                var encryptedguid = CryptoJS.AES.encrypt(studentGuid, encriptionKey).toString();
                bootbox.confirm({
                    title: "Confirm",
                    message: "Do you really want to approve this document?",
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Yes',
                            className: 'btn btn-info text-white'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'btn btn-secondary text-white'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/' + url + '/document',
                                dataType: 'json',
                                data: {studentGuid: encryptedguid, mediaId: mid, approved: 1,  _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                            elem.next('.reject').remove();
                                            elem.removeClass('approveDoc').off();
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
                var url = $(elem).closest('.action--block').data('url');
                var mid = $(elem).closest('.action--block').data('mid');
                if (typeof studentGuid === 'undefined' || studentGuid === '') {
                    return;
                }
                if (typeof mid === 'undefined' || mid === '') {
                    return;
                }
                if (typeof url === 'undefined' || url === '') {
                    return;
                }
                $('#notificationModal').modal('show');
                $(".chzn-select").chosen({width: '100%'});
                
                var init = 0;
                $('.reason').html('');
                $('.document--reason').on('change', function () {
                    var elem = $(this);
                    if (elem.val()) {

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
                
                $('.confirmMessage').off().on('click', function () {
                    var message = $('.reason').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Reason can not be empty.</p>' +
                                '</div>');
                        return;
                    }
                    var encryptedguid = CryptoJS.AES.encrypt(studentGuid, encriptionKey).toString();
                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/document',
                        dataType: 'json',
                        data: {studentGuid: encryptedguid, mediaId: mid, approved: 0, reason : message,  _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                elem.prev('.approve').remove();
                                elem.removeClass('rejectDoc').off();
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
        },
        cancelVerification: function () {
            $('.cancelVerification').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                var term = elem.html();
                var message;
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                var url = elem.closest('.action-btn').data('url');
                if (typeof url === 'undefined' || url === '') {
                    url = 'student';
                }
                var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                message = "Do you really want to "+ term +" ?";
                
                message += '<div class="form-group has-margin-top-20">'+
                                '<textarea class="form-conrol confirm-message" placeholder="Write a message..."></textarea>'+
                            '</div>';
                bootbox.confirm({
                    title: "Confirm",
                    message: message,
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
                            var message = $('.confirm-message').val();
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/'+url+'/cancel-verification',
                                dataType: 'json',
                                data: {studentGuid: encryptedguid, message: message,  _csrf: yii.getCsrfToken()},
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
                        }
                    }
                });
            });
        },
    };
}(jQuery));

VerifierController.Summary = (function ($) {
    var attachEvents = function () {
        VerifierController.approveDocument();
        VerifierController.disApproveDocument();
        VerifierController.verifyAdmission();
        VerifierController.confirmAdmission();
        VerifierController.reApproveDocument();
        VerifierController.cancelVerification();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


