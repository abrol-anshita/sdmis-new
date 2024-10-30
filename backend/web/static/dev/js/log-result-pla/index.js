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
                var guid = elem.data('guid');
                var action = elem.data('action');
                var color = 'blue';
                
                if (action == '1') {
                    color = 'blue';
                    $('#modalTitleMsg').html('Approve');
                } else if(action == '2') {
                    color = 'red';
                    $('#modalTitleMsg').html('Reject');
                } else {
                    alert('Not a valid action');
                    return;
                }
                // $('#scStatusNew').html(elem.data('newstatus'));
                // $('#scReasonNew').html(elem.data('statusreason'));
                // $('#scReasonNew, #scStatusNew, #modalTitleMsg').css('color', color);
               
                if(typeof guid === "undefined" || guid === "") {
                    return;
                }
                $('#statusUpdateResultPlaActionModal').modal('show');
                var init = 0;
               // $('.comments').val('Student E-Service approved');
                $('#statusUpdateResultPlaActionModal').find('.confirmStatusUpdateRequest').off().on('click', function () {
                    var rejectReason, message;
                    if (action == 2) {
                        rejectReason = $('#rejectReason').val();
                        if (typeof rejectReason === undefined || rejectReason == '') {
                            alert('Please select valid reject reason');
                            return;
                        }
                        message = $('#statusUpdateResultPlaActionModal').find('.comments').val();
                        if (rejectReason == 4 && (message === undefined || message == '')) {
                            alert('Please select enter valid comments for rejection');
                            return;
                        }
                        message = rejectReason + message;
                    }
                    
                    var url = baseHttpPath + '/log-pla-result/update-status';
                    $.ajax({
                        type: 'POST',
                        url: url,
                        dataType: 'json',
                        data: {guid: guid, message : message, status: action, _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    window.location.reload();
                                    $.fn.ShowFlashMessages({
                                        type: 'success',
                                        message: 'Study Center Status changed successfully'
                                    });
                                } else {
                                    // bootbox.dialog({
                                    //     title: "Confirm",
                                    //     message: 'Study Center cannot be made inactive, need to shift students. Do you want to shift the students right now?',
                                    //     className: "modal__wrapper",
                                    //     buttons: {
                                    //         ok: {
                                    //             label: 'No',
                                    //             className: 'button red small',
                                    //             callback: function(){
                                    //                 var url = baseHttpPath + '/study-center/active-inactive-study-center?guid='+guid
                                    //                 window.location.href = url;
                                    //             }
                                    //         },
                                    //         confirm: {
                                    //             label: 'Yes',
                                    //             className: 'button blue small',
                                    //             callback: function (result) {
                                    //                 var url = baseHttpPath + '/study-center/shift-students?studyCenter='+guid
                                    //                 window.location.href = url;
                                    //             }
                                    //         },
                                    //         cancel: {
                                    //             label: 'Cancel',
                                    //             className: 'button grey small'
                                    //         } 
                                    //     },
                                    // });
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
    };
}(jQuery));

LogResultPlaController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        LogResultPlaController.updateLogResultPlaStatus();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));
