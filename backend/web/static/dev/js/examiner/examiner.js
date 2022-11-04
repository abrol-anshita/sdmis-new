var ExaminerController = (function ($) {
    return {
        summary: function () {
            ExaminerController.Summary.init();
        },
        upload: function () {
            ExaminerController.Upload.init();
        },
        allocation: function () {
            $('.examinerDashboard').on('click', '.allocation', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var date = $(elem).attr('data-date');
                if (typeof date === 'undefined' || date === '') {
                    return;
                }
           
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/modules/examiner/load-exam',
                    dataType: 'json',
                    data: {date: date,  _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.dateSubjectList').html(data.template);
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
        pagination: function (){
            $('.examinerDashboard').on('click', '.arrow-prev,.arrow-next', function (e) {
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
                    url: baseHttpPath+'/modules/examiner/index',
                    dataType: 'json',
                    data: {date:date, action: action, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.examinerDashboard').html(data.calendar);
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                    },
                    complete: function (jqXHR, textStatus) {
                    }
                });
            });
        },
        updateStatus: function () {
            $('.updateExamPaper').on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === '') {
                    return;
                }

                $.ajax({
                    type: 'GET',
                    url: url,
                    dataType: 'json',
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            if (data.status == "1") {
                                elem.attr('title', 'Verified');
                                elem.removeClass('updateExamPaper');
                                elem.html("<span class='badge badge-success'><span class='title'>Verified</span> <i class='fa fa-spin fa-spinner spinner'></i></span>");
                            } else {
                                elem.attr('title', 'Pending');
                                elem.html("<span class='badge badge-danger'><span class='title'>Pending</span> <i class='fa fa-spin fa-spinner spinner'></i></span>");
                            }
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        elem.find('.badge').removeClass('badge--spins');
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                        elem.find('.badge').addClass('badge--spins');
                    },
                    complete: function (jqXHR, textStatus) {
                        elem.find('.badge').removeClass('badge--spins');
                    }
                });
            });
        }
    };
}(jQuery));

ExaminerController.Summary = (function ($) {
    var attachEvents = function () {

        ExaminerController.updateStatus();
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
                $().General_ShowErrorMessage({message: message});
                return;
            }
            
            if (action == 'download-all') {
                $.redirect(baseHttpPath + '/modules/examiner/download-all', {ids: ids, _csrf: yii.getCsrfToken()});
                return;
            }

            $.ajax({
                type: 'POST',
                url: baseHttpPath + '/modules/examiner/' + action,
                dataType: 'json',
                data: {ids: ids, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        window.location =  window.location;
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
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

ExaminerController.Upload = (function ($) {
    var attachEvents = function () {

        $('.filepicker').on('change', function (e) {
            var elem = $(this);
            var name = "";
            if (elem.val() !== "") {
                name = elem.val().split('\\').slice(-1).join('\\');
            }
            $(elem).closest('.custom-upload').find('.showFile').val(name);
        });

        $(".js-selectEaccrdatePicker").datetimepicker({
            format:'DD-MM-YYYY',
            maxDate: new Date()
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


