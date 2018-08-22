var CommonStudentController = (function ($) {
    return {
        createUpdate: function () {
            CommonStudentController.CreateUpdate.init();
        },
        export: function () {
            $('.moreActionPerform').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var actionId = elem.val();
                if (actionId == 'export') {
                    var path = window.location.href;
                    var url = path.replace('index', 'export-option');
                    window.location = url;
                }
            });
        },
        exportData: function () {
            $('.exportBtn').on('click', function (e) {
                e.preventDefault();
                var checked = [];
                $.each($('.export--options'), function (indx, obj) {
                    if ($(obj).is(':checked')) {
                        checked.push($(obj).val());
                    }
                });

                var operator = '&'
                var queryString = CommonStudentController.urlQueryString();
                if (queryString.length <= 0) {
                    operator = '?'
                }
                var element = '';
                if (checked.length > 0) {
                    element = 'StudentSearch[options]='+checked.join("|");
                }
                var path = window.location.href;
                var url = path.replace('export-option', 'export');
                window.location = url;
                if (element !== "") {
                    window.location = url + operator + element;
                } else {
                    window.location = url;
                }
            });
        },
        docRequiredAdmission: function () {
            $('.docRequiredAdmission').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = $(elem).data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                var url = $(elem).closest('.action-btn').data('url');
                if (typeof url === 'undefined' || url === '') {
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/message-template/load-template',
                    dataType: 'json',
                    data: {_csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            CommonStudentController.loadDocModal(guid, url, data.template);
                            $(".chzn-select").chosen({width: '100%'});
                            var init = 0;
                            $('.messageBox').html('');
                            $('.document--reason').on('change', function () {
                                var elem = $(this);
                                if (elem.val()) {

                                    var message = '';
                                    if (init > 0) {
                                        message += '\n';
                                    }
                                    message += $(".document--reason option:selected").text();
                                    $('.messageBox').append(message);
                                    if (init <= 0) {
                                        init = 1;
                                    }
                                }
                                elem.val('').trigger('chosen:updated');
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
                       // $().hideScreenLoader();
                    }
                });
            });
        },
        rejectAdmission: function () {
            $('.rejectAdmission').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = $(elem).data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                var url = $(elem).closest('.action-btn').data('url');
                if (typeof url === 'undefined' || url === '') {
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/message-template/load-template',
                    dataType: 'json',
                    data: {_csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            CommonStudentController.loadRejectAdmissionModal(guid, url, data.template);
                            $(".chzn-select").chosen({width: '100%'});
                            var init = 0;
                            $('.messageBox').html('');
                            $('.document--reason').on('change', function () {
                                var elem = $(this);
                                if (elem.val()) {

                                    var message = '';
                                    if (init > 0) {
                                        message += '\n';
                                    }
                                    message += $(".document--reason option:selected").text();
                                    $('.messageBox').append(message);
                                    if (init <= 0) {
                                        init = 1;
                                    }
                                }
                                elem.val('').trigger('chosen:updated');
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
                        //$().hideScreenLoader();
                    }
                });
            });
        },
        loadRejectAdmissionModal: function (guid, url, template) {
            
            var reason = $('.messageBox', '#rejectAdmissionForm').val();
            if (reason === "undefined" || reason === "") {
                $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                        '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                        '<p>Oops! Reason can not be empty.</p>' +
                        '</div>');
                return;
            }
            var message = 'Do you really want to reject this admission? ' + template;
            bootbox.confirm({
                title: "Message",
                message: message,
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Yes',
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
                            url: baseHttpPath + '/' + url + '/reject-admission',
                            dataType: 'json',
                            data: {studentGuid: guid, reason: reason, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    window.location  = window.location;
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
        },
        loadDocModal: function (guid, url, template) {   
            var reason = $('.messageBox', '#rejectAdmissionForm').val();
            if (reason === "undefined" || reason === "") {
                $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                        '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                        '<p>Oops! Reason can not be empty.</p>' +
                        '</div>');
                return;
            }
            var message = 'Do you really want to send email or notification to student regarding documents? '+ template;
            bootbox.confirm({
                title: "Message",
                message: message,
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Yes',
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
                            url: baseHttpPath + '/' + url + '/notification',
                            dataType: 'json',
                            data: {studentGuid: guid, reason: reason, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    $().ShowFlashMessages({type:'success', message: "Student document required notification sent successfully."})
                                    window.scrollTo(0,0);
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
        },
        
        
        
        urlQueryString: function ()
        {
            var vars = [], hash;
            var hashes = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
            for (var i = 0; i < hashes.length; i++)
            {
                hash = hashes[i].split('=');
                vars.push(hash[0]);
                vars[hash[0]] = hash[1];
            }
            return vars;
        }
    };
}(jQuery));

CommonStudentController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        AcademicYearController.fromDatePicker();
        AcademicYearController.toDatePicker();
        
        $('.reset').on('click', function() {
             $('.chzn-select').val('').trigger('chosen:updated');
        });

        $(".exam__fromDate").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.exam__toDate').datepicker('setStartDate', startDate);
        }).on('clearDate', function (selected) {
            $('.exam__toDate').datepicker('setStartDate', null);
        });
        
        $(".exam__toDate").datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.exam__fromDate').datepicker('setEndDate', endDate);
        }).on('clearDate', function (selected) {
            $('.exam__fromDate').datepicker('setEndDate', null);
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));