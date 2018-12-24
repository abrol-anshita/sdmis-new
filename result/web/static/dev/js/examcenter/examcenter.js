var ExamCenterController = (function ($) {
    return {
        summary: function () {
            ExamCenterController.Summary.init();
        },
        attendance: function () {
            ExamCenterController.Attendance.init();
        },
        moreActionPerform: function () {
            $('.moreActionPerform').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var action = elem.val();
                var ids = [];
                var message = 'Oops! Please select at least one table row to perform this action.';
                $.each($('.table .checkboxMessages'), function (indx, obj) {
                    if ($(obj).is(':checked')) {
                        ids.push($(obj).val());
                    }
                });

                if (ids.length <= 0) {
                    $('.moreActionPerform').val('').trigger('chosen:updated');
                    $().General_ShowErrorMessage({message: message});
                    return;
                }

                if (action === 'download-all') {
                    $.redirect(baseHttpPath + '/modules/exam-center/download-all', {ids: ids, _csrf: yii.getCsrfToken()});

                }
            });
        },
        pagination: function (){ 
            $('.exam_center__dashboard').on('click', '.arrow-prev,.arrow-next', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var date = $(elem).attr('data-date');
                
                if (typeof date === 'undefined' || date === '') {
                    return;
                }
                var action = (elem.hasClass('arrow-prev')) ? 'pervious' : 'next';
                
                
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath+'/modules/exam-center/index',
                    dataType: 'json',
                    data: {date:date, action: action, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                           $('.exam_center__dashboard').html(data.calendar);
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
        getExamCenterSubject: function () {
            $('.exam_center__dashboard').on('click', '.allocation', function (e) {
                e.preventDefault();
                var elem = $(this);
                var code = elem.data('code');
                if (typeof code === 'undefined' || code === '') {
                    return;
                }
                var date = elem.data('date');
                if (typeof date === 'undefined' || date === '') {
                    return;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/modules/exam-center/today-exam',
                    dataType: 'json',
                    data: {code: code, date: date, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.examCenterSubjects').html(data.template);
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
        getState: function () {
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
        calendar: function () {
            $(".start__date").datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
            }).on('changeDate', function (selected) {
                var startDate = new Date(selected.date.valueOf());
                $('.end__date').datepicker('setStartDate', startDate);
            }).on('clearDate', function (selected) {
                $('.end__date').datepicker('setStartDate', null);
            });

            $(".end__date").datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
            }).on('changeDate', function (selected) {
                var endDate = new Date(selected.date.valueOf());
                $('.start__date').datepicker('setEndDate', endDate);
            }).on('clearDate', function (selected) {
                $('.start__date').datepicker('setEndDate', null);
            });
        }
    };
}(jQuery));

ExamCenterController.Summary = (function ($) {
    var attachEvents = function () {
        ExamCenterController.getState();
        ExamCenterController.getDistrict();
        ExamCenterController.calendar();
        ExamCenterController.pagination();
        ExamCenterController.getExamCenterSubject();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

ExamCenterController.Attendance = (function ($) {
    var attachEvents = function () {
        
        $(".start__date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.end__date').datepicker('setStartDate', startDate);
        }).on('clearDate', function (selected) {
            $('.end__date').datepicker('setStartDate', null);
        });

        $(".end__date").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.start__date').datepicker('setEndDate', endDate);
        }).on('clearDate', function (selected) {
            $('.start__date').datepicker('setEndDate', null);
        });
        
        $(".export-csv").on('click', function(){
            $("#practicalAttendanceForm").attr('action', baseHttpPath+'/modules/exam-center/csv-attendance');
            $("#practicalAttendanceForm").find('[type="submit"]').trigger('click');
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));