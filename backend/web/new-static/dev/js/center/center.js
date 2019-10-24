var CenterController = (function ($) {
    return {
        summary: function () {
            CenterController.Summary.init();
        },
        centerBulkAction: function () {
            $('.centerBulkActionBtn').on('click', function (e) {
                var elem = $(this);
                var processId = $('.centerBulkAction :selected').val();
                var center = [];
                $.each($('.table .checkboxMessages'), function (indx, obj) {
                    if ($(obj).is(':checked')) {
                        center.push($(obj).val());
                    }
                });

                if (center.length <= 0) {
                    $().General_ShowErrorMessage({message: "Please select atleast one center."});
                    return;
                }
                
                if (processId == '2' || processId == '3') {
                    CenterController.bulkConfirmAdmission(center, processId);
                } else if (processId == '4') {
                    CenterController.sendMessage(center);
                } else if (processId == '5') {
                    CenterController.sendEmail(center);
                } 
            });
        },
        bulkConfirmAdmission: function (center, type) {
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to '+((type == '1') ? 'approved' : 'confirm' )+' selected center admission?',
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
                    if (result == true) {
                        var url = baseHttpPath + '/api/center/bulk-confirm-admission';
               
                        
                        $.ajax({
                            type: 'POST',
                            url: url,
                            dataType: 'json',
                            data: {center: center, type: type, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    var showMessage = ''
                                    if(data.errors.length > 0) {
                                        for(var i in data.errors) {
                                           showMessage +="<p class='txt--red'>"+ data.errors[i]+"</p>"; 
                                        }
                                    }

                                    $.fn.General_ShowErrorMessage({
                                        title: 'Message',
                                        message: showMessage+'<p class="txt--green">Center(s) '+((type == '1') ? 'approved' : 'confirm' )+' admission process has been queued up. You will be notified once the process gets finished.</p>',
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
        },
        sendMessage: function (center) {
            
            var  message = '<div class="form-group has-margin-top-20">'+
                            '<textarea class="form-control message" rows="7" placeholder="Write a message..."></textarea>'+
                        '</div>';
                
            bootbox.confirm({
                title: "Send Message",
                message: message,
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Send',
                        className: 'c-button c-button-rounded c-button-info'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'c-button c-button-rounded c-button-inverse'
                    }
                },
                callback: function (result) {
                    if (result == true) {
    
                        var message = $('.message').val();
                        if(typeof message === "undefined" || message === "") {
                           $().General_ShowErrorMessage({message: "Sorry, Message cannot be empty."}); 
                           return;
                        }
                        
                        $.ajax({
                            type: 'POST',
                            url:  baseHttpPath + '/api/center/send-message',
                            dataType: 'json',
                            data: {center: center, message: message, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    $.fn.General_ShowErrorMessage({
                                        title: 'Message',
                                        message: 'Center(s) sending message process has been queued up. You will be notified once the process gets finished.',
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
        },
        sendEmail: function(center){
            
            var  message = 
                    '<div class="form-group has-margin-top-20">'+
                        '<input type="text" class="form-control subject" placeholder="Email Subject"></input>'+
                    '</div>'+
                    '<div class="form-group has-margin-top-20">'+
                        '<textarea class="form-control message" rows="7" placeholder="Write a email body..."></textarea>'+
                    '</div>';
                
            bootbox.confirm({
                title: "Send Email",
                message: message,
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Send',
                        className: 'c-button c-button-rounded c-button-info'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'c-button c-button-rounded c-button-inverse'
                    }
                },
                callback: function (result) {
                    if (result == true) {
    
                        var subject = $('.subject').val();
                        if (typeof subject === "undefined" || subject === "") {
                            $().General_ShowErrorMessage({message: "Sorry, Email subject cannot be empty."});
                            return;
                        }

                        var message = $('.message').val();
                        if (typeof message === "undefined" || message === "") {
                            $().General_ShowErrorMessage({message: "Sorry, Email message cannot be empty."});
                            return;
                        }
                        
                        $.ajax({
                            type: 'POST',
                            url:  baseHttpPath + '/api/center/send-email',
                            dataType: 'json',
                            data: {center: center, message: message, subject: subject, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                     $.fn.General_ShowErrorMessage({
                                        title: 'Message',
                                        message: 'Center(s) sending email process has been queued up. You will be notified once the process gets finished.',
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
        },
        changePassword: function () {
            $('.centerChangePassword').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                $().showScreenLoader();
                var $modal = $('#examCenterModal');
                setTimeout(function () {
                    $.get(baseHttpPath + '/api/center/change-password?guid='+guid, function (data) {
                        $modal.html(data).modal('show');
                         $().hideScreenLoader();
                         
                         $(document).on("beforeSubmit", "#reset-password-form", function () {
                            var elem = $(this);
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/api/center/change-password?guid='+guid,
                                dataType: 'json',
                                data: elem.serialize(),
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
                            return false; // Cancel form submitting.
                        });
                    });
                }, 500); 
            });
        },
        rejectCenter: function () {
            $('.rejectCenter').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = $(elem).data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
               
                $('#notificationModal').modal('show');
                $('.notyMessage').html('Do you really want to reject this center?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.reason').val('');
                $('.document--reason').on('change', function () {
                    var elem = $(this);
                    if (elem.val()) {
                        var message = '';
                        if (init > 0) {
                            message += '\n';
                        }
                        message += $(".document--reason option:selected").text();
                        $('.reason').val(function (i, text) {
                            return text + message;
                        });
                        if (init <= 0) {
                            init = 1;
                        }
                    }
                    elem.val('').trigger('chosen:updated');
                });

                $('.confirmMessage').off().on('click', function () {
                    var message = $('.reason').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="c-alerts c-alerts-danger" role="alert">' +
                                '<p>Oops! Reason can not be empty.</p>' +
                                '<div class="crossicon dismissNotification"><i class="fa fa-times" aria-hidden="true"></i></div>' +
                                '</div>');
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/centre/reject-center',
                        dataType: 'json',
                        data: {centerGuid: guid, message: message, _csrf: yii.getCsrfToken()},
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
                });
            });
        },
        docRequiredCenter: function () {
            $('.docRequiredCenter').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = $(elem).data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
               
                $('#notificationModal').modal('show');
                $('.notyMessage').html('Do you really want to send email or notification to center regarding documents?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.reason, #notificationModal').val('');
                $('.document--reason').on('change', function () {
                    var elem = $(this);
                    if (elem.val()) {
                        var message = '';
                        if (init > 0) {
                            message += '\n';
                        }
                        message += $(".document--reason option:selected").text();
                      
                        // $('.reason, #notificationModal').append(a);
                        $('.reason').val(function (i, text) {
                            return text + message;
                        });
                        if (init <= 0) {
                            init = 1;
                        }
                    }
                    elem.val('').trigger('chosen:updated');
                });

                $('.confirmMessage').off().on('click', function () {
                    var message = $('.reason').val();
                    if (message === "undefined" || message === "") {
                         $('.modal-body').append('<div class="c-alerts c-alerts-danger" role="alert">' +
                                '<p>Oops! Reason can not be empty.</p>' +
                                '<div class="crossicon dismissNotification"><i class="fa fa-times" aria-hidden="true"></i></div>' +
                                '</div>');
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/centre/notification',
                        dataType: 'json',
                        data: {centerGuid: guid, message: message, _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                $('#notificationModal').modal('hide');
                                $().ShowFlashMessages({type: 'success', message: "Center document required notification sent successfully."})
                                window.scrollTo(0, 0);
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
                });
            });
        },
        confirmCenter: function () {
            $('.confirmCenter').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                var term = elem.html();
                var message;
                var status = elem.data('status');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                if(elem.hasClass('confirmCenter')){
                    message = "Do you really want to confirm this center ?";
                }else if(elem.hasClass('provisionalconfirmCenter')){
                    message = "Do you really want to provisionally confirm this center ?";
                }
                // Show Enrollment Number and Study Center Information
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/centre/confirm-center',
                    dataType: 'json',
                    data: {centerGuid: guid, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            window.location = window.location;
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
        cancelVerification: function () {
            $('.cancelVerification').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                var message;
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }

                message = "Do you really want to cancel this verification ?";
                message += '<div class="form-group has-margin-top-20">'+
                                '<textarea class="form-control confirm-message" placeholder="Write a message..."></textarea>'+
                            '</div>';
                bootbox.confirm({
                    title: "Confirm",
                    message: message,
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
                        if (result == true) {
                            var message = $('.confirm-message').val();
                            if (typeof message === "undefined" || message === "") {
                                $('.modal-body').append('<div class="c-alerts c-alerts-danger" role="alert">' +
                                        '<p>Oops! Message can not be empty.</p>' +
                                        '<div class="crossicon dismissNotification"><i class="fa fa-times" aria-hidden="true"></i></div>' +
                                        '</div>');
                                return false;
                            }
                            
                            
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/centre/cancel-verification',
                                dataType: 'json',
                                data: {centerGuid: guid, message: message,  _csrf: yii.getCsrfToken()},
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
        getCentre: function () {
            $('#centrematerialtheorysearch-regional_code').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCenterCode = elem.val();
                if (regionalCenterCode === "") {
                    $(".regionalCenterCode,.code").val('');
                    $(".regionalCenterCode,.code").trigger("chosen:updated");
                    return;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/common/centre/get-centre',
                    dataType: 'json',
                    data: {regionalCenterCode: regionalCenterCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#centrematerialtheorysearch-exam_sub_center_code').html(data.template);
                            $("#centrematerialtheorysearch-exam_sub_center_code").trigger("chosen:updated");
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
            
            $('#nominalsearch-regional_center_code').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCenterCode = elem.val();
                if (regionalCenterCode === "") {
                    $(".regionalCenterCode,.code").val('');
                    $(".regionalCenterCode,.code").trigger("chosen:updated");
                    return;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/common/centre/get-centre',
                    dataType: 'json',
                    data: {regionalCenterCode: regionalCenterCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#nominalsearch-exam_sub_center_code').html(data.template);
                            $("#nominalsearch-exam_sub_center_code").trigger("chosen:updated");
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
    };
}(jQuery));

CenterController.Summary = (function ($) {
    var attachEvents = function () {
        CenterController.rejectCenter();
        CenterController.docRequiredCenter();
        CenterController.confirmCenter();
        CenterController.cancelVerification();   
        CenterController.changePassword();
        CenterController.getCentre();
        
        $('.pageSelect').on('change', function(e){
            e.preventDefault();
            var elem = $(this);
            var pageSize = elem.val();
            $('#centersearch-page_size').val(pageSize);
            $(".centerSearchBtn").trigger('click');
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


