var AdminExamCenterController = (function ($) {
    return {
        summary: function () {
            AdminExamCenterController.Summary.init();
        },
        getGuid: function() {
          return $('.exam--center-block').data('guid');  
        },
        pagination: function (){ 
            $('.exam_center__dashboard').on('click', '.arrow-prev,.arrow-next', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var date = $(elem).attr('data-date');
                
                var guid = AdminExamCenterController.getGuid();
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                
                if (typeof date === 'undefined' || date === '') {
                    return;
                }
                var action = (elem.hasClass('arrow-prev')) ? 'pervious' : 'next';
                
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath+'/exam-center/calendar?guid='+guid,
                    dataType: 'json',
                    data: {date: date, action: action, _csrf: yii.getCsrfToken()},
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
         getState: function () {
            $('.country').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var countrycode = (elem.val()).toString();
                if (countrycode === "") {
                    $(".district,.state").val('');
                    $(".district,.state").trigger("chosen:updated");
                    return;
                }
                var encryptedcountrycode = CryptoJS.AES.encrypt(countrycode, encriptionKey).toString();
                $.ajax({type: 'post',
                    url: baseHttpPath + '/loc/get-state',
                    dataType: 'json',
                    data: {countrycode: encryptedcountrycode, _csrf: yii.getCsrfToken()},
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
                    url: baseHttpPath + '/loc/get-district',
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
                    url: baseHttpPath + '/exam-center/today-exam',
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
        }
    };
}(jQuery));

AdminExamCenterController.Summary = (function ($) {
    var attachEvents = function () {
        AdminExamCenterController.getState();
        AdminExamCenterController.getDistrict();
        AdminExamCenterController.calendar();
        AdminExamCenterController.pagination();
        AdminExamCenterController.getExamCenterSubject();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));
