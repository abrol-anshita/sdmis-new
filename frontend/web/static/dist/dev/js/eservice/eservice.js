var genrerateOTPCounter = 0;
var validateOTPCounter = 0;
var EserviceController = (function ($) {
    return {
        createUpdate: function () {
            EserviceController.CreateUpdate.init();
            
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
        changeStudyCenter: function(){
            $('#changestudycenter-study_center_country').on('change', function () {
                var country = ($(this).val()).toString();
                if (!country) {
                    $('#changestudycenter-study_center_state').html('');
                    $('#changestudycenter-study_center_state').trigger('chosen:updated');

                    $('#changestudycenter-study_center_district').html('');
                    $('#changestudycenter-study_center_district').trigger('chosen:updated');
                    return false;
                }
                var showStudyCenter = true;
                var encryptedcountry = CryptoJS.AES.encrypt(country, encriptionKey).toString();
                $.ajax({
                    url: staticPath + '/registration/get-state',
                    method: 'post',
                    data: {country: encryptedcountry, showStudyCenter: showStudyCenter, _csrf: yii.getCsrfToken()},
                    success: function (data) {
                        $('select#changestudycenter-study_center_state').html(data);
                        $('#changestudycenter-study_center_state').trigger('chosen:updated');
                    }
                });
            });
            $('#changestudycenter-study_center_country').trigger('change');
            $('#changestudycenter-study_center_state').on('change', function () {
                var state = ($(this).val()).toString();
                if (!state) {
                    $('#changestudycenter-study_center_district').html('');
                    $('#changestudycenter-study_center_district').trigger('chosen:updated');
                    return false;
                }
                var district = $('#changestudycenter-study_center_district').val();
                var encryptedstate = CryptoJS.AES.encrypt(state, encriptionKey).toString();
                $.ajax({
                    url: staticPath + '/registration/get-district',
                    method: 'post',
                    data: {state: encryptedstate, _csrf: yii.getCsrfToken()},
                    success: function (data) {
                        $('select#changestudycenter-study_center_district').html(data);
                        if(district){
                            $('#changestudycenter-study_center_district').val(district);
                        }
                        $('#changestudycenter-study_center_district').trigger('chosen:updated');
                    }
                });
            });
        },
        getExamCenter: function () {
            $('.js-regionalCenter').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCenterCode = (elem.val()).toString();
                if (regionalCenterCode === "") {
                    return;
                }
                var encryptedregionalCenterCode = CryptoJS.AES.encrypt(regionalCenterCode, encriptionKey).toString();
                $.ajax({type: 'post',
                    url: baseHttpPath + '/home/get-exam-centre',
                    dataType: 'json',
                    data: {regionalCenterCode: encryptedregionalCenterCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.js-examCenter').html(data.template);
                            $(".js-examCenter").trigger("chosen:updated");
                        }
                    },
                });
            });
        },
        getTmaSubject: function () {
            $('.js-tmaSubject').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var subjectCode = (elem.val()).toString();
                
                if (subjectCode === "") {
                    return;
                }
                var encryptedsubjectCode = CryptoJS.AES.encrypt(subjectCode, encriptionKey).toString();
                //$('.js-previousTmaDiv').show();

                $.ajax({type: 'post',
                    url: baseHttpPath + '/eservice/get-tma-subject',
                    dataType: 'json',
                    data: {subjectCode: encryptedsubjectCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.js-previousTmaDiv').show();
                            $('.js-prevTmaFrame').attr('src',data.tmaUrl + '#toolbar=0');
                            $('.js-prevTmaId').val(data.prevTmaId);
                            $('.js-prevTmaMediumCode').val(data.prevTmaMediumCode);
                        } else {
                            $('.js-previousTmaDiv').hide();
                            $('.js-prevTmaFrame').attr('src','');
                            $('.js-prevTmaId').val('');
                            $('.js-prevTmaMediumCode').val('');
                        }
                    },
                });
            });
        },
        onTmaUpload: function(){
            $('.photoUpload').on('change', function (event) {
                var filename = $(".photoUpload").val();
                if (/^\s*$/.test(filename)) {
                    $("#newPhotograph").val('');
                    $('.js-tmaPreviewDiv').hide();
                } else {
                    $("#newPhotograph").val(filename.replace("C:\\fakepath\\", ""));
                    // $(".js-isTmaDraft").val(0);
                    $url = URL.createObjectURL(event.target.files[0])+'#toolbar=0';
                    $('.js-tmaPreview').attr('src',$url);
                    $('.js-tmaPreviewDiv').show();
                }
                //RegistrationController.previewImage(this, 'identity-document-image');
            });
        },
        
    };
}(jQuery));
EserviceController.CreateUpdate = (function ($) {
    
    var attachEvents = function () {
        checkEnrollmentNo();
        checkFeeChange();
        locateStudyCenter();
        checkSubject();
        getSendOtp();
        showAddress();
        checkNumber();
        checkTmaData();
        EserviceController.changeStudyCenter();
        EserviceController.getExamCenter();
        EserviceController.getTmaSubject();
        EserviceController.onTmaUpload();
        $("#changeaddress-state").trigger("change");
        prev_dob = $(".previous_dob").val();
        start_date = $(".start_date").val();
        end_date = $(".end_date").val();
        
        $(".date_of_birth").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            startDate: start_date,
            endDate : end_date,
        });
        
        $('#changeaddress-state').on('change', function(){
            var state = ($('#changeaddress-state').val()).toString();
            $('#changeaddress-pincode').val('');

            var encryptedstate = CryptoJS.AES.encrypt(state, encriptionKey).toString();
            if (state) {
                $.ajax({
                    url: '/registration/get-district',
                    method: 'post',
                    data: {state: encryptedstate, _csrf: yii.getCsrfToken()},
                    success: function (data) {
                        $("select#changeaddress-district").html(data);
                        $("#changeaddress-district").trigger("chosen:updated");
                    }
                });
            } 
        });
        
        $('.photoUpload').on('change', function () {
            var filename = $(".photoUpload").val();
            if (/^\s*$/.test(filename)) {
                $("#newPhotograph").val('No files selected !!');
            } else {
                $("#newPhotograph").val(filename.replace("C:\\fakepath\\", ""));
            }
            //RegistrationController.previewImage(this, 'identity-document-image');
        });
        
        $('.upload').on('change', function () {
            var filename = $(".upload").val();
            if (/^\s*$/.test(filename)) {
                $("#supportDocument").val('No files selected !!');
            } else {
                $("#supportDocument").val(filename.replace("C:\\fakepath\\", ""));
            }
            //RegistrationController.previewImage(this, 'identity-document-image');
        });
        
          $('.newspaper-upload').on('change', function () {
            var filename = $(".newspaper-upload").val();
            if (/^\s*$/.test(filename)) {
                $("#supportDocument2").val('No files selected !!');
            } else {
                $("#supportDocument2").val(filename.replace("C:\\fakepath\\", ""));
            }
            //RegistrationController.previewImage(this, 'identity-document-image');
        });
        
        $('.photo-identity-upload').on('change', function () {
            var filename = $(".photo-identity-upload").val();
            if (/^\s*$/.test(filename)) {
                $("#supportDocument3").val('No files selected !!');
            } else {
                $("#supportDocument3").val(filename.replace("C:\\fakepath\\", ""));
            }
            //RegistrationController.previewImage(this, 'identity-document-image');
        });
        
        $('.address-proof').on('change', function () {
            var filename = $(".address-proof").val();
            if (/^\s*$/.test(filename)) {
                $("#addressProof").val('No files selected !!');
            } else {
                $("#addressProof").val(filename.replace("C:\\fakepath\\", ""));
            }
            //RegistrationController.previewImage(this, 'identity-document-image');
        });
        
        $('#changeaddress-pincode').on('change', function(){
            var  stateCode = ($('#changeaddress-state').val()).toString();
            var elem = $(this);
            var pincode = elem.val();
            if(!pincode){
                return;
            }
            var encryptedstateCode = CryptoJS.AES.encrypt(stateCode, encriptionKey).toString();
            $.ajax({
               url: '/registration/get-pincode',
               method: 'post',
               data: {stateCode: encryptedstateCode, _csrf: yii.getCsrfToken()},
               success: function(data){
                   if(data){
                        var array = data.split(",");
                        var exist = false; //$.inArray( pincode.slice(0, 2), array);var n = str.startsWith("hello");
                        $.each(array, function( index, value ) {
                            exist = pincode.startsWith(value);
                            if(exist){
                                return false;
                            }
                        });  
                        if(!exist){
                            alert('Please enter valid Pincode!!');
                            elem.val('');
                        }   
                   }
               }
            });
        });
    };
    function checkTmaData()
    {
        $('.js-tma_check').on('change', function () {
                var subjectCode = ($(this).val()).toString();
                if (!subjectCode) {
                    return;
                }
                var encryptedsubjectCode = CryptoJS.AES.encrypt(subjectCode, encriptionKey).toString();
                $.ajax({
                    url: '/eservice/get-tma-data',
                    method: 'post',
                    data: {subjectCode: encryptedsubjectCode, _csrf: yii.getCsrfToken()},
                    success: function(data){
                        if(data){
                            bootbox.confirm({
                                title: "Confirm",
                                message: 'The TMA you submitted for this subject will be erased. Are you sure you want to change the subject ?',
                                className: "modal__wrapperV2",
                                buttons: {
                                    confirm: {
                                        label: 'Yes',
                                        className: 'btn btn-info white--color btn-sm'
                                    },
                                    cancel: {
                                        label: 'Cancel',
                                        className: 'btn btn-danger white--color btn-sm'
                                    }
                                },
                                callback: function (result) {
                                    if (result == true) {
                                        
                                    }
                                }
                            }); 
                        }
                    }
                 });
                
            });
    }
    
   function checkSubject()
   {
       $('.new_subject').on('change', function () {
            var subjectCode = $(this).val();
            if (!subjectCode) {
                return;
            }
            var id = $(this).attr('id');
            $('.new_subject').each(function () {
                if (id !== $(this).attr('id') && $(this).val() == subjectCode) {
                    alert('You have already selected this subject');
                    $('#' + id).val('');
                    $('#' + id).trigger("chosen:updated");
                    return false;
                }
            });
        });
   }
    
     function checkNumber(){
        $('.new-mobile').on('keypress', function(e){
             var keycode = e.which;
           if (!(keycode >= 48 && keycode <= 57)) {
               e.preventDefault();
           }
        });
    }
        
    function checkEnrollmentNo()
    {
        $('#duplicatedocumentform-delivery_type').on('change', function(e){
            var enrollmentNo = $('#duplicatedocumentform-enrollment_no').val();
           
                if(enrollmentNo === 'undefined' || enrollmentNo === ''){
                    alert('Please enter enrollment no.');
                    return false;
                }
                
                $.ajax({
                    url: 'get-address',
                    method: 'post',
                    data: {enrollmentNo: enrollmentNo, _csrf: yii.getCsrfToken()},
                    success: function(data){
                        if(data.existEnrollment == 0){
                            alert("No correspondence address  exist. Please upadte your correspondence address first");
                            return false;
                        }
                        if(data.existEnrollment == 1){
                            var delivery_type = $("#duplicatedocumentform-delivery_type").val();
                            if(delivery_type == 2){
                                $(".postal-address").show();
                                $('#correspondence_address').text(data.address);
                                $('.corres_address').val(data.address);
                            }
                            return true;
                        }
                    }
                });
        });
    }
    
    function showAddress(){
        $('.delivery_type').on('change', function(e){
            var delivery_type = $(".delivery_type").val();
            if(delivery_type == 2){
                $(".postal-address").show();
                $(".changed-address").show();
            }else{
                 $(".postal-address").hide();
                 $(".changed-address").hide();
            }
        });
    }
    function checkFeeChange()
    {
        $('#otherdetailschangeform-new_details').on('change', function(e){
            $(".change-fee").hide();
            $('#fee_amount').text('');
            var detail_id  = $(this).val();
            var eservice_id = ($('#otherdetailschangeform-correction_type').val()).toString();
            if(detail_id === 'undefined' || detail_id === ''){
                alert('Please enter valid detail.');
                return false;
            }
            var encryptedeservice_id = CryptoJS.AES.encrypt(eservice_id, encriptionKey).toString();
            if((detail_id == 1 || detail_id == 4 || detail_id == 33 || detail_id == 'male')){
                $.ajax({
                    url: 'change-fees',
                    method: 'post',
                    data: {new_details: detail_id, eservice_id : encryptedeservice_id, _csrf: yii.getCsrfToken()},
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
    
     function locateStudyCenter()
    {
        $('.study_center_country').on('change', function () {
            var country = ($(this).val()).toString();
            if (!country) {
                $('.study_center_state').html('');
                $('.study_center_stat').trigger('chosen:updated');

                $('.study_center_district').html('');
                $('.study_center_district').trigger('chosen:updated');
                return false;
            }
            var encryptedcountry = CryptoJS.AES.encrypt(country, encriptionKey).toString();
            $.ajax({
                url: '/registration/get-state',
                method: 'post',
                data: {country: encryptedcountry, showStudyCenter: 1, _csrf: yii.getCsrfToken()},
                success: function (data) {
                    $('select.study_center_state').html(data);
                    $('.study_center_state').trigger('chosen:updated');
                }
            });
        });

        $('.study_center_state').on('change', function () {
            var state = ($(this).val()).toString();
            if (!state) {
                $('.study_center_district').html('');
                $('.study_center_district').trigger('chosen:updated');
                return false;
            }
            var encryptedstate = CryptoJS.AES.encrypt(state, encriptionKey).toString();
            $.ajax({
                url: '/registration/get-district',
                method: 'post',
                data: {state: encryptedstate, _csrf: yii.getCsrfToken()},
                success: function (data) {
                    $('select.study_center_district').html(data);
                    $('.study_center_district').trigger('chosen:updated');
                }
            });
        });
        
        $('.study_center_district').on('change', function () {
            var district = $(this).val();
            if (!district) {
                return false;
            }
            getStudyCenter();
        });
        
         function getStudyCenter(options) {
            var district = ($('.study_center_district').val()).toString();
            if (!district) {
                return false;
            }
            var encrypteddistrict = CryptoJS.AES.encrypt(district, encriptionKey).toString();
            var params = {
                district: encrypteddistrict
            }
            Object.assign(params, options);
            $.ajax({
                url: 'get-study-center',
                method: 'post',
                data: params,
                success: function (data) {
                    if (data.status == "1") {
                        $('#studyCenterList').html(data.studyCenterlist);
                    }
                    if (data.status == "0") {
                        $('#studyCenterList').html('');
                        alert(data.message);
                    }
                }
            });
        }
    }
    
    function getSendOtp() {
         $('#sendOTP').on('click', function () {
            var elem = $(this);
            if(genrerateOTPCounter >= 5) {
                $.fn.General_ShowNotification({message: 'Please try again after sometime.'});
                return;
            }
            var mobile = $(".new-mobile").val();
            $.ajax({
                url: 'send-otp',
                method: 'post',
                data: {'mobile' : mobile},
                success: function (data) {
                    if (data.status == 1) {
                        genrerateOTPCounter = genrerateOTPCounter + 1;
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
                        EserviceController.otpClock();
                    }

                },
                error: function (jqXHR, textStatus, errorThrown) {
                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                },
                beforeSend: function (jqXHR, settings) {
                    elem.prop('disabled', true).html('Please Wait...');
                    $().showScreenLoader();
                },
                complete: function (jqXHR, textStatus) {
                    elem.prop('disabled', true).html('Generate OTP');
                    $().hideScreenLoader();
                }
            });

        });

        window.lockOtpRequest = false;
        $('#GenerateOTP').on('click', function () {
            if(genrerateOTPCounter >= 5) {
                $.fn.General_ShowNotification({message: 'Please try again after sometime.'});
                return;
            }
            if (window.lockOtpRequest) {
                return;
            }
            $.ajax({
                url: 'send-otp',
                method: 'post',
                data: {},
                success: function (data) {
                    if (data.status == 1) {
                        genrerateOTPCounter = genrerateOTPCounter + 1;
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
                        EserviceController.otpClock();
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
            if(validateOTPCounter >= 5) {
                $.fn.General_ShowNotification({message: 'Please try again after sometime.'});
                return;
            }
            $.ajax({
                url: 'validate-otp',
                method: 'post',
                data: {
                    mobileOtp: CryptoJS.AES.encrypt(mobileOtp, encriptionKey).toString(),
                    mobileOtpId: CryptoJS.AES.encrypt(mobileOtpId, encriptionKey).toString(),
                    emailOtp: CryptoJS.AES.encrypt(emailOtp, encriptionKey).toString(),
                    emailOtpId: CryptoJS.AES.encrypt(emailOtpId, encriptionKey).toString(),
                    _csrf: yii.getCsrfToken()
                },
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
    
    return {
        init: function () {
            attachEvents();
            
        }
    };
}(jQuery));