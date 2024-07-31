var ReportController = (function ($) {
    return {
        summary: function () {
            ReportController.Summary.init();
        },
        getState: function () {
            $('#publicexamsearch-regional_code').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCode = (elem.val()).toString();
                if (regionalCode === "") {
                    $(".district,.state").val('');
                    $(".district,.state").trigger("chosen:updated");
                    return;
                }
                var encryptedregionalCode = CryptoJS.AES.encrypt(regionalCode, encriptionKey).toString();
                $.ajax({type: 'post',
                    url: baseHttpPath + '/common/location/get-state',
                    dataType: 'json',
                    data: {regionalCode: encryptedregionalCode, _csrf: yii.getCsrfToken()},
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
        getDistrict: function () { 
            $('.state').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var statecode = (elem.val()).toString();
                if (statecode === "") {
                    $(".district").val('');
                    $(".district").trigger("chosen:updated");
                    return;
                }
                var encryptedstatecode = CryptoJS.AES.encrypt(statecode, encriptionKey).toString();
                $.ajax({type: 'post',
                    url: baseHttpPath + '/common/location/get-district',
                    dataType: 'json',
                    data: {statecode: encryptedstatecode, _csrf: yii.getCsrfToken()},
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
//                        $.fn.showScreenLoader();
                    },
                    complete: function (jqXHR, textStatus) {
                        $.fn.hideScreenLoader();
                    }
                });
            });
        },
        
        showSubjectReportData : function () {
            $('.report-of').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var reportType = elem.val();
                $('.subject-filters').css('display', 'none');
                $('.selection-type').css('display', 'block');
                if(reportType == 'subject'){
                  $('.subject-filters').css('display', 'block');  
                $('.selection-type').css('display', 'none');
                }
            });
        },
        
        getSubject : function () {
            $('.course-type').on('change', function (e){
                e.preventDefault();
                var elem = $(this);
                var courseType = (elem.val()).toString();

                var encryptedcourseType = CryptoJS.AES.encrypt(courseType, encriptionKey).toString();
                $.ajax({type: 'post',
                    url: baseHttpPath + '/report/student-reports/get-subjects',
                    data: {courseCode: encryptedcourseType, _csrf: yii.getCsrfToken()},
                    success: function (data) {
                        if (data != "") {
                            $(".subject").html(data);
                            $(".subject").trigger("chosen:updated");
                        }
                    },
                    
                });
            });
        },

        getSubjectCodeForAttendanceReport: function() {
            $('.course_code,js-examDate').on('change', function (){
                var elem = $('.course_code');
                var courseCode = elem.val();
                if (typeof courseCode === "undefined" || courseCode === "") {
                    return;
                }

                var exam_center_code = elem.data('exam-center-code');
                var exam_date = elem.data('exam-date');
                var examDateSelected = $('.js-examDate').val();

                if (typeof exam_center_code === "undefined" || exam_center_code === "" ) {
                    return;
                }

                if(typeof examDateSelected != 'undefined' && examDateSelected != ''){
                    exam_date = examDateSelected;
                }

                if (typeof exam_date === "undefined" || exam_date === "" ) {
                    return;
                }

                var postData = {
                    courseCode: courseCode, 
                    exam_center_code: exam_center_code, 
                    exam_date: exam_date, 
                    _csrf: yii.getCsrfToken()
                };

                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/report/ode/get-subject-code',
                    dataType: 'json',
                    data: postData,
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.subject_code').html(data.template);
                            $(".subject_code").trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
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
    };
}(jQuery));

ReportController.Summary = (function ($) {
    var attachEvents = function () {
        ReportController.getState();
        ReportController.getDistrict();
        ReportController.showSubjectReportData();
        ReportController.getSubject();
        ReportController.getSubjectCodeForAttendanceReport();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));