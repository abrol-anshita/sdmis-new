var ResultCorrectionController = (function ($) {
    return {
        createUpdate: function () {
            ResultCorrectionController.CreateUpdate.init();
            
        },
         otpClock: function(){
            if ($('#clockdiv').length > 0) {
                // 10 minutes from now
                var time_in_minutes = $('#collapseOne').data('time');
                var current_time = Date.parse(new Date());
                var deadline = new Date(current_time + time_in_minutes*60*1000);
                function time_remaining(endtime){
                        var t = Date.parse(endtime) - Date.parse(new Date());
                        var seconds = Math.floor( (t/1000) % 60 );
                        var minutes = Math.floor( (t/1000/60) % 60 );
                        var hours = Math.floor( (t/(1000*60*60)) % 24 );
                        var days = Math.floor( t/(1000*60*60*24) );
                        return {'total':t, 'days':days, 'hours':hours, 'minutes':minutes, 'seconds':seconds};
                }
                function run_clock(id,endtime){
                        var clock = document.getElementById(id);
                        function update_clock(){
                                var t = time_remaining(endtime);
                                clock.innerHTML = t.minutes+':'+t.seconds + ' minutes';
                                if(t.total<=0){ clearInterval(timeinterval); }
                        }
                        update_clock(); // run function once at first to avoid delay
                        var timeinterval = setInterval(update_clock,1000);
                }
                run_clock('clockdiv',deadline);
            }
        },
      
        
    };
}(jQuery));
ResultCorrectionController.CreateUpdate = (function ($) {
    
    var attachEvents = function () {
        getSendOtp();
        getCorrection();
    };
    
    
    
     function checkNumber(){
        $('.new-mobile').on('keypress', function(e){
             var keycode = e.which;
           if (!(keycode >= 48 && keycode <= 57)) {
               e.preventDefault();
           }
        });
    }
        
   
    function checkFeeChange()
    {
        $('#otherdetailschangeform-new_details').on('change', function(e){
            $(".change-fee").hide();
            $('#fee_amount').text('');
            var detail_id  = $(this).val();
            var eservice_id = $('#otherdetailschangeform-correction_type').val();
            if(detail_id === 'undefined' || detail_id === ''){
                alert('Please enter valid detail.');
                return false;
            }

            if((detail_id == 1 || detail_id == 4 || detail_id == 33 || detail_id == 'male')){
                $.ajax({
                    url: 'change-fees',
                    method: 'post',
                    data: {new_details: detail_id, eservice_id : eservice_id},
                    success: function(data){
                        if(data.differenceFees > 0){
                            $(".change-fee").show();
                            $('#fee_amount').text(data.differenceFees);
                        }
                    }
                });
            }
            
        });
    }
    
    function getSendOtp() {
         $('#sendOTP').on('click', function () {
            var mobile = $(".new-mobile").val();
            $.ajax({
                url: 'send-otp',
                method: 'post',
                data: {'mobile' : mobile},
                success: function (data) {
                    if (data.status == 1) {
                        $('#globalLoader').addClass('hide');
                        $('#ShowModal').html(data.modal);
                        $('#ShowModal').data('email', data.emailOtpId);
                        $('#ShowModal').data('mobile', data.mobileOtpId);
                        $("#otpModal").modal();
                        var time_in_minutes = $('#collapseOne').data('time');
                        var time_in_miliseconds = time_in_minutes*60*1000;
                        setTimeout(function() {
                            $("#resendMobile").removeClass('d-none');
                        }, time_in_miliseconds);
                        ResultCorrectionController.otpClock();
                    }

                    if (data.status == 0) {
                        alert(data.message);
                    }
                }
            });

        });

        window.lockOtpRequest = false;
        $('#GenerateOTP').on('click', function () {
            if (window.lockOtpRequest) {
                return;
            }
            $.ajax({
                url: '/result-correction/send-otp',
                method: 'post',
                data: {},
                success: function (data) {
                    if (data.status == 1) {
                        $('#globalLoader').addClass('hide');
                        $('#ShowModal').html(data.modal);
                        $('#ShowModal').data('email', data.emailOtpId);
                        $('#ShowModal').data('mobile', data.mobileOtpId);
                        $("#otpModal").modal();
                        var time_in_minutes = $('#collapseOne').data('time');
                        var time_in_miliseconds = time_in_minutes*60*1000;
                        setTimeout(function() {
                            $("#resendMobile").removeClass('d-none');
                        }, time_in_miliseconds);
                        ResultCorrectionController.otpClock();
                    }

                    if (data.status == 0) {
                        alert(data.message);
                    }
                },
                beforeSend: function (xhr) {
                    // lock request for 1500ms to avoid ajax duplication
                    window.lockOtpRequest = true;
                    setTimeout(function () {
                        window.lockOtpRequest = false;
                    }, 1500);
                }
            });
            
        });

        $('#ShowModal').on('click', '#ModalSubmit', function () {
            var emailOtp = $('#emailOtp').val();
            var emailOtpId = $('#ShowModal').data('email');
            var mobileOtp = $('#mobileOtp').val();
            var mobileOtpId = $('#ShowModal').data('mobile');
            if (!mobileOtp && !emailOtp) {
                return false;
            }
            $.ajax({
                url: '/result-correction/validate-otp',
                method: 'post',
                data: {mobileOtp: mobileOtp, mobileOtpId: mobileOtpId, emailOtp: emailOtp, emailOtpId: emailOtpId},
                success: function (data) {
                    if (data.mobileValidated == 1) {
                        $('#mobileOtp').closest('div.form-group').addClass('disabled');
                        $('.entry-field').closest('div.form-group').addClass('disabled');
                        $('.otp-verified').val(1);
                        $(".scLocation").removeClass('hide');
                        $('#resendMobile').addClass('d-none');
                        $("#sendOTP").addClass('hide');
                    }
                    else if(data.emailValidated == 1){
                        $('#emailOtp').closest('div.form-group').addClass('disabled');
                        $('.entry-field').closest('div.form-group').addClass('disabled');
                        $('.otp-verified').val(1);
                        $(".scLocation").removeClass('hide');
                        $('#resendMobile').addClass('d-none');
                        $("#sendOTP").addClass('hide');
                    }
                    else{
                        $('#mobileOtp').closest('div.form-group').removeClass('has-success').addClass('has-error');
                        $('#mobileMessage').addClass('help-block-error').html('OTP Validation Failed !!');
                        $('#emailOtp').closest('div.form-group').removeClass('has-success').addClass('has-error');
                        $('#emailMessage').addClass('help-block-error').html('OTP Validation Failed !!');
                    }
                    
                    if ($('#mobileOtp').closest('div.form-group').hasClass('disabled') || $('#emailOtp').closest('div.form-group').hasClass('disabled')  ) {
                        $("#otpModal").modal('hide');
                        $("#GenerateOTP").closest('div.row').addClass('hide');
                        $("#sendOTP").closest('div.row').addClass('hide');
                        $("#sendOTP").hide();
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
                        RegistrationController.otpClock();
                    }
                    if (data.status == 0) {
                        alert(data.message);
                    }
                }
            });

        });
    }
    
    function getCorrection() { 
            $('.subject').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var subject = elem.val();
                if (subject === "") {
                    $(".correction").val('');
                    $(".correction").trigger("chosen:updated");
                    return;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/result-correction/correction-type',
                    dataType: 'json',
                    data: {subject: subject, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $(".correction").html(data.template);
                            $(".correction").trigger("chosen:updated");
                        }
                    }
                    
                });
            });
        }
    return {
        init: function () {
            attachEvents();
            
        }
    };
}(jQuery));