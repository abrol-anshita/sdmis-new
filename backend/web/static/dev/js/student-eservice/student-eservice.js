var StudentEserviceController = (function($) {
    return {
        rejectEservice: function() {
            $('.rejectEservice').on('click', function(e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student-eservice';
                var guid = $(this).data("guid");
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
                $('.confirmMessage').off().on('click', function() {
                    var message = $('.comments').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }
                    var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                    var encryptedMessage = CryptoJS.AES.encrypt(message, encriptionKey).toString();
                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/reject-eservice',
                        dataType: 'json',
                        data: {requestGuid: encryptedguid, reason: encryptedMessage, _csrf: yii.getCsrfToken()},
                        success: function(data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $().General_ShowErrorMessage({message: jqXHR.responseText});
                        },
                        beforeSend: function(jqXHR, settings) {
                            $().showScreenLoader();
                        },
                        complete: function(jqXHR, textStatus) {
                            $().hideScreenLoader();
                        }
                    });
                });
            });
        },
        forwardToComputerUnitEservice: function() {
            $('.forwardToComputerUnit').on('click', function(e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student-eservice';
                var guid = $(this).data("guid");
                if (typeof guid === 'undefined' || guid === '') {
                    var guid = $(elem).closest('ul').data('guid');
                }
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }

                $('#eserviceModal').modal('show');
                $('.notyMessage').html('Do you really want to forward this Eservice Request to Computer Unit?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.comments').val('Student E-Service Forward to Computer Unit');
                $('.confirmMessage').off().on('click', function() {
                    var message = $('.comments').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }

                    var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                    var encryptedMessage = CryptoJS.AES.encrypt(message, encriptionKey).toString();
                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/forward-to-computer-unit-eservice',
                        dataType: 'json',
                        data: {requestGuid: encryptedguid, reason: encryptedMessage, _csrf: yii.getCsrfToken()},
                        success: function(data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $().General_ShowErrorMessage({message: jqXHR.responseText});
                        },
                        beforeSend: function(jqXHR, settings) {
                            $().showScreenLoader();
                        },
                        complete: function(jqXHR, textStatus) {
                            $().hideScreenLoader();
                        }
                    });
                });
            });
        },
        markMastername: function() {
            $('.markMastername').on('click', function(e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student-eservice';
                var guid = $(this).data("guid");
                var name = $(this).data("name");
                if (typeof guid === 'undefined' || guid === '') {
                    var guid = $(elem).closest('ul').data('guid');
                }
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                    
                bootbox.confirm({
                        title: "Confirm",
                        message: 'Master name - '+ name +' exists . Do you really want to mark Master Name exist?',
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
                        callback: function(result) {
                            if (result == true) {
                                var url = baseHttpPath + '/student-eservice/mark-mastername';
//                        if(isMakerRole) {
//                            url = baseHttpPath + '/ondemand/maker/bulk-confirm-admission'
//                        }

                                $.ajax({
                                    type: 'POST',
                                    url: url,
                                    dataType: 'json',
                                    data: {requestGuid: encryptedguid, _csrf: yii.getCsrfToken()},
                                    success: function(data, textStatus, jqXHR) {
                                        if (data.success == "1") {
                                            
                                            $.fn.General_ShowErrorMessage({
                                                title: 'Message',
                                                message: 'Marked successfully.',
                                                eventCallback: function() {
                                                    window.location = window.location;
                                                }
                                            });
                                            
                                        }
                                    },
                                    error: function(jqXHR, textStatus, errorThrown) {
                                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                                    },
                                    beforeSend: function(jqXHR, settings) {
                                        $().showScreenLoader();
                                    },
                                    complete: function(jqXHR, textStatus) {
                                        $().hideScreenLoader();
                                    }
                                });
                            }
                        }
                    });
            });
        },
         
        checkEserviceSuspension: function() {
            $('.checkEserviceSuspension').on('click', function(e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student-eservice';
                var guid = $(this).data("guid");
                var name = $(this).data("name");
                if (typeof guid === 'undefined' || guid === '') {
                    var guid = $(elem).closest('ul').data('guid');
                }
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                if(name != ''){
                    bootbox.alert('Eservice will be suspended as Master Name ' + name + 'already exists');
                }else{
                     bootbox.alert('No Suspension');
                }
                
            });
        },            
                    
        toPendingEservice: function() {
            $('.toPending').on('click', function(e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student-eservice';
                var guid = $(this).data("guid");
                if (typeof guid === 'undefined' || guid === '') {
                    var guid = $(elem).closest('ul').data('guid');
                }
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }

                $('#eserviceModal').modal('show');
                $('.notyMessage').html('Do you really want to move this eservice request to pending?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.comments').val('Student eservice request to pending');
                $('.confirmMessage').off().on('click', function() {
                    var message = $('.comments').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }
                    var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                    var encryptedMessage = CryptoJS.AES.encrypt(message, encriptionKey).toString();
                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/move-to-pending',
                        dataType: 'json',
                        data: {requestGuid: encryptedguid, reason: encryptedMessage, _csrf: yii.getCsrfToken()},
                        success: function(data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $().General_ShowErrorMessage({message: jqXHR.responseText});
                        },
                        beforeSend: function(jqXHR, settings) {
                            $().showScreenLoader();
                        },
                        complete: function(jqXHR, textStatus) {
                            $().hideScreenLoader();
                        }
                    });
                });
            });
        },
        confirmEservice: function() {
            $('.confirmEservice').on('click', function(e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student-eservice';
                var guid = $(this).data("guid");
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
                $('.confirmMessage').off().on('click', function() {
                    var message = $('.comments').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }
                    var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                    var encryptedMessage = CryptoJS.AES.encrypt(message, encriptionKey).toString();

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/approve-eservice',
                        dataType: 'json',
                        data: {requestGuid: encryptedguid, comments: encryptedMessage, _csrf: yii.getCsrfToken()},
                        success: function(data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $().General_ShowErrorMessage({message: jqXHR.responseText});
                        },
                        beforeSend: function(jqXHR, settings) {
                            $().showScreenLoader();
                        },
                        complete: function(jqXHR, textStatus) {
                            $().hideScreenLoader();
                        }
                    });
                });
            });
        },
        verifyEservice: function() {
            $('.verifyEservice').on('click', function(e) {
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
                $('.confirmMessage').off().on('click', function() {
                    var message = $('.comments').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }
                    var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                    var encryptedMessage = CryptoJS.AES.encrypt(message, encriptionKey).toString();
                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/verify-eservice',
                        dataType: 'json',
                        data: {requestGuid: encryptedguid, comments: encryptedMessage, _csrf: yii.getCsrfToken()},
                        success: function(data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $().General_ShowErrorMessage({message: jqXHR.responseText});
                        },
                        beforeSend: function(jqXHR, settings) {
                            $().showScreenLoader();
                        },
                        complete: function(jqXHR, textStatus) {
                            $().hideScreenLoader();
                        }
                    });
                });
            });
        },
        reverifyEservice: function() {
            $('.reverifyEservice').on('click', function(e) {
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
                $('.confirmMessage').off().on('click', function() {
                    var message = $('.comments').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }

                    var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                    var encryptedMessage = CryptoJS.AES.encrypt(message, encriptionKey).toString();

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/re-verify-eservice',
                        dataType: 'json',
                        data: {requestGuid: encryptedguid, comments: encryptedMessage, _csrf: yii.getCsrfToken()},
                        success: function(data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $().General_ShowErrorMessage({message: jqXHR.responseText});
                        },
                        beforeSend: function(jqXHR, settings) {
                            $().showScreenLoader();
                        },
                        complete: function(jqXHR, textStatus) {
                            $().hideScreenLoader();
                        }
                    });
                });
            });
        },
        finalVerifyEservice: function() {
            $('.finalVerifyEservice').on('click', function(e) {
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
                $('.confirmMessage').off().on('click', function() {
                    var message = $('.comments').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }

                    var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                    var encryptedMessage = CryptoJS.AES.encrypt(message, encriptionKey).toString();

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/final-verify-eservice',
                        dataType: 'json',
                        data: {requestGuid: encryptedguid, comments: encryptedMessage, _csrf: yii.getCsrfToken()},
                        success: function(data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $().General_ShowErrorMessage({message: jqXHR.responseText});
                        },
                        beforeSend: function(jqXHR, settings) {
                            $().showScreenLoader();
                        },
                        complete: function(jqXHR, textStatus) {
                            $().hideScreenLoader();
                        }
                    });
                });
            });
        },
        forwardEservice: function() {
            $('.forwardEservice').on('click', function(e) {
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
                $('.confirmMessage').off().on('click', function() {
                    var message = $('.comments').val();
                    if (message === "undefined" || message === "") {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Comments can not be empty.</p>' +
                                '</div>');
                        return;
                    }

                    var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                    var encryptedMessage = CryptoJS.AES.encrypt(message, encriptionKey).toString();

                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/forward-eservice',
                        dataType: 'json',
                        data: {requestGuid: encryptedguid, comments: encryptedMessage, _csrf: yii.getCsrfToken()},
                        success: function(data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                window.location = window.location;
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $().General_ShowErrorMessage({message: jqXHR.responseText});
                        },
                        beforeSend: function(jqXHR, settings) {
                            $().showScreenLoader();
                        },
                        complete: function(jqXHR, textStatus) {
                            $().hideScreenLoader();
                        }
                    });
                });
            });
        },
        exportReport: function() {
            $('.eservice_export').click(function(e) {
                e.preventDefault();
                var querystring = window.location.search;
                window.location = '/student-eservice/export-eservice' + querystring;
            });
        },
        
       exportAddressReport: function() {
            $('.eservice_address_export').click(function(e) {
                e.preventDefault();
                var querystring = window.location.search;
                if(querystring == null || querystring == '' ){
                    alert("Search Records first");
                }
                var arr = ['2','4','5'];
                var eservice_id = $('#studenteservicesearch-eservice_id').val();
                if(arr.indexOf(eservice_id) ){
                    
                    window.location = '/student-eservice/export-address-eservice' + querystring;
                }
                else{
                    alert("Choose document eservices");
                }
               
               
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

        bulkApprove: function(students, isMakerRole) {
            $('.triggerAction').on('click', function(e) {
                e.preventDefault();
                var elem = $(this);
                var students = [];
                $('.checkboxMessages:checked').each(function() {
                    students.push(this.value);
                });

//            var oldStudyCenter = $("#studycentershiftsearch-study_center_id").val();
//            if (oldStudyCenter === "undefined" || oldStudyCenter === "") {
//                $().General_ShowErrorMessage({message: "Oops! No study Center selected"});
//                return;
//            }
                if (students.length <= 0) {
                    $().General_ShowErrorMessage({message: "Oops! no students selected for perform this action."});
                    return;
                }

                var role = $('.selectAction').data('role');
                var isMaker = (role === 'maker') ? 1 : 0;

                var selected = $('.selectAction :selected').val();
                if (selected === 'approve') {
                    bootbox.confirm({
                        title: "Confirm",
                        message: 'Do you really want to approve the eservice of selected students?',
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
                        callback: function(result) {
                            if (result == true) {
                                var url = baseHttpPath + '/student-eservice/bulk-approve';
//                        if(isMakerRole) {
//                            url = baseHttpPath + '/ondemand/maker/bulk-confirm-admission'
//                        }

                                $.ajax({
                                    type: 'POST',
                                    url: url,
                                    dataType: 'json',
                                    data: {students: students, _csrf: yii.getCsrfToken()},
                                    success: function(data, textStatus, jqXHR) {
                                        if (data.success == "1") {
                                            if (data.failedMessages.length <= 0) {
                                                $.fn.General_ShowErrorMessage({
                                                    title: 'Message',
                                                    message: 'Student(s) Approved successfully.',
                                                    eventCallback: function() {
                                                        window.location = window.location;
                                                    }
                                                });
                                            } else {
                                                var messages = 'Some Student(s) cant be approved .</br>Their approval raise error below. </br>';
                                                for (var i in data.failedMessages) {
                                                    messages += data.failedMessages[i] + '</br>';
                                                }
                                                $.fn.General_ShowErrorMessage({
                                                    title: 'Alert',
                                                    message: messages,
                                                    eventCallback: function() {
                                                        window.location = window.location;
                                                    }
                                                });
                                            }
                                        }
                                    },
                                    error: function(jqXHR, textStatus, errorThrown) {
                                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                                    },
                                    beforeSend: function(jqXHR, settings) {
                                        $().showScreenLoader();
                                    },
                                    complete: function(jqXHR, textStatus) {
                                        $().hideScreenLoader();
                                    }
                                });
                            }
                        }
                    });
                    return;
                }
                else if (selected === 'reject') {
                    StudentEserviceController.bulkReject(students);
                }
                else if (selected === 'sendMessage') {
                    StudentEserviceController.sendMessage(students);
                }
                else if (selected === 'sendEmail') {
                    StudentEserviceController.sendEmail(students);
                }
                else if (selected === 'exportAddress') {
                    StudentEserviceController.exportAddress(students);
                }

            });


        },
        bulkReject: function(students) {

            var message = '<div class="form-group has-margin-top-20">' +
                    '<textarea class="form-conrol message" placeholder="Write a reason..."></textarea>' +
                    '</div>';

            bootbox.confirm({
                title: "Reject Eservice",
                message: message,
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Send',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button grey small'
                    }
                },
                callback: function(result) {
                    if (result == true) {

                        var message = $('.message').val();
                        if (typeof message === "undefined" || message === "") {
                            $().General_ShowErrorMessage({message: "Sorry, Message cannot be empty."});
                            return;
                        }
                        //var url = baseHttpPath + '/student-eservice/bulk-approve';
                        $.ajax({
                            type: 'POST',
                            url: baseHttpPath + '/student-eservice/bulk-reject',
                            dataType: 'json',
                            data: {students: students, message: message, _csrf: yii.getCsrfToken()},
                            success: function(data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                   if (data.failedMessages.length <= 0) {
                                                $.fn.General_ShowErrorMessage({
                                                    title: 'Message',
                                                    message: 'Student Eservice(s) Rejected successfully.',
                                                    eventCallback: function() {
                                                        window.location = window.location;
                                                    }
                                                });
                                            } else {
                                                var messages = 'Some Student(s) cant be rejected .</br>Their rejection raise error below. </br>';
                                                for (var i in data.failedMessages) {
                                                    messages += data.failedMessages[i] + '</br>';
                                                }
                                                $.fn.General_ShowErrorMessage({
                                                    title: 'Alert',
                                                    message: messages,
                                                    eventCallback: function() {
                                                        window.location = window.location;
                                                    }
                                                });
                                            }
                                        }
                                },
                            
                            error: function(jqXHR, textStatus, errorThrown) {
                                $().General_ShowErrorMessage({message: jqXHR.responseText});
                            },
                            beforeSend: function(jqXHR, settings) {
                                $().showScreenLoader();
                            },
                            complete: function(jqXHR, textStatus) {
                                setTimeout(function() {
                                    $(".table__structure-scrollable .scrolling").getNiceScroll().resize().show();
                                    $().hideScreenLoader();
                                }, 500);
                            }
                        });
                    }
                }
            });
        },
        sendMessage: function(students) {

            var message = '<div class="form-group has-margin-top-20">' +
                    '<textarea class="form-conrol message" placeholder="Write a message..."></textarea>' +
                    '</div>';

            bootbox.confirm({
                title: "Send Message",
                message: message,
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Send',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button grey small'
                    }
                },
                callback: function(result) {
                    if (result == true) {

                        var message = $('.message').val();
                        if (typeof message === "undefined" || message === "") {
                            $().General_ShowErrorMessage({message: "Sorry, Message cannot be empty."});
                            return;
                        }
                        messageLenght = $('.message').val().length;
                        if(messageLenght > 90) {
                            $().General_ShowErrorMessage({message: "Sorry, Message cannot be more then 90 characters."}); 
                            return;
                        }

                        $.ajax({
                            type: 'POST',
                            url: baseHttpPath + '/student-eservice/send-message',
                            dataType: 'json',
                            data: {students: students, message: message, _csrf: yii.getCsrfToken()},
                            success: function(data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    StudentEserviceController.uncheckAllStudent();
                                    $(".selectAction").val('').trigger("liszt:updated");

                                    $.fn.ShowFlashMessages({
                                        type: 'success',
                                        message: "Message(s) sent successfully."
                                    });
                                    // window.location = window.location;
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                $().General_ShowErrorMessage({message: jqXHR.responseText});
                            },
                            beforeSend: function(jqXHR, settings) {
                                $().showScreenLoader();
                            },
                            complete: function(jqXHR, textStatus) {
                                setTimeout(function() {
                                    $(".table__structure-scrollable .scrolling").getNiceScroll().resize().show();
                                    $().hideScreenLoader();
                                }, 500);
                            }
                        });
                    }
                }
            });
        },
        uncheckAllStudent: function() {
            $('.select-on-check-all').prop('checked', false);
            $.each($('.checkboxMessages'), function(index, obj) {
                $(obj).prop('checked', false);
            });
        },
        sendEmail: function(students) {

            var message =
                    '<div class="form-group has-margin-top-20">' +
                    '<input type="text" class="form-conrol subject" placeholder="Email Subject"></input>' +
                    '</div>' +
                    '<div class="form-group has-margin-top-20">' +
                    '<textarea class="form-conrol message" placeholder="Write a email body..."></textarea>' +
                    '</div>';

            bootbox.confirm({
                title: "Send Email",
                message: message,
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Send',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button grey small'
                    }
                },
                callback: function(result) {
                    if (result == true) {

                        var subject = $('.subject').val();
                        if (typeof subject === "undefined" || subject === "") {
                            $().General_ShowErrorMessage({message: "Sorry, Email subject cannot be empty."});
                            return;
                        }

                        var message = $('.message').val();
                        if (typeof message === "undefined" || message === "") {
                            $().General_ShowErrorMessage({message: "Sorry, Email message cannot be empty."});
                            return;
                        }

                        $.ajax({
                            type: 'POST',
                            url: baseHttpPath + '/student-eservice/send-email',
                            dataType: 'json',
                            data: {students: students, message: message, subject: subject, _csrf: yii.getCsrfToken()},
                            success: function(data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    StudentEserviceController.uncheckAllStudent();
                                    $(".selectAction").val('').trigger("liszt:updated");

                                    $.fn.ShowFlashMessages({
                                        type: 'success',
                                        message: "Email(s) sent successfully."
                                    });
                                    // window.location = window.location;
                                }
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                $().General_ShowErrorMessage({message: jqXHR.responseText});
                            },
                            beforeSend: function(jqXHR, settings) {
                                $().showScreenLoader();
                            },
                            complete: function(jqXHR, textStatus) {
                                setTimeout(function() {
                                    $(".table__structure-scrollable .scrolling").getNiceScroll().resize().show();
                                    $().hideScreenLoader();
                                }, 500);
                            }
                        });
                    }
                }
            });
        },
        
        fromDatePicker: function() {
            $(".from__date").datetimepicker({
                format: 'DD-MM-YYYY',
                
            }).on('changeDate', function(selected) {
                var startDate = new Date(selected.date.valueOf());
                $('.to__date').datetimepicker('setStartDate', startDate);
            }).on('clearDate', function(selected) {
                $('.to__date').datetimepicker('setStartDate', null);
            });
        },
        toDatePicker: function() {
            $(".to__date").datetimepicker({
                format: 'DD-MM-YYYY',
                
            }).on('changeDate', function(selected) {
                var endDate = new Date(selected.date.valueOf());
                $('.from__date').datetimepicker('setEndDate', endDate);
            }).on('clearDate', function(selected) {
                $('.from__date').datetimepicker('setEndDate', null);
            });
        },
        approvedFromDatePicker: function() {
            $(".approved_from__date").datetimepicker({
                format: 'DD-MM-YYYY',
                
            }).on('changeDate', function(selected) {
                var startDate = new Date(selected.date.valueOf());
                $('.approved_to__date').datetimepicker('setStartDate', startDate);
            }).on('clearDate', function(selected) {
                $('.approved_to__date').datetimepicker('setStartDate', null);
            });
        },
        approvedToDatePicker: function() {
            $(".approved_to__date").datetimepicker({
                format: 'DD-MM-YYYY',
                
            }).on('changeDate', function(selected) {
                var endDate = new Date(selected.date.valueOf());
                $('.approved_from__date').datetimepicker('setEndDate', endDate);
            }).on('clearDate', function(selected) {
                $('.approved_from__date').datetimepicker('setEndDate', null);
            });
        },
        callStudent: function() {
               
            $('.callStudent').on('click', function(e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                if(typeof guid === "undefined" || guid === "") {
                    return;
                }
                var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                    
                bootbox.confirm({
                  title: "Confirm",
                  message: 'Do you really want to call the student?',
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
                          var url = baseHttpPath + '/student-eservice/call-student';
                          $.ajax({
                              type: 'POST',
                              url: url,
                              dataType: 'json',
                              data: {guid: encryptedguid, _csrf: yii.getCsrfToken()},
                              success: function (data, textStatus, jqXHR) {
                                      if (data.success == "1") {
                                          $.fn.ShowFlashMessages({
                                              type: 'success',
                                              message: 'Call Dialing.'
                                          });
                                      } else {
                                          $.fn.ShowFlashMessages({
                                              type: 'error',
                                              message: 'Call could not be initiated'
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
          }
        
        
    };
}(jQuery));

StudentEserviceController.CreateUpdate = (function($) {
    var attachEvents = function() {
         StudentEserviceController.exportAddressReport();
        //StudentEserviceController.fromDatePicker();
        //StudentEserviceController.toDatePicker();
        StudentEserviceController.exportReport();
        StudentEserviceController.callStudent();
       

//        $('.triggerAction').on('click', function(e) {
//            alert('click');
//            e.preventDefault();
//            var elem = $(this);
//            var students = [];
//            $('.checkboxMessages:checked').each(function() {
//                students.push(this.value);
//            });
//            alert(students);
//
////            var oldStudyCenter = $("#studycentershiftsearch-study_center_id").val();
////            if (oldStudyCenter === "undefined" || oldStudyCenter === "") {
////                $().General_ShowErrorMessage({message: "Oops! No study Center selected"});
////                return;
////            }
//            if (students.length <= 0) {
//                $().General_ShowErrorMessage({message: "Oops! no students selected to perform this action."});
//                return;
//            }
//
//            var role = $('.selectAction').data('role');
//            var isMaker = (role === 'maker') ? 1 : 0;
//
//            var selected = $('.selectAction :selected').val();
//            alert(selected);
//            if (selected === 'approve') {
//                StudentEserviceController.bulkApprove(students, isMaker);
//                return;
//            }
//            else if (selected === 'sendMessage') {
//                StudentEserviceController.sendMessage(students);
//            }
//            else if (selected === 'sendEmail') {
//                StudentEserviceController.sendEmail(students);
//            }
//
//        });

    };
    return {
        init: function() {
            attachEvents();
        }
    };
}(jQuery));

