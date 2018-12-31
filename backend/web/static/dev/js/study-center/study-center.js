var StudyCenterController = (function ($) {
    return {
        createUpdate: function () {
            StudyCenterController.CreateUpdate.init();
        },
        inactiveSC: function() {
           
        $('.updateStatus').on('click', function(e) {
              e.preventDefault();
              var elem = $(this);
              var guid = elem.data('guid');
              if(typeof guid === "undefined" || guid === "") {
                  return;
              }
              
              bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to change Study Center Status',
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
                        var url = baseHttpPath + '/study-center/status';
                        $.ajax({
                            type: 'POST',
                            url: url,
                            dataType: 'json',
                            data: {guid: guid, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        window.location.reload();
                                        $.fn.ShowFlashMessages({
                                            type: 'success',
                                            message: 'Study Center Status changed successfully'
                                        });
                                    } else {
                                            bootbox.confirm({
                                            title: "Confirm",
                                            message: 'Study Center cannot be made inactive in current blcok, do you want to make it inactive for future',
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
                                                    var url = baseHttpPath + '/study-center/future-status';
                                                    $.ajax({
                                                        type: 'POST',
                                                        url: url,
                                                        dataType: 'json',
                                                        data: {guid: guid, _csrf: yii.getCsrfToken()},
                                                        success: function (data, textStatus, jqXHR) {
                                                                if (data.success == "1") {
                                                                    window.location.reload();
                                                                    $.fn.ShowFlashMessages({
                                                                        type: 'success',
                                                                        message: 'Study Center Status changed successfully'
                                                                    });
                                                                } else {
                                                                    $.fn.ShowFlashMessages({
                                                                        type: 'error',
                                                                        message: 'Study Center Status could not be changed'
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

StudyCenterController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        $('#GenerateOTP').on('click', function () {
            var email = $('#studycenter-email').val();
            var mobile = $('#studycenter-mobile_no').val();
            var name = $('#studycenter-name').val();
            var existStudyCenterEmail, existStudyCenterMobile;
            var mobileCount;
            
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

        $('#ShowModal').on('click', '#ModalSubmit', function () {
            var emailOtp = $('#emailOtp').val().trim();
            var mobileOtp = $('#mobileOtp').val().trim();
            var emailOtpId = $('#ShowModal').data('email');
            var mobileOtpId = $('#ShowModal').data('mobile');
            if (!emailOtp && !mobileOtp) {
                return false;
            }
            $.ajax({
                url: 'validate-otp',
                method: 'post',
                data: {emailOtp: emailOtp, emailOtpId: emailOtpId, mobileOtp: mobileOtp, mobileOtpId: mobileOtpId},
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
