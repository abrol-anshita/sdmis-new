var ReportController = (function ($) {
    return {
        summary: function () {
            ReportController.Summary.init();
        },
        getState: function () {
            $('#publicexamsearch-regional_code').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCode = elem.val();
                if (regionalCode === "") {
                    $(".district,.state").val('');
                    $(".district,.state").trigger("chosen:updated");
                    return;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/common/location/get-state',
                    dataType: 'json',
                    data: {regionalCode: regionalCode, _csrf: yii.getCsrfToken()},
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
                var statecode = elem.val();
                if (statecode === "") {
                    $(".district").val('');
                    $(".district").trigger("chosen:updated");
                    return;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/common/location/get-district',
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
                var courseType = elem.val();
                $.ajax({type: 'post',
                    url: baseHttpPath + '/report/student-reports/get-subjects',
                    data: {courseCode: courseType, _csrf: yii.getCsrfToken()},
                    success: function (data) {
                        if (data != "") {
                            $(".subject").html(data);
                            $(".subject").trigger("chosen:updated");
                        }
                    },
                    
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
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));