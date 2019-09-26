var StudentEserviceController = (function ($) {
    return {
        rejectEservice: function () {
            $('.rejectEservice').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student-eservice';
                var guid = $(this).data("guid") ;
                if (typeof guid === 'undefined' || guid === '') {
                   var guid = $(elem).closest('ul').data('guid');
                }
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
                var guid = $(this).data("guid") ;
                if (typeof guid === 'undefined' || guid === '') {
                   var guid = $(elem).closest('ul').data('guid');
                }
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
        
        reverifyEservice: function () {
            $('.reverifyEservice').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student-eservice';
                var guid = $(elem).closest('ul').data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }

                $('#eserviceModal').modal('show');
                $('.notyMessage').html('Do you really want to reverify this Eservice Request?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.comments').val('Student E-Service reverified');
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
                        url: baseHttpPath + '/' + url + '/re-verify-eservice',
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
        
        finalVerifyEservice: function () {
            $('.finalVerifyEservice').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student-eservice';
                var guid = $(elem).closest('ul').data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }

                $('#eserviceModal').modal('show');
                $('.notyMessage').html('Do you really want to finally verify this Eservice Request?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.comments').val('Student E-Service finally verified');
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
                        url: baseHttpPath + '/' + url + '/final-verify-eservice',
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
        
        forwardEservice: function () {
            $('.forwardEservice').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student-eservice';
                var guid = $(elem).closest('ul').data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }

                $('#eserviceModal').modal('show');
                $('.notyMessage').html('Do you really want to forward this Eservice Request?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.comments').val('Student E-Service forwarded');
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
                        url: baseHttpPath + '/' + url + '/forward-eservice',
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
        
         exportReport: function(){
            $('.eservice_export').click(function (e) {
               e.preventDefault();
               var querystring = window.location.search;
               window.location =  '/student-eservice/export-eservice' + querystring;
            });
        },
        
//        forwardEvalVerifier: function () {
//            $('.forwardEvalVerifier').on('click', function (e) {
//                e.preventDefault();
//                var elem = $(this);
//                var url = 'student-eservice';
//                var guid = $(elem).closest('ul').data('guid');
//                if (typeof guid === 'undefined' || guid === '') {
//                    return;
//                }
//
//                $('#eserviceModal').modal('show');
//                $('.notyMessage').html('Do you really want to forward this Eservice Request?');
//                $(".chzn-select").chosen({width: '100%'});
//
//                var init = 0;
//                $('.comments').val('Student E-Service forwarded');
//                $('.confirmMessage').off().on('click', function () {
//                    var message = $('.comments').val();
//                    if (message === "undefined" || message === "") {
//                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
//                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
//                                '<p>Oops! Comments can not be empty.</p>' +
//                                '</div>');
//                        return;
//                    }
//
//                    $.ajax({
//                        type: 'POST',
//                        url: baseHttpPath + '/' + url + '/forward-to-eval-verifier',
//                        dataType: 'json',
//                        data: {requestGuid: guid, comments: message, _csrf: yii.getCsrfToken()},
//                        success: function (data, textStatus, jqXHR) {
//                            if (data.success == "1") {
//                                window.location = window.location;
//                            }
//                        },
//                        error: function (jqXHR, textStatus, errorThrown) {
//                            $().General_ShowErrorMessage({message: jqXHR.responseText});
//                        },
//                        beforeSend: function (jqXHR, settings) {
//                            $().showScreenLoader();
//                        },
//                        complete: function (jqXHR, textStatus) {
//                            $().hideScreenLoader();
//                        }
//                    });
//                });
//            });
//        },
//        
//        forwardEvalApprover: function () {
//            $('.forwardEvalApprover').on('click', function (e) {
//                e.preventDefault();
//                var elem = $(this);
//                var url = 'student-eservice';
//                var guid = $(elem).closest('ul').data('guid');
//                if (typeof guid === 'undefined' || guid === '') {
//                    return;
//                }
//
//                $('#eserviceModal').modal('show');
//                $('.notyMessage').html('Do you really want to forward this Eservice Request?');
//                $(".chzn-select").chosen({width: '100%'});
//
//                var init = 0;
//                $('.comments').val('Student E-Service forwarded');
//                $('.confirmMessage').off().on('click', function () {
//                    var message = $('.comments').val();
//                    if (message === "undefined" || message === "") {
//                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
//                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
//                                '<p>Oops! Comments can not be empty.</p>' +
//                                '</div>');
//                        return;
//                    }
//
//                    $.ajax({
//                        type: 'POST',
//                        url: baseHttpPath + '/' + url + '/forward-to-eval-approver',
//                        dataType: 'json',
//                        data: {requestGuid: guid, comments: message, _csrf: yii.getCsrfToken()},
//                        success: function (data, textStatus, jqXHR) {
//                            if (data.success == "1") {
//                                window.location = window.location;
//                            }
//                        },
//                        error: function (jqXHR, textStatus, errorThrown) {
//                            $().General_ShowErrorMessage({message: jqXHR.responseText});
//                        },
//                        beforeSend: function (jqXHR, settings) {
//                            $().showScreenLoader();
//                        },
//                        complete: function (jqXHR, textStatus) {
//                            $().hideScreenLoader();
//                        }
//                    });
//                });
//            });
//        },
        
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
        StudentEserviceController.exportReport();

    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

