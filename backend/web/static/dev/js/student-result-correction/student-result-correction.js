var StudentResultCorrectionController = (function($) {
    return {
        createUpdate: function () {
            StudentResultCorrectionController.CreateUpdate.init();
            
        },
//        reApproveDocument: function () {
//            $('.reApproveDoc').on('click', function (e) {
//                e.preventDefault();
//                var elem = $(this); 
//                var Guid = $(elem).closest('.action--block').data('guid');
//                var mid = $(elem).closest('.action--block').data('mid');
//                var url = 'student-result-correction';
//                if (typeof Guid === 'undefined' || Guid === '') {
//                    return;
//                }
//                if (typeof mid === 'undefined' || mid === '') {
//                    return;
//                }
//                if (typeof url === 'undefined' || url === '') {
//                    return;
//                }
//              
//                bootbox.confirm({
//                    title: "Confirm",
//                    message: "Do you really want to re approve this document?",
//                    className: "modal__wrapper",
//                    buttons: {
//                        confirm: {
//                            label: 'Yes',
//                            className: 'button blue small'
//                        },
//                        cancel: {
//                            label: 'Cancel',
//                            className: 'button grey small'
//                        }
//                    },
//                    callback: function (result) {
//                        if (result == true) {
//                            $.ajax({
//                                type: 'POST',
//                                url: baseHttpPath + '/' + url + '/document',
//                                dataType: 'json',
//                                data: {Guid: Guid, mediaId: mid, approved: 1,   _csrf: yii.getCsrfToken()},
//                                success: function (data, textStatus, jqXHR) {
//                                    if (data.success == "1") {
//                                            elem.next('.reject').remove();
//                                            elem.removeClass('reApproveDoc').off();
//                                            elem.text('Approved');
//                                    }
//                                },
//                                error: function (jqXHR, textStatus, errorThrown) {
//                                    $().General_ShowErrorMessage({message: jqXHR.responseText});
//                                },
//                                beforeSend: function (jqXHR, settings) {
//                                    $().showScreenLoader();
//                                },
//                                complete: function (jqXHR, textStatus) {
//                                    $().hideScreenLoader();
//                                }
//                            });
//                        }
//                    }
//                });
//            });
//        },
//        disApproveDocument: function () {
//            $('.rejectDoc').on('click', function (e) {
//                e.preventDefault();
//                var elem = $(this);
//                var guid = $(elem).closest('.action--block').data('guid');
//                var url = 'student-result-correction';
//                var mid = $(elem).closest('.action--block').data('mid');
//                if (typeof guid === 'undefined' || guid === '') {
//                    return;
//                }
//                if (typeof mid === 'undefined' || mid === '') {
//                    return;
//                }
//                if (typeof url === 'undefined' || url === '') {
//                    return;
//                }
//                $('#notificationModal').modal('show');
//                $('.notyMessage').html('Do you want to reject the request ?');
//                var init = 0;
//                //$('.reason').val('Request rejected');
//                
//                $('.confirmMessage').off().on('click', function () {
//                     var message = $.trim($("#reason").val()); 
//                    //var message = $('.reason').val();
//                    if (message === "undefined" || message === "") {
//                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
//                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
//                                '<p>Oops! Reason can not be empty.</p>' +
//                                '</div>');
//                        return;
//                    }
//
//                    $.ajax({
//                        type: 'POST',
//                        url: baseHttpPath + '/' + url + '/document',
//                        dataType: 'json',
//                        data: {guid: guid, mediaId: mid, approved: 0, reason : message,  _csrf: yii.getCsrfToken()},
//                        success: function (data, textStatus, jqXHR) {
//                            if (data.success == "1") {
//                                elem.prev('.approve').remove();
//                                elem.removeClass('rejectDoc').off();
//                                elem.text('Rejected');
//                                $('#notificationModal').modal('toggle');
//                                //window.location = window.location;
//                            }
//                        },
//                        error: function (jqXHR, textStatus, errorThrown) {
//                            $().General_ShowErrorMessage({message: jqXHR.responseText});
//                        },
//                        beforeSend: function (jqXHR, settings) {
//                             //$('#notificationModal').modal('hide');
//                          //  $().showScreenLoader();
//                        },
//                        complete: function (jqXHR, textStatus) {
//                          //  $().hideScreenLoader();
//                        }
//                    });
//                });
//            });
//        },
//        approveDocument: function () {
//            $('.approveDoc').on('click', function (e) {
//                
//                e.preventDefault();
//                var elem = $(this); 
//                var guid = $(elem).closest('.action--block').data('guid');              
//                var mid = $(elem).closest('.action--block').data('mid');
//                 
//                var url = 'student-result-correction';
//                if (typeof guid === 'undefined' || Guid === '') {
//                    return;
//                }
//                if (typeof mid === 'undefined' || mid === '') {
//                    return;
//                }
//                if (typeof url === 'undefined' || url === '') {
//                    return;
//                }
//              
//                bootbox.confirm({
//                    title: "Confirm",
//                    message: "Do you really want to approve this document?",
//                    className: "modal__wrapper",
//                    buttons: {
//                        confirm: {
//                            label: 'Yes',
//                            className: 'btn btn-info text-white'
//                        },
//                        cancel: {
//                            label: 'Cancel',
//                            className: 'btn btn-secondary text-white'
//                        }
//                    },
//                    callback: function (result) {
//                        if (result == true) {
//                            $.ajax({
//                                type: 'POST',
//                                url: baseHttpPath + '/' + url + '/document',
//                                dataType: 'json',
//                                data: {guid: guid, mediaId: mid, approved: 1,  _csrf: yii.getCsrfToken()},
//                                success: function (data, textStatus, jqXHR) {
//                                    if (data.success == "1") {
//                                            elem.next('.reject').remove();
//                                            elem.removeClass('approveDoc').off();
//                                            elem.text('Approved');
//                                    }
//                                },
//                                error: function (jqXHR, textStatus, errorThrown) {
//                                    $().General_ShowErrorMessage({message: jqXHR.responseText});
//                                },
//                                beforeSend: function (jqXHR, settings) {
//                                    $().showScreenLoader();
//                                },
//                                complete: function (jqXHR, textStatus) {
//                                    $().hideScreenLoader();
//                                }
//                            });
//                        }
//                    }
//                });
//            });
//        },
        spotEvaluation: function () {
            $('.spotEvaluation').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                //var url = 'student-result-correction';
                var guid = $(elem).data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                bootbox.confirm({
                    title: "Confirm",
                    message: "Are  you sure to forward this request to Spot Evaluation Centre?",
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
                        url:  'forward-to-spot-evaluation',
                        dataType: 'json',
                        data: {requestGuid: guid, approved: 1, _csrf: yii.getCsrfToken()},
                        success: function(data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $().General_ShowErrorMessage({message: jqXHR.responseText});
                        },
                        beforeSend: function(jqXHR, settings) {
                            $().showScreenLoader();
                        },
                        complete: function(jqXHR, textStatus) {
                            $().hideScreenLoader();
                        }
                    });
                }
            }
                });
            });
        },
        rejectRequest: function() {
            $('.rejectRequest').on('click', function(e) {
                e.preventDefault();
                
                var elem = $(this);
                //var url = 'student-result-correction';
                var guid = $(this).data("guid");
                if (typeof guid === 'undefined' || guid === '') {
                    var guid = $(elem).closest('ul').data('guid');
                }
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                
                $('#rejectModal').modal('show');
                $('.notyMessage').html('Do you really want to reject this Request?');
               
                var init = 0;
               // $('.comments').val('Student Request rejected');
                $('.confirmMessage').off().on('click', function() {
                   var message = $.trim($("#comments").val()); 
                    //var message = $('.comments').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: 'reject-request',
                        dataType: 'json',
                        data: {requestGuid: guid, reason: message, _csrf: yii.getCsrfToken()},
                        success: function(data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $().General_ShowErrorMessage({message: jqXHR.responseText});
                        },
                        beforeSend: function(jqXHR, settings) {
                            $().showScreenLoader();
                        },
                        complete: function(jqXHR, textStatus) {
                            $().hideScreenLoader();
                        }
                    });
                });
            });
        },
        giveFinalComments: function() {
            $('.finalComment').on('click', function(e) {
                e.preventDefault();
                
                var elem = $(this);
                //var url = 'student-result-correction';
                var guid = $(this).data("guid");
                if (typeof guid === 'undefined' || guid === '') {
                    var guid = $(elem).closest('ul').data('guid');
                }
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                
                $('#rejectModal').modal('show');
                $('.notyMessage').html('Give Final Comments?');
                $(".chzn-select").chosen({width: '100%'});
                var init = 0;
                $('.comments').val('Final Comments are : ');
                $('.confirmMessage').off().on('click', function() {
                    var message = $.trim($("#comments").val());
                   // var message = $('.comments').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: 'final-comments',
                        dataType: 'json',
                        data: {requestGuid: guid, comment: message, _csrf: yii.getCsrfToken()},
                        success: function(data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $().General_ShowErrorMessage({message: jqXHR.responseText});
                        },
                        beforeSend: function(jqXHR, settings) {
                            $().showScreenLoader();
                        },
                        complete: function(jqXHR, textStatus) {
                            $().hideScreenLoader();
                        }
                    });
                });
            });
        },
        sendMessage: function(students) {

            var message = '<div class="form-group has-margin-top-20">' +
                    '<textarea class="form-conrol message" placeholder="Write a message..."></textarea>' +
                    '</div>';

            bootbox.confirm({
                title: "Send Message",
                message: message,
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Send',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button grey small'
                    }
                },
                callback: function(result) {
                    if (result == true) {

                        var message = $('.message').val();
                        if (typeof message === "undefined" || message === "") {
                            $().General_ShowErrorMessage({message: "Sorry, Message cannot be empty."});
                            return;
                        }
                        messageLenght = $('.message').val().length;
                        if(messageLenght > 90) {
                            $().General_ShowErrorMessage({message: "Sorry, Message cannot be more then 90 characters."}); 
                            return;
                        }

                        $.ajax({
                            type: 'POST',
                            url: 'send-message',
                            dataType: 'json',
                            data: {students: students, message: message, _csrf: yii.getCsrfToken()},
                            success: function(data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    StudentEserviceController.uncheckAllStudent();
                                    $(".selectAction").val('').trigger("liszt:updated");

                                    $.fn.ShowFlashMessages({
                                        type: 'success',
                                        message: "Message(s) sent successfully."
                                    });
                                    // window.location = window.location;
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                $().General_ShowErrorMessage({message: jqXHR.responseText});
                            },
                            beforeSend: function(jqXHR, settings) {
                                $().showScreenLoader();
                            },
                            complete: function(jqXHR, textStatus) {
                                setTimeout(function() {
                                    $(".table__structure-scrollable .scrolling").getNiceScroll().resize().show();
                                    $().hideScreenLoader();
                                }, 500);
                            }
                        });
                    }
                }
            });
        },
        
        assignToUser: function() {
            $('.assignToUser').on('click', function(e) {
                e.preventDefault();
                var elem = $(this);
                //var url = 'student-result-correction';
                 
                var guid = $(elem).closest('ul').data('guid');
               if (typeof guid === 'undefined' || guid === '') {
                    var guid = $(elem).closest('ul').data('guid');
                }
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                
                $('#resultcorrectionModal').modal('show');
                $('.notyMessage').html('Comments');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.comments').val('Assign To User Successfully !');
                $('.confirmMessage').off().on('click', function() {
                    var message = $('.comments').val();
                    var user_id = $('.userid').val();
                   
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: 'assign-to-user',
                        dataType: 'json',
                        data: {requestGuid: guid, comments: message, userid:user_id,  _csrf: yii.getCsrfToken()},
                        success: function(data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $().General_ShowErrorMessage({message: jqXHR.responseText});
                        },
                        beforeSend: function(jqXHR, settings) {
                            $().showScreenLoader();
                        },
                        complete: function(jqXHR, textStatus) {
                            $().hideScreenLoader();
                        }
                    });
                });
            });
        },
        
        arrayChunks: function (array, size) {
            var results = [];
            while (array.length) {
                results.push(array.splice(0, size));
            }
            return results;
        },
        _bulkAssignToUserAjax: function (students, type, chunkStudents, start, end, errorMessages) {
            var url = baseHttpPath + 'bulk-assign-to-user';
            var message = $('.comments').val('Assign To User Successfully !');
            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json',
                data: {students: students, type: type,comments: message, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        if (start >= end) {
                            if (errorMessages.length <= 0) {
                                $.fn.General_ShowErrorMessage({
                                    title: 'Message',
                                    message: 'Bulk Assign To User Successfully.',
                                    eventCallback: function () {
                                        window.location = window.location;
                                    }
                                });
                            } else {
                                var messages = 'Some record(s) assign to user successfully.</br> Some (record)s raise error below. </br>';
                                for (var i in errorMessages) {
                                    messages += errorMessages[i] + '</br>';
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
                        else {
                            var start = parseInt(start)+1;
                            StudentResultCorrectionController._bulkConfirmationAjax(chunkStudents[start], type, chunkStudents, start, end, errorMessages);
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
        },
        _recursive: function (url, students, type,  errorMessages) {

            var $def = $.Deferred();
            var chunk = students.splice(0, 10);
            var payload = {};

            payload.students = chunk;
            payload.type = type;
            if (payload.students.length == 0) {
                return $def.resolve(errorMessages).promise();
            }

            return $.post(url, payload)
                    .success(function (response) {
                        if (response.success == '1') {
                            if (response.failedMessages.length > 0) {
                                 for (var i in response.failedMessages) {
                                    errorMessages.push(response.failedMessages[i]);
                                }
                            }
                        }
                    })
                    .fail(function (response) {
                        $def.reject(response.responseText);
                    })
                    .then(function () {
                        return StudentResultCorrectionController._recursive(url, students, type, errorMessages);
                    });
        },

        bulkAssignToUser: function (students, type) {
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to assign selected record(s) to user?',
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
                         
                        var url = 'bulk-assign-to-user';
                        
                        
                        var errorMessages = [];
                        $().showScreenLoader();
                        StudentResultCorrectionController._recursive(url, students, type, errorMessages).then(function (responseErrorMsg) {
                            $().hideScreenLoader();
                            if (responseErrorMsg.length <= 0) {
                                $.fn.General_ShowErrorMessage({
                                    title: 'Message',
                                    message: 'Bulk Assign To User Successfully.',
                                    eventCallback: function () {
                                        window.location = window.location;
                                    }
                                });
                            } else {
                                var messages = 'Some record(s) assign to user successfully.</br> Some record(s) raise error below. </br>';
                                for (var i in responseErrorMsg) {
                                    messages += responseErrorMsg[i] + '</br>';
                                }
                                $.fn.General_ShowErrorMessage({
                                    title: 'Alert',
                                    message: messages,
                                    eventCallback: function () {
                                        window.location = window.location;
                                    }
                                });
                            }
                        });
                    }
                }
            });
        },
        
        uncheckAllStudent: function() {
            $('.select-on-check-all').prop('checked', false);
            $.each($('.checkboxMessages'), function(index, obj) {
                $(obj).prop('checked', false);
            });
        },
        sendEmail: function(students) {

            var message =
                    '<div class="form-group has-margin-top-20">' +
                    '<input type="text" class="form-conrol subject" placeholder="Email Subject"></input>' +
                    '</div>' +
                    '<div class="form-group has-margin-top-20">' +
                    '<textarea class="form-conrol message" placeholder="Write a email body..."></textarea>' +
                    '</div>';

            bootbox.confirm({
                title: "Send Email",
                message: message,
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Send',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button grey small'
                    }
                },
                callback: function(result) {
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
                            url: 'send-email',
                            dataType: 'json',
                            data: {students: students, message: message, subject: subject, _csrf: yii.getCsrfToken()},
                            success: function(data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    StudentResultCorrectionController.uncheckAllStudent();
                                    $(".selectAction").val('').trigger("liszt:updated");

                                    $.fn.ShowFlashMessages({
                                        type: 'success',
                                        message: "Email(s) sent successfully."
                                    });
                                    // window.location = window.location;
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                $().General_ShowErrorMessage({message: jqXHR.responseText});
                            },
                            beforeSend: function(jqXHR, settings) {
                                $().showScreenLoader();
                            },
                            complete: function(jqXHR, textStatus) {
                                setTimeout(function() {
                                    $(".table__structure-scrollable .scrolling").getNiceScroll().resize().show();
                                    $().hideScreenLoader();
                                }, 500);
                            }
                        });
                    }
                }
            });
        },
        
        fromDatePicker: function() {
            $(".from__date").datetimepicker({
                format: 'DD-MM-YYYY',
                
            }).on('changeDate', function(selected) {
                var startDate = new Date(selected.date.valueOf());
                $('.to__date').datetimepicker('setStartDate', startDate);
            }).on('clearDate', function(selected) {
                $('.to__date').datetimepicker('setStartDate', null);
            });
        },
        toDatePicker: function() {
            $(".to__date").datetimepicker({
                format: 'DD-MM-YYYY',
                
            }).on('changeDate', function(selected) {
                var endDate = new Date(selected.date.valueOf());
                $('.from__date').datetimepicker('setEndDate', endDate);
            }).on('clearDate', function(selected) {
                $('.from__date').datetimepicker('setEndDate', null);
            });
        },
        approvedFromDatePicker: function() {
            $(".approved_from__date").datetimepicker({
                format: 'DD-MM-YYYY',
                
            }).on('changeDate', function(selected) {
                var startDate = new Date(selected.date.valueOf());
                $('.approved_to__date').datetimepicker('setStartDate', startDate);
            }).on('clearDate', function(selected) {
                $('.approved_to__date').datetimepicker('setStartDate', null);
            });
        },
        approvedToDatePicker: function() {
            $(".approved_to__date").datetimepicker({
                format: 'DD-MM-YYYY',
                
            }).on('changeDate', function(selected) {
                var endDate = new Date(selected.date.valueOf());
                $('.approved_from__date').datetimepicker('setEndDate', endDate);
            }).on('clearDate', function(selected) {
                $('.approved_from__date').datetimepicker('setEndDate', null);
            });
        },
        
            


        
        previewImage: function(input, targetImage){
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {                              
                    var extension = input.files[0].name.split('.').pop().toLowerCase();
                    if(extension == 'pdf'){
                        $('#'+targetImage).attr('src', '/static/dist/images/icons/pdf.svg');
                    }else
                        $('#'+targetImage).attr('src', e.target.result);                       
                }
                reader.readAsDataURL(input.files[0]);
            }
        },
        callStudent: function() {
               
            $('.callStudent').on('click', function(e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                if(typeof guid === "undefined" || guid === "") {
                    return;
                }
                
                bootbox.confirm({
                  title: "Confirm",
                  message: 'Do you really want to call the student?',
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
                          var url = 'call-student';
                          $.ajax({
                              type: 'POST',
                              url: url,
                              dataType: 'json',
                              data: {guid: guid, _csrf: yii.getCsrfToken()},
                              success: function (data, textStatus, jqXHR) {
                                      if (data.success == "1") {
                                          $.fn.ShowFlashMessages({
                                              type: 'success',
                                              message: 'Call Dialing.'
                                          });
                                      } else {
                                          $.fn.ShowFlashMessages({
                                              type: 'error',
                                              message: 'Call could not be initiated'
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
        
        
    };
}(jQuery));

StudentResultCorrectionController.CreateUpdate = (function($) {
    var attachEvents = function() {

        $('.triggerAction').on('click', function (e) {
            e.preventDefault();
            var elem = $(this);
            var students = [];
            $('.checkboxMessages:checked').each(function() {
                students.push(this.value);
            });
             if (students.length <= 0) {
                $().General_ShowErrorMessage({message: "Oops! no record(s) selected for perform this action."});
                return;
            }

            var role = $('.selectAction').data('role');
            var isMaker = (role === 'maker') ? 1 : 0;

            var selected = $('.selectAction :selected').val();
            if (selected === 'approve') {
                bootbox.confirm({
                    title: "Confirm",
                    message: 'Do you really want to approve the eservice of selected students?',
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
                    callback: function(result) {
                        if (result == true) {
                            var url = 'bulk-approve';
                        $.ajax({
                                type: 'POST',
                                url: url,
                                dataType: 'json',
                                data: {students: students, _csrf: yii.getCsrfToken()},
                                success: function(data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        if (data.failedMessages.length <= 0) {
                                            $.fn.General_ShowErrorMessage({
                                                title: 'Message',
                                                message: 'Student(s) Approved successfully.',
                                                eventCallback: function() {
                                                    window.location = window.location;
                                                }
                                            });
                                        } else {
                                            var messages = 'Some Student(s) cant be approved .</br>Their approval raise error below. </br>';
                                            for (var i in data.failedMessages) {
                                                messages += data.failedMessages[i] + '</br>';
                                            }
                                            $.fn.General_ShowErrorMessage({
                                                title: 'Alert',
                                                message: messages,
                                                eventCallback: function() {
                                                    window.location = window.location;
                                                }
                                            });
                                        }
                                    }
                                },
                                error: function(jqXHR, textStatus, errorThrown) {
                                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                                },
                                beforeSend: function(jqXHR, settings) {
                                    $().showScreenLoader();
                                },
                                complete: function(jqXHR, textStatus) {
                                    $().hideScreenLoader();
                                }
                            });
                        }
                    }
                });
                return;
            }
            
            else if (selected === 'sendMessage') {
                StudentResultCorrectionController.sendMessage(students);
            }
            else if (selected === 'sendEmail') {
                StudentResultCorrectionController.sendEmail(students);
            }
            else if (selected === 'bulkAssign') {
                StudentResultCorrectionController.bulkAssignToUser(students, 'bulkAssign');
            }
            

        });

        $('.upload').on('change', function () {
            var filename = $(".upload").val();
            
            if (/^\s*$/.test(filename)) {
                $("#supportDocument1").val('No files selected !!');
            } else {
                $("#supportDocument1").val(filename.replace("C:\\fakepath\\", ""));
            }
            StudentResultCorrectionController.previewImage(this, 'support-document-image1');
        });
        $('.upload2').on('change', function () {
            var filename = $(".upload2").val();
            if (/^\s*$/.test(filename)) {
                $("#supportDocument2").val('No files selected !!');
            } else {
                $("#supportDocument2").val(filename.replace("C:\\fakepath\\", ""));
            }
            StudentResultCorrectionController.previewImage(this, 'support-document-image2');
        });
        $('.upload3').on('change', function () {
            var filename = $(".upload3").val();
            if (/^\s*$/.test(filename)) {
                $("#supportDocument3").val('No files selected !!');
            } else {
                $("#supportDocument3").val(filename.replace("C:\\fakepath\\", ""));
            }
            StudentResultCorrectionController.previewImage(this, 'support-document-image3');
        });
        $('.upload4').on('change', function () {
            var filename = $(".upload4").val();
            if (/^\s*$/.test(filename)) {
                $("#supportDocument4").val('No files selected !!');
            } else {
                $("#supportDocument4").val(filename.replace("C:\\fakepath\\", ""));
            }
            StudentResultCorrectionController.previewImage(this, 'support-document-image4');
        });

        StudentResultCorrectionController.callStudent();
        StudentResultCorrectionController.bulkApprove();
        StudentResultCorrectionController.bulkAssignToUser();
 
    };
    return {
        init: function() {
            attachEvents();
        }
    };
}(jQuery));

