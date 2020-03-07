
var RegistrationController = (function ($) {
    return {
        createUpdate: function () {
            RegistrationController.CreateUpdate.init();
        },
        herebyDeclare: function () {
            $('#submitButton').prop('disabled', true);
            $('#accept').change(function () {
                if ($(this).is(":checked")) {
                    $('#submitButton').prop('disabled', false);
                } else {
                    $('#submitButton').prop('disabled', true);
                }
            });

            $("#submitButton").on('click', function (event) {
                if ($('input[name=accept]').prop('checked') == false) {
                    alert("Please accept terms and conditions.");
                    return false;
                }
                return true;
            });
        },
        otpClock: function () {
            if ($('#clockdiv').length > 0) {
                // 10 minutes from now
                var time_in_minutes = $('#collapseOne').data('time');
                var current_time = Date.parse(new Date());
                var deadline = new Date(current_time + time_in_minutes * 60 * 1000);
                function time_remaining(endtime) {
                    var t = Date.parse(endtime) - Date.parse(new Date());
                    var seconds = Math.floor((t / 1000) % 60);
                    var minutes = Math.floor((t / 1000 / 60) % 60);
                    var hours = Math.floor((t / (1000 * 60 * 60)) % 24);
                    var days = Math.floor(t / (1000 * 60 * 60 * 24));
                    return {'total': t, 'days': days, 'hours': hours, 'minutes': minutes, 'seconds': seconds};
                }
                function run_clock(id, endtime) {
                    var clock = document.getElementById(id);
                    function update_clock() {
                        var t = time_remaining(endtime);
                        clock.innerHTML = t.minutes + ':' + t.seconds + ' minutes';
                        if (t.total <= 0) {
                            clearInterval(timeinterval);
                        }
                    }
                    update_clock(); // run function once at first to avoid delay
                    var timeinterval = setInterval(update_clock, 1000);
                }
                ('clockdiv', deadline);
            }
        },
        noOfStudents: function () {
            var data = $('#registrationform-school_level').val();
            var gender = $('#registrationform-gender').val();
            $(".secondary").removeClass('d-none');
            $(".senior-secondary").removeClass('d-none');
            $(".secondary-boys").removeClass('d-none');
            $(".senior-secondary-boys").removeClass('d-none');
            $(".secondary-girls").removeClass('d-none');
            $(".senior-secondary-girls").removeClass('d-none');

            if (data == 1) {
                $(".secondary").removeClass('d-none');
                $(".senior-secondary").addClass('d-none');

                if (gender == 1) {
                    $(".senior-secondary-boys").addClass('d-none');
                    $(".secondary-girls").addClass('d-none');
                    $(".senior-secondary-girls").addClass('d-none');
                }
                if (gender == 2) {
                    $(".secondary-boys").addClass('d-none');
                    $(".senior-secondary-boys").addClass('d-none');
                    $(".senior-secondary-girls").addClass('d-none');
                }
            } else if (data == 2) {
                $(".secondary").addClass('d-none');
                $(".senior-secondary").removeClass('d-none');

                if (gender == 1) {
                    $(".secondary-boys").addClass('d-none');
                    $(".secondary-girls").addClass('d-none');
                    $(".senior-secondary-girls").addClass('d-none');
                }
                if (gender == 2) {
                    $(".secondary-boys").addClass('d-none');
                    $(".senior-secondary-boys").addClass('d-none');
                    $(".secondary-girls").addClass('d-none');
                }
            } else if (data == 3) {
                if (gender == 1) {
                    $(".secondary-girls").addClass('d-none');
                    $(".senior-secondary-girls").addClass('d-none');
                }
                if (gender == 2) {
                    $(".secondary-boys").addClass('d-none');
                    $(".senior-secondary-boys").addClass('d-none');
                }
            } else if (data == 4 || data == 5) {
                if (gender == 1) {
                    $(".secondary-girls").addClass('d-none');
                    $(".senior-secondary-boys").addClass('d-none');
                    $(".senior-secondary-girls").addClass('d-none');
                    $(".sec_boys_label").text("Total No. of Boys");
                } else if (gender == 2) {
                    $(".secondary-boys").addClass('d-none');
                    $(".senior-secondary-boys").addClass('d-none');
                    $(".senior-secondary-girls").addClass('d-none');
                    $(".sec_girls_label").text("Total No. of Girls");
                } else {
                    $(".senior-secondary-girls").addClass('d-none');
                    $(".senior-secondary-boys").addClass('d-none');
                    $(".sec_boys_label").text("Total No. of Boys");
                    $(".sec_girls_label").text("Total No. of Girls");
                }
            }
        },
        uploadDocument: function () {

            $('.docFileUpload').on('change', function (e) {
                var elem = $(this);
                var docname = elem.val();
                var docArr = docname.split(/[\s\\]+/);
                var filename = docArr[docArr.length - 1];
                $('.inputUploadDoc').val(filename);
            });

            $('.document-type').chosen().change(function (e) {
                e.preventDefault();
                var elem = $(this);
                var id = elem.val();
            });

            $('.uploadFile').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var type = $('.document-type :selected').val();
                if (typeof type === "undefined" || type === "") {
                    alert('Document Type can not be blank.');
                    return;
                }

                var formData = new FormData();
                var fileToUpload = $('.docFileUpload')[0].files[0];
                if (typeof fileToUpload === "undefined" || fileToUpload === "") {
                    alert('Document can not be blank.');
                    return;
                }

                var centerRegistrationGuid = $('.document--section').data('center-registration-guid');
                if (typeof centerRegistrationGuid === "undefined" || centerRegistrationGuid === "") {
                    return;
                }

                formData.append('file', fileToUpload);
                formData.append('documentType', type);
                formData.append('_csrf', yii.getCsrfToken());

                var docParams = {
                    type: type,
                    centerRegistrationGuid: centerRegistrationGuid,
                    _csrf: yii.getCsrfToken(),
                    applicant_qualification_id: ''
                };

                $.ajax({
                    url: baseHttpPath + '/common/upload-file/upload',
                    type: 'POST',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    success: function (data) {
                        if (data.success == "1") {
                            docParams.mediaId = data.media['orig'];

                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/api/center-registration-save-document',
                                dataType: 'json',
                                data: docParams,
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        $('.noDocData').addClass('hide');
                                        var template = ' <tr><td>' + data.docType + '</td>' +
                                                '<td><a href="' + data.media.cdn_path + '" target="_blank"><image height="50" width="50"  class="img-doc" src="' + data.media.cdn_path + '"/></a></td>' +
                                                '<td><a href="javascript:;" class="deleteDocs" data-id="' + data.centerRegistrationDocumentId + '" style="color:red;" title="Remove Document"><i class="fa fa-close"></i></a></td>'
                                        '</tr>';
                                        $('.addedDocuments').append(template);
                                        $('.noDocData').hide();
                                    }
                                },
                                error: function (jqXHR, textStatus, errorThrown) {

                                    $('.globalLoader').hide();
                                    $().General_ShowErrorMessage({message: jqXHR.responseText});

                                },
                                complete: function (jqXHR, textStatus) {
                                    $('.globalLoader').hide();
                                }
                            });
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $('.globalLoader').hide();
                        $().General_ShowErrorMessage({message: jqXHR.responseText});

                    },
                    beforeSend: function (jqXHR, settings) {
                        elem.prop("disabled", true).html("Please wait...");
                        $('.globalLoader').show();
                    },
                    complete: function (jqXHR, textStatus) {
                        elem.prop("disabled", false).html("Upload");
                    }
                });
                return false;
            });

            $('.document--section').on('click', '.deleteDocs', function (e) {
                e.preventDefault();
                var elem = $(this);
                var id = elem.data('id');
                if (typeof id === "undefined" || id === "") {
                    return;
                }

                var centerRegistrationGuid = $('.document--section').data('center-registration-guid');
                if (typeof centerRegistrationGuid === "undefined" || centerRegistrationGuid === "") {
                    return;
                }

                bootbox.confirm({
                    title: "Confirm",
                    message: 'Do you really want to delete this document?',
                    className: "",
                    buttons: {
                        confirm: {
                            label: 'Yes',
                            className: 'button button--small blue'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'button button--small grey'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/api/delete-document',
                                dataType: 'json',
                                data: {id: id, centerRegistrationGuid: centerRegistrationGuid, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        elem.closest('tr').remove();
                                    }
                                },
                                error: function (jqXHR, textStatus, errorThrown) {
                                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                                },
                                beforeSend: function (jqXHR, settings) {
                                    elem.find('.fa').addClass('fa-spin fa-spinner').removeClass('fa-close');
                                },
                                complete: function (jqXHR, textStatus) {
                                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-close');
                                }
                            });
                        }
                    }
                });

            });
        },
        getGeoLocation: function () {
            $('#registrationform-pincode').on('change', function () {
                var pincode = $(this).val();

                if (!pincode || pincode.length < 6) {
                    return false;
                }

                $.ajax({
                    type: 'POST',
                    url: '/api/get-geo-location',
                    dataType: 'json',
                    data: {pincode: pincode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#registrationform-lat').val(data.lat);
                            $('#registrationform-lng').val(data.lng);
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    },
                });
            });
        },
    };
}(jQuery));
RegistrationController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        var centerData;

        uploadFile();
        getDistrict();
        getSendOtp();
        locateStudyCenter();
        RegistrationController.uploadDocument();
        RegistrationController.noOfStudents();
        //RegistrationController.getGeoLocation();

        $('#registrationform-special_category').on('change', function () {
            var data = $(this).val();
            $(".command_id").addClass('d-none');
            if (data == 2) {
                $(".command_id").removeClass('d-none');
            }
        });

        $('#registrationform-school_level').on('change', function () {
            RegistrationController.noOfStudents();
        });

        $('#registrationform-gender').on('change', function () {
            RegistrationController.noOfStudents();
        });

        $('#registrationform-is_library').on('change', function () {
            var data = $(this).val();
            $(".library_book").addClass('d-none');
            if (data == 1) {
                $(".library_book").removeClass('d-none');
            }
        });

        $('#registrationform-affiliation_type').on('change', function () {
            var data = $(this).val();
            $(".affiliation_period").addClass('d-none');
            if (data == 2) {
                $(".affiliation_period").removeClass('d-none');
            }
        });

        $('#registrationform-affiliation_board_code').on('change', function () {
            var data = $(this).val();
            $(".other-board").addClass('d-none');
            if (!data) {
                $(".other-board").removeClass('d-none');
            }
        });
    };

    function locateStudyCenter()
    {
        $('#registrationform-country_code').on('change', function () {
            var country = $(this).val();
            var state = $('#registrationform-state_code').val();
            if (!country) {
                $('#registrationform-state_code').html('');
                $('#registrationform-state_code').trigger('chosen:updated');

                $('#registrationform-district_code').html('');
                $('#registrationform-district_code').trigger('chosen:updated');
                return false;
            }

            $.ajax({
                url: '/api/get-state',
                method: 'post',
                data: {country: country, showStudyCenter: 1},
                success: function (data) {
                    $('select#registrationform-state_code').html(data);
                    if (state) {
                        $('#registrationform-state_code').val(state);
                    }
                    $('#registrationform-state_code').trigger('chosen:updated');
                }
            });
        });
        if ($('#registrationform-country_code').val()) {
            $('#registrationform-country_code').trigger('change');
        }
        $('#registrationform-state_code').on('change', function () {
            var state = $(this).val();
            var district = $('#registrationform-district_code').val();
            if (!state) {
                $('#registrationform-district_code').html('');
                $('#registrationform-district_code').trigger('chosen:updated');
                return false;
            }
            $.ajax({
                url: '/api/get-district',
                method: 'post',
                data: {state: state},
                success: function (data) {
                    $('select#registrationform-district_code').html(data);
                    if (district) {
                        $('#registrationform-district_code').val(district);
                    }
                    $('#registrationform-district_code').trigger('chosen:updated');
                }
            });
        });
        if ($('#registrationform-state_code').val()) {
            $('#registrationform-state_code').trigger('change');
        }
    }
    ;

    function uploadFile() {

    }
    ;

    function getDistrict() {
        var state = $('#registrationform-state_code').val();
        var district = $('#registrationform-district_code').val();
        if (state && !district) {
            $.ajax({
                url: '/api/get-district',
                method: 'post',
                data: {state: state},
                success: function (data) {
                    $("select#registrationform-district_code").html(data);
                    $("#registrationform-district_code").trigger("chosen:updated");
                }
            });
        }
    }

    function getSendOtp() {
        $('#GenerateOTP').on('click', function (e) {
            e.preventDefault();
            var email = $('#registrationform-email').val();
            var mobile = $('#registrationform-mobile_no').val();
            var category = $('#registrationform-category').val();
            var special_category = $('#registrationform-special_category').val();
            var school_level = $('#registrationform-school_level').val();
            var medium = $('#registrationform-medium').val();
            var gender = $('#registrationform-gender').val();
            var is_science = $('#registrationform-is_science').val();
            var command_id = $('#registrationform-command_id').val();
            var name = $('#registrationform-name').val();
            var principal_name = $('#registrationform-principal_name').val();
            var viceprincipal_name = $('#registrationform-viceprincipal_name').val();
            var coordinator_name = $('#registrationform-coordinator_name').val();
            var std_code = $('#registrationform-std_code').val();
            var phone_no = $('#registrationform-phone_no').val();
            var address1 = $('#registrationform-address1').val();
            var address2 = $('#registrationform-address2').val();
            var country_code = $('#registrationform-country_code').val();
            var state_code = $('#registrationform-state_code').val();
            var district_code = $('#registrationform-district_code').val();
            var pincode = $('#registrationform-pincode').val();
            var lat = $('#registrationform-lat').val();
            var lng = $('#registrationform-lng').val();
            var existAiEmail;
            var mobileCount;

            if (!category.trim() || $('#registrationform-category').closest('div.form-group').hasClass('has-error')) {
                alert('Select Category');
                return false;
            }
            if (!special_category.trim() || $('#registrationform-special_category').closest('div.form-group').hasClass('has-error')) {
                alert('Select Type');
                return false;
            }
            if (!school_level.trim() || $('#registrationform-school_level').closest('div.form-group').hasClass('has-error')) {
                alert('Select Level of school');
                return false;
            }
            if (!medium || $('#registrationform-medium').closest('div.form-group').hasClass('has-error')) {
                alert('Select Medium');
                return false;
            }
            if (!gender.trim() || $('#registrationform-gender').closest('div.form-group').hasClass('has-error')) {
                alert('Select Gender');
                return false;
            }
            if (!name.trim() || $('#registrationform-name').closest('div.form-group').hasClass('has-error')) {
                alert('Enter Name of the School');
                return false;
            }
            if (!is_science.trim() || $('#registrationform-is_science').closest('div.form-group').hasClass('has-error')) {
                alert('Select with science');
                return false;
            }
            if (!principal_name.trim() || $('#registrationform-principal_name').closest('div.form-group').hasClass('has-error')) {
                alert('Enter Name of the Principal (as coordinator)');
                return false;
            }
            if (!viceprincipal_name.trim() || $('#registrationform-viceprincipal_name').closest('div.form-group').hasClass('has-error')) {
                alert('Enter Name of the Vice Principal (as coordinator)');
                return false;
            }
            if (!coordinator_name.trim() || $('#registrationform-coordinator_name').closest('div.form-group').hasClass('has-error')) {
                alert('Enter Name of the Second signatory (Vice Principal/PGT)');
                return false;
            }
            if (!std_code.trim() || $('#registrationform-std_code').closest('div.form-group').hasClass('has-error')) {
                alert('Enter STD Code');
                return false;
            }
            if (!phone_no.trim() || $('#registrationform-phone_no').closest('div.form-group').hasClass('has-error')) {
                alert('Enter Phone Number (School)');
                return false;
            }
            if (!country_code.trim() || $('#registrationform-country_code').closest('div.form-group').hasClass('has-error')) {
                alert('Select County');
                return false;
            }
            if (!state_code.trim() || $('#registrationform-state_code').closest('div.form-group').hasClass('has-error')) {
                alert('Select State');
                return false;
            }
            if (!district_code.trim() || $('#registrationform-district_code').closest('div.form-group').hasClass('has-error')) {
                alert('Select District');
                return false;
            }
            if (!pincode.trim() || $('#registrationform-pincode').closest('div.form-group').hasClass('has-error')) {
                alert('Enter Pincode');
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

            var emailRegx = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
            if (emailRegx.test(email) == false) {
                alert('Invalid Email Address');
                return false;
            }

            centerData = {
                email: email,
                mobile: mobile,
                category: category,
                special_category: special_category,
                school_level: school_level,
                medium: medium,
                gender: gender,
                is_science: is_science,
                command_id: command_id,
                name: name,
                principal_name: principal_name,
                viceprincipal_name: viceprincipal_name,
                coordinator_name: coordinator_name,
                std_code: std_code,
                phone_no: phone_no,
                address1: address1,
                address2: address2,
                country_code: country_code,
                state_code: state_code,
                district_code: district_code,
                pincode: pincode,
                lat: lat,
                lng: lng,
            };

            $.ajax({
                url: '/api/check-student-data',
                method: 'post',
                data: {email: email, mobile: mobile},
                success: function (data) {
                    if (data.existEmail == 1) {
                        existAiEmail = true;
                    }
                    mobileCount = data.mobileCount;
                },
                async: false
            });
            if (existAiEmail) {
                alert('You have already registered with this email');
                $('#registrationform-email').val('');
                return false;
            }
            if (mobileCount >= 3) {
                alert('You can register only 3 time with a single mobile No.');
                $('#registrationform-mobile_no ').val('');
                return false;
            }
            $('#globalLoader').removeClass('hide');
            $.ajax({
                url: '/api/send-otp',
                method: 'post',
                data: {name: name, email: email, mobile: mobile},
                success: function (data) {
                    if (data.status == 1) {
                        $('#globalLoader').addClass('hide');
                        $('#ShowModal').html(data.modal);
                        $('#ShowModal').data('email', data.emailOtpId);
                        $('#ShowModal').data('mobile', data.mobileOtpId);
                        $("#otpModal").modal();
                        var time_in_minutes = $('#collapseOne').data('time');
                        var time_in_miliseconds = time_in_minutes * 60 * 1000;
                        setTimeout(function () {
                            $("#resendEmail").removeClass('d-none');
                        }, time_in_miliseconds);
                        setTimeout(function () {
                            $("#resendMobile").removeClass('d-none');
                        }, time_in_miliseconds);
                        RegistrationController.otpClock();
                    }

                    if (data.status == 0) {
                        alert(data.message);
                    }
                }
            });
        });

        $('#ShowModal').on('click', '#ModalSubmit', function (e) {
            e.preventDefault();
            var emailOtp = $('#emailOtp').val();
            var mobileOtp = $('#mobileOtp').val();
            var emailOtpId = $('#ShowModal').data('email');
            var mobileOtpId = $('#ShowModal').data('mobile');

            if (!emailOtp && !mobileOtp) {
                return false;
            }

            $.ajax({
                url: '/api/validate-otp',
                method: 'post',
                data: {emailOtp: emailOtp, emailOtpId: emailOtpId, mobileOtp: mobileOtp, mobileOtpId: mobileOtpId},
                success: function (data) {
                    if (data.emailValidated == 1) {
                        $('#emailOtp').closest('div.form-group').addClass('disabled');
                        $('#registrationform-email').closest('div.form-group').addClass('disabled');
                        $('#registrationform-email_verified').val(1);
                        $('#resendEmail').addClass('d-none');
                    } else {
                        $('#emailOtp').closest('div.form-group').removeClass('has-success').addClass('has-error');
                        $('#emailMessage').addClass('help-block-error').html('Email OTP Validated Failed !!');
                    }

                    if (data.mobileValidated == 1) {
                        $('#mobileOtp').closest('div.form-group').addClass('disabled');
                        $('#registrationform-mobile_no').closest('div.form-group').addClass('disabled');
                        $('#registrationform-mobile_verified').val(1);
                        $('#resendMobile').addClass('d-none');
                    } else {
                        $('#mobileOtp').closest('div.form-group').removeClass('has-success').addClass('has-error');
                        $('#mobileMessage').addClass('help-block-error').html('Mobile OTP Validated Failed !!');
                    }

                    if ($('#emailOtp').closest('div.form-group').hasClass('disabled') && $('#mobileOtp').closest('div.form-group').hasClass('disabled')) {
                        $("#otpModal").modal('hide');
                        //$("#GenerateOTP").closest('div.row').addClass('hide');
                        centerData.emailVerified = $('#registrationform-email_verified').val();
                        centerData.mobileVerified = $('#registrationform-mobile_verified').val();
                        addAiCenter(centerData);
                    }
                    $('.form-group.disabled').children('input').attr('readonly', 'true');
                }
            });
        });

        $('#ShowModal').on('click', '.resend__otp', function () {
            var data = {};
            if ($('#registrationform-email_verified').val() != 1) {
                var email = $('#registrationform-email').val();
                data.email = email;
            }

            if ($('#registrationform-mobile_verified').val() != 1) {
                var mobile = $('#registrationform-mobile_no').val();
                data.mobile = mobile;
            }
            $.ajax({
                url: '/api/re-send-otp',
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
    ;

    function addAiCenter(centerData) {
        if (jQuery.isEmptyObject(centerData)) {
            return;
        }
        $.ajax({
            url: '/api/add-ai-center',
            method: 'post',
            data: centerData,
            success: function (data) {
                if (data.status == 2) {
                    window.location = baseHttpPath + '/registration/other-details';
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
    ;

    return {
        init: function () {
            attachEvents();

        }
    };
}(jQuery));