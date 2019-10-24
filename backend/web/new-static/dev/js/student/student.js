var StudentController = (function ($) {
    return {
        summary: function () {
            StudentController.Summary.init();
        },
        studentBulkAction: function () {
            $('.studentBulkActionBtn').on('click', function (e) {
                var elem = $(this);
                var processId = $('.studentBulkAction :selected').val();
                var students = [];
                $.each($('.table .checkboxMessages'), function (indx, obj) {
                    if ($(obj).is(':checked')) {
                        students.push($(obj).val());
                    }
                });

                if (students.length <= 0) {
                    $().General_ShowErrorMessage({message: "Please select atleast one student."});
                    return;
                }
                
                if (processId == '2' || processId == '3') {
                    StudentController.bulkConfirmAdmission(students, processId);
                } else if (processId == '4') {
                    StudentController.sendMessage(students);
                } else if (processId == '5') {
                    StudentController.sendEmail(students);
                } 
            });
        },
        bulkConfirmAdmission: function (students, type) {
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to '+((type == '3') ? 'provisional confirm' : 'confirm' )+' selected students admission?',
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
                        var url = baseHttpPath + '/api/student/bulk-confirm-admission';
               
                        
                        $.ajax({
                            type: 'POST',
                            url: url,
                            dataType: 'json',
                            data: {students: students, type: type, _csrf: yii.getCsrfToken()},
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
                                        message: showMessage+'<p class="txt--green">Student(s) '+((type == '3') ? 'provisional confirm' : 'confirm' )+' admission process has been queued up. You will be notified once the process gets finished.</p>',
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
        sendMessage: function (students) {
            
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
                            url:  baseHttpPath + '/api/student/send-message',
                            dataType: 'json',
                            data: {students: students, message: message, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    $.fn.General_ShowErrorMessage({
                                        title: 'Message',
                                        message: 'Student(s) sending message process has been queued up. You will be notified once the process gets finished.',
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
        sendEmail: function(students){
            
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
                            url:  baseHttpPath + '/api/student/send-email',
                            dataType: 'json',
                            data: {students: students, message: message, subject: subject, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                     $.fn.General_ShowErrorMessage({
                                        title: 'Message',
                                        message: 'Student(s) sending email process has been queued up. You will be notified once the process gets finished.',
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
            $('.studentChangePassword').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                $().showScreenLoader();
                var $modal = $('#vocationalModal');
                setTimeout(function () {
                    $.get(baseHttpPath + '/api/student/change-password?guid='+guid, function (data) {
                        $modal.html(data).modal('show');
                         $().hideScreenLoader();
                         
                         $(document).on("beforeSubmit", "#reset-password-form", function () {
                            var elem = $(this);
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/api/student/change-password?guid='+guid,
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
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/student/verify-admission',
                                dataType: 'json',
                                data: {studentGuid: guid, message: message,  _csrf: yii.getCsrfToken()},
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
        rejectAdmission: function () {
            $('.rejectAdmission').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = $(elem).data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
               
                $('#notificationModal').modal('show');
                $('.notyMessage').html('Do you really want to reject this admission?');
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
                        $('.modal-body').append('<div class="c-alerts c-alert-danger" role="alert">' +
                                '<p>Oops! Reason can not be empty.</p>' +
                                '<div class="crossicon dismissNotification"><i class="fa fa-times" aria-hidden="true"></i></div>' +
                                
                                '</div>');
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/student/reject-application',
                        dataType: 'json',
                        data: {studentGuid: guid, reason: message, _csrf: yii.getCsrfToken()},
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
        docRequiredAdmission: function () {
            $('.docRequiredAdmission').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = $(elem).data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
               
                $('#notificationModal').modal('show');
                $('.notyMessage').html('Do you really want to send email or notification to student regarding documents?');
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
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Reason can not be empty.</p>' +
                                '</div>');
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/student/notification',
                        dataType: 'json',
                        data: {studentGuid: guid, reason: message, _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                $('#notificationModal').modal('hide');
                                $().ShowFlashMessages({type: 'success', message: "Student document required notification sent successfully."})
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
        confirmAdmission: function () {
            $('.confirmAdmission, .provisionalConfirmAdmission').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                var term = elem.html();
                var message;
                var status = elem.data('status');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                if(elem.hasClass('confirmAdmission')){
                    message = "Do you really want to confirm this admission ?";
                }else if(elem.hasClass('provisionalConfirmAdmission')){
                    message = "Do you really want to provisionally confirm this admission ?";
                }
                // Show Enrollment Number and Study Center Information
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/student/allocate-center',
                    dataType: 'json',
                    data: {studentGuid: guid, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            
                            if(typeof data.studyCenter !== "undefined" && data.studyCenter !== "") {
                               message += "<br/><br/><strong>Study Center : </strong>"+data.studyCenter; 
                            }
                            
                            if(typeof data.enrollment !== "undefined" && data.enrollment !== "") {
                               message += "<br/><strong>Enrollment : </strong>"+data.enrollment;   
                            }
                            
                            message += '<div class="form-group has-margin-top-20">'+
                                '<textarea class="form-control confirm-message" placeholder="Write a confirm message..."></textarea>'+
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
                                    if (result == '1') {
                                        var message = $('.confirm-message').val();
                                        $.ajax({
                                            type: 'POST',
                                            url: baseHttpPath + '/student/confirm-admission',
                                            dataType: 'json',
                                            data: {studentGuid: guid, message: message, status: status,  _csrf: yii.getCsrfToken()},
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
                var mediaid = $(elem).closest('.action--block').data('mediaid');
                if (typeof studentGuid === 'undefined' || studentGuid === '') {
                    return;
                }
                if (typeof mediaid === 'undefined' || mediaid === '') {
                    return;
                }
               
                bootbox.confirm({
                    title: "Confirm",
                    message: "Do you really want to re approve this document?",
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
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/student/document',
                                dataType: 'json',
                                data: {studentGuid: studentGuid, mediaId: mediaid, approved: 1,   _csrf: yii.getCsrfToken()},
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
                var mediaId = $(elem).closest('.action--block').data('mediaid');
                if (typeof studentGuid === 'undefined' || studentGuid === '') {
                    return;
                }
                if (typeof mediaId === 'undefined' || mediaId === '') {
                    return;
                }
              
                bootbox.confirm({
                    title: "Confirm",
                    message: "Do you really want to approve this document?",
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
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/student/document',
                                dataType: 'json',
                                data: {studentGuid: studentGuid, mediaId: mediaId, approved: 1,  _csrf: yii.getCsrfToken()},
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
                var mediaId = $(elem).closest('.action--block').data('mediaid');
                if (typeof studentGuid === 'undefined' || studentGuid === '') {
                    return;
                }
                if (typeof mediaId === 'undefined' || mediaId === '') {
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

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/student/document',
                        dataType: 'json',
                        data: {studentGuid: studentGuid, mediaId: mediaId, approved: 0, reason : message,  _csrf: yii.getCsrfToken()},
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
                message = "Do you really want to "+ term +" ?";
                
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
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/'+url+'/cancel-verification',
                                dataType: 'json',
                                data: {studentGuid: guid, message: message,  _csrf: yii.getCsrfToken()},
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

StudentController.Summary = (function ($) {
    var attachEvents = function () {
        StudentController.verifyAdmission();
        StudentController.rejectAdmission();
        StudentController.docRequiredAdmission();
        StudentController.confirmAdmission();
        
        StudentController.reApproveDocument();
        StudentController.approveDocument();
        StudentController.disApproveDocument();
        StudentController.changePassword();
        
        
        StudentController.studentBulkAction();
        
        $('.pageSelect').on('change', function(e){
            e.preventDefault();
            var elem = $(this);
            var pageSize = elem.val();
            $('#studentsearch-page_size').val(pageSize);
            $(".studentSearchBtn").trigger('click');
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


