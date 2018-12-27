var StudentEserviceController = (function ($) {
    return {
        docRequiredAdmission: function () {
            $('.docRequiredEservice').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = $(elem).closest('ul').data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }

                $('#notificationModal').modal('show');
                $('.notyMessage').html('Do you really want to send email or notification to student regarding documents?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.reason, #notificationModal').val('');
                $('.document--reason').on('change', function () {
                    var elem = $(this);
                    if (elem.val()) {
                        var message = '';
                        if (init > 0) {
                            message += '\n';
                        }
                        message += $(".document--reason option:selected").text();
                      
                        // $('.reason, #notificationModal').append(a);
                        $('.reason').val(function (i, text) {
                            return text + message;
                        });
                        if (init <= 0) {
                            init = 1;
                        }
                    }
                    elem.val('').trigger('chosen:updated');
                });

                $('.confirmMessage').off().on('click', function () {
                    var message = $('.reason').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Reason can not be empty.</p>' +
                                '</div>');
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/notification',
                        dataType: 'json',
                        data: {studentGuid: guid, reason: message, _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                $('#notificationModal').modal('hide');
                                $().ShowFlashMessages({type: 'success', message: "Student document required notification sent successfully."})
                                window.scrollTo(0, 0);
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
            });
        },
        
        rejectEservice: function () {
            $('.rejectEservice').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student-eservice';
                var guid = $(elem).closest('ul').data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }

                $('#eserviceModal').modal('show');
                $('.notyMessage').html('Do you really want to reject this Eservice Request?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.comments').val('Student E-Service rejected');
                $('.confirmMessage').off().on('click', function () {
                    var message = $('.comments').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/reject-eservice',
                        dataType: 'json',
                        data: {requestGuid: guid, reason: message, _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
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
            });
        },
        confirmEservice: function () {
            $('.confirmEservice').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student-eservice';
                var guid = $(elem).closest('ul').data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }

                $('#eserviceModal').modal('show');
                $('.notyMessage').html('Do you really want to approve this Eservice Request?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.comments').val('Student E-Service approved');
                $('.confirmMessage').off().on('click', function () {
                    var message = $('.comments').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/approve-eservice',
                        dataType: 'json',
                        data: {requestGuid: guid, comments: message, _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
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
            });
        },
        verifyEservice: function () {
            $('.verifyEservice').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student-eservice';
                var guid = $(elem).closest('ul').data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }

                $('#eserviceModal').modal('show');
                $('.notyMessage').html('Do you really want to verify this Eservice Request?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.comments').val('Student E-Service verified');
                $('.confirmMessage').off().on('click', function () {
                    var message = $('.comments').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/verify-eservice',
                        dataType: 'json',
                        data: {requestGuid: guid, comments: message, _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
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
            });
        },
        fromDatePicker: function () {
            $(".from__date").datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true
            }).on('changeDate', function (selected) {
                var startDate = new Date(selected.date.valueOf());
                $('.to__date').datepicker('setStartDate', startDate);
            }).on('clearDate', function (selected) {
                $('.to__date').datepicker('setStartDate', null);
            });
        },
        toDatePicker: function () {
            $(".to__date").datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true
            }).on('changeDate', function (selected) {
                var endDate = new Date(selected.date.valueOf());
                $('.from__date').datepicker('setEndDate', endDate);
            }).on('clearDate', function (selected) {
                $('.from__date').datepicker('setEndDate', null);
            });
        }
    };
}(jQuery));

StudentEserviceController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        StudentEserviceController.fromDatePicker();
        StudentEserviceController.toDatePicker();

    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

