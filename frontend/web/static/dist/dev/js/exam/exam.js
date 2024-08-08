var genrerateOTPCounter = 0;
var validateOTPCounter = 0;
var ExamFeeController = (function ($) {
    return {
        resetRecheckSubject: function(){
            $('#recheck-reset').on('click', function () {
                var url = $(this).data('url');
                var guid = $(this).data('guid');
                if(!url){
                    return;
                }
                var message = "Do you really want to reset the subject(s)";
                bootbox.confirm({
                    title: "Confirm ",
                    message: message,
                    className: "modal__wrapper-bootBox",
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
                        console.log(result);
                        if (result == true) {
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + url,
                                dataType: 'json',
                                data: {guid: guid,  _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.status == "1") {
                                      window.location = window.location;
                                    }else{
                                        bootbox.alert(data.message);
                                    }
                                },
                            });
                        }
                    }
                });
            });
        },
        selectSubject: function () {
            $('.checkbox__subject').on('change', function (e) {
                var value = $(this).prop("checked") ? true : false;
                var subjectCode = $(this).val();
                if(value){
                    $('#subject'+subjectCode).val(subjectCode);
                }else{
                    $('#subject'+subjectCode).val('');
                }
            });
            
            $('#state-reset').on('click', function(){
               location.reload(); 
            });
            
            $('#ExamSubjectForm').on('beforeSubmit', function () {
                var selectedSubjects = [];
                $('.subject-field').each(function () {
                    if ($(this).val()) {
                        selectedSubjects.push($(this).val());
                    }
                });
                if (selectedSubjects.length === 0) {
                    bootbox.alert('Please select atleast one subject.');
                    return false;
                }
            });
        },
        getSendOtp: function() {
            $('#GenerateOTP').on('click', function () {
                if(genrerateOTPCounter >= 5) {
                    $.fn.General_ShowNotification({message: 'Please try again after sometime.'});
                    return;
                }
                var name = $('#registrationform-name').val();
                var fname = $('#registrationform-father_name').val();
                var mname = $('#registrationform-mother_name').val();
                var dob = $('#registrationform-date_of_birth').val();
                var gender = $('#registrationform-gender').val();
                var email = $('#registrationform-email').val();
                var mobile = $('#registrationform-mobile_no').val();
                var existStudentEmail;
                var mobileCount;

                if (!name.trim() || $('#registrationform-name').closest('div.form-group').hasClass('has-error')) {
                    alert('Enter a valid Name');
                    return false;
                }
                if (!fname.trim() || $('#registrationform-father_name').closest('div.form-group').hasClass('has-error')) {
                    alert('Enter a valid Father\'s Name');
                    return false;
                }
                if (!mname.trim() || $('#registrationform-mother_name').closest('div.form-group').hasClass('has-error')) {
                    alert('Enter a valid Mother\'s Name');
                    return false;
                }
                if (!dob.trim() || $('#registrationform-date_of_birth').closest('div.form-group').hasClass('has-error')) {
                    alert('Enter date of birth');
                    return false;
                }
                if (!gender.trim() || $('#registrationform-gender').closest('div.form-group').hasClass('has-error')) {
                    alert('Select Gender');
                    return false;
                }

                if (!mobile.trim() || $('#registrationform-mobile_no').closest('div.form-group').hasClass('has-error')) {
                    alert('Enter a valid Mobile No');
                    return false;
                }

                if (!email.trim() || $('#registrationform-email').closest('div.form-group').hasClass('has-error')) {
                    alert('Enter a valid Email');
                    return false;
                }
                $.ajax({
                    url: 'check-student-data',
                    method: 'post',
                    data: {email: email, mobile: mobile, _csrf: yii.getCsrfToken()},
                    success: function(data){
                        if(data.existEmail == 1){
                            existStudentEmail = true;
                        }
                        mobileCount = data.mobileCount;
                    },
                    async: false
                });
                if(existStudentEmail){
                    alert('You have already registered with this email');
                    $('#registrationform-email').val('');
                    return false;
                }
                if(mobileCount >= 3){
                    alert('You can register only 3 time with a single mobile No.');
                    $('#registrationform-mobile_no ').val('');
                    return false;
                }
                $('#globalLoader').removeClass('hide');
                $.ajax({
                    url: 'send-otp',
                    method: 'post',
                    data: {name: name, email: email, mobile: mobile, _csrf: yii.getCsrfToken()},
                    success: function (data) {
                        if (data.status == 1) {
                            genrerateOTPCounter = genrerateOTPCounter + 1;
                            $('#globalLoader').addClass('hide');
                            $('#ShowModal').html(data.modal);
                            $('#ShowModal').data('email', data.emailOtpId);
                            $('#ShowModal').data('mobile', data.mobileOtpId);
                           // $("#mobileOtp").val(data.mobileOtp);
                           // $(".smsOtp").hide();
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
                if(validateOTPCounter >= 5) {
                    $.fn.General_ShowNotification({message: 'Please try again after sometime.'});
                    return;
                }
                $.ajax({
                    url: 'validate-otp',
                    method: 'post',
                    data: {
                        emailOtp: CryptoJS.AES.encrypt(emailOtp, encriptionKey).toString(), 
                        emailOtpId: CryptoJS.AES.encrypt(emailOtpId, encriptionKey).toString(),
                        mobileOtp: CryptoJS.AES.encrypt(mobileOtp, encriptionKey).toString(),
                        mobileOtpId: CryptoJS.AES.encrypt(mobileOtpId, encriptionKey).toString(),
                        _csrf: yii.getCsrfToken()
                    },
                    success: function (data) {
                        if (data.emailValidated == 1) {
                            $('#emailOtp').closest('div.form-group').addClass('disabled');
                            $('#registrationform-email').closest('div.form-group').addClass('disabled');
                            $('#registrationform-email_verified').val(1);
                            $('#resendEmail').addClass('d-none');
                        }else{
                            $('#emailOtp').closest('div.form-group').removeClass('has-success').addClass('has-error');
                            $('#emailMessage').addClass('help-block-error').html('Email OTP Validated Failed !!');
                        }

                        if (data.mobileValidated == 1) {
                            $('#mobileOtp').closest('div.form-group').addClass('disabled');
                            $('#registrationform-mobile_no').closest('div.form-group').addClass('disabled');
                            $('#registrationform-mobile_verified').val(1);
                            $('#resendMobile').addClass('d-none');
                        }else{
                            $('#mobileOtp').closest('div.form-group').removeClass('has-success').addClass('has-error');
                            $('#mobileMessage').addClass('help-block-error').html('Mobile OTP Validated Failed !!');
                        }
                        if ($('#emailOtp').closest('div.form-group').hasClass('disabled') && $('#mobileOtp').closest('div.form-group').hasClass('disabled')) {
                            $("#otpModal").modal('hide');
                            $("#GenerateOTP").closest('div.row').addClass('hide');
                        }
                        $('.form-group.disabled').children('input').attr('readonly', 'true');
                    }
                });
            });

            $('#ShowModal').on('click', '.resend__otp', function () {
                var name = $('#registrationform-name').val();
                var data = {};
                data.name = name;
                if ($(this).data('type') == 1) {
                    var email = $('#registrationform-email').val();
                    data.email = email;
                }

                if ($(this).data('type') == 2) {
                    var mobile = $('#registrationform-mobile_no').val();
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
            
            $('#basicSubmitButton').on('click', function (e) {
                if ($('#registrationform-email_verified').val() != 1 && $('#registrationform-mobile_verified').val() != 1) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            });
        }
    };
}(jQuery));