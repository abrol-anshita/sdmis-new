var genrerateOTPCounter = 0;
var validateOTPCounter = 0;
var RegistrationController = (function ($) {
    return {
        createUpdate: function () {
            RegistrationController.CreateUpdate.init();
        },
        
        validateAadhaar: function (uid) {
            var Verhoeff = {
                "d": [[0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                    [1, 2, 3, 4, 0, 6, 7, 8, 9, 5],
                    [2, 3, 4, 0, 1, 7, 8, 9, 5, 6],
                    [3, 4, 0, 1, 2, 8, 9, 5, 6, 7],
                    [4, 0, 1, 2, 3, 9, 5, 6, 7, 8],
                    [5, 9, 8, 7, 6, 0, 4, 3, 2, 1],
                    [6, 5, 9, 8, 7, 1, 0, 4, 3, 2],
                    [7, 6, 5, 9, 8, 2, 1, 0, 4, 3],
                    [8, 7, 6, 5, 9, 3, 2, 1, 0, 4],
                    [9, 8, 7, 6, 5, 4, 3, 2, 1, 0]],
                "p": [[0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                    [1, 5, 7, 6, 2, 8, 3, 0, 9, 4],
                    [5, 8, 0, 3, 7, 9, 6, 1, 4, 2],
                    [8, 9, 1, 6, 0, 4, 3, 5, 2, 7],
                    [9, 4, 5, 3, 1, 2, 6, 8, 7, 0],
                    [4, 2, 8, 6, 5, 7, 3, 9, 0, 1],
                    [2, 7, 9, 3, 8, 0, 6, 4, 1, 5],
                    [7, 0, 4, 6, 9, 1, 3, 2, 5, 8]],
                "j": [0, 4, 3, 2, 1, 5, 6, 7, 8, 9],
                "check": function (str) {
                    var c = 0;
                    str.replace(/\D+/g, "").split("").reverse().join("").replace(/[\d]/g, function (u, i) {
                        c = Verhoeff.d[c][Verhoeff.p[i % 8][parseInt(u, 10)]];
                    });
                    return c;

                },
                "get": function (str) {

                    var c = 0;
                    str.replace(/\D+/g, "").split("").reverse().join("").replace(/[\d]/g, function (u, i) {
                        c = Verhoeff.d[c][Verhoeff.p[(i + 1) % 8][parseInt(u, 10)]];
                    });
                    return Verhoeff.j[c];
                }
            };

            String.prototype.verhoeffCheck = (function () {
                var d = [[0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                    [1, 2, 3, 4, 0, 6, 7, 8, 9, 5],
                    [2, 3, 4, 0, 1, 7, 8, 9, 5, 6],
                    [3, 4, 0, 1, 2, 8, 9, 5, 6, 7],
                    [4, 0, 1, 2, 3, 9, 5, 6, 7, 8],
                    [5, 9, 8, 7, 6, 0, 4, 3, 2, 1],
                    [6, 5, 9, 8, 7, 1, 0, 4, 3, 2],
                    [7, 6, 5, 9, 8, 2, 1, 0, 4, 3],
                    [8, 7, 6, 5, 9, 3, 2, 1, 0, 4],
                    [9, 8, 7, 6, 5, 4, 3, 2, 1, 0]];
                var p = [[0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
                    [1, 5, 7, 6, 2, 8, 3, 0, 9, 4],
                    [5, 8, 0, 3, 7, 9, 6, 1, 4, 2],
                    [8, 9, 1, 6, 0, 4, 3, 5, 2, 7],
                    [9, 4, 5, 3, 1, 2, 6, 8, 7, 0],
                    [4, 2, 8, 6, 5, 7, 3, 9, 0, 1],
                    [2, 7, 9, 3, 8, 0, 6, 4, 1, 5],
                    [7, 0, 4, 6, 9, 1, 3, 2, 5, 8]];

                return function () {
                    var c = 0;
                    this.replace(/\D+/g, "").split("").reverse().join("").replace(/[\d]/g, function (u, i) {
                        c = d[c][p[i % 8][parseInt(u, 10)]];
                    });
                    return (c === 0);
                };
            })();
            if (Verhoeff['check'](uid) === 0) {
                return true
            } else {
                return false;
            }
        },
        
        changeDetails: function(){
            $('.changeDetails').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                bootbox.confirm({
                    title: "Confirm",
                    message: 'Are you sure you want to change your application form Details ?',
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
                            window.location = $(elem).attr('href');
                        }
                    }
                });
            });
            
            $('#streamDetail').addClass('d-none');
            $('#changedetailsform-change_attribute').on('change', function(){
                var elem = $(this);
                if(elem.val() != 33){
                    $('#streamDetail').addClass('d-none');
                    $('#changedetailsform-stream_code').val('');
                    $('#changedetailsform-stream_code').trigger('chosen:updated');
                }else{
                    $('#streamDetail').removeClass('d-none');
                }
            });
        },
        studentResponse: function(){
            // js-studentResponse
            $('.js-studentResponse').on('click', function (e) {
                e.preventDefault();

                $.ajax({
                    url: '/home/receive-response',
                    method: 'get',
                    success: function (data) {
                        if(data.status == 1){
                            $('.js-content').html(data.html);
                            $("#myResponse").modal();
                            $(".datePicker").datepicker({
                                format: 'dd-mm-yyyy',
                                autoclose: true
                            });

                            $("#ResponseForm").on('submit', function(e){
                                var select = $("#ResponseForm").find('#responseform-is_books_received'); 
                                if(select.val() == ''){
                                    $('.field-responseform-is_books_received').addClass('has-error')
                                    $('.field-responseform-is_books_received').find('.help-block-error').html('Please Select an option ');
                                    return false;
                                }
                
                            });
                        }
                    }
                });
            });

            $("#responseform-is_books_received").on('change', function(){
                var select = $(this); 
                if(select.val() != ''){
                    $('.field-responseform-is_books_received').removeClass('has-error')
                    $('.field-responseform-is_books_received').find('.help-block-error').html('');
                }
            });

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
        imagePreviewRevertUploaded: function(id){
            var img = $('#' + id).data('src');
            console.log(img);
            if(!img){
                img = $('#DocumentUploadForm').data('avatar');
            }
            $('#' + id).attr('src', img);
        },
        previewImage: function(input, targetImage){
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#'+targetImage).attr('src', e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        },
        getGuidlines: function(){
            $('.guidlines').on('click', function(e){
                var elem = $(this);
                var service = elem.data('service');
                if(!service){
                    return;
                }
                $.ajax({
                    url: '/registration/get-guidlines',
                    method: 'post',
                    data: {service: service},
                    success: function (data) {
                        if(data.status == 1){
                            $('#ShowGuidelinesModal').html(data.modal);
                            $("#guidlinesModal").modal();
                        }else{
                            bootbox.alert('No guidelines found');
                        }
                    }
                });
            });
        },
        getSubject: function() {
            $('.course_code').on('change', function (){
                var elem = $(this);
                var courseCode = elem.val();
                
                if (typeof courseCode === "undefined" || courseCode === "") {
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/get-subject',
                    dataType: 'json',
                    data: {courseCode: courseCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.subject_code').html(data.template);
                            $(".subject_code").trigger("chosen:updated");
                            $(".chzn-search").chosen({width: '100%'});
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
//                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
//                        $().showScreenLoader();
                    },
                    complete: function (jqXHR, textStatus) {
//                        $().hideScreenLoader();
                    }
                });
            });
        },
        getLabSubject: function() {
            $('.course_code').on('change', function (){
                var elem = $(this);
                var courseCode = elem.val();
                if (typeof courseCode === "undefined" || courseCode === "") {
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/get-lab-subject',
                    dataType: 'json',
                    data: {courseCode: courseCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.subject_code').html(data.template);
                            $(".subject_code").trigger("chosen:updated");
                            $(".chzn-search").chosen({width: '100%'});
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
//                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
//                        $().showScreenLoader();
                    },
                    complete: function (jqXHR, textStatus) {
//                        $().hideScreenLoader();
                    }
                });
            });
        },
        basicDetailCourseCodeChange: function (){
            $('#registrationform-course_code').on('change', function (){
                var elem = $(this);
                var courseCode = elem.val();
                if (typeof courseCode == "undefined" || courseCode == "") {
                    return;
                }

                var dobElem = $('#registrationform-date_of_birth');

                var blockCode = dobElem.data('block');
                var stream = dobElem.data('stream');
                var academicYear = parseInt(dobElem.data('year'));
                var endDate = new Date( RegistrationController.getMaxDate(academicYear,courseCode,stream,blockCode) );
                endDate.setDate(endDate.getDate());

                // reset date picker
                $("#registrationform-date_of_birth").val('');
                $("#registrationform-date_of_birth").datepicker('destroy');
                $(".date_of_birth").datepicker({
                    format: 'dd-mm-yyyy',
                    autoclose: true,
                    endDate: endDate
                });

                $('[class*=js-show-course-]').not('.js-show-course-' + courseCode).addClass('hide');
                $('[class*=js-show-course-]').each(function (index, element) {
                    var elem = $(this);
                    if(elem.is('.js-show-course-' + courseCode)){
                        elem.find('[name*=RegistrationForm]').prop('disabled', false);
                    } else {
                        elem.find('[name*=RegistrationForm]').prop('disabled', true);
                    }
                    
                });

                $('.js-show-course-' + courseCode).removeClass('hide');
            });
        },
        deleteStudyCenters: function() {
            $('.delete-ai').on('click', function (e){
                e.preventDefault()
                var elem = $(this);
                var guid = elem.data('guid');
                if (typeof guid === "undefined" || guid === "") {
                    return;
                }
                bootbox.confirm({
                    title: "Confirm",
                    message: "Are you sure you want to delete your study centres ?",
                    className: "modal__wrapperV2",
                    buttons: {
                        confirm: {
                            label: 'Yes',
                            className: 'button button--right-res-full button--small button--radius blue'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'button button--right-res-full button--small button--radius grey'
                        }
                    },
                    callback: function (result) {
                        if(result === true){
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/registration/delete-study-center',
                                dataType: 'json',
                                data: {guid: guid, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        window.location = window.location;
                                    }
                                }
                            });
                        }
                    }
                });
                
            });
        },
        getStateByCountry: function () {
            $('.country').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var countrycode = elem.val();
                if (countrycode === "") {
                    $(".district,.state").val('');
                    $(".district,.state").trigger("chosen:updated");
                    return;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/loc/get-state',
                    dataType: 'json',
                    data: {countrycode: countrycode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.state').html(data.template);
                            $(".state").trigger("chosen:updated");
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
        getDistrictByState: function () { 
            $('.state').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var statecode = elem.val();
                if (statecode === "") {
                    $(".district").val('');
                    $(".district").trigger("chosen:updated");
                    return;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/loc/get-district',
                    dataType: 'json',
                    data: {statecode: statecode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $(".district").html(data.template);
                            $(".district").trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $.fn.ShowFlashMessages({type: 'error', message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                        $.fn.showScreenLoader();
                    },
                    complete: function (jqXHR, textStatus) {
                        $.fn.hideScreenLoader();
                    }
                });
            });
        },
        showAlerts: function() {
            $("#registrationform-category").on('change', function(){
                if($(this).val() != 1){
                    bootbox.alert({
                        message: "Valid caste certificate will be required in case of SC/ST/OBC cagtegory.",
                    });
                }
            });
            $("#registrationform-disability").on('change', function(){
                if($(this).val() != 33){
                    bootbox.alert({
                        message: "Govt. approved valid Disability certificate will be required in case of disability above 40%.",
                    });
                }
            });
            $("#registrationform-ex_serviceman").on('change', function(){
                if($(this).val() != 0){
                    bootbox.alert({
                        message: "Ex-serviceman certificate will be required in case of Ex-serviceman.",
                    });
                }
            });
            $("#registrationform-study_medium").on('change', function(){
                bootbox.alert({
                    message: "Study Centre will be listed based on the medium of study. Study material (Stream 1 only) will be provided based on the medium of study.",
                });
            });
            $("#registrationform-orphan").on('change', function(){
                if($(this).val() != 117){
                    bootbox.alert({
                        message: "Guardian's name/Institution name will be required in case of Orphan.",
                    });
                }
            });
            $("#registrationform-previous_qualification").on('change', function(){
                if($(this).val() != 122){
                    bootbox.alert({
                        message: "Previous Qualification (last studied class) certificate will be required to be uploaded.",
                    });
                }
            });
            $("#registrationform-previous_qualification_status").on('change', function(){
                bootbox.alert({
                    message: "Status (passed/failed) of the last studied class is to be mentioned.",
                });
            });
            $("#registrationform-pursuing_pilot_licence").on('change', function(){
                if($(this).val() != 0){
                    bootbox.alert({
                        message: "This is only for those learners who want to appear for Commercial Pilot Licence.",
                    });
                }
            });
            $("#registrationform-part_admission").on('change', function(){
                if($(this).val() != 0){
                    bootbox.alert({
                        message: "Part Admission learners are allowed to choose maximum 4 subjects. They will get only marksheet and will not get passing certificate.",
                    });
                }
            });
        },
        validatePayExamFeeForm: function() { 
            if ($('input:radio[name=paymentMethod]:checked').val() == undefined) { 
                $('#paymentMethodError').text('Please select a Payment Gateway'); $('#paymentMethodError')[0].scrollIntoView();
                return false;
            } 
            return true; 
        },
        getMaxDate: function (academicYear,courseCode, streamCode, blockCode ){
            if(courseCode == 2){
                if(streamCode == 1 && blockCode == 12 ){
                    return  (academicYear - 13)  + '-01-31';
                }
                return (academicYear - 14)  + '-07-31'; 
            } else {
                if(streamCode == 1 && blockCode == 12 ){
                    return (academicYear - 14)  + '-01-31';
                }
                return  (academicYear - 15) + '-07-31';
            }
        }
    };
}(jQuery));
RegistrationController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        nameHint();
        copyAddress();
        uploadFile();
        getDistrict();
        getSendOtp();
        checkForm();
        validateSubject();
        getExamCenterData();
        getStudyCenterData();
        checkExistingStudent();
        chooseExamDate();
        checkAdmissionStatus();
        checkItentityType();
        locateStudyCenter();
        updateReviewFormUrl();
        updateOnDemandFormUrl();
        
        RegistrationController.basicDetailCourseCodeChange();

        var studentData;
        
        $(document).ready(function(){
            // prevent click on disabled previous link tag 
            $('a.disabled').on('click', function(e){e.preventDefault()});
            
           var validateOtp = $('#collapseOne').data('validate-otp');
           if(!validateOtp){
                // $('.field-registrationform-email').addClass('d-none');
                // $('#registrationform-email').attr('aria-required', false);
                
                // $('.field-registrationform-mobile_no').addClass('d-none');
                // $('#registrationform-mobile_no').attr('required', false); ;
                
                $('#registrationform-email_verified').val(2);
                $('#registrationform-mobile_verified').val(2);
                
                $('#GenerateOTP').addClass('d-none');
                
                $("#accordion .collapse").each(function (index, value) {
                    if (!$(this).hasClass('show')) {
                        $(this).addClass('show');
                    }
                });
           }
        });
        $('#registrationform-previous_qualification').on('change', function(){
            var val = $(this).val();
            if (val == 122) {
                $('#self-certificate').removeClass('d-none');
            } else {
                $('#self-certificate').addClass('d-none');
                $('#registrationform-is_self_certificate').val('');
            }
        });
        $('#registrationform-previous_qualification').trigger('change');

        $('#registrationform-previous_qualification_status, #registrationform-previous_qualification').on('change', function(e){
            var preQualStatus = $('#registrationform-previous_qualification_status').val();
            var preQual = $('#registrationform-previous_qualification').val();
            var courseCode = $('#registrationform-course_code').val();
            var streamCode = $('#registrationform-stream_code').val();
            
            if((preQualStatus === 'undefined' || preQualStatus === '') || (courseCode === 'undefined' || courseCode === '') || (preQual === 'undefined' || preQual === '')){
                return false;
            }
            if(preQualStatus == 0 && ((courseCode == 2 && preQual == 132) || (courseCode == 3 && preQual == 134)) && !$('#registrationform-part_admission').hasClass('js-partAdmission')){
                $('#registrationform-part_admission').find('option[value=1]').remove();
                $('#registrationform-part_admission').trigger('chosen:updated');
                $('#registrationform-part_admission').removeClass('js-partAdmission');
            }else if((streamCode != 2) && (preQualStatus == 1) && !$('#registrationform-part_admission').hasClass('js-partAdmission')){
                $('#registrationform-part_admission').append('<option value="1">Yes</option>')
                $('#registrationform-part_admission').trigger('chosen:updated');
                $('#registrationform-part_admission').addClass('js-partAdmission');
            }else if((streamCode == 2) && (preQualStatus == 1) && !$('#registrationform-part_admission').hasClass('js-partAdmission')){
                $('#registrationform-part_admission').append('<option value="1">Yes</option>')
                $('#registrationform-part_admission').find('option[value=0]').remove();
                $('#registrationform-part_admission').trigger('chosen:updated');
                $('#registrationform-part_admission').addClass('js-partAdmission');
            }else if((streamCode == 2) && (preQualStatus == 0) && $('#registrationform-part_admission').hasClass('js-partAdmission')){
                if(!$('#registrationform-part_admission').find('option[value=0]').length){
                    $('#registrationform-part_admission').append('<option value="0">No</option>')
                }
                $('#registrationform-part_admission').find('option[value=1]').remove();
                $('#registrationform-part_admission').trigger('chosen:updated');
                $('#registrationform-part_admission').removeClass('js-partAdmission');
            }
        });
        
        $('#registrationform-x_board').on('change', function(){
            var val = $(this).val();
            if (val == 9901) {
                $('#examMonth').removeClass('d-none');
            } else {
                $('#examMonth').addClass('d-none');
                $('#registrationform-x_passing_month').val('');
                $('#registrationform-x_passing_month').trigger('chosen:updated');
            }
        });
        $('#registrationform-x_board').trigger('change');
        
        var selfCertificate = $('#registrationform-is_self_certificate').val();
        selfCertificate == 1 ? $("#is_self_certificate").prop("checked", true) : $("#is_self_certificate").prop("checked", false);
        
        $("#is_self_certificate").change(function () {
            var value = $(this).prop("checked") ? true : false;
            $("#registrationform-is_self_certificate").val(value ? 1 : '');
        });
        
        $("#declaration").change(function () {
            var value = $(this).prop("checked") ? true : false;
            $("#registrationform-declaration").val(value ? 1 : '');
        });
        
        $('#registrationform-aadhaar_no').on('blur', function(){
            var uid = $(this).val();
            if(!uid){
                return false;
            }
            if (uid.length != 12) {
                bootbox.alert('Aadhaar No- '+ uid +' is not invalid.');
                return false;
            }
            var result = RegistrationController.validateAadhaar(uid);
            if(result === false){
                bootbox.alert('Aadhaar No- '+ uid +' is not invalid.');
                $('#registrationform-aadhaar_no').val('');
            }
        });

        $('#state-reset').on('click', function(){
           location.reload(); 
        });
        $('#BasicDetailForm').on('afterValidate', function (event, messages, errorAttributes) {
            if ($('#BasicDetailForm').find('.has-error').length) {
                $("#accordion .collapse").each(function (index, value) {
                    if (!$(this).hasClass('show')) {
                        $(this).addClass('show');
                    }
                });
            }
        });
        var courseCode = $(".date_of_birth").data('course');
        var blockCode = $(".date_of_birth").data('block');
        var initialDate = $(".date_of_birth").data('initial');

        $(".date_of_birth").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            endDate: initialDate
        });
        $('.streamOne').on('click', function () {
            $('.streamCode').val(1);
            $('.blockCode').val(1);
        });
        $('.streamTwo').on('click', function () {
            $('.streamCode').val(2);
        });
        $('.streamThree').on('click', function () {
            $('.streamCode').val(3);
        });
        $('#existing__learner').addClass('d-none');
        var streamCode = $('#registrationform-stream_code').val();
        if (streamCode == '3') {
            $('#existing__learner').removeClass('d-none');
        }
        $('#registrationform-existing_learner').on('change', function () {
            var val = $(this).val();
            if (val == 1) {
                $('#enrolment__no').removeClass('d-none');
            } else {
                $('#enrolment__no').addClass('d-none');
                $('#registrationform-enrolment_no').val('');
            }
        });
        $('#registrationform-existing_learner').trigger('change');
        
        $('#registrationform-identity_type').on('change', function () {
            var val = $(this).val();
            $('#registrationform-identity_no').val('');
            if (val == 'other_govt_identity') {
                $('#other-identity-name').removeClass('d-none');
            } else {
                $('#other-identity-name').addClass('d-none');
                $('#registrationform-other_identity_name').val('');
            }
        });
        $('#registrationform-identity_type').trigger('change');
        
        if ($('#existing__learner').hasClass('d-none')) {
            $('#enrolment__no').addClass('d-none');
        }
        $('#registrationform-mobile_no').on('blur', function () {
            var mobileNo = $(this).val();
            if(mobileNo.includes('9999999999') || mobileNo.includes('8888888888') || mobileNo.includes('7777777777') || mobileNo.includes('6666666666')){
                alert('Please enter a valid mobile No.');
                $(this).val('');
            }
        });
//        var userInteracted = false;
//        $(document).on('keydown click tap', function() {
//            if (!userInteracted) {
//                userInteracted = true;
//                document.getElementById('audioplayer1').play();
//            }                
//        });       
   
            $(".from__date").datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true
            }).on('changeDate', function(selected) {
                var startDate = new Date(selected.date.valueOf());
                $('.to__date').datepicker('setStartDate', startDate);
            }).on('clearDate', function(selected) {
                $('.to__date').datepicker('setStartDate', null);
            });
       
        
            $(".to__date").datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true
            }).on('changeDate', function(selected) {
                var endDate = new Date(selected.date.valueOf());
                $('.from__date').datepicker('setEndDate', endDate);
            }).on('clearDate', function(selected) {
                $('.from__date').datepicker('setEndDate', null);
            });      
    };
    
    function checkAdmissionStatus()
    {
        $('#check-admission-status').on('beforeSubmit', function(e){
            var email = $('#checkstatus-email').val();
            var enrollmentNo = $('#checkstatus-enrollment_no').val();
            var referenceNo = $('#checkstatus-reference_no').val();
            if((email === 'undefined' || email === '') && (enrollmentNo === 'undefined' || enrollmentNo === '') &&
                    (referenceNo === 'undefined' || referenceNo === '')){
                    alert('Please fill atleast on of email, Reference No or Enrollment No');
                    return false;
                }
            return true;
        });
    }
    function checkItentityType(){
        $('.js-identity_no').on('blur', function(e){
            e.preventDefault();
            var identityType = $('#registrationform-identity_type').val();
            if((identityType === 'angiveer_id_airforce') || (identityType === 'angiveer_id_navy') ){
                var identityNumber = $('.js-identity_no').val();
                if (identityNumber.length != 7) {
                    bootbox.alert('Identity No. is not invalid.');
                    return;
                }
            }
            return true;
        });
    }
    function checkExistingStudent()
    {
        $('#stateButton').on('click', function(e){
            e.preventDefault();
            var validAadhaar = false;
            $formValidation = $("#StateSelection").yiiValidateForm({
                onSuccess: function(elem, form){
                    var identityType = $('#registrationform-identity_type').getTextValue();
                    if(identityType === 'aadhar'){
                        validAadhaar = RegistrationController.validateAadhaar($('#registrationform-identity_no').getTextValue());
                    }
                }
            });
            if(!$formValidation.result){
                bootbox.alert({message:'Please fill all the valid details.'});
                return;
            }

            var form = $(this);
            var existingLearner = $('#registrationform-existing_learner').val();
            var enrollmentNo = $('#registrationform-enrolment_no').val();
            var courseCode = $('#registrationform-course_code').val();
            var result = false;
            if(!courseCode || !$('#registrationform-identity_no').val()){
                bootbox.alert('Please fill the details properly.');
                return false;
            }
            if(existingLearner == 1){
                if(enrollmentNo === 'undefined' || enrollmentNo === ''){
                    bootbox.alert('Please enter enrollment no.');
                    return;
                }
                if(courseCode === 'undefined' || courseCode === ''){
                    bootbox.alert('Please select a course.');
                    return;
                }
                
                $.ajax({
                    url: 'check-existing-student',
                    method: 'post',
                    data: {enrollmentNo: enrollmentNo, courseCode: courseCode},
                    success: function(data){
                        if(data.status == 1){
                            result = true;
                        }
                        if(data.status == 0){
                            bootbox.alert(data.message);
                        }
                        if(data.status == 2){
                            bootbox.alert(data.message);
                        }
                    },
                    async: false
                });
                if(result === false){
                    return;
                }
            }
            
            var identityType = $('#registrationform-identity_type').getTextValue();
            if(identityType === 'aadhar'){
                var uid = $('#registrationform-identity_no').getTextValue();
                if(!uid){
                    bootbox.alert('Please enter aadhaar number.');
                    return;
                }
                if (uid.length != 12) {
                    bootbox.alert('Aadhaar No- '+ uid +' is not valid.');
                    return;
                }
                // var result = RegistrationController.validateAadhaar(uid);
                if(validAadhaar === false){
                    bootbox.alert('Aadhaar No- '+ uid +' is not valid.');
                    $('#registrationform-identity_no').val('');
                    return;
                }
            }
            // if ($("#StateSelection").find(".has-error").length) {
            //     bootbox.alert('Please fill the details properly.');
            //     return false;
            // }
            var message = $('#consentMessage').html();
            message += '.';
            message += '<br> Are you sure you want to continue?'
            bootbox.confirm({
                title: "Confirm",
                message: message,
                className: "modal__wrapperV2",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'button button--right-res-full button--small button--radius blue'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button button--right-res-full button--small button--radius grey'
                    }
                },
                callback: function (confirmResult) {
                    if(confirmResult === true){
                        form.submit();
                    }
                }
            });
        });
    }
    
    function locateStudyCenter()
    {
        $('#locatestudycenter-country_code').on('change', function () {
            var country = $(this).val();
            var state = $('#locatestudycenter-state_code').val();
            if (!country) {
                $('#locatestudycenter-state_code').html('');
                $('#locatestudycenter-state_code').trigger('chosen:updated');

                $('#locatestudycenter-district_code').html('');
                $('#locatestudycenter-district_code').trigger('chosen:updated');
                return false;
            }
            
            $.ajax({
                url: 'get-state',
                method: 'post',
                data: {country: country, showStudyCenter: 1},
                success: function (data) {
                    $('select#locatestudycenter-state_code').html(data);
                    if(state){
                        $('#locatestudycenter-state_code').val(state);
                    }
                    $('#locatestudycenter-state_code').trigger('chosen:updated');
                }
            });
        });
        if($('#locatestudycenter-country_code').val()){
            $('#locatestudycenter-country_code').trigger('change');
        }
        $('#locatestudycenter-state_code').on('change', function () {
            var state = $(this).val();
            var regional = $('#locatestudycenter-regional_code').val();
            var district = $('#locatestudycenter-district_code').val();
            if (!state) {
                $('#locatestudycenter-regional_code').html('');
                $('#locatestudycenter-regional_code').trigger('chosen:updated');
                $('#locatestudycenter-district_code').html('');
                $('#locatestudycenter-district_code').trigger('chosen:updated');
                return false;
            }
            $.ajax({
                url: 'get-regional',
                method: 'post',
                data: {state: state},
                success: function (data) {
                    $('select#locatestudycenter-regional_code').html(data);
                    if(regional){
                        $('#locatestudycenter-regional_code').val(regional);
                    }
                    $('#locatestudycenter-regional_code').trigger('chosen:updated');
                }
            });
            $.ajax({
                url: 'get-district',
                method: 'post',
                data: {state: state},
                success: function (data) {
                    $('select#locatestudycenter-district_code').html(data);
                    if(district){
                        $('#locatestudycenter-district_code').val(district);
                    }
                    $('#locatestudycenter-district_code').trigger('chosen:updated');
                }
            });
        });
        if($('#locatestudycenter-state_code').val()){
            $('#locatestudycenter-state_code').trigger('change');
        }
        
    }
    function chooseExamDate() {
        
        $('#bookexamdate-exam_center_country').on('change', function () {
            var country = $(this).val();
            if (!country) {
                $('#bookexamdate-exam_center_state').html('');
                $('#bookexamdate-exam_center_state').trigger('chosen:updated');

                $('#bookexamdate-exam_center_district').html('');
                $('#bookexamdate-exam_center_district').trigger('chosen:updated');

                $('#bookexamdate-exam_center').html('');
                $('#bookexamdate-exam_center').trigger('chosen:updated');
                return false;
            }
            $.ajax({
                url: 'get-state',
                method: 'post',
                data: {country: country},
                success: function (data) {
                    $('select#bookexamdate-exam_center_state').html(data);
                    $('#bookexamdate-exam_center_state').trigger('chosen:updated');
                }
            });
        });

        $('#bookexamdate-exam_center_state').on('change', function () {
            var state = $(this).val();
            if (!state) {
                $('#bookexamdate-exam_center_district').html('');
                $('#bookexamdate-exam_center_district').trigger('chosen:updated');

                $('#bookexamdate-exam_center').html('');
                $('#bookexamdate-exam_center').trigger('chosen:updated');
                return false;
            }
            $.ajax({
                url: 'get-district',
                method: 'post',
                data: {state: state},
                success: function (data) {
                    $('select#bookexamdate-exam_center_district').html(data);
                    $('#bookexamdate-exam_center_district').trigger('chosen:updated');
                }
            });
        });
        
        $('#bookexamdate-exam_center_district').on('change', function () {
            var district = $(this).val();
            if (!district) {
                $('#bookexamdate-exam_center').html('');
                $('#bookexamdate-exam_center').trigger('chosen:updated');
                return false;
            }
            $.ajax({
                url: 'get-exam-center',
                method: 'post',
                data: {district: district},
                success: function (data) {
                    $('select#bookexamdate-exam_center').html(data);
                    $('#bookexamdate-exam_center').trigger('chosen:updated');
                }
            });
        });
        
        function getCalendar(options) {
            var examCenter = $('#bookexamdate-exam_center').val();
            var params = {
                examCenterId: examCenter
            };
            Object.assign(params, options);
            $.ajax({
                url: 'get-exam-center-calendar',
                method: 'post',
                data: params,
                success: function (data) {
                    if (data.status == 1) {
                        $('.bookdate-calendar__view').html(data.calendar);
                    }
                }
            });
        }

        $('#bookexamdate-exam_center').on('change', function () {
            var country = $('#bookexamdate-exam_center_country').val();
            var state = $('#bookexamdate-exam_center_state').val();
            var district = $('#bookexamdate-exam_center_district').val();
            var examCenter = $('#bookexamdate-exam_center').val();

            if (!country || !state || !district || !examCenter) {
                //alert('Please select valid options from country, state, district and exam center');
                return false;
            }
            getCalendar();

        });
        $('#bookexamdate-exam_center').trigger('change');
        var date;
        $('.bookdate-calendar__view').on('click', '.show__subject', function () {
            date = $(this).data('date');
            var subject = $('#bookexamdate-subject_code').val();
            var centerId = $('#bookexamdate-exam_center').val();
            if (!subject || !centerId || !date) {
                return false;
            }
            
            var result = confirm("Do you want to book this date!!");
            if (result) {
                $.ajax({
                    url: 'submit-subject-confirm-date',
                    method: 'post',
                    data: {subjectCode: subject, centerId: centerId, date: date},
                    success: function (data) {
                        if (data.status == 1) {
                            
                            if (data.type == 'RE_APPEAR') {
                                $('#selectDatePaymentMethod').html(data.modal);
                                $('#subjectModal').modal();
                            }
                            if (data.type == 'confirmed') {
                                alert(data.message);
                                window.location.replace(baseHttpPath+'/registration/exam-dates');
                            }
                        }
                        if(data.status == 0){
                            alert(data.message);
                        }
                    }
                });
            }
        });
        $('.bookdate-calendar__view').on('click', '.next__month', function () {
            var nextMonth = $(this).data('id');
            if (!nextMonth) {
                return false;
            }
            getCalendar({
                month: nextMonth
            });
        });
        $('.bookdate-calendar__view').on('click', '.prev__month', function () {
            var prevMonth = $(this).data('id');
            if (!prevMonth) {
                return false;
            }
            getCalendar({
                month: prevMonth
            });
        });
    }
    function nameHint() {
        $('#registrationform-name').on('change', function () {
            var name = $('#registrationform-name').getTextValue();
            $('#first-name').text('');
            $('#middle-name').text('');
            $('#last-name').text('');
            if(name){
                name = name.split(" ");
                $('#first-name').text(name[0]);
                $('#middle-name').text(name[1]);
                $('#last-name').text(name.splice(2).join(' '));
            }
        });

        $('#registrationform-father_name').on('change', function () {
            var fatherName = $('#registrationform-father_name').getTextValue();
            $('#father-first-name').text('');
            $('#father-middle-name').text('');
            $('#father-last-name').text('');
            if(fatherName){
                fatherName = fatherName.split(" ");
                $('#father-first-name').text(fatherName[0]);
                $('#father-middle-name').text(fatherName[1]);
                $('#father-last-name').text(fatherName.splice(2).join(' '));
            }
        });
        
        $('#registrationform-father_name').on('blur', function () {
            var name = $('#registrationform-name').getTextValue();
            var motherName = $('#registrationform-mother_name').getTextValue();
            if(name && name.toLowerCase() == $(this).getTextValue().toLowerCase()){
                alert('Father\'s Name can not be same as name');
                $(this).val('');
            }
            if(motherName && motherName.toLowerCase() == $(this).getTextValue().toLowerCase()){
                alert('Father\'s Name can not be same as Mother\'s Name');
                $(this).val('');
            }
        });

        $('#registrationform-mother_name').on('change', function () {
            var motherName = $('#registrationform-mother_name').getTextValue();
            $('#mother-first-name').text('');
            $('#mother-middle-name').text('');
            $('#mother-last-name').text('');
            if(motherName){
                motherName = motherName.split(" ");
                $('#mother-first-name').text(motherName[0]);
                $('#mother-middle-name').text(motherName[1]);
                $('#mother-last-name').text(motherName.splice(2).join(' '));
            }
        });
        
        $('#registrationform-mother_name').on('blur', function () {
            var name = $('#registrationform-name').getTextValue();
            var fatherName = $('#registrationform-father_name').getTextValue();
            if(name && name.toLowerCase() == $(this).getTextValue().toLowerCase()){
                alert('Mother\'s Name can not be same as name');
                $(this).val('');
            }
            if(fatherName && fatherName.toLowerCase() == $(this).getTextValue().toLowerCase()){
                alert('Mother\'s Name can not be same as Father\'s Name');
                $(this).val('');
            }
        });
        
        $('#registrationform-guardian_name').on('blur', function () {
            var name = $('#registrationform-name').getTextValue();
            if(name && name.toLowerCase() == $(this).getTextValue().toLowerCase()){
                alert('Guardian\'s Name can not be same as name');
                $(this).val('');
            }
        });
    };
    
    function copyAddress() {
        var sameAddr = $('#registrationform-same_as_permanent_address').val();
        sameAddr == 1 ? $("#same_as_permanent_address").prop("checked", true) : $("#same_as_permanent_address").prop("checked", false);
        $("#same_as_permanent_address").change(function () {
            var value = $(this).prop("checked") ? true : false;
            $("#registrationform-same_as_permanent_address").val(value ? 1 : 0);
            $(this).val(value);
            if (value) {
                $('#registrationform-correspondence_house_no').val($('#registrationform-permanent_house_no').getTextValue());
                $('#registrationform-correspondence_house_no').parent('div.form-group').addClass('disabled');

                $('#registrationform-correspondence_street').val($('#registrationform-permanent_street').getTextValue());
                $('#registrationform-correspondence_street').parent('div.form-group').addClass('disabled');

                $('#registrationform-correspondence_village').val($('#registrationform-permanent_village').getTextValue());
                $('#registrationform-correspondence_village').parent('div.form-group').addClass('disabled');

                $('#registrationform-correspondence_state').val($('#registrationform-permanent_state').getTextValue());
                $('#registrationform-correspondence_state').closest('div.form-group').addClass('disabled');
                $("#registrationform-correspondence_state").trigger("chosen:updated");

                $('#registrationform-correspondence_district').val($('#registrationform-permanent_district').getTextValue());
                $('#registrationform-correspondence_district').closest('div.form-group').addClass('disabled');
                $("#registrationform-correspondence_district").trigger("chosen:updated");

                $('#registrationform-correspondence_pin_code').val($('#registrationform-permanent_pin_code').getTextValue());
                $('#registrationform-correspondence_pin_code').parent('div.form-group').addClass('disabled');

                $('#registrationform-correspondence_telephone_code').val($('#registrationform-permanent_telephone_code').getTextValue());
                $('#registrationform-correspondence_telephone_code').parent('div.form-group').addClass('disabled');

                $('#registrationform-correspondence_telephone_no').val($('#registrationform-permanent_telephone_no').getTextValue());
                $('#registrationform-correspondence_telephone_no').parent('div.form-group').addClass('disabled');

            } else {
                $('#registrationform-correspondence_house_no').val('');
                $('#registrationform-correspondence_house_no').closest('div.form-group').removeClass('disabled');
                $('#registrationform-correspondence_house_no').removeAttr("readonly");

                $('#registrationform-correspondence_street').val('');
                $('#registrationform-correspondence_street').closest('div.form-group').removeClass('disabled');
                $('#registrationform-correspondence_street').removeAttr("readonly");

                $('#registrationform-correspondence_village').val('');
                $('#registrationform-correspondence_village').closest('div.form-group').removeClass('disabled');
                $('#registrationform-correspondence_village').removeAttr("readonly");

                $('#registrationform-correspondence_state').val('');
                $('#registrationform-correspondence_state').closest('div.form-group').removeClass('disabled');
                $("#registrationform-correspondence_state").trigger("chosen:updated");
                $('#registrationform-correspondence_state').removeAttr("readonly");

                $('#registrationform-correspondence_district').val('');
                $('#registrationform-correspondence_district').closest('div.form-group').removeClass('disabled');
                $("#registrationform-correspondence_district").trigger("chosen:updated");
                $('#registrationform-correspondence_district').removeAttr("readonly");

                $('#registrationform-correspondence_pin_code').val('');
                $('#registrationform-correspondence_pin_code').closest('div.form-group').removeClass('disabled');
                $('#registrationform-correspondence_pin_code').removeAttr("readonly");

                $('#registrationform-correspondence_telephone_code').val('');
                $('#registrationform-correspondence_telephone_code').closest('div.form-group').removeClass('disabled');
                $('#registrationform-correspondence_telephone_code').removeAttr("readonly");

                $('#registrationform-correspondence_telephone_no').val('');
                $('#registrationform-correspondence_telephone_no').closest('div.form-group').removeClass('disabled');
                $('#registrationform-correspondence_telephone_no').removeAttr("readonly");
            }
        });
        
        $('#registrationform-permanent_pin_code').on('change', function(){
            var  stateCode = $('#registrationform-permanent_state').val();
            var elem = $(this);
            var pincode = elem.val();
            if(!pincode){
                return;
            }
            $.ajax({
               url: 'get-pincode',
               method: 'post',
               data: {stateCode: stateCode},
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
        $('#registrationform-permanent_pin_code').trigger('change');
        
        $('#registrationform-correspondence_pin_code').on('change', function(){
            var  stateCode = $('#registrationform-correspondence_state').val();
            var elem = $(this);
            var pincode = elem.val();
            if(!pincode){
                return;
            }
            $.ajax({
               url: 'get-pincode',
               method: 'post',
               data: {stateCode: stateCode},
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
        $('#registrationform-correspondence_pin_code').trigger('change');
        
        $('#registrationform-correspondence_state').on('change', function(){
            var corresState = $('#registrationform-correspondence_state').val();
            $('#registrationform-correspondence_pin_code').val('');
            if (corresState) {
                $.ajax({
                    url: 'get-district',
                    method: 'post',
                    data: {state: corresState},
                    success: function (data) {
                        $("select#registrationform-correspondence_district").html(data);
                        $("#registrationform-correspondence_district").trigger("chosen:updated");
                    }
                });
            } 
        });
        $('#registrationform-permanent_state').on('change', function(){
            var permanentState = $('#registrationform-permanent_state').val();
            $('#registrationform-permanent_pin_code').val('');
            if (permanentState) {
                $.ajax({
                    url: 'get-district',
                    method: 'post',
                    data: {state: permanentState},
                    success: function (data) {
                        $("select#registrationform-permanent_district").html(data);
                        $("#registrationform-permanent_district").trigger("chosen:updated");
                    }
                });
            } 
        });
        
    }

    function uploadFile() {
        $('#registrationform-category_certificate').on('change', function () {
            var filename = $("#registrationform-category_certificate").val();
            if (/^\s*$/.test(filename)) {
                $("#categoryUpload").val('No files selected !!');
                RegistrationController.imagePreviewRevertUploaded('category-certificate-image');
            } else {
                $("#categoryUpload").val(filename.replace("C:\\fakepath\\", ""));
            }
            RegistrationController.previewImage(this, 'category-certificate-image');
        });
        $('#registrationform-disability_certificate').on('change', function () {
            var filename = $("#registrationform-disability_certificate").val();
            if (/^\s*$/.test(filename)) {
                $("#disabilityUpload").val('No files selected !!');
                RegistrationController.imagePreviewRevertUploaded('disability-certificate-image');
            } else {
                $("#disabilityUpload").val(filename.replace("C:\\fakepath\\", ""));
            }
            RegistrationController.previewImage(this, 'disability-certificate-image');
        });
        $('#registrationform-ex_serviceman_certificate').on('change', function () {
            var filename = $("#registrationform-ex_serviceman_certificate").val();
            if (/^\s*$/.test(filename)) {
                $("#ex_servicemanUpload").val('No files selected !!');
                RegistrationController.imagePreviewRevertUploaded('exserviceman-certificate-image');
            } else {
                $("#ex_servicemanUpload").val(filename.replace("C:\\fakepath\\", ""));
            }
            RegistrationController.previewImage(this, 'exserviceman-certificate-image');
        });
        $('#registrationform-photo').on('change', function () {
            var filename = $("#registrationform-photo").val();
            if (/^\s*$/.test(filename)) {
                $("#photoUpload").val('No files selected !!');
                RegistrationController.imagePreviewRevertUploaded('photo-image');
            } else {
                $("#photoUpload").val(filename.replace("C:\\fakepath\\", ""));
            }
            RegistrationController.previewImage(this, 'photo-image');
        });
        $('#registrationform-identity_document').on('change', function () {
            var filename = $("#registrationform-identity_document").val();
            if (/^\s*$/.test(filename)) {
                $("#identityUpload").val('No files selected !!');
                RegistrationController.imagePreviewRevertUploaded('identity-document-image');
            } else {
                $("#identityUpload").val(filename.replace("C:\\fakepath\\", ""));
            }
            RegistrationController.previewImage(this, 'identity-document-image');
        });
        $('#registrationform-signature').on('change', function () {
            var filename = $("#registrationform-signature").val();
            if (/^\s*$/.test(filename)) {
                $("#signatureUpload").val('No files selected !!');
                RegistrationController.imagePreviewRevertUploaded('signature-image');
            } else {
                $("#signatureUpload").val(filename.replace("C:\\fakepath\\", ""));
            }
            RegistrationController.previewImage(this, 'signature-image');
        });
        $('#registrationform-birth_certificate').on('change', function () {
            var filename = $("#registrationform-birth_certificate").val();
            if (/^\s*$/.test(filename)) {
                $("#birthUpload").val('No files selected !!');
                RegistrationController.imagePreviewRevertUploaded('birth-certificate-image');
            } else {
                $("#birthUpload").val(filename.replace("C:\\fakepath\\", ""));
            }
            RegistrationController.previewImage(this, 'birth-certificate-image');
        });
        $('#registrationform-previous_qualification_certificate').on('change', function () {
            var filename = $("#registrationform-previous_qualification_certificate").val();
            if (/^\s*$/.test(filename)) {
                $("#previous_qualificationUpload").val('No files selected !!');
                RegistrationController.imagePreviewRevertUploaded('previous-qual-certificate');
            } else {
                $("#previous_qualificationUpload").val(filename.replace("C:\\fakepath\\", ""));
            }
            RegistrationController.previewImage(this, 'previous-qual-certificate');
        });
        $('#registrationform-correspondence_certificate').on('change', function () {
            var filename = $("#registrationform-correspondence_certificate").val();
            if (/^\s*$/.test(filename)) {
                $("#correspondenceUpload").val('No files selected !!');
                RegistrationController.imagePreviewRevertUploaded('correspondence-certificate-image');
            } else {
                $("#correspondenceUpload").val(filename.replace("C:\\fakepath\\", ""));
            }
            RegistrationController.previewImage(this, 'correspondence-certificate-image');
        });
        $('#registrationform-other_certificate').on('change', function () {
            var filename = $("#registrationform-other_certificate").val();
            if (/^\s*$/.test(filename)) {
                $("#otherUpload").val('No files selected !!');
                RegistrationController.imagePreviewRevertUploaded('other-certificate-image');
            } else {
                $("#otherUpload").val(filename.replace("C:\\fakepath\\", ""));
            }
            RegistrationController.previewImage(this, 'other-certificate-image');
        });
        $('#registrationform-x_certificate').on('change', function () {
            var filename = $("#registrationform-x_certificate").val();
            if (/^\s*$/.test(filename)) {
                $("#xUpload").val('No files selected !!');
                RegistrationController.imagePreviewRevertUploaded('xcertificate-image');
            } else {
                $("#xUpload").val(filename.replace("C:\\fakepath\\", ""));
            }
            RegistrationController.previewImage(this, 'xcertificate-image');
        });
        $('#registrationform-previous_marksheet').on('change', function () {
            var filename = $("#registrationform-previous_marksheet").val();
            if (/^\s*$/.test(filename)) {
                $("#previous_marksheet").val('No files selected !!');
                RegistrationController.imagePreviewRevertUploaded('previous-marksheet-image');
            } else {
                $("#previous_marksheet").val(filename.replace("C:\\fakepath\\", ""));
            }
            RegistrationController.previewImage(this, 'previous-marksheet-image');
        });
        
        $('#odeconsentform-score_sheet').on('change', function () {
            var filename = $("#odeconsentform-score_sheet").val();
            if (/^\s*$/.test(filename)) {
                $("#scoreSheetUpload").val('No files selected !!');
            } else {
                $("#scoreSheetUpload").val(filename.replace("C:\\fakepath\\", ""));
            }
//            RegistrationController.previewImage(this, 'photo-image');
        });
        
        $('#registrationform-approval_letter_from_force').on('change', function () {
            var filename = $("#registrationform-approval_letter_from_force").val();
            if (/^\s*$/.test(filename)) {
                $("#approvalLetterFromForceUpload").val('No files selected !!');
                RegistrationController.imagePreviewRevertUploaded('approval-letter-from-force-document-image');
            } else {
                $("#approvalLetterFromForceUpload").val(filename.replace("C:\\fakepath\\", ""));
            }
            RegistrationController.previewImage(this, 'approval-letter-from-force-document-image');
        });
    };
    
    function getDistrict() {
        var state = $('#registrationform-permanent_state').val();
        var district = $('#registrationform-permanent_district').val();
        if (state && !district) {
            $.ajax({
                url: 'get-district',
                method: 'post',
                data: {state: state},
                success: function (data) {
                    $("select#registrationform-permanent_district").html(data);
                    $("#registrationform-permanent_district").trigger("chosen:updated");
                }
            });
        }
    }
    
    function addStudent(studentData){
        if(jQuery.isEmptyObject(studentData)){
            return;
        }
        $.ajax({
            url: 'add-student',
            method: 'post',
            data: studentData,
            success: function (data) {
                if (data.status == 2) {
                    window.location = window.location;
                }
                if (data.status == 1) {
                    bootbox.alert(data.message);
                }
                if (data.status == 0) {
                    bootbox.alert(data.message);
                }
                if (data.status == 3) {
                    bootbox.alert(data.message);
                    $('#registrationform-email_verified').val(0);
                    $('#registrationform-mobile_verified').val(0);
                }
            }
        });
    }
    
    function getSendOtp() {
        $('#GenerateOTP').on('click', function () {
            $formValidation = $('#BasicDetailForm').yiiValidateForm({
                onlyAttributes:[
                    'name',
                    'father_name',
                    'mother_name',
                    'date_of_birth',
                    'gender',
                    'mobile_no',
                    'email'
                ],
            });
            if(!$formValidation.result){
                bootbox.alert({message:'Please fill all the valid details.'});
                return;
            }
            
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
            var specialCategory = $('#registrationform-is_special_category').val();
            
            if (!name.trim() || $('#registrationform-name').closest('div.form-group').hasClass('has-error')) {
                alert('Enter valid Name');
                return false;
            }
            if (!fname.trim() || $('#registrationform-father_name').closest('div.form-group').hasClass('has-error')) {
                alert('Enter valid Father\'s Name');
                return false;
            }
            if (!mname.trim() || $('#registrationform-mother_name').closest('div.form-group').hasClass('has-error')) {
                alert('Enter valid Mother\'s Name');
                return false;
            }
            if (!dob.trim() || $('#registrationform-date_of_birth').closest('div.form-group').hasClass('has-error')) {
                alert('Enter date of birth');
                return false;
            }
            if (!gender.trim() || $('#registrationform-gender').closest('div.form-group').hasClass('has-error')) {
                alert('Please select Gender');
                return false;
            }

            if (!mobile.trim() || $('#registrationform-mobile_no').closest('div.form-group').hasClass('has-error')) {
                alert('Enter valid Mobile No');
                return false;
            }

            if (!email.trim() || $('#registrationform-email').closest('div.form-group').hasClass('has-error')) {
                alert('Enter valid Email');
                return false;
            }
            studentData = {
                streamCode: $('#registrationform-stream_code').val(),
                blockCode: $('#registrationform-block_code').val(),
                regionalCode: $('#registrationform-regional_code').val(),
                academicYearCode: $('#registrationform-academic_year').val(),
                studyCenterId: $('#registrationform-study_center_id').val(),
                courseCode: $('#registrationform-course_code').val(),
                existingLearner: $('#registrationform-existing_learner').val(),
                enrollmentNo: $('#registrationform-enrolment_no').val(),
                referenceNo: $('#registrationform-reference_no').val(),
                identityType: $('#registrationform-identity_type').val(),
                identityNo: $('#registrationform-identity_no').val(),
                isNepia: $('#registrationform-is_nepia').val(),
                isSpecialCategory: $('#registrationform-is_special_category').val(),
                commandId: $('#registrationform-command_id').val(),
                otherIdentityName: $('#registrationform-other_identity_name').val(),
                stateCode: $('#registrationform-state_code').val(),
                name: name,
                fname: fname,
                mname: mname,
                dob: dob,
                gender: gender,
                mobile: mobile,
                email: email,
            };
            $.ajax({
                url: 'check-student-data',
                method: 'post',
                data: {email: email, mobile: mobile},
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
            if(mobileCount >= 3 && specialCategory != 10){
                alert('You can register only 3 time with a single mobile No.');
                $('#registrationform-mobile_no ').val('');
                return false;
            }
            $('#globalLoader').removeClass('hide');
            $.ajax({
                url: 'send-otp',
                method: 'post',
                data: {name: name, email: email, mobile: mobile},
                success: function (data) {
                    if (data.status == 1) {
                        genrerateOTPCounter = genrerateOTPCounter + 1;
                        $('#globalLoader').addClass('hide');
                        $('#ShowModal').html(data.modal);
                        $('#ShowModal').data('email', data.emailOtpId);
                        $('#ShowModal').data('mobile', data.mobileOtpId);
                        //$("#mobileOtp").val(data.mobileOtp);
                        //$(".smsOtp").hide();
                        $("#otpModal").modal();
                        $("#otpModal").on("shown.bs.modal", function (e) {
                            $('#emailOtp,#mobileOtp').off('blur').on('blur', function (e) {
                                var emailOtp = $('#emailOtp').val().trim();
                                var mobileOtp = $('#mobileOtp').val().trim();
                                if (e.target.id == 'mobileOtp' && mobileOtp) {
                                    $("#mobileMessage").closest('.form-group').removeClass('has-error');
                                } 
                                if (e.target.id =='emailOtp' && emailOtp) {
                                    $("#emailMessage").closest('.form-group').removeClass('has-error');
                                } 
                            });
                        });

                        var time_in_minutes = $('#collapseOne').data('time');
                        var time_in_miliseconds = time_in_minutes*60*1000;
                        setTimeout(function() {
                            $("#resendEmail").removeClass('d-none');
                        }, time_in_miliseconds);
                        setTimeout(function() {
                            $("#resendMobile").removeClass('d-none');
                        }, time_in_miliseconds);
                        RegistrationController.otpClock();
                    }
                    if (data.status == 0) {
                        alert(data.message);
                    }
                },
                // error: function (jqXHR, textStatus, errorThrown) {
                //     $().General_ShowErrorMessage({message: jqXHR.responseText});
                // },
                // beforeSend: function (jqXHR, settings) {
                //     elem.prop('disabled', true).html('Please Wait...');
                //     $().showScreenLoader();
                // },
                // complete: function (jqXHR, textStatus) {
                //     elem.prop('disabled', true).html('Generate OTP');
                //     $().hideScreenLoader();
                // }
            });

        });

        $('#ShowModal').on('click', '#ModalSubmit', function () {
            var emailOtp = $('#emailOtp').val().trim();
            var mobileOtp = $('#mobileOtp').val().trim();
            var emailOtpId = $('#ShowModal').data('email');
            var mobileOtpId = $('#ShowModal').data('mobile');
            var failed = false;
            if (!emailOtp) {
                $("#emailMessage").text("Enter Email OTP");
                $("#emailMessage").closest('.form-group').addClass('has-error');
                failed = true;
            }
            if (!mobileOtp) {
                $("#mobileMessage").closest('.form-group').addClass('has-error');
                $("#mobileMessage").text("Enter Mobile OTP");
                failed = true;
            }

            if (failed) {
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
                    mobileOtpId: CryptoJS.AES.encrypt(mobileOtpId, encriptionKey).toString()
                },
                // data: {
                //     emailOtp: emailOtp, 
                //     emailOtpId: emailOtpId,
                //     mobileOtp: mobileOtp,
                //     mobileOtpId: mobileOtpId
                // },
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

//                    if (data.emailValidated == 1 && data.mobileValidated == 0) {
//                        $('#emailOtp').closest('div.form-group').addClass('disabled');
//                        $('#registrationform-email').closest('div.form-group').addClass('disabled');
//                        $('.email__alert').addClass('alert-success').removeClass('hide').html('Email OTP Validated Successfully !!');
//                        $('#registrationform-email_verified').val(1);
//                    } else if (data.emailValidated == 0 && data.mobileValidated == 1) {
//                        $('#mobileOtp').closest('div.form-group').addClass('disabled');
//                        $('#registrationform-mobile_no').closest('div.form-group').addClass('disabled');
//                        $('.mobile__alert').addClass('alert-success').removeClass('hide').html('Mobile OTP Validated Successfully !!');
//                        $('#registrationform-mobile_verified').val(1);
//                    }

                    if ($('#emailOtp').closest('div.form-group').hasClass('disabled') && $('#mobileOtp').closest('div.form-group').hasClass('disabled')) {
                        $("#otpModal").modal('hide');
                        $("#GenerateOTP").closest('div.row').addClass('hide');
                        studentData.emailVerified = $('#registrationform-email_verified').val();
                        studentData.mobileVerified = $('#registrationform-mobile_verified').val();
                        addStudent(studentData);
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
  ////////////////////////////////////////////////////////////////////////////////////////////
  
    function checkForm() {
        $('#addressBlock').on('click', function (e) {
            if ($('#registrationform-email_verified').val() != 1 || $('#registrationform-mobile_verified').val() != 1) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
        $('#otherBlock').on('click', function (e) {
            if ($('#registrationform-email_verified').val() != 1 || $('#registrationform-mobile_verified').val() != 1) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
        $('#basicSubmitButton').on('click', function (e) {
            if ($('#registrationform-email_verified').val() == 0 || $('#registrationform-mobile_verified').val() == 0) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
        $('#xBlock').on('click', function (e) {
            if ($('#registrationform-email_verified').val() != 1 || $('#registrationform-mobile_verified').val() != 1) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    }

    function validateTocEligible(){
        var board = $('#SubjectDetailForm').data('board');
        if(typeof board == 'undefined' || board == ''){
            bootbox.alert('Invalid data. Please Reload');
            return false;
        }
        var currentYear = $('#previous_passing_year').data('academic-year');
        var passingYear = $('#registrationform-previous_passing_year').val();
        var diff = currentYear - passingYear;
        var eligibleForToc = false;
        if (diff == "0") {
            eligibleForToc = true;
        } else if (diff < board.toc_min_year_limit) {
            eligibleForToc = true;
        } else if (diff >= board.toc_min_year_limit && diff < board.toc_max_year_limit) {
            eligibleForToc = true;
        } 
        for (var i = 1; i <= 7; i++) {
            if (eligibleForToc) {
                $('#registrationform-previous_toc' + i).closest('div.form-group').removeClass('disabled');
            } else {
                $('#registrationform-previous_toc' + i).closest('div.form-group').addClass('disabled');
            }
        }
        return eligibleForToc;
    }

    function validateSubject() {
        var board = null;
        var eligibleForToc;
        var isToc = $('#registrationform-is_toc').val();
        $('#registrationform-previous_passing_year,#registrationform-previous_board').on('change', function () {
            var boardVal = $('#registrationform-previous_board').val();
            var passingYear = $('#registrationform-previous_passing_year').val();
            if (!passingYear) {
                return false;
            }
            if(isToc == 1 && !boardVal){
                bootbox.alert('Select Board');
                $('#registrationform-previous_passing_year').val('');
                $("#registrationform-previous_passing_year").trigger("chosen:updated");
                return false;
            }
            
            if (isToc == 1 && !boardVal && passingYear) {
                bootbox.alert('Select Board');
                $('#registrationform-previous_passing_year').val('');
                $("#registrationform-previous_passing_year").trigger("chosen:updated");
                return false;
            }
            $.ajax({
                url: 'get-board-detail',
                method: 'post',
                data: {board: boardVal},
                success: function (data) {
                    if (data.status == "1") {
                        board = data.boardDetail;
                        $('#SubjectDetailForm').data('board',board);
                        validateTocEligible();
//                         var currentYear = $('#previous_passing_year').data('academic-year');
//                         var passingYear = $('#registrationform-previous_passing_year').val();
//                         var diff = currentYear - passingYear;
//                         if (diff == "0") {
//                             eligibleForToc = true;
//                         } else if (diff < board.toc_min_year_limit) {
//                             eligibleForToc = true;
//                         } else if (diff >= board.toc_min_year_limit && diff < board.toc_max_year_limit) {
//                             eligibleForToc = true;
//                         } else {
//                             eligibleForToc = false;
//                         }
//                         for (var i = 1; i <= 7; i++) {
//                             if (eligibleForToc) {
// //                                if ($('#registrationform-previous_toc' + i).closest('div.form-group').hasClass('disabled')) {
//                                 $('#registrationform-previous_toc' + i).closest('div.form-group').removeClass('disabled');
// //                                }
// //                                if (i > tocLimit) {
// //                                    $('#registrationform-previous_toc' + i).closest('div.form-group').addClass('disabled');
// //                                }
//                             } else {
//                                 $('#registrationform-previous_toc' + i).closest('div.form-group').addClass('disabled');
//                             }
//                         }
                    }
                }
            });
        });
        $('#registrationform-previous_passing_year').trigger('change');
        Array.prototype.contains = function (obj) {
            var i = this.length;
            while (i--) {
                if (this[i] == obj) {
                    return true;
                }
            }
            return false;
        };
        $('.prev__subject').on('change', function () {
            var subjectCode = $(this).val();
            if (!subjectCode) {
                return;
            }
            var id = $(this).attr('id');
            $('.prev__subject').each(function () {
                if (id !== $(this).attr('id') && $(this).val() == subjectCode) {
                    bootbox.alert('You have already selected this subject');
                    $('#' + id).val('');
                    $('#' + id).trigger("chosen:updated");
                    return false;
                }
            });

            $('.main__subject').each(function () {
                var arr = $(this).val();
                if (arr) {
                    if (typeof arr !== 'undefined' && arr.length > 0 && arr.contains(subjectCode) && $('#registrationform-previous_toc' + id.match(/\d+/)).val() == 1) {
                        bootbox.alert('You have already selected this under main subject');
                        $('#' + id).val('');
                        $('#' + id).trigger("chosen:updated");
                    }
                }

            });

            $('.main__subject_single').each(function () {
                var arr = $(this).val();
                if (arr) {
                    if (subjectCode == arr && $('#registrationform-previous_toc' + id.match(/\d+/)).val() == 1) {
                        bootbox.alert('You have already selected this under main subject');
                        $('#' + id).val('');
                        $('#' + id).trigger("chosen:updated");
                    }
                }

            });
        });

        $('.main__subject').on('change', function () {
            var subjectCode = $(this).val();
            if (!subjectCode) {
                return;
            }
            var id = $(this).attr('id');
            var exist = false;
            $('.prev__subject').each(function (index) {
                index = index + 1;
                var count = subjectCode.length;
                for (var i = 0; i < count; i++)
                {
                    if (subjectCode[i] === $(this).val() && $('#registrationform-previous_toc' + index).val() == 1) {
                        exist = true;
                        subjectCode.splice(i, 1);
                        bootbox.alert('You have already selected this subject in TOC');
                        $('#' + id).val(subjectCode);
                        $('#' + id).trigger("chosen:updated");
                        break;
                    }
                }
                if (exist) {
                    return false;
                }
            });
//            var existMain = false;
//            $('.main__subject').each(function () {
//                if (id != $(this).attr('id')) {
//                    var count = subjectCode.length;
//                    for (var i = 0; i < count; i++)
//                    {
//                        if ($(this).val() && $.inArray(subjectCode[i], $(this).val())) {
//                            existMain = true;
//                            subjectCode.splice(i, 1);
//                            alert('You have already selected this subject');
//                            $('#' + id).val(subjectCode);
//                            $('#' + id).trigger("chosen:updated");
//                            break;
//                        }
//                    }
//                    if (existMain) {
//                        return false;
//                    }
//                }
//            });
        });

        $('.main__subject_single').on('change', function () {
            var subjectCode = $(this).val();
            if (!subjectCode) {
                return;
            }
            var id = $(this).attr('id');
            var exist = false;
            $('.prev__subject').each(function (index) {
                index = index + 1;
                if (subjectCode === $(this).val() && $('#registrationform-previous_toc' + index).val() == 1) {
                    exist = true;
                    bootbox.alert('You have already selected this subject in TOC');
                    $('#' + id).val('');
                    $('#' + id).trigger("chosen:updated");
                }
                if (exist) {
                    return false;
                }
            });
        });
        var pilot = $('#previous__subject').data('pilot');
        if (pilot) {
            $('.prev__subject').each(function (index) {
                index = index + 1;
                $(this).val('');
                $('#' + $(this).attr('id')).trigger("chosen:updated");

                $('#registrationform-previous_toc' + index).val('');
                $('#registrationform-previous_toc' + index).trigger("chosen:updated");

                $('#registrationform-previous_other_subject' + index).val('');
                $('#registrationform-previous_theory' + index).val('');
                $('#registrationform-previous_practical' + index).val('');
            });
            $('#previous__subject').addClass('hide');
            $('#pilot').addClass('show');
        } else {
            $('#previous__subject').addClass('show');
            $('#pilot').addClass('hide');
        }
        $(".s__subject_ondemand").chosen({
            max_selected_options: 7,
            width: '100%'
        });
        $(".s__subject_pilot").chosen({
            max_selected_options: 2,
            width: '100%'
        });
        
        $('.main__subject').each(function () {
            $(this).chosen({
                max_selected_options: $(this).data('maxlimit'),
                width: '100%'
            });
        });
        $('.main__subject_single').each(function () {
            $(this).chosen({
                max_selected_options: $(this).data('maxlimit'),
                width: '100%'
            });
        });
        
        $('.prev_toc').on('change', function () {
            var toc = $(this).val();
            if (toc == "0") {
                return;
            }
            var id = $(this).attr('id');
            
            var subjectCode = $('#registrationform-previous_subject' + id.match(/\d+/)).val();
            if(!subjectCode || subjectCode === 'undefined' || subjectCode ===''){
                return;
            }
            $('.main__subject').each(function () {
                var arr = $(this).val();
                if (arr) {
                    if (typeof arr !== 'undefined' && arr.length > 0 && arr.contains(subjectCode)) {
                        bootbox.alert('You have already selected this under main subject');
                        $('#' + id).val('');
                        $('#' + id).trigger("chosen:updated");
                    }
                }

            });

            $('.main__subject_single').each(function () {
                var arr = $(this).val();
                if (arr) {
                    if (subjectCode == arr) {
                        bootbox.alert('You have already selected this under main subject');
                        $('#' + id).val('');
                        $('#' + id).trigger("chosen:updated");
                    }
                }
            });
        });
//        $('.multi__subject').on('change', function () {
//            var elem = $(this);
//            var subjects = $(this).val();
//            if (!subjects) {
//                return;
//            }
//            var id = $(this).attr('id');
//            var exist = false;
//            $('.prev__subject').each(function (index) {
//                var preSub = $(this).val();
//                var count = subjects.length;
//                for (var i = 0; i < count; i++)
//                {
//                    if (subjects[i] === preSub) {
//                        exist = true;
//                        console.log(subjects[i]);
//                        subjects.pop(i);
//                        alert('You have already selected this subject');
//                        break;
//                    }
//                }
//                if (exist) {
//                    return false;
//                }
//            });
//            $(elem).val(subjects);
//            $(elem).searchableOptionList({});
//            alert(subjects);
//        });
        function checkSubject(subjectCode) {
            var result = "";
            $.ajax({
                url:'check-subject',
                method: 'post',
                data: {subjectCode: subjectCode},
                async: false,  
                success:function(data) {
                    if(data.status === 1){
                        result = data.isPractical;
                    }
                }
           });
           return result;
        }
        
        $('#registrationform-is_toc').on("change", function(){
            var elem = $(this);
            if(elem.val() == 1 || $('#registrationform-not_stream_one').val() == 1){
                $('#previous__subject').removeClass('hide');
                $('#previous_board').removeClass('hide');
                $('#previous_passing_year').removeClass('hide');
                $('#previous_roll_number').removeClass('hide');
            }else{
                $('#registrationform-previous_board').val('');
                $("#registrationform-previous_board").trigger("chosen:updated");
                
                $('#registrationform-previous_passing_year').val('');
                $("#registrationform-previous_passing_year").trigger("chosen:updated");
                
                $('#registrationform-previous_roll_number').val('');
                
                $('#previous__subject').addClass('hide');
                $('#previous_board').addClass('hide');
                $('#previous_passing_year').addClass('hide');
                $('#previous_roll_number').addClass('hide');
            }
        });
        $('#registrationform-is_toc').trigger("change");
               
        $('#SubjectDetailForm').on('beforeSubmit', function () {
            // Vocational subject is required
            var vocationalSub = $('.js-vocationalSection');
            if(vocationalSub.length){
                var vocError = 'Vocational subject is required';
                vocationalSub.find('.form-group').removeClass('has-error');
                var valueVoc = (vocationalSub.find('select').find("option:selected").val() || false);
                if(!valueVoc){
                    vocationalSub.find('.form-group').addClass('has-error');
                    vocationalSub.find('.form-group').find('p.help-block').html(vocError);
                    // Vocational subject is required
                    bootbox.alert(vocError);
                    return false;
                }
            }

            var board = $('#SubjectDetailForm').data('board');
            if(typeof board == 'undefined' || board == ''){
                bootbox.alert('Invalid data. Please Reload');
                return false;
            }

            var tocCount = 0;
            var subjectCount = 0;
            var subjectCountsingle = 0;
            var isToc = $('#registrationform-is_toc').val();
            var isIti = $('#iti-admission').data('itiadmission');
            var tocLimit = board.toc_subjects_limit;
            var eligibleForToc = false;
            if(isIti){
                tocLimit = 4;
                eligibleForToc = true; 
            } else if(isToc){
                eligibleForToc = validateTocEligible();
            }
            if (!eligibleForToc) {
                $('.prev_toc').each(function () {
                    if ($(this).val() == 1) {
                        bootbox.alert('You are not eligible for Transfer of credit');
                        return false;
                    }
                });
            }
            $('.prev_toc').each(function () {
                if ($(this).val() == 1) {
                    tocCount += 1;
                }
            });
            if (isToc == 1 && tocCount > tocLimit) {
                bootbox.alert('You are eligible for ' + tocLimit + ' Transfer of credit');
                return false;
            }
            if (isToc == 1 && tocCount == 0) {
                bootbox.alert('Please apply for atleast one TOC subject.');
                return false;
            }
            var existName = false;
            $('.prev_toc').each(function (index) {
                index += 1;

                if ($(this).val() == 1) {
                    if (!$('#registrationform-previous_subject' + index).val()) {
                        existName = true;
                        bootbox.alert('Please fill the TOC subject name');
                        return false;
                    }
                }
                if (existName) {
                    return false;
                }
            });
            if (existName) {
                return false;
            }
            var isPractical = false;
            // clearing classes 
            $('[id*=registrationform-previous_practical]').closest('.form-group').removeClass('has-error');
            $('[id*=registrationform-previous_practical]').closest('.form-group').removeClass('has-success');
            // checking prev subjects for practical marks requirement
            $('.prev__subject').each(function (index) {
                index += 1;
                var subjectCode = $(this).val();
                var subjectName = $(this).find(":selected").text();
                var id = $(this).attr('id');
                
                if(subjectCode == 'undefined' || subjectCode == ''){
                    return;
                }
                if($('#registrationform-previous_toc' + (id.match(/\d+/))).val() != 1){
                    return;
                }
                
                var result = checkSubject(subjectCode);
                var practical = $('#registrationform-previous_practical' + id.match(/\d+/));
                // practical.closest('.form-group').removeClass('has-error');
                if(result && (typeof practical.val() == 'undefined' || practical.val() == '')){
                    practical.closest('.form-group').addClass('has-error');
                    bootbox.alert('Please fill practical marks for ' + subjectName, function(){
                        $('html,body').animate({
                            scrollTop: $('#registrationform-previous_practical' + id.match(/\d+/)).offset().top - 60
                        }, 600);
                    });
                    isPractical = true;
                }
                if (isPractical) {
                    return false;
                }
            });
            if (isPractical) {
                return false;
            }
            $('.main__subject').each(function () {
//                console.log($(this).val());
                if ($(this).val()) {
                    subjectCount += $(this).val().length;
                }
            });
//            console.log(subjectCount);
            $('.main__subject_single').each(function () {
                if ($(this).val()) {
                    subjectCountsingle += 1;
                }
            });

            var courseCode = $('#SubjectDetailForm').data('course_code');
            // alert(courseCode);
            $('.js-subjects').each(function () {
                var coursegroupid = $(this).data('coursegroupid');
                // alert(coursegroupid);
                // OBE_LEVEL_A || OBE_LEVEL_B
                if (courseCode == 11 || courseCode == 21 ) {
                    // course group id

                    // CourseGroup::LEVEL_A_ACADEMIC, CourseGroup::LEVEL_B_ACADEMIC
                    if([13, 17].indexOf(coursegroupid) >= 0){
                        if(!$(this).val() || ($(this).val()).length < 2){
                            bootbox.alert('2 Academic subjects are required.');
                            return false;
                        }
                    }

                    // CourseGroup::LEVEL_A_LANGUAGE, CourseGroup::LEVEL_B_LANGUAGE
                    if([14, 18].indexOf(coursegroupid) >= 0){
                        if( !$(this).val() ){
                            bootbox.alert('1 Language subject is required.');
                            return false;
                        }
                    }

                    // CourseGroup::LEVEL_A_PRE_VOCATIONAL, CourseGroup::LEVEL_B_PRE_VOCATIONAL
                    if([16, 19].indexOf(coursegroupid) >= 0){
                        if( !$(this).val() ){
                            bootbox.alert('1 Pre-Vocational subject is required.');
                            return false;
                        }
                    }
                }

                // OBE_LEVEL_C
                if (courseCode == 31 ) {
                    if(coursegroupid == 21){
                        if((subjectCountsingle + subjectCount) < 1){
                            bootbox.alert('1 Language subject is required.');
                            return false;
                        }
                    }
                    if(coursegroupid == 20){
                        if((subjectCountsingle + subjectCount) < 1){
                            bootbox.alert('3 Academic subjects are required.');
                            return false;
                        }
                    }
                    if(coursegroupid == 22){
                        if((subjectCountsingle + subjectCount) < 1){
                            bootbox.alert('1 Pre-Vocational subject is required.');
                            return false;
                        }
                    }
                }
            });

//            console.log(subjectCountsingle);
            if (subjectCountsingle + subjectCount + tocCount > 7) {
                if (isToc == 1) {
                    bootbox.alert('You can apply in maximum of 7 subjects including TOC subjects');
                } else {
                    bootbox.alert("You cannot apply in more than 7 subjects");
                }
                return false;
            }
//            console.log(subjectCount + tocCount);
            // if (subjectCountsingle + subjectCount < 2  && $('#part-admission').data('partadmission') == 0) {
            //     bootbox.alert('You have to apply in atleast one language and one subject');
            //     return false;
            // }

            if (isIti) {
                if(!$('registrationform-itl_language').val() || !$('registrationform-itl_subject').val()){
                    bootbox.alert('You have to apply in atleast one language and one subject');
                }
                return false;
            }
            
            if ((subjectCountsingle + subjectCount) > 4 && $('#part-admission').data('partadmission') == 1) {
                bootbox.alert('You can apply in maximum of 4 subjects in Part Admission');
                return false;
            }
            if (pilot && !$('#registrationform-ss_pilot').val()) {
                bootbox.alert('You have to apply in atleast one pilot subject');
                return false;
            }
        });
    }
    
    ////////////////////////////////////CHECK////////////////////////////////////////////
   
    function getExamCenterData() {
        $('#registrationform-exam_center_country').on('change', function () {
            var country = $(this).val();
            if (!country) {
                $('#registrationform-exam_center_state').html('');
                $('#registrationform-exam_center_state').trigger('chosen:updated');

                $('#registrationform-exam_center_district').html('');
                $('#registrationform-exam_center_district').trigger('chosen:updated');

                $('#registrationform-exam_center').html('');
                $('#registrationform-exam_center').trigger('chosen:updated');
                return false;
            }
            $.ajax({
                url: 'get-state',
                method: 'post',
                data: {country: country},
                success: function (data) {
                    $('select#registrationform-exam_center_state').html(data);
                    $('#registrationform-exam_center_state').trigger('chosen:updated');
                }
            });
        });

        $('#registrationform-exam_center_state').on('change', function () {
            var state = $(this).val();
            if (!state) {
                $('#registrationform-exam_center_district').html('');
                $('#registrationform-exam_center_district').trigger('chosen:updated');

                $('#registrationform-exam_center').html('');
                $('#registrationform-exam_center').trigger('chosen:updated');
                return false;
            }
            $.ajax({
                url: 'get-district-for-calendar',
                method: 'post',
                data: {state: state},
                success: function (data) {
                    $('select#registrationform-exam_center_district').html(data);
                    $('#registrationform-exam_center_district').trigger('chosen:updated');
                }
            });
        });

        $('#registrationform-exam_center_district').on('change', function () {
            var district = $(this).val();
            if (!district) {
                $('#registrationform-exam_center').html('');
                $('#registrationform-exam_center').trigger('chosen:updated');
                return false;
            }
            $.ajax({
                url: 'get-exam-center',
                method: 'post',
                data: {district: district},
                success: function (data) {
                    $('select#registrationform-exam_center').html(data);
                    $('#registrationform-exam_center').trigger('chosen:updated');
                }
            });
        });
        function getCalendar(options) {
            var examCenter = $('#registrationform-exam_center').val();
            var params = {
                examCenterId: examCenter
            };
            Object.assign(params, options);
            $.ajax({
                url: 'get-exam-center-calendar',
                method: 'post',
                data: params,
                success: function (data) {
                    if (data.status == 1) {
                        $('.calendar__view').html(data.calendar);
                        $('.selected__exam__dates').html(data.selectedExamDates);
                    }
                }
            });
        }

        $('#registrationform-exam_center').on('change', function () {
            var country = $('#registrationform-exam_center_country').val();
            var state = $('#registrationform-exam_center_state').val();
            var district = $('#registrationform-exam_center_district').val();
            var examCenter = $('#registrationform-exam_center').val();

            if (!country || !state || !district || !examCenter) {
                //alert('Please select valid options from country, state, district and exam center');
                return false;
            }
            getCalendar();

        });
        $('#registrationform-exam_center').trigger('change');
        var date;
        $('.calendar__view').on('click', '.show__subject', function () {
            date = $(this).data('date');
            $.ajax({
                url: 'get-main-subject',
                method: 'post',
                data: {},
                success: function (data) {
                    if (data.status == 1) {
                        $('#subjectModalId').html(data.modal);
                        $('#subjectModal').modal();
                        $(".chznSearchSingle").chosen({
                            width: '100%'
                        });
                    }
                }
            });
        });

        $('#subjectModalId').on('click', '#submitSubjectModal', function () {
            var subject = $('#studentMainSubject').val();
            var centerId = $('#registrationform-exam_center').val();
            if (!subject || !centerId || !date) {
                return false;
            }
            $.ajax({
                url: 'submit-main-subject',
                method: 'post',
                data: {subjectCode: subject, centerId: centerId, date: date},
                success: function (data) {
                    if (data.status == 1) {
                        $('#subjectModal').modal('hide');
                        location.reload();
                    }
                    if(data.status == 0){
                        $('#subjectModal').modal('hide');
                        alert(data.message);
                    }
                }
            });
        });

        $('.selected__exam__dates').on('click', '.selected__subject', function () {
            var id = $(this).data('id');
            if (!id) {
                return false;
            }
            var result = confirm("Are you sure you want to De-Select this date!!");
            if (result) {
                $.ajax({
                    url: 'delete-main-subject',
                    method: 'post',
                    data: {id: id},
                    success: function (data) {
                        if (data.status == 1) {
                            $('#subjectModal').modal('hide');
                            var nextMonth = $('.next__month').data('id');
                            location.reload();
                        }
                    }
                });
            }
        });
        $('.calendar__view').on('click', '.next__month', function () {
            var nextMonth = $(this).data('id');
            if (!nextMonth) {
                return false;
            }
            getCalendar({
                month: nextMonth
            });
        });
        $('.calendar__view').on('click', '.prev__month', function () {
            var prevMonth = $(this).data('id');
            if (!prevMonth) {
                return false;
            }
            getCalendar({
                month: prevMonth
            });
        });
        var error = false;
        $('#submitExamCenter').on('click', function () {
            $.ajax({
                url: 'check-exam-center-status',
                method: 'post',
                data: {},
                success: function (data) {
                    if (data.status == 1) {
                        error = true;
                        $('#ExamCenterForm').submit();
                    } else {
                        alert('Please select exam centers for atleast one subjects');
                    }
                }
            });
            if (!error)
                return false;
        });
    }
    function getStudyCenterData() {
        $('#registrationform-study_center_country').on('change', function () {
            var country = $(this).val();
            var showStudyCenter = 0;
            if($(this).hasClass('showStudyCenter')){
                showStudyCenter = 1; 
            }
            if (!country) {
                $('#registrationform-study_center_state').html('');
                $('#registrationform-study_center_state').trigger('chosen:updated');

                $('#registrationform-study_center_district').html('');
                $('#registrationform-study_center_district').trigger('chosen:updated');
                return false;
            }
            $.ajax({
                url: 'get-state',
                method: 'post',
                data: {country: country, showStudyCenter: showStudyCenter},
                success: function (data) {
                    $('select#registrationform-study_center_state').html(data);
                    $('#registrationform-study_center_state').trigger('chosen:updated');
                    
                    $('.js-state').html(data);
                    $('.js-state').trigger('chosen:updated');
                }
            });
        });

        $('#registrationform-study_center_state').on('change', function () {
            var state = $(this).val();
            if (!state) {
                $('#registrationform-study_center_district').html('');
                $('#registrationform-study_center_district').trigger('chosen:updated');
                return false;
            }
            var district = $('#registrationform-study_center_district').val();
            $.ajax({
                url: 'get-district',
                method: 'post',
                data: {state: state},
                success: function (data) {
                    $('select#registrationform-study_center_district').html(data);
                    if(district){
                        $('#registrationform-study_center_district').val(district);
                    }
                    $('#registrationform-study_center_district').trigger('chosen:updated');
                }
            });
        });
        $('#registrationform-study_center_state').trigger('change');
        function getStudyCenter(options) {
            var district = $('#registrationform-study_center_district').val();
            if (!district) {
                return false;
            }
            var params = {
                district: district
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
        function getNepiaStudyCenter() {
            $.ajax({
                url: 'get-nepia-study-center',
                method: 'post',
                data: {},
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
        var commandId = $('#studyCenterList').data('commandid');
        if(commandId != 'undefined' && commandId !== '' && commandId){
            getNepiaStudyCenter()
        }
        
         function getAgniveerStudyCenter() {
            $.ajax({
                url: 'get-agniveer-study-center',
                method: 'post',
                data: {},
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
        var specialCategory = $('#studyCenterList').data('specialcategory');
        if(specialCategory != 'undefined' && specialCategory !== '' && (specialCategory == 18 || specialCategory == 19 || specialCategory == 20)){
            //alert(specialCategory);
            getAgniveerStudyCenter()
        }
       
        $('#registrationform-study_center_district').on('change', function () {
            var district = $(this).val();
            if (!district) {
                return false;
            }
            getStudyCenter();
        });
        $('#registrationform-study_center_district').trigger('change');
        $('#studyCenterList').on('click', '.select_center_preference', function () {
            var code = $(this).data('code');
            var pref = $(this).data('pref');
            var id = $(this).data('id');
            if ($(this).hasClass('active')) {
                var result = confirm('Are you sure you want to De-Select this preference !!');
                if (result) {
                    $.ajax({
                        url: 'remove-study-center',
                        method: 'post',
                        data: {code: code, pref: pref},
                        success: function (data) {
                            if (data.status == 1) {
                                alert(data.message);
                                getStudyCenter();
                                if(commandId != 'undefined' && commandId != '' && commandId == 1){
                                    getNepiaStudyCenter()
                                }
                            }
                        }
                    });
                }
                return;
            }
            var exists;
            $('.select_center_preference').each(function () {
                if ($(this).attr('id') !== id) {
                    if ($(this).data('pref') == pref && $(this).hasClass('active')) {
                        exists = true;
                        alert('You have already selected this preference !!');
                        return false;
                    }
                }
            });
            if (exists) {
                return;
            }
            $.ajax({
                url: 'submit-study-center',
                method: 'post',
                data: {code: code, pref: pref},
                success: function (data) {
                    if (data.status == 1) {
                        alert(data.message);
                        getStudyCenter();
                        if(commandId != 'undefined' && commandId != '' && commandId == 1){
                            getNepiaStudyCenter()
                        }
                    } else if(data.status == 0){
                        bootbox.alert("<span class='text-danger'>"+data.message+'</span>');
                    }
                }
            });

        });
        var ajaxSent = false;
        $('#submitStudyCenter').on('click', function (e) {
            var totalAi = $("#ai-counter").data('totalaicount');
            $.ajax({
                url: 'check-study-center-status',
                method: 'post',
                data: {totalAi: totalAi, _csrf: yii.getCsrfToken()},
                success: function (data) {
                    if (data.status == 1) {
                        ajaxSent = true;
                        $('#StudyCenterForm').submit();
                    } else {
                        bootbox.alert(data.message);
                    }
                }
            });
            if (!ajaxSent)
                return false;
        });
    };  
    function updateReviewFormUrl() {
        $(".is__review-section__payment-mode input[name='paymentMethod']").click(function(){
            if($('input:radio[name=paymentMethod]:checked').val() == "CSC"){
                $('#ReviewDetailForm').attr('action', '/payment/csc/connect');
                $('.info-csc-wallet').removeClass('hide');
                
                $('#PayExamFeeForm').attr('action', '/payment/csc/connect');
                $('.info-csc-wallet-exam').removeClass('hide');
            }else if($('input:radio[name=paymentMethod]:checked').val() == "ICICI"){
                $('#ReviewDetailForm').attr('action', '/payment/icici/registration');
                
                $('#PayRecheckFeeForm').attr('action', '/payment/icici/recheck');
                
                $('#PayExamFeeForm').attr('action', '/payment/icici/public-exam');
                
                $('.info-csc-wallet').addClass('hide');
            }else if($('input:radio[name=paymentMethod]:checked').val() == "BOI"){
                $('#ReviewDetailForm').attr('action', '/payment/sab-paisa/registration');
                
                $('#PayRecheckFeeForm').attr('action', '/payment/sab-paisa/recheck');
                
                $('#PayExamFeeForm').attr('action', '/payment/sab-paisa/public-exam');
                
                $('.info-csc-wallet').addClass('hide');
            }
            else {
                $('#ReviewDetailForm').attr('action', '/payment/payu/registration');
                $('.info-csc-wallet').addClass('hide');
                
                $('#PayRecheckFeeForm').attr('action', '/payment/payu/recheck');
                
                $('#PayExamFeeForm').attr('action', '/payment/payu/public-exam');
                
                $('.info-csc-wallet-exam').addClass('hide');
            }
        });
        $(".is__review-section__payment-mode input[name='paymentMethod']").ready(function(){
       
            if($('input:radio[name=paymentMethod]:checked').val() == "CSC"){
                $('#ReviewDetailForm').attr('action', '/payment/csc/connect');
                $('.info-csc-wallet').removeClass('hide');
                
                $('#PayExamFeeForm').attr('action', '/payment/csc/connect');
                $('.info-csc-wallet-exam').removeClass('hide');
            }else if($('input:radio[name=paymentMethod]:checked').val() == "ICICI"){
                $('#ReviewDetailForm').attr('action', '/payment/icici/registration');
                
                $('#PayRecheckFeeForm').attr('action', '/payment/icici/recheck');
                
                $('#PayExamFeeForm').attr('action', '/payment/icici/public-exam');
                
                $('.info-csc-wallet').addClass('hide');
            }else if($('input:radio[name=paymentMethod]:checked').val() == "BOI"){
                $('#ReviewDetailForm').attr('action', '/payment/sab-paisa/registration');
                
                $('#PayRecheckFeeForm').attr('action', '/payment/sab-paisa/recheck');
                
                $('#PayExamFeeForm').attr('action', '/payment/sab-paisa/public-exam');
                
                $('.info-csc-wallet').addClass('hide');
            }
            else {
                $('#ReviewDetailForm').attr('action', '/payment/payu/registration');
                $('.info-csc-wallet').addClass('hide');
                
                $('#PayRecheckFeeForm').attr('action', '/payment/payu/recheck');
                
                $('#PayExamFeeForm').attr('action', '/payment/payu/public-exam');
                
                $('.info-csc-wallet-exam').addClass('hide');
            }
        });
    };
    function updateOnDemandFormUrl() {
        $('#selectDatePaymentMethod').on('click', ".is__review-section__payment-mode input[name='paymentMethod']", function () {
            
            var querystring = window.location.search;
            if($('input:radio[name=paymentMethod]:checked').val() == "CSC"){
                $('#ExamCenterForm').attr('action', '/payment/csc-connect'+querystring);
                $('.info-csc-wallet').removeClass('hide');
            }
            else {
                $('#ExamCenterForm').attr('action', '/payment/payu/ondemand'+querystring);
                $('.info-csc-wallet').addClass('hide');
            }
        });
    };
    return {
        init: function () {
            attachEvents();
            RegistrationController.changeDetails();
            RegistrationController.getGuidlines();
            RegistrationController.getSubject();
            RegistrationController.getLabSubject();
            RegistrationController.deleteStudyCenters();
            RegistrationController.showAlerts();
            RegistrationController.getStateByCountry();
            RegistrationController.getDistrictByState();            
        }
    };
}(jQuery));