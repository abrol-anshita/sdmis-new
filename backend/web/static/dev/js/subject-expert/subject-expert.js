var SubjectExpertController = (function ($) {
    return {
        createUpdate: function () {
            SubjectExpertController.CreateUpdate.init();
        },
        updateSubjectCodeCourse: function(ele) {
            var subjectCodeEle = $(ele).closest('.row').find('.subject-code');
            subjectCodeEle.html('');
            var subjectCodeString = $(ele).val();
            if (subjectCodeString != '') {
                var subjectCodeArr = subjectCodeString.split('|');
                if (subjectCodeArr.length > 0) {
                    subjectCodeArr.map(function(scStr){
                        var scStrArr = scStr.split('-');
                        subjectCodeEle.append('<option value="'+scStrArr[0]+'" selected>'+scStrArr[1]+'</option>');
                        subjectCodeEle.trigger("chosen:updated");
                    })
                }
            }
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
    };
}(jQuery));

SubjectExpertController.CreateUpdate = (function ($) {
    function dateEmploy(){
        var today = new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate());
        $(".to__date_employ").datepicker({
            format: 'dd-mm-yyyy',
            endDate: today
        });
        $(".from__date_employ").datepicker({
            format: 'dd-mm-yyyy',
            endDate: today
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.to__date_employ').datepicker('setStartDate', startDate);
        }).on('clearDate', function (selected) {
            $('.to__date_employ').datepicker('setStartDate', null);
        });
    }
    var attachEvents = function () {
        getSendOtp();
        dateEmploy();
        $('#subjectexpertform-aadhaar_no').on('blur', function(){
            var uid = $(this).val();
            if(!uid){
                return false;
            }
            if (uid.length != 12) {
                bootbox.alert('Aadhaar No- '+ uid +' is not invalid.');
                $('#subjectexpertform-aadhaar_no').val('');
                return false;
            }
            var result = SubjectExpertController.validateAadhaar(uid);
            if(result === false){
                bootbox.alert('Aadhaar No- '+ uid +' is not invalid.');
                $('#subjectexpertform-aadhaar_no').val('');
            }
        });
        $(".from__date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true
        });

        
        var endDate = new Date(new Date().setFullYear(new Date().getFullYear() - 20));
        $(".dob_date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            endDate: endDate
        });

        $(".to__date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true
        });
        

        $(".date_of_birth, .extension__date").datepicker({
            // format: 'dd-mm-yyyy',
            format: 'dd-mm-yyyy',
            autoclose: true
        });

        $("#is_retired").on('change', function(){
            if ($('input#is_retired').is(':checked')) {
                $(".retiredDate").css("display", "block");
            }else{
                $("#retirement_date").val("");
                $(".retiredDate").css("display", "none");
            }

        });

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
                url: baseHttpPath + '/common/location/get-state',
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
                     
                },
                complete: function (jqXHR, textStatus) {
                   
                }
            });
        });

        $('.js-resetPassword').on('click', function (e) {
            e.preventDefault();
            var elem = $(this);
            var url = elem.data('url');
            if (typeof url === 'undefined' || url === "") {
                return;
            }
            var guid = elem.data('guid');
            if (typeof guid === 'undefined' || guid === "") {
                return;
            }
            var postData = {
                guid: guid,
                 _csrf: yii.getCsrfToken()
            };
             bootbox.confirm({
                title: "Reset Password",
                message: 'Are You Sure You Want To Reset Subject Expert Password?',
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Proceed',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button grey small'
                    }
                },
                callback: function (result) {
                    if (result == true) {
                        $.ajax({
                            type: 'POST',
                            url: url,
                            dataType: 'json',
                            data: postData,
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Message',
                                            message: 'New Password sent successfully to the Registered Email of the Subject Expert.',
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });  
                                        
                                } else {
                                    
                                    $.fn.General_ShowErrorMessage({
                                        title: 'Alert',
                                        message: 'Failed To Reset Password',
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


        });

        $("#same_as_permanent").on("change", function (){
            if($("#same_as_permanent").is(':checked')){
                $(".coresAddress").attr('readonly', true);
                $("#subjectexpertform-cores_address1").val($("#subjectexpertform-address1").val());
                $("#subjectexpertform-cores_address2").val($("#subjectexpertform-address2").val());
                $("#subjectexpertform-cores_address3").val($("#subjectexpertform-address3").val());
                $("#subjectexpertform-cores_country_code").val($("#subjectexpertform-country_code").val());
                $("#subjectexpertform-cores_state_code").val($("#subjectexpertform-state_code").val());
                $("#subjectexpertform-cores_district_code").val($("#subjectexpertform-district_code").val());
                $("#subjectexpertform-cores_pincode").val($("#subjectexpertform-pincode").val());
                $("#subjectexpertform-cores_country_code").trigger("chosen:updated");
                $("#subjectexpertform-cores_state_code").trigger("chosen:updated");
                $("#subjectexpertform-cores_district_code").trigger("chosen:updated");
            }else{
                $(".coresAddress").attr('readonly', false);
                
                
            }
        });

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
                url: baseHttpPath + '/common/location/get-district',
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
                    
                },
                complete: function (jqXHR, textStatus) {
                   
                }
            });
        });

        $('.cores_country').on('change', function (e) {
            e.preventDefault();
            var elem = $(this);
            var countrycode = elem.val();
            if (countrycode === "") {
                $(".cores_district,.cores_state").val('');
                $(".cores_district,.cores_state").trigger("chosen:updated");
                return;
            }

            $.ajax({type: 'post',
                url: baseHttpPath + '/api/get-state',
                data: {country: countrycode, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                        $('.cores_state').html(data);
                        $(".cores_state").trigger("chosen:updated");
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    $().ShowFlashMessages({type: 'error', message: jqXHR.responseText});
                },
                beforeSend: function (jqXHR, settings) {
                     
                },
                complete: function (jqXHR, textStatus) {
                   
                }
            });
        });

        $('.cores_state').on('change', function (e) {
            e.preventDefault();
            var elem = $(this);
            var statecode = elem.val();
            if (statecode === "") {
                $(".cores_district").val('');
                $(".cores_district").trigger("chosen:updated");
                return;
            }

            $.ajax({type: 'post',
                url: baseHttpPath + '/api/get-district',
                data: {state: statecode, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                        $(".cores_district").html(data);
                        $(".cores_district").trigger("chosen:updated");
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    $.fn.ShowFlashMessages({type: 'error', message: jqXHR.responseText});
                },
                beforeSend: function (jqXHR, settings) {
                    
                },
                complete: function (jqXHR, textStatus) {
                   
                }
            });
        });

        $('.add-subject').off('click', '.add-subject').on('click', function (e) {
            e.stopPropagation();
            e.preventDefault();
            e.stopImmediatePropagation();

            var addForm = true;
            var divClone = $("#template-subject").clone();
            divClone.find('.row').append('<div class="col-12 col-md-2 col-lg-2"><span style="margin: 15%" class="button grey small deleteRow" onclick="$(this).closest(\'.row\').remove();">Delete</span></div>');
            var divData = divClone.html();
            var formNo = $("#template-subject").clone().data("form");
            var newFormNo = formNo + 1;
            if ($('#subject-form-container').find('.row').length > 2) {
                alert('Maximum 3 subjects allowed');
                return false;
            }
            console.log(formNo);
            console.log(newFormNo);
            $("#template-subject").attr("data-form", newFormNo);
            $(".subject-data").append(divData);
            $(".subject-data").children("#subjectRow_0").attr("id", "subjectRow" + newFormNo);
            $("#subjectRow" + newFormNo).find("#subject_name-input").attr("id", "subject_name-input" + newFormNo);
            $("#subjectRow" + newFormNo).find("#subject_code-input").attr("id", "subject_code-input" + newFormNo);
            $("#subjectRow" + newFormNo).find("#medium_code-input").attr("id", "medium_code-input" + newFormNo);
            
            $("#subject_name-input" + newFormNo).attr("name", "SubjectExpertForm[subjects]["+ newFormNo  +"][subject_name]");
            $("#subject_code-input" + newFormNo).attr("name", "SubjectExpertForm[subjects]["+ newFormNo  +"][subject_code][]");
            $("#subject_code-input" + newFormNo).closest('div').find('input').attr("name", "SubjectExpertForm[subjects]["+ newFormNo  +"][subject_code][]");
            $("#medium_code-input" + newFormNo).attr("name", "SubjectExpertForm[subjects]["+ newFormNo  +"][medium_code][]");
            $("#medium_code-input" + newFormNo).closest('div').find('input').attr("name", "SubjectExpertForm[subjects]["+ newFormNo  +"][medium_code][]");
            
            $("#subjectRow" + newFormNo).find("select").addClass("chosen-select" + newFormNo);
            // $("#subjectRow" + newFormNo).find(".chosen-select").chosen('destroy');
            $("#subjectRow" + newFormNo).find("select").removeClass("chosen-select");
            $("#subjectRow" + newFormNo).find(".chosen-container-single").remove();
            $("#subjectRow" + newFormNo).find(".chosen-container-multi").remove();
            // $("#subjectRow" + newFormNo).find(".chosen-select" + newFormNo).chosen('destroy');
            $("#subjectRow" + newFormNo).find(".chosen-select" + newFormNo).chosen();
            $("#subjectRow" + newFormNo).find("#subject_name_input_chosen").attr("id", "subject_name_input" + newFormNo + "_chosen");
            $("#subjectRow" + newFormNo).find("#subject_code_input_chosen").attr("id", "subject_code_input" + newFormNo + "_chosen");
            $("#subjectRow" + newFormNo).find("#medium_code_input_chosen").attr("id", "medium_code_input" + newFormNo + "_chosen");
            $("#subjectRow" + newFormNo).find(".chosen-select" + newFormNo).trigger("chosen:updated");
            $("#subject_name-input").trigger('change');
            return;
        });

        $('.add-qualification').off('click', '.add-qualification').on('click', function (e) {
            e.stopPropagation();
            e.preventDefault();
            e.stopImmediatePropagation();

            var addForm = true;
            // var divData = $("#template-university").clone().html();
            var divClone = $("#template-university").clone();
            divClone.find('.row').append('<div class="col-12 col-md-3 col-lg-3"><span style="margin: 15%" class="button grey small deleteRow" onclick="$(this).closest(\'.row\').remove();">Delete</span></div>');
            var divData = divClone.html();
            var formNo = $("#template-university").clone().data("form");
            var newFormNo = formNo + 1;
            $("#template-university").attr("data-form", newFormNo);
            $(".qualification-data").append(divData);
            $(".qualification-data").children("#row_0").attr("id", "row" + newFormNo);
            $("#row" + newFormNo).find("#university-input").attr("id", "university-input" + newFormNo);
            $("#row" + newFormNo).find("#degree-input").attr("id", "degree-input" + newFormNo);
            $("#row" + newFormNo).find("#division-input").attr("id", "division-input" + newFormNo);
            $("#row" + newFormNo).find("#subject-input").attr("id", "subject-input" + newFormNo);
            
            $("#university-input" + newFormNo).attr("name", "SubjectExpertForm[qualifications]["+ newFormNo  +"][board_university_id]");
            $("#degree-input" + newFormNo).attr("name", "SubjectExpertForm[qualifications]["+ newFormNo  +"][qualification_degree_id]");
            $("#division-input" + newFormNo).attr("name", "SubjectExpertForm[qualifications]["+ newFormNo  +"][division]");
            $("#subject-input" + newFormNo).attr("name", "SubjectExpertForm[qualifications]["+ newFormNo  +"][subject]");
            
            $("#row" + newFormNo).find("select").addClass("chosen-select" + newFormNo);
            $("#row" + newFormNo).find("select").removeClass("chosen-select");
            $("#row" + newFormNo).find(".chosen-container-single").remove();
            $(".chosen-select" + newFormNo).chosen();
            $("#row" + newFormNo).find("#university_input_chosen").attr("id", "university_input" + newFormNo + "_chosen");
            $(".chosen-select" + newFormNo).trigger("chosen");
            return;
        });

        $('.add-employment').off('click', '.add-employment').on('click', function (e) {
            e.stopPropagation();
            e.preventDefault();
            e.stopImmediatePropagation();

            var addForm = true;
            // var divData = $("#template-employment").clone().html();
            var divClone = $("#template-employment").clone();
            divClone.find('.row').append('<div class="col-12 col-md-3 col-lg-3"><span style="margin: 15%" class="button grey small deleteRow" onclick="$(this).closest(\'.row\').remove();">Delete</span></div>');
            var divData = divClone.html();
            var formNo = $("#template-employment").clone().data("form");
            var newFormNo = formNo + 1;
            $("#template-employment").attr("data-form", newFormNo);
            $(".employment-data").append(divData);
            $(".employment-data").children("#row_1").attr("id", "rowEmp" + newFormNo);
            $("#rowEmp" + newFormNo).find("#office_name-input").attr("name", "SubjectExpertForm[employments]["+ newFormNo  +"][office_name]");
            $("#rowEmp" + newFormNo).find("#designation-input").attr("name", "SubjectExpertForm[employments]["+ newFormNo  +"][designation]");
            $("#rowEmp" + newFormNo).find("#start_date-input").attr("name", "SubjectExpertForm[employments]["+ newFormNo  +"][start_date]");
            $("#rowEmp" + newFormNo).find("#end_date-input").attr("name", "SubjectExpertForm[employments]["+ newFormNo  +"][end_date]");
            
            dateEmploy();
            
            return;
        });        

        function getSendOtp() {
            $("#GenerateOTP").on("click", function(e) {
                e.preventDefault();
                var type = $("#subjectexpertform-type").val();
                var name = $("#subjectexpertform-name").val();
                var date_of_birth = $("#subjectexpertform-date_of_birth").val();
                var gender = $("#subjectexpertform-gender").val();
                var level = $("#subjectexpertform-level").val();
                var designation = $("#subjectexpertform-designation").val();
                var experience_year = $("#subjectexpertform-experience_year").val();
                var mobile = $("#subjectexpertform-mobile").val();
                var email = $("#subjectexpertform-email").val();
                var aadhaar_no = $("#subjectexpertform-aadhaar_no").val();
                var retirement_date = $("#subjectexpertform-retirement_date").val();

                var existSubjectExpertEmail;

                if (!type.length || $('#subjectexpertform-type').closest('div.form-group').hasClass('has-error')) {
                    alert('Select Aplying for');
                    return false;
                }

                if (!name.trim() || $('#subjectexpertform-name').closest('div.form-group').hasClass('has-error')) {
                    alert('Please Enter Name');
                    return false;
                }

                if (!date_of_birth.trim() || $('#subjectexpertform-date_of_birth').closest('div.form-group').hasClass('has-error')) {
                    alert('Please Enter date of Birth');
                    return false;
                }

                if (!gender.trim() || $('#subjectexpertform-gender').closest('div.form-group').hasClass('has-error')) {
                    alert('Select Gender');
                    return false;
                }

                if (!mobile.trim() || $('#subjectexpertform-mobile').closest('div.form-group').hasClass('has-error')) {
                    alert('Enter a valid Mobile No');
                    return false;
                }

                if (!email.trim() || $('#subjectexpertform-email').closest('div.form-group').hasClass('has-error')) {
                    alert('Enter a valid Email');
                    return false;
                }

                if (!designation.trim() || $('#subjectexpertform-designation').closest('div.form-group').hasClass('has-error')) {
                    alert('Enter Designation');
                    return false;
                }

                if (!experience_year.trim() || $('#subjectexpertform-experience_year').closest('div.form-group').hasClass('has-error')) {
                    alert('Enter Years of Experience');
                    return false;
                }

                if (!aadhaar_no.trim() || $('#subjectexpertform-aadhaar_no').closest('div.form-group').hasClass('has-error')) {
                    alert('Enter Aadhaar No');
                    return false;
                }

                var emailRegx = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
                if (emailRegx.test(email) == false) {
                    alert('Invalid Email Address');
                    return false;
                }

                subjectExpertData = {
                    type: type,
                    name: name,
                    date_of_birth: date_of_birth,
                    gender:gender,
                    level: level,
                    designation: designation,
                    experience_year: experience_year,
                    mobile: mobile,
                    email: email,
                    aadhaar_no: aadhaar_no,
                    retirement_date: retirement_date
                };

                $.ajax({
                    url: '/subject-expert/check-subject-expert-data',
                    method: 'post',
                    data: {email: email, mobile: mobile},
                    success: function (data) {
                        if (data.existEmail == 1) {
                            existSubjectExpertEmail = true;
                        }
                        mobileCount = data.mobileCount;
                    },
                    async: false
                });

                if (existSubjectExpertEmail) {
                    alert('You have already registered with this email');
                    $('#subjectexpertform-email').val('');
                    return false;
                }
                if (mobileCount >= 1) {
                    alert('You have already registered with this mobile No.');
                    $('#subjectexpertform-mobile').val('');
                    return false;
                }

                $('#globalLoader').removeClass('hide');

                $.ajax({
                    url: '/api/send-subject-expert-otp',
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
                        SubjectExpertController.otpClock();
                    }

                    if (data.status == 0) {
                        alert(data.message);
                    }
                }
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
                                $('#subjectexpertform-email').closest('div.form-group').addClass('disabled');
                                $('#subjectexpertform-email_verified').val(1);
                                $('#resendEmail').addClass('d-none');
                            } else {
                                $('#emailOtp').closest('div.form-group').removeClass('has-success').addClass('has-error');
                                $('#emailMessage').addClass('help-block-error').html('Email OTP Validated Failed !!');
                            }
        
                            if (data.mobileValidated == 1) {
                                $('#mobileOtp').closest('div.form-group').addClass('disabled');
                                $('#subjectexpertform-mobile').closest('div.form-group').addClass('disabled');
                                $('#subjectexpertform-mobile_verified').val(1);
                                $('#resendMobile').addClass('d-none');
                            } else {
                                $('#mobileOtp').closest('div.form-group').removeClass('has-success').addClass('has-error');
                                $('#mobileMessage').addClass('help-block-error').html('Mobile OTP Validated Failed !!');
                            }
        
                            if ($('#emailOtp').closest('div.form-group').hasClass('disabled') && $('#mobileOtp').closest('div.form-group').hasClass('disabled')) {
                                $("#otpModal").modal('hide');
                                subjectExpertData.emailVerified = $('#subjectexpertform-email_verified').val();
                                subjectExpertData.mobileVerified = $('#subjectexpertform-mobile_verified').val();
                                addSubjectExpert(subjectExpertData);
                            }
                            $('.form-group.disabled').children('input').attr('readonly', 'true');
                        }
                    });
                });

                $('#ShowModal').on('click', '.resend__otp', function () {
                    var data = {};
                    if ($('#subjectexpertform-email_verified').val() != 1) {
                        var email = $('#subjectexpertform-email').val();
                        data.email = email;
                    }
        
                    if ($('#subjectexpertform-mobile_verified').val() != 1) {
                        var mobile = $('#subjectexpertform-mobileno_office').val();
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
                                SubjectExpertController.otpClock();
                            }
                            if (data.status == 0) {
                                alert(data.message);
                            }
                        }
                    });        
                });
            });
        };

        function addSubjectExpert(subjectExpertData) {
            if (jQuery.isEmptyObject(subjectExpertData)) {
                return;
            }
            $.ajax({
                url: '/subject-expert/add-subject-expert',
                method: 'post',
                data: subjectExpertData,
                success: function (data) {
                    if (data.status == 2) {
                        window.location = baseHttpPath + '/subject-expert/other-details';
                    }
                    if (data.status == 1) {
                        bootbox.alert(data.message);
                    }
                    if (data.status == 0) {
                        bootbox.alert(data.message);
                    }
                    if (data.status == 3) {
                        bootbox.alert(data.message);
                        $('#subjectexpertform-email_verified').val(0);
                        $('#subjectexpertform-mobile_verified').val(0);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                },
            });
        };
    };   

    return {
        init: function () {
            attachEvents();
            
        }
    };
}(jQuery));