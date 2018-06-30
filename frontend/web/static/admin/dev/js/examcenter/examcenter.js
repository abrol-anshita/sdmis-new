var ExamCenterController = (function ($) {
    return {
        summary: function () {
            ExamCenterController.Summary.init();
        },
        attendance: function () {
            ExamCenterController.Attendance.init();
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
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));