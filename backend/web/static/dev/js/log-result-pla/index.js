var LogResultPlaController = (function ($) {
    return {
        createUpdate: function () {
            LogResultPlaController.CreateUpdate.init();
        },
        updateLogResultPlaStatus: function () {
            $('.updateLogResultPlaAction').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var elem = $(this);
                var id = elem.data('id');
                var action = elem.data('action');
                var color = 'blue';
                
                $('#statusUpdateResultPlaActionModal').modal('show');
                if (action == '5') {
                    color = 'blue';
                    $('#modalTitleMsg').html('Approve');
                    $('#resultDateDetails').show();
                    $('#rejectReasonDetails,#commentSection').hide();
                } else if(action == '2') {
                    color = 'red';
                    $('#modalTitleMsg').html('Reject');
                    $('#resultDateDetails').hide();
                    $('#rejectReasonDetails,#commentSection').show();
                } else {
                    bootbox.alert('Not a valid action');
                    return;
                }
                $('#scStatusNew').html(elem.data('newstatus'));
                $('#scReasonNew').html(elem.data('statusreason'));
                $('#scReasonNew, #scStatusNew, #modalTitleMsg').css('color', color);
               
                if(typeof id === "undefined" || id === "") {
                    return;
                }
                
                var init = 0;
                
                $('#statusUpdateResultPlaActionModal').find('.confirmStatusUpdateRequest').off().on('click', function () {
                    var rejectReason, rejectReasonTxt, message, resultDate;
                    if (action == 2) {
                        rejectReason = $('#rejectReason').val();
                        rejectReasonTxt = $('#rejectReason option:selected').text();
                        if (typeof rejectReason === undefined || rejectReason == '') {
                            bootbox.alert('Please select valid reject reason');
                            return;
                        }
                        message = $('#statusUpdateResultPlaActionModal').find('.comments').val();
                        if (rejectReason == 4 && (message === undefined || message == '')) {
                            bootbox.alert('Please select enter valid comments for rejection');
                            return;
                        }
                        if (message != '') {
                            message = rejectReasonTxt + ': ' + message;
                        } else {
                            message = rejectReasonTxt;
                        }
                    } else if (action == 5) {
                        resultDate = $('#resultDate').val();
                        if (resultDate == '') {
                            bootbox.alert('Please select result date');
                            return;
                        }
                    }

                    idEncrypted = CryptoJS.AES.encrypt(id.toString(), encriptionKey).toString();
                    actionEncrypted = CryptoJS.AES.encrypt(action.toString(), encriptionKey).toString();
                    messageEncrtypted = CryptoJS.AES.encrypt(message, encriptionKey).toString();
                    resultDateEncrypted = CryptoJS.AES.encrypt(resultDate, encriptionKey).toString();
                    
                    var url = baseHttpPath + '/log-pla-result/update-status';
                    $.ajax({
                        type: 'POST',
                        url: url,
                        dataType: 'json',
                        data: {id: idEncrypted, message : messageEncrtypted, status: actionEncrypted, resultDate: resultDateEncrypted, _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                            $('#statusUpdateResultPlaActionModal').modal('hide');
                            if (data.success == "1") {
                                // window.location.reload();
                                bootbox.alert('Result PLA Status changed successfully');
                            } else {
                                bootbox.alert('Error:' . data.error);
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
        bulkUpdateLogResultPlaStatus: function () {
            $('.triggerAction').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var elem = $(this);
                var action = $('.selectAction').val();
                var color = 'blue';

                var resultIds = [];
                $('.checkboxMessages:checked').each(function () {
                    resultIds.push(this.value);
                });

                if (resultIds.length <= 0) {
                    $().General_ShowErrorMessage({message: "Oops! no students selected for perform this action."});
                    return;
                }
                
                $('#statusUpdateResultPlaActionModal').modal('show');
                if (action == '5') {
                    color = 'blue';
                    $('#modalTitleMsg').html('Approve');
                    $('#resultDateDetails').show();
                    $('#rejectReasonDetails,#commentSection').hide();
                } else if(action == '2') {
                    color = 'red';
                    $('#modalTitleMsg').html('Reject');
                    $('#resultDateDetails').hide();
                    $('#rejectReasonDetails,#commentSection').show();
                } else {
                    bootbox.alert('Not a valid action');
                    return;
                }
                $('#scStatusNew').html(elem.data('newstatus'));
                $('#scReasonNew').html(elem.data('statusreason'));
                $('#scReasonNew, #scStatusNew, #modalTitleMsg').css('color', color);
               
                
                var init = 0;
               // $('.comments').val('Student E-Service approved');
                $('#statusUpdateResultPlaActionModal').find('.confirmStatusUpdateRequest').off().on('click', function () {
                    var rejectReason, rejectReasonTxt, message, resultDate;
                    if (action == 2) {
                        rejectReason = $('#rejectReason').val();
                        rejectReasonTxt = $('#rejectReason option:selected').text();
                        if (typeof rejectReason === undefined || rejectReason == '') {
                            bootbox.alert('Please select valid reject reason');
                            return;
                        }
                        message = $('#statusUpdateResultPlaActionModal').find('.comments').val();
                        if (rejectReason == 4 && (message === undefined || message == '')) {
                            bootbox.alert('Please select enter valid comments for rejection');
                            return;
                        }
                        if (message != '') {
                            message = rejectReasonTxt + ': ' + message;
                        } else {
                            message = rejectReasonTxt;
                        }
                    } else if (action == 5) {
                        resultDate = $('#resultDate').val();
                        if (resultDate == '') {
                            bootbox.alert('Please select result date');
                            return;
                        }
                    }
                    resultIdsEncrypted = CryptoJS.AES.encrypt(resultIds.toString(), encriptionKey).toString();
                    actionEncrypted = CryptoJS.AES.encrypt(action, encriptionKey).toString();
                    messageEncrtypted = CryptoJS.AES.encrypt(message, encriptionKey).toString();
                    resultDateEncrypted = CryptoJS.AES.encrypt(resultDate, encriptionKey).toString();
                    
                    var url = baseHttpPath + '/log-pla-result/update-status';
                    $.ajax({
                        type: 'POST',
                        url: url,
                        dataType: 'json',
                        data: {id: resultIdsEncrypted, message : messageEncrtypted, status: actionEncrypted,resultDate: resultDateEncrypted, _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                            $('#statusUpdateResultPlaActionModal').modal('hide');
                            if (data.success == "1") {
                                bootbox.alert('Result PLA Status changed successfully');
                            } else {
                                bootbox.alert('Error:' . data.error);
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
        updateLogResultPlaStatusAll: function () {
            $('.updateLogResultPlaAllAction').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var elem = $(this);
                var id = elem.data('id');
                var examYear = elem.data('examyear');
                var examMonth = elem.data('exammonth');
                var examDate = elem.data('examdate');
                var state = elem.data('state');
                var district = elem.data('district');
                var action = elem.data('action');
                var color = 'blue';
                
                $('#statusUpdateResultPlaActionModal').modal('show');
                if (action == '5') {
                    color = 'blue';
                    $('#modalTitleMsg').html('Approve');
                    $('#resultDateDetails').show();
                    $('#rejectReasonDetails,#commentSection').hide();
                } else if(action == '2') {
                    color = 'red';
                    $('#modalTitleMsg').html('Reject');
                    $('#resultDateDetails').hide();
                    $('#rejectReasonDetails,#commentSection').show();
                } else {
                    bootbox.alert('Not a valid action');
                    return;
                }
                $('#scStatusNew').html(elem.data('newstatus'));
                $('#scReasonNew').html(elem.data('statusreason'));
                $('#scReasonNew, #scStatusNew, #modalTitleMsg').css('color', color);
               
                if(typeof id === "undefined" || id === "") {
                    // return;
                }
                
                var init = 0;
               // $('.comments').val('Student E-Service approved');
                $('#statusUpdateResultPlaActionModal').find('.confirmStatusUpdateRequest').off().on('click', function () {
                    var rejectReason, rejectReasonTxt, message, resultDate;
                    if (action == 2) {
                        rejectReason = $('#rejectReason').val();
                        rejectReasonTxt = $('#rejectReason option:selected').text();
                        if (typeof rejectReason === undefined || rejectReason == '') {
                            bootbox.alert('Please select valid reject reason');
                            return;
                        }
                        message = $('#statusUpdateResultPlaActionModal').find('.comments').val();
                        if (rejectReason == 4 && (message === undefined || message == '')) {
                            bootbox.alert('Please select enter valid comments for rejection');
                            return;
                        }
                        if (message != '') {
                            message = rejectReasonTxt + ': ' + message;
                        } else {
                            message = rejectReasonTxt;
                        }
                    } else if (action == 5) {
                        resultDate = $('#resultDate').val();
                        if (resultDate == '') {
                            bootbox.alert('Please select result date');
                            return;
                        }
                    }

                    examYearEncrypted = CryptoJS.AES.encrypt(examYear.toString(), encriptionKey).toString();
                    examMonthEncrypted = CryptoJS.AES.encrypt(examMonth.toString(), encriptionKey).toString();
                    examDateEncrypted = CryptoJS.AES.encrypt(examDate.toString(), encriptionKey).toString();
                    stateEncrypted = CryptoJS.AES.encrypt(state.toString(), encriptionKey).toString();
                    districtEncrypted = CryptoJS.AES.encrypt(district.toString(), encriptionKey).toString();
                    actionEncrypted = CryptoJS.AES.encrypt(action.toString(), encriptionKey).toString();
                    messageEncrtypted = CryptoJS.AES.encrypt(message, encriptionKey).toString();
                    resultDateEncrypted = CryptoJS.AES.encrypt(resultDate, encriptionKey).toString();
                    
                    var url = baseHttpPath + '/log-pla-result/update-status-all';
                    $.ajax({
                        type: 'POST',
                        url: url,
                        dataType: 'json',
                        data: {examYear: examYearEncrypted, examMonth: examMonthEncrypted, examDate: examDateEncrypted, state: stateEncrypted, district: districtEncrypted, message : messageEncrtypted, status: actionEncrypted, resultDate: resultDateEncrypted, _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                            $('#statusUpdateResultPlaActionModal').modal('hide');
                            if (data.success == "1") {
                                // window.location.reload();
                                bootbox.alert('Result PLA Status changed successfully');
                            } else {
                                bootbox.alert('Error:' . data.error);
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
        getDropdownData: function(params, ele) {
            $.ajax({
                type: 'POST',
                url: baseHttpPath + '/log-pla-result/get-dropdown-data',
                dataType: 'json',
                data: params,
                // data: {examYear: examYearEncrypted, examMonth: examMonthEncrypted, examDate: examDateEncrypted, state: stateEncrypted, district: districtEncrypted, message : messageEncrtypted, status: actionEncrypted, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        ele.html(data.template);
                        ele.trigger("chosen:updated");
                    } else {
                        bootbox.alert('Error:' . data.error);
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
        },
    };
}(jQuery));

LogResultPlaController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        $('#resultDate').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
        LogResultPlaController.updateLogResultPlaStatus();
        LogResultPlaController.bulkUpdateLogResultPlaStatus();
        LogResultPlaController.updateLogResultPlaStatusAll();
        $('#logplaresultapisearch-exam_year').change(function(){
            var examYear = $(this).val();
            if (examYear != '') {
                LogResultPlaController.getDropdownData({'type':'examMonth', 'examYear': examYear, _csrf: yii.getCsrfToken()}, $('#logplaresultapisearch-exam_month'));
            }
        });
        $('#logplaresultapisearch-exam_month').change(function(){
            console.log('called');
            var examYear = $('#logplaresultapisearch-exam_year').val();
            var examMonth = $(this).val();
            if (examYear != '' && examMonth != '') {
                LogResultPlaController.getDropdownData({'type':'examDate', 'examYear': examYear, 'examMonth': examMonth, _csrf: yii.getCsrfToken()}, $('#logplaresultapisearch-exam_date'));
            }
        });
        
        $('#logplaresultapisearch-exam_date').change(function(){
            var examYear = $('#logplaresultapisearch-exam_year').val();
            var examMonth = $('#logplaresultapisearch-exam_month').val();
            var examDate = $(this).val();
            if (examYear != '' && examMonth != '' && examDate != '') {
                LogResultPlaController.getDropdownData({'type':'state', 'examYear': examYear, 'examMonth': examMonth, 'examDate': examDate, _csrf: yii.getCsrfToken()}, $('#logplaresultapisearch-state'));
            }
        });

        $('#logplaresultapisearch-state').change(function(){
            var examYear = $('#logplaresultapisearch-exam_year').val();
            var examMonth = $('#logplaresultapisearch-exam_month').val();
            var examDate = $('#logplaresultapisearch-exam_date').val();
            var state = $(this).val();
            if (examYear != '' && examMonth != '' && examDate != '' && state != '') {
                LogResultPlaController.getDropdownData({'type':'district', 'examYear': examYear, 'examMonth': examMonth, 'examDate': examDate, 'state': state, _csrf: yii.getCsrfToken()}, $('#logplaresultapisearch-district'));
            }
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));
