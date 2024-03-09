var StudyCenterController = (function ($) {
    return {
        listing: function() {
            StudyCenterController.Listing.init();
        },
        createUpdate: function () {
            StudyCenterController.CreateUpdate.init();
        },
        bulkUpdateSC : function (students, type, isMakerRole, oldStudyCenter) {
             $('#scModal').modal('show');
             $('.updateStudyCenter').click(function(){
                 var newStudyCenter = $(".new-sc").val();
                 if (newStudyCenter === "undefined" || newStudyCenter === "") {
                     $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Study Center not be empty.</p>' +
                                '</div>');
                        return;
                 }
                  var url = baseHttpPath + '/study-center/update-study-center';
                  $.ajax({
                        type: 'POST',
                        url:   url ,
                        dataType: 'json',
                        data: {students: students, newStudyCenter: newStudyCenter,oldStudyCenter : oldStudyCenter, _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                $('#scModal').modal('hide');
                                window.location.reload();
                                $().ShowFlashMessages({type: 'success', message: "Student Study Center Changed successfully."})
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

        },
         inactiveSC: function () {
            $('.updateStatus').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'study-center';
//                var guid = $(elem).closest('ul').data('guid');
//                if (typeof guid === 'undefined' || guid === '') {
//                    return;
//                }

                var elem = $(this);
                var guid = elem.data('guid');
                var status = elem.data('status');
                var reason = elem.data('reason');
               
                if(typeof guid === "undefined" || guid === "") {
                    return;
                }
               
                $('#statusModal').modal('show');
                $('.notyMessage').html('Do you really want to change Status?');
                $('.notyReason').html('Select Reason to Change?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
               // $('.comments').val('Student E-Service approved');
                $('.confirmMessage').off().on('click', function () {
                    var message = $('.comments').val();
                    var sc_status = $('.sc-status').val();
                    var sc_reason = $('.sc-reason').val();
                    
                    if (sc_status === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Please choose status.</p>' +
                                '</div>');
                        return;
                    }
                    
                    if (sc_status == status ) {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Please choose different status.</p>' +
                                '</div>');
                        return;
                    }
                    
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }
                    
                      var url = baseHttpPath + '/study-center/status';
                        $.ajax({
                            type: 'POST',
                            url: url,
                            dataType: 'json',
                            data: {guid: guid, message : message,sc_status:sc_status,sc_reason:sc_reason, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        window.location.reload();
                                        $.fn.ShowFlashMessages({
                                            type: 'success',
                                            message: 'Study Center Status changed successfully'
                                        });
                                    } else {
                                            // bootbox.confirm({
                                            // title: "Confirm",
                                            // message: 'Study Center cannot be made inactive, need to shift students. Do you want to shift the students right now?',
                                            // className: "modal__wrapper",
                                            // buttons: {
                                            //     confirm: {
                                            //         label: 'Yes',
                                            //         className: 'button blue small'
                                            //     },
                                            //     cancel: {
                                            //         label: 'Cancel',
                                            //         className: 'button grey small'
                                            //     }
                                            // },
                                            // callback: function (result) {
                                            //     if (result == true) {
                                            //         var url = baseHttpPath + '/study-center/shift-students?studyCenter='+guid
                                            //         window.location.href = url;
                                            //         }
                                            //     }
                                            // });

                                            bootbox.dialog({
                                                title: "Confirm",
                                                message: 'Study Center cannot be made inactive, need to shift students. Do you want to shift the students right now?',
                                                className: "modal__wrapper",
                                                buttons: {
                                                        ok: {
                                                            label: 'No',
                                                            className: 'button red small',
                                                            callback: function(){
                                                                var url = baseHttpPath + '/study-center/active-inactive-study-center?guid='+guid
                                                                window.location.href = url;
                                                            }
                                                        },
                                                        confirm: {
                                                            label: 'Yes',
                                                            className: 'button blue small',
                                                            callback: function (result) {
                                                                var url = baseHttpPath + '/study-center/shift-students?studyCenter='+guid
                                                                window.location.href = url;
                                                            }
                                                        },
                                                        cancel: {
                                                            label: 'Cancel',
                                                            className: 'button grey small'
                                                        } 
                                                    },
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
                });
            });
            $('.updateStatusRequest').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'study-center';
//                var guid = $(elem).closest('ul').data('guid');
//                if (typeof guid === 'undefined' || guid === '') {
//                    return;
//                }

                var elem = $(this);
                var guid = elem.data('guid');
                var status = elem.data('status');
                var reason = elem.data('reason');
               
                if(typeof guid === "undefined" || guid === "") {
                    return;
                }
                $('#statusChangeRequestModal').modal('show');
                $('.notyMessage').html('Do you really want to change Status?');
                $('.notyReason').html('Select Reason to Change?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
               // $('.comments').val('Student E-Service approved');
                $('#statusChangeRequestModal').find('.confirmMessage').off().on('click', function () {
                    var message = $('#statusChangeRequestModal').find('.comments').val();
                    var sc_status = $('#statusChangeRequestModal').find('.sc-status').val();
                    var sc_reason = $('#statusChangeRequestModal').find('.sc-reason').val();
                    
                    if (sc_status === "") {
                        $('#statusChangeRequestModal').find('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Please choose status.</p>' +
                                '</div>');
                        return;
                    }
                    if (sc_status == status ) {
                        $('#statusChangeRequestModal').find('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Please choose different status.</p>' +
                                '</div>');
                        return;
                    }
                    if (message === "undefined" || message === "") {
                        $('#statusChangeRequestModal').find('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }
                      var url = baseHttpPath + '/study-center/status-change-request';
                        $.ajax({
                            type: 'POST',
                            url: url,
                            dataType: 'json',
                            data: {guid: guid, message : message,sc_status:sc_status,sc_reason:sc_reason, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        window.location.reload();
                                        $.fn.ShowFlashMessages({
                                            type: 'success',
                                            message: 'Study Center Status changed successfully'
                                        });
                                    } else {
                                            // bootbox.confirm({
                                            // title: "Confirm",
                                            // message: 'Study Center cannot be made inactive, need to shift students. Do you want to shift the students right now?',
                                            // className: "modal__wrapper",
                                            // buttons: {
                                            //     confirm: {
                                            //         label: 'Yes',
                                            //         className: 'button blue small'
                                            //     },
                                            //     cancel: {
                                            //         label: 'Cancel',
                                            //         className: 'button grey small'
                                            //     }
                                            // },
                                            // callback: function (result) {
                                            //     if (result == true) {
                                            //         var url = baseHttpPath + '/study-center/shift-students?studyCenter='+guid
                                            //         window.location.href = url;
                                            //         }
                                            //     }
                                            // });

                                            bootbox.dialog({
                                                title: "Confirm",
                                                message: 'Study Center cannot be made inactive, need to shift students. Do you want to shift the students right now?',
                                                className: "modal__wrapper",
                                                buttons: {
                                                        ok: {
                                                            label: 'No',
                                                            className: 'button red small',
                                                            callback: function(){
                                                                var url = baseHttpPath + '/study-center/active-inactive-study-center?guid='+guid
                                                                window.location.href = url;
                                                            }
                                                        },
                                                        confirm: {
                                                            label: 'Yes',
                                                            className: 'button blue small',
                                                            callback: function (result) {
                                                                var url = baseHttpPath + '/study-center/shift-students?studyCenter='+guid
                                                                window.location.href = url;
                                                            }
                                                        },
                                                        cancel: {
                                                            label: 'Cancel',
                                                            className: 'button grey small'
                                                        } 
                                                    },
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
                });
            });
            $('.updateStatusRequestAction').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'study-center';
                var elem = $(this);
                var guid = elem.data('guid');
                var action = elem.data('action');
                var color = 'blue';
                if (action == '1') {
                    color = 'blue';
                    $('#modalTitleMsg').html('Approve');
                } else if(action == '2') {
                    color = 'red';
                    $('#modalTitleMsg').html('Reject');
                } else {
                    alert('Not a valid action');
                    return;
                }
                $('#scStatusNew').html(elem.data('newstatus'));
                $('#scReasonNew').html(elem.data('statusreason'));
                $('#scReasonNew, #scStatusNew, #modalTitleMsg').css('color', color);
               
                if(typeof guid === "undefined" || guid === "") {
                    return;
                }
                $('#statusUpdateRequestActionModal').modal('show');

                var init = 0;
               // $('.comments').val('Student E-Service approved');
                $('#statusUpdateRequestActionModal').find('.confirmStatusUpdateRequest').off().on('click', function () {
                    var message = $('#statusUpdateRequestActionModal').find('.comments').val();
                    var url = baseHttpPath + '/study-center/confirm-status-update-request';
                    $.ajax({
                        type: 'POST',
                        url: url,
                        dataType: 'json',
                        data: {guid: guid, message : message, action: action, _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    window.location.reload();
                                    $.fn.ShowFlashMessages({
                                        type: 'success',
                                        message: 'Study Center Status changed successfully'
                                    });
                                } else {
                                    bootbox.dialog({
                                        title: "Confirm",
                                        message: 'Study Center cannot be made inactive, need to shift students. Do you want to shift the students right now?',
                                        className: "modal__wrapper",
                                        buttons: {
                                            ok: {
                                                label: 'No',
                                                className: 'button red small',
                                                callback: function(){
                                                    var url = baseHttpPath + '/study-center/active-inactive-study-center?guid='+guid
                                                    window.location.href = url;
                                                }
                                            },
                                            confirm: {
                                                label: 'Yes',
                                                className: 'button blue small',
                                                callback: function (result) {
                                                    var url = baseHttpPath + '/study-center/shift-students?studyCenter='+guid
                                                    window.location.href = url;
                                                }
                                            },
                                            cancel: {
                                                label: 'Cancel',
                                                className: 'button grey small'
                                            } 
                                        },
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
                });
            });
        },
        levelMaxLimit: function(){
            $(document).ready(function () {
                $('.levelCourseDropdown').each(function () {
                    $('.levelCourseDropdown').chosen({
                        max_selected_options: $(this).data('maxlimit'),
                        width: '100%'
                    });
                });
            });
           
        },
//        inactiveSC: function() {
//           
//          $('.updateStatus').on('click', function(e) {
//              e.preventDefault();
//              var elem = $(this);
//              var guid = elem.data('guid');
//              if(typeof guid === "undefined" || guid === "") {
//                  return;
//              }
//              
//              bootbox.confirm({
//                title: "Confirm",
//                message: 'Do you really want to change Study Center Status',
//                className: "modal__wrapper",
//                buttons: {
//                    confirm: {
//                        label: 'Yes',
//                        className: 'button blue small'
//                    },
//                    cancel: {
//                        label: 'Cancel',
//                        className: 'button grey small'
//                    }
//                },
//                callback: function (result) {
//                    if (result == true) {
//                        var url = baseHttpPath + '/study-center/status';
//                        $.ajax({
//                            type: 'POST',
//                            url: url,
//                            dataType: 'json',
//                            data: {guid: guid, _csrf: yii.getCsrfToken()},
//                            success: function (data, textStatus, jqXHR) {
//                                    if (data.success == "1") {
//                                        window.location.reload();
//                                        $.fn.ShowFlashMessages({
//                                            type: 'success',
//                                            message: 'Study Center Status changed successfully'
//                                        });
//                                    } else {
//                                            bootbox.confirm({
//                                            title: "Confirm",
//                                            message: 'Study Center cannot be made inactive, need to shift students. Do you want to shift the students right now?',
//                                            className: "modal__wrapper",
//                                            buttons: {
//                                                confirm: {
//                                                    label: 'Yes',
//                                                    className: 'button blue small'
//                                                },
//                                                cancel: {
//                                                    label: 'Cancel',
//                                                    className: 'button grey small'
//                                                }
//                                            },
//                                            callback: function (result) {
//                                                if (result == true) {
//                                                    var url = baseHttpPath + '/study-center/shift-students?studyCenter='+guid
//                                                    window.location.href = url;
////                                                    var url = baseHttpPath + '/study-center/future-status';
////                                                    $.ajax({
////                                                        type: 'POST',
////                                                        url: url,
////                                                        dataType: 'json',
////                                                        data: {guid: guid, _csrf: yii.getCsrfToken()},
////                                                        success: function (data, textStatus, jqXHR) {
////                                                                if (data.success == "1") {
////                                                                    window.location.reload();
////                                                                    $.fn.ShowFlashMessages({
////                                                                        type: 'success',
////                                                                        message: 'Study Center Status changed successfully'
////                                                                    });
////                                                                } else {
////                                                                    $.fn.ShowFlashMessages({
////                                                                        type: 'error',
////                                                                        message: 'Study Center Status could not be changed'
////                                                                    });
////
////                                                                }
////                                                            },
////                                                            error: function (jqXHR, textStatus, errorThrown) {
////                                                                $().General_ShowErrorMessage({message: jqXHR.responseText});
////                                                            },
////                                                            beforeSend: function (jqXHR, settings) {
////                                                                $().showScreenLoader();
////                                                            },
////                                                            complete: function (jqXHR, textStatus) {
////                                                                $().hideScreenLoader();
////                                                            }
////                                                        });
//                                                    }
//                                                }
//                                            });
//                                    }
//                            },
//                            error: function (jqXHR, textStatus, errorThrown) {
//                                $().General_ShowErrorMessage({message: jqXHR.responseText});
//                            },
//                            beforeSend: function (jqXHR, settings) {
//                                $().showScreenLoader();
//                            },
//                            complete: function (jqXHR, textStatus) {
//                                $().hideScreenLoader();
//                            }
//                        });
//                    }
//                }
//            });
//          });
//        },
        verifyOtp: function() {
            $('#ModalSubmit').on('click', function () {
                var emailOtp = $('#emailOtp').val().trim();
                var mobileOtp = $('#mobileOtp').val().trim();
                var emailOtpId = $('#ShowModal').data('email');
                var mobileOtpId = $('#ShowModal').data('mobile');
                var guid = $('#ShowModal').data('guid');
                if (!emailOtp && !mobileOtp) {
                    return false;
                }
                $.ajax({
                    url: 'validate-otp',
                    method: 'post',
                    data: {emailOtp: emailOtp, emailOtpId: emailOtpId, mobileOtp: mobileOtp, mobileOtpId: mobileOtpId, guid:guid},
                    success: function (data) {
                        if (data.emailValidated == 1) {
                            $('#emailOtp').closest('div.form-group').addClass('disabled');
                            $('#studycenter-email').closest('div.form-group').addClass('disabled');
                            $('#studycenter-is_email_verified').val(1);
                            $('#resendEmail').addClass('d-none');
                        }else{
                            $('#emailOtp').closest('div.form-group').removeClass('has-success').addClass('has-error');
                            $('#emailMessage').addClass('help-block-error').html('Email OTP Validated Failed !!');
                        }

                        if (data.mobileValidated == 1) {
                            $('#mobileOtp').closest('div.form-group').addClass('disabled');
                            $('#studycenter-mobile_no').closest('div.form-group').addClass('disabled');
                            $('#studycenter-is_mobile_verified').val(1);
                            $('#resendMobile').addClass('d-none');
                        }else{
                            $('#mobileOtp').closest('div.form-group').removeClass('has-success').addClass('has-error');
                            $('#mobileMessage').addClass('help-block-error').html('Mobile OTP Validated Failed !!');
                        }

                        if ($('#emailOtp').closest('div.form-group').hasClass('disabled') && $('#mobileOtp').closest('div.form-group').hasClass('disabled')) {
                            $("#otpModal").modal('hide');
                            $("#GenerateOTP").closest('div.row').addClass('hide');
                            studentData.emailVerified = $('#studycenter-is_email_verified').val();
                            studentData.mobileVerified = $('#studycenter-is_mobile_verified').val();
                        }
                        $('.form-group.disabled').children('input').attr('readonly', 'true');
                    }
                });
            });
        }
    };
}(jQuery));

StudyCenterController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        $('#GenerateOTP').on('click', function () {
            var email = $('#studycenter-email').val();
            var mobile = $('#studycenter-mobile_no').val();
            var name = $('#studycenter-name').val();
            var existStudyCenterEmail, existStudyCenterMobile;
            var mobileCount;
            
            if(!mobile){
                alert('Mobile is required!');
                return false;
            }
            if(!email){
                alert('Email is required!');
                return false;
            }
            
            $.ajax({
                url: 'check-study-center-data',
                method: 'post',
                data: {email: email, mobile: mobile},
                success: function(data){
                    if(data.existEmail == 1){
                        existStudyCenterEmail = true;
                    }
                    if(data.existMobile == 1){
                        existStudyCenterMobile = true;
                    }
                },
                async: false
            });
            if(existStudyCenterEmail){
                alert('You have already registered with this email');
                $('#studycenter-email').val('');
                return false;
            }
            if(existStudyCenterMobile){
                alert('You have already registered with this mobile no');
                $('#studycenter-mobile_no ').val('');
                return false;
            }
            $('#globalLoader').removeClass('hide');
            $.ajax({
                url: 'send-otp',
                method: 'post',
                data: {name: name, email: email, mobile: mobile},
                success: function (data) {
                    if (data.status == 1) {
                        $('#globalLoader').addClass('hide');
                        $('#ShowModal').html(data.modal);
                        $('#ShowModal').data('email', data.emailOtpId);
                        $('#ShowModal').data('mobile', data.mobileOtpId);
                        $("#otpModal").modal();
                        setTimeout(function() {
                            $("#resendEmail").removeClass('d-none');
                        }, 300000);
                        setTimeout(function() {
                            $("#resendMobile").removeClass('d-none');
                        }, 300000);
                    }

                    if (data.status == 0) {
                        alert(data.message);
                    }
                }
            });

        });

        $('#ShowModal').on('click', '.resend__otp', function () {
            var name = $('#studycenter-name').val();
            var data = {};
            data.name = name;
            if ($(this).data('type') == 1) {
                var email = $('#studycenter-email').val();
                data.email = email;
            }

            if ($(this).data('type') == 2) {
                var mobile = $('#studycenter-mobile_no').val();
                data.mobile = mobile;
            }
            $.ajax({
                url: 're-send-otp',
                method: 'post',
                data: data,
                success: function (data) {
                    if (data.status == 1) {
                        if (data.emailOtpId) {
                            $('#ShowModal').data('email', data.emailOtpId);
                            $('#emailOtp').closest('div.form-group').removeClass('has-error').addClass('has-success');
                            $('#emailOtp').val('');
                            $('#emailMessage').removeClass('help-block-error').html('OTP has been resended successfully');
                        }
                        if (data.mobileOtpId) {
                            $('#ShowModal').data('mobile', data.mobileOtpId);
                            $('#mobileOtp').closest('div.form-group').removeClass('has-error').addClass('has-success');
                            $('#mobileOtp').val('');
                            $('#mobileMessage').removeClass('help-block-error').html('OTP has been resended successfully');
                        }
                    }
                    if (data.status == 0) {
                        alert(data.message);
                    }
                }
            });

        });
        StudyCenterController.inactiveSC();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));
StudyCenterController.Listing = (function ($) {
    var attachEvents = function () {
        
        $('.triggerAction').on('click', function (e) {
            e.preventDefault();
            var elem = $(this);
            var students = [];
            $('.checkboxMessages:checked').each(function () {
                students.push(this.value);
            });

            var oldStudyCenter = $("#studycentershiftsearch-study_center_id").val();
            if (oldStudyCenter === "undefined" || oldStudyCenter === "") {
                $().General_ShowErrorMessage({message: "Oops! No study Center selected"});
                return;
            }
            if (students.length <= 0) {
                $().General_ShowErrorMessage({message: "Oops! no students selected for perform this action."});
                return;
            }
            
            var role = $('.selectAction').data('role');
            var isMaker = (role === 'maker') ? 1 : 0;
            
            var selected = $('.selectAction :selected').val();
            if (selected === 'shift') {
                StudyCenterController.bulkUpdateSC(students, 'confirm', isMaker, oldStudyCenter);
                return;
            }
            
        });
        
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));
