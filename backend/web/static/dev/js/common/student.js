var CommonStudentController = (function ($) {
    return {
        listing: function() {
            CommonStudentController.Listing.init();
        },
        createUpdate: function () {
            CommonStudentController.CreateUpdate.init();
        },
        verifyStudentFromDigiLocker: function() {
            $('.submitStudentFromDigiLocker').click(function(){
                $(this).closest('form').find('input[name="format"]').val($(this).data('format'));
                if ($(this).data('format') == 'pdf') {
                    $(this).closest('form').submit();
                } else {
                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/student/verify-student-digi-locker',
                        data: $(this).closest('form').serialize(),
                        dataType: 'json',
                        success: function (data, textStatus, jqXHR) {
                            console.log(data);
                            if (data) {
                                if (data.success && data.success == 1) {
                                    $('#studentDigiLockerComparisonModel').html(data.modalHtml);
                                    $('#studentDigiLockerComparisonModel').modal('show');
                                } else if(data.error) {
                                    $().General_ShowErrorMessage({message: data.error});        
                                }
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
                
            });
        },
        getStudyCenter: function() {
            $('#attendancesheetsearch-regional_center_code').on('change', function (){
                var elem = $(this);
                var regionalCenterCode = elem.val();
                if (typeof regionalCenterCode === "undefined" || regionalCenterCode === "") {
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/exam/attendance-sheet/get-study-center',
                    dataType: 'json',
                    data: {regionalCenterCode: regionalCenterCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#attendancesheetsearch-study_center_code').html(data.template);
                            $("#attendancesheetsearch-study_center_code").trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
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
        changeIsConsumed: function(){
            $('.isConsumed').on('change', function (e) {
                var elem = $(this);
                var isConsumedStatus = $(this).val();
                var transactionId = elem.data('transaction_id');
                
                var  message = '<div class="form-group has-margin-top-20">'+
                    '<p class="form-conrol message"> Are you sure you want to change consumed status ?</p>'+
                '</div>';
                
                bootbox.confirm({
                    title: "Change Consumed Status",
                    message: message,
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Change',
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
                                url: baseHttpPath + '/student/change-is-consumed',
                                data: {transactionId: transactionId, isConsumedStatus: isConsumedStatus, _csrf: yii.getCsrfToken()},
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
                        }else{
                            window.location = window.location;
                        }
                    }
                });
            });
        },
        changeBlock: function(){
            $('.changeBlock').on('click', function (e) {
                var elem = $(this);
                var guid = elem.data('guid');
                var  message = '<div class="form-group has-margin-top-20">'+
                    '<p class="form-conrol message"> Are you sure you want to change the block from block 1 to block 2 ?</p>'+
                '</div>';
                bootbox.confirm({
                    title: "Change Block",
                    message: message,
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Change',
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
                                url: baseHttpPath + '/student/change-block',
                                data: {guid: guid, _csrf: yii.getCsrfToken()},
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
                        }
                    }
                });
            });
        },
        changeStudyCenter: function () {
            $('.regionalCenter').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCenterCode = elem.val();
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/get-study-center',
                    dataType: 'json',
                    data: {regionalCenterCode: regionalCenterCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.dropdownStudyCenter').html(data.template);
                            $('.chzn-select').trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    }
                });
            });
        },
        rejectApprovedAdmission: function () {
            $('.rejectApprovedAdmission').on('click', function () {
                var elem = $(this);

                var guid = $(elem).closest('.dropdown-menu').data('guid');
                if (typeof guid === 'undefined' || guid === '') {
                    return;
                }
                
                var  message = '<div class="form-group has-margin-top-20">'+
                    '<textarea class="form-conrol message" placeholder="Write a message..."></textarea>'+
                '</div>';
                
                bootbox.confirm({
                    title: "Reject Admission",
                    message: message,
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Reject',
                            className: 'button blue small'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'button grey small'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            var message = $('.message').val();
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/student/reject-admission',
                                dataType: 'json',
                                data: {guid: guid, message: message, _csrf: yii.getCsrfToken()},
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
                        }
                    }
                });
            });
        },
        queueReference: function() {
            
            $('.queueReference').on('click', function(e) {
              e.preventDefault();
              var elem = $(this);
              var guid = elem.data('guid');
              if(typeof guid === "undefined" || guid === "") {
                  return;
              }
              
              bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to generate student reference number?',
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Queue',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button grey small'
                    }
                },
                callback: function (result) {
                    if (result == true) {
                        var url = baseHttpPath + '/student/queue-reference';
                        $.ajax({
                            type: 'POST',
                            url: url,
                            dataType: 'json',
                            data: {guid: guid, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        $.fn.ShowFlashMessages({
                                            type: 'success',
                                            message: 'Student reference rumber generation process queued successfuly.'
                                        });
                                    } else {
                                        $.fn.ShowFlashMessages({
                                            type: 'error',
                                            message: 'Student reference rumber could not queued due to no paid transaction found or already queued.'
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
        },
        queueTransaction: function() {
           
          $('.queueTransaction').on('click', function(e) {
              e.preventDefault();
              var elem = $(this);
              var guid = elem.data('guid');
              if(typeof guid === "undefined" || guid === "") {
                  return;
              }
              
              bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to queue student transaction?',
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
                        var url = baseHttpPath + '/student/queue-transaction';
                        $.ajax({
                            type: 'POST',
                            url: url,
                            dataType: 'json',
                            data: {guid: guid, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        $.fn.ShowFlashMessages({
                                            type: 'success',
                                            message: 'Student payment queued successfuly.'
                                        });
                                    } else {
                                        $.fn.ShowFlashMessages({
                                            type: 'error',
                                            message: 'Student payment could not queued due to no transaction found or already queued.'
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
        },
        
         callStudent: function() {
           
            $('.callStudent').on('click', function(e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                if(typeof guid === "undefined" || guid === "") {
                    return;
                }
                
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
                          var url = baseHttpPath + '/student/call-student';
                          $.ajax({
                              type: 'POST',
                              url: url,
                              dataType: 'json',
                              data: {guid: guid, _csrf: yii.getCsrfToken()},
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
          },
        export: function () {
            $('.moreActionPerform').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var actionId = elem.val();
                if (actionId == 'export') {
                    var url = elem.data('url');
                    if(typeof url === "undefined" || url === "") {
                        return;
                    }
                    elem.val('');
                    window.location = baseHttpPath + '/' + url;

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
                $('#notificationModal').modal('show');
                $('.notyMessage').html('Do you really want to reject this admission?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.reason').val('');
                $('.document--reason').on('change', function () {
                    var elem = $(this);
                    if (elem.val()) {
                        var message = '';
                        if (init > 0) {
                            message += '\n';
                        }
                        message += $(".document--reason option:selected").text();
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
                        url: baseHttpPath + '/' + url + '/reject-application',
                        dataType: 'json',
                        data: {studentGuid: guid, reason: message, _csrf: yii.getCsrfToken()},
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
        UnRejectAdmission: function () {
            $('.unrejectAdmission').on('click', function (e) {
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
                $('#notificationModal').modal('show');
                $('.notyMessage').html('Do you really want to Un-reject this admission?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.reason').val('');
                $('.document--reason').on('change', function () {
                    var elem = $(this);
                    if (elem.val()) {
                        var message = '';
                        if (init > 0) {
                            message += '\n';
                        }
                        message += $(".document--reason option:selected").text();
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
                        url: baseHttpPath + '/' + url + '/un-reject-admission',
                        dataType: 'json',
                        data: {studentGuid: guid, reason: message, _csrf: yii.getCsrfToken()},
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
        rejectVideo: function() {
            $('.rejectVideo').on('click', function(e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student';
                var studentGuid = $(this).data("guid");
                var mediaId = $(this).data("mediaid");
                if (typeof studentGuid === 'undefined' || studentGuid === '') {
                    var studentGuid = $(elem).closest('ul').data('guid');
                }
                if (typeof mediaId === 'undefined' || mediaId === '') {
                    var mediaId = $(elem).closest('ul').data('mediaid');
                }
                $('#eserviceModal').find('.confirmMessage').data("mediaid", mediaId);
                $('#eserviceModal').find('.confirmMessage').data("guid", studentGuid);
                $('#eserviceModal').modal('show');
                $('.notyMessage').html('Do you really want to reject this Video Request?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.comments').val('Student Video rejected');
                $('.confirmMessage').off().on('click', function() {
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
                        url: baseHttpPath + '/' + url + '/approve-reject-video',
                        dataType: 'json',
                        data: {studentGuid: studentGuid, mediaId: mediaId, reason: message, _csrf: yii.getCsrfToken()},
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
        confirmVideo: function () {
            $('.confirmVideo').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = 'student';
                var studentGuid = $(this).data("guid");
                var mediaId = $(this).data("mediaid");
                if (typeof studentGuid === 'undefined' || studentGuid === '') {
                    var studentGuid = $(elem).closest('ul').data('guid');
                }
                if (typeof mediaId === 'undefined' || mediaId === '') {
                    var mediaId = $(elem).closest('ul').data('mediaid');
                }
                $('#eserviceModal').find('.confirmMessage').data("mediaid", mediaId);
                $('#eserviceModal').find('.confirmMessage').data("guid", studentGuid);
                $('#eserviceModal').modal('show');
                $('.notyMessage').html('Do you really want to approve this Video Request ?');
                $(".chzn-select").chosen({width: '100%'});

                var init = 0;
                $('.comments').val('Student Video approved');
                $('.confirmMessage').off().on('click', function() {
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
                        url: baseHttpPath + '/' + url + '/approve-reject-video',
                        dataType: 'json',
                        data: {studentGuid: studentGuid, mediaId: mediaId, approved: 1, reason: message, _csrf: yii.getCsrfToken()},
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
        getGeoBlockByDistrictCode: function () { 
            $('.district').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var districtCode = elem.val();
                if (districtCode === "") {
                    $(".js-geoBlock").val('');
                    $(".js-geoBlock").trigger("chosen:updated");
                    return;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/study-center/get-geo-block',
                    dataType: 'json',
                    data: {districtCode: districtCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $(".js-geoBlock").html(data.template);
                            $(".js-geoBlock").trigger("chosen:updated");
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
        markToc: function () {
            $('.markTOC').on('click', function (e) {
                //alert("click");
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
                $('#prevSubjectsModal').modal('show');

                $('.markSelectedToc').off().on('click', function () {
                    var toc_subjects = new Array();
                    $("input:checked").each(function () {
                        var subjects = new Array();
                        var id = $(this).attr("id");
                        var toc_status = $(this).closest('tr').find('select').val();
                        var comment = $(this).closest('tr').find('textarea').val();
                        subjects.push(id,toc_status,comment);
                        toc_subjects.push(subjects);
                    });
                    if (toc_subjects.length == 0) {
                        $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Oops! Please Choose Subjects</p>' +
                                '</div>');
                        return;
                    }
                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/mark-toc',
                        dataType: 'json',
                        data: {studentGuid: guid, subjects: toc_subjects, _csrf: yii.getCsrfToken()},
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
        
        markTocFee: function () {
         $('.markTocFee').on('click', function (e) {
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
             $('#MarkTOCFeeModal').modal('show');

             $('.markTocLateFee').off().on('click', function () {
                 $.ajax({
                     type: 'POST',
                     url: baseHttpPath + '/' + url + '/mark-toc-fee',
                     dataType: 'json',
                     data: {studentGuid: guid, _csrf: yii.getCsrfToken()},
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
     
     marksheetTOC: function () {
            $('.marksheetTOC').on('click', function (e) {
                //alert("click");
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
                $('#marksheetReceivedModal').modal('show');
                
                $('.marksheetSelectToc').off().on('click', function(){
                    var marksheetStatus = $('#marksheetStatus').val();
                    var marksheetComment = $('#marksheetComment').val();
                    if (typeof marksheetComment === 'undefined' || marksheetComment === '') {
                         $('.modal-body').append('<div class="alert alert-danger alert-dismissible fade in" role="alert">' +
                                '<button class="close" aria-label="Close" data-dismiss="alert" type="button"><span aria-hidden="true">×</span></button>' +
                                '<p>Please give Comment</p>' +
                                '</div>');
                        return;
                    }
                    if(typeof marksheetStatus === 'undefined' || marksheetStatus === ''){
                        return;
                    }
                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath + '/' + url + '/marksheet-status-update',
                        dataType: 'json',
                        data: {studentGuid: guid, marksheetStatus: marksheetStatus, marksheetComment:marksheetComment, _csrf: yii.getCsrfToken()},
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
     
        arrayChunks: function (array, size) {
            var results = [];
            while (array.length) {
                results.push(array.splice(0, size));
            }
            return results;
        },
        _bulkConfirmationAjax: function (students, type, isMakerRole, chunkStudents, start, end, errorMessages) {
            var url = baseHttpPath + '/student/bulk-confirm-admission';
            if (isMakerRole) {
                url = baseHttpPath + '/ondemand/maker/bulk-confirm-admission'
            }
            
            $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json',
                data: {students: students, type: type, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        if (start >= end) {
                            if (errorMessages.length <= 0) {
                                $.fn.General_ShowErrorMessage({
                                    title: 'Message',
                                    message: 'Student(s) admission confirmed successfully.',
                                    eventCallback: function () {
                                        window.location = window.location;
                                    }
                                });
                            } else {
                                var messages = 'Some Student(s) admission confirmed successfully.</br> Admission confirmation raise error below. </br>';
                                for (var i in errorMessages) {
                                    messages += errorMessages[i] + '</br>';
                                }
                                $.fn.General_ShowErrorMessage({
                                    title: 'Alert',
                                    message: messages,
                                    eventCallback: function () {
                                        window.location = window.location;
                                    }
                                });
                            }
                        }
                        else {
                            var start = parseInt(start)+1;
                            CommonStudentController._bulkConfirmationAjax(chunkStudents[start], type, isMakerRole, chunkStudents, start, end, errorMessages);
                        }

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
        _recursive: function (url, students, type, errorMessages) {

            var $def = $.Deferred();
            var chunk = students.splice(0, 10);
            var payload = {};

            payload.students = chunk;
            payload.type = type;
            if (payload.students.length == 0) {
                return $def.resolve(errorMessages).promise();
            }

            return $.post(url, payload)
                    .success(function (response) {
                        if (response.success == '1') {
                            if (response.failedMessages.length > 0) {
                                 for (var i in response.failedMessages) {
                                    errorMessages.push(response.failedMessages[i]);
                                }
                            }
                        }
                    })
                    .fail(function (response) {
                        $def.reject(response.responseText);
                    })
                    .then(function () {
                        return CommonStudentController._recursive(url, students, type, errorMessages);
                    });
        },
        bulkConfirmAdmission: function (students, type, isMakerRole) {
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to '+((type === 'provisionalConfirm') ? 'provisional confirm' : 'confirm' )+' selected students admission?',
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
                         
                        var url = baseHttpPath + '/student/bulk-confirm-admission';
                        if (isMakerRole) {
                            url = baseHttpPath + '/ondemand/maker/bulk-confirm-admission'
                        }
                        
                        var errorMessages = [];
                        $().showScreenLoader();
                        CommonStudentController._recursive(url, students, type, errorMessages).then(function (responseErrorMsg) {
                            $().hideScreenLoader();
                            if (responseErrorMsg.length <= 0) {
                                $.fn.General_ShowErrorMessage({
                                    title: 'Message',
                                    message: 'Student(s) admission confirmed successfully.',
                                    eventCallback: function () {
                                        window.location = window.location;
                                    }
                                });
                            } else {
                                var messages = 'Some Student(s) admission confirmed successfully.</br> Admission confirmation raise error below. </br>';
                                for (var i in responseErrorMsg) {
                                    messages += responseErrorMsg[i] + '</br>';
                                }
                                $.fn.General_ShowErrorMessage({
                                    title: 'Alert',
                                    message: messages,
                                    eventCallback: function () {
                                        window.location = window.location;
                                    }
                                });
                            }
                        });
                    }
                }
            });
        },
        uncheckAllStudent: function () {
            $('.select-on-check-all').prop('checked', false);
            $.each($('.checkboxMessages'), function (index, obj) {
                $(obj).prop('checked', false);
            });
        },
        sendMessage: function (students) {
            
            var  message = '<div class="form-group has-margin-top-20">'+
                            '<textarea class="form-conrol message" placeholder="Write a message..."></textarea>'+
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
                callback: function (result) {
                    if (result == true) {
    
                        var message = $('.message').val();
                        if(typeof message === "undefined" || message === "") {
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
                            url:  baseHttpPath + '/student/send-message',
                            dataType: 'json',
                            data: {students: students, message: message, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    CommonStudentController.uncheckAllStudent();
                                    $(".selectAction").val('').trigger("liszt:updated");
                                    
                                    $.fn.ShowFlashMessages({
                                        type: 'success',
                                        message: "Message(s) sent successfully."
                                    });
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
                                setTimeout(function () {
                                    $(".table__structure-scrollable .scrolling").getNiceScroll().resize().show();
                                    $().hideScreenLoader();
                                }, 500);
                            }
                        });
                    }
                }
            });
        },
        sendEmail: function(students){
            
            var  message = 
                    '<div class="form-group has-margin-top-20">'+
                        '<input type="text" class="form-conrol subject" placeholder="Email Subject"></input>'+
                    '</div>'+
                    '<div class="form-group has-margin-top-20">'+
                        '<textarea class="form-conrol message" placeholder="Write a email body..."></textarea>'+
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
                callback: function (result) {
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
                            url:  baseHttpPath + '/student/send-email',
                            dataType: 'json',
                            data: {students: students, message: message, subject: subject, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    CommonStudentController.uncheckAllStudent();
                                    $(".selectAction").val('').trigger("liszt:updated");

                                    $.fn.ShowFlashMessages({
                                        type: 'success',
                                        message: "Email(s) sent successfully."
                                    });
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
                                setTimeout(function () {
                                    $(".table__structure-scrollable .scrolling").getNiceScroll().resize().show();
                                    $().hideScreenLoader();
                                }, 500);
                            }
                        });
                    }
                }
            });
        },
        bulkExamRegSingleAction: function (students, isSingle) {
            if($('.steam_code').val() != 5) {
                $('#studentsearch_registered_for_exam_chosen').addClass('d-none');
            }
            $('.js-bulkExamRegSingle').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var studentId = elem.data('id');
                if(typeof studentId === "undefined" || studentId === "") {
                    return;
                }
                var deRegister = elem.hasClass('deRegister') ? true : false;
                CommonStudentController.bulkExamReg([studentId], true, deRegister);
            });
            $('.steam_code').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var val = elem.val();
                if(typeof val != "undefined" && val == 5) {
                    $('#studentsearch_registered_for_exam_chosen').removeClass('d-none');
                } else {
                    $('#studentsearch_registered_for_exam_chosen').addClass('d-none');
                }
            });
        },
        bulkExamReg: function (students, isSingle, deRegister) {
            var action = deRegister ? 'de-register' : 'register';
            var confirmMessage = isSingle ? 'Do you really want to ' + action + ' this student for exam?'  
            : 'Do you really want to ' + action + ' selected students for exam?';
            bootbox.confirm({
                title: "Confirm",
                message: confirmMessage,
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
                        var url = baseHttpPath + '/student/' + ( deRegister ? 'de-reg-for-exam' : 'reg-for-exam' );
                        
                        var errorMessages = [];
                        var yearCode = $('.checkboxMessages[value='+students[0]+']').data('year-code');
                        var data = {
                            students: students,
                            yearCode: yearCode,
                            _csrf: yii.getCsrfToken()
                        };
                        $.ajax({
                            type: 'POST',
                            url:  url,
                            dataType: 'json',
                            data: data,
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    CommonStudentController.uncheckAllStudent();
                                    $(".selectAction").val('').trigger("liszt:updated");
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
                                setTimeout(function () {
                                    $(".table__structure-scrollable .scrolling").getNiceScroll().resize().show();
                                    $().hideScreenLoader();
                                }, 500);
                            }
                        });
                    }
                }
            });
        },
        getUser: function(students, selected){
            var type = selected === "assignVerifier" ? "Verifier" : "Approver";
            var  message;
            
            $.ajax({
                type: 'POST',
                url:  baseHttpPath + '/student/get-user',
                dataType: 'json',
                async: false,
                data: {type: type, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        message = data.template;
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                },
                beforeSend: function (jqXHR, settings) {
                    $().showScreenLoader();
                },
                complete: function (jqXHR, textStatus) {
                    setTimeout(function () {
                        $(".table__structure-scrollable .scrolling").getNiceScroll().resize().show();
                        $().hideScreenLoader();
                    }, 500);
                }
            });
            if (typeof message === "undefined" || message === "") {
                $().General_ShowErrorMessage({message: "Sorry, no "+ type + " has been found"});
                return;
            }
            bootbox.confirm({
                title: "Select "+ type,
                message: message,
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Submit',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button grey small'
                    }
                },
                callback: function (result) {
                    if (result == true) {
    
                        var userId = $('.userId').val();
                        if (typeof userId === "undefined" || userId === "") {
                            $().General_ShowErrorMessage({message: "Please select one user."});
                            return;
                        }
                        
                        $.ajax({
                            type: 'POST',
                            url:  baseHttpPath + '/student/assign-user',
                            dataType: 'json',
                            data: {students: students, userId: userId, type: type, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    $.fn.ShowFlashMessages({
                                        type: 'success',
                                        message: "Students have been assigned successfully."
                                    });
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
                                setTimeout(function () {
                                    $(".table__structure-scrollable .scrolling").getNiceScroll().resize().show();
                                    $().hideScreenLoader();
                                }, 500);
                            }
                        });
                    }
                }
            });
        },
        downloadAddress: function(students){
            var  message = 'Please click on Submit to download correspondance address.';
                
            bootbox.confirm({
                title: "Download Address",
                message: message,
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Submit',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'button grey small'
                    }
                },
                callback: function (result) {
                    if (result == true) {
                        $('#selectedStudents').val(students);
                        $('#indexForm').submit();
                    }
                }
            });
        },
        buldIdCard: function (students) {
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to print selected students Id-card?',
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
                        var url = baseHttpPath + '/student/bulk-id-card';
                        
                        var mapForm = document.createElement("form");
                        mapForm.target = "Map";
                        mapForm.method = "POST"; // or "post" if appropriate
                        mapForm.action = url;

                        var mapInput = document.createElement("input");
                        mapInput.type = "hidden";
                        mapInput.name = "students";
                        mapInput.value = students;
                        mapForm.appendChild(mapInput);
                        var mapInput = document.createElement("input");
                        mapInput.type = "hidden";
                        mapInput.name = "_csrf";
                        mapInput.value = yii.getCsrfToken();
                        mapForm.appendChild(mapInput);

                        document.body.appendChild(mapForm);

                        map = window.open("", "Map", "status=0,title=0,height=800,width=1024,scrollbars=1");
                        
                        if (map) {
                            mapForm.submit();
                        } else {
                            $().General_ShowErrorMessage({message: 'Something wrong!'});
                        }
                    }
                }
            });
        },
        getDistrictForStudyCenter: function () { 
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
                            
                            $(".firstStudyCenter, .secondStudyCenter, .thirdStudyCenter").val("");
                            $(".firstStudyCenter, .secondStudyCenter, .thirdStudyCenter").trigger("chosen:updated");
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
        loadStudyCenter: function () { 
            $('.loadStudyCenter').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                if(typeof guid === "undefined" || guid === "") {
                    return;
                }
                
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/student/load-study-center-modal',
                    dataType: 'json',
                    data: {guid: guid, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#studyCenterModal').html(data.template);
                            $('#studyCenterModal').modal('show');
                            $(".chzn-select").chosen({width: '100%'});
                            
                            CommonStudentController.getDistrictForStudyCenter();
                            
                            $('.district').off('change', '.district').on('change', function (e) {
                                e.preventDefault();
                                var districtCode = $(this).val();

                                $.ajax({
                                    type: 'POST',
                                    url: baseHttpPath + '/student/find-study-center',
                                    dataType: 'json',
                                    data: {guid: guid, districtCode: districtCode, _csrf: yii.getCsrfToken()},
                                    success: function (data, textStatus, jqXHR) {
                                        if (data.success == "1") {
                                            $('#studyCenterModal').find('.firstStudyCenter').html(data.template);
                                            $('#studyCenterModal').find('.secondStudyCenter').html(data.template);
                                            $('#studyCenterModal').find('.thirdStudyCenter').html(data.template);
                                            $(".firstStudyCenter, .secondStudyCenter, .thirdStudyCenter").trigger("chosen:updated");
                                        }
                                    },
                                    error: function (jqXHR, textStatus, errorThrown) {
                                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                                    },
                                    beforeSend: function (jqXHR, settings) {
                                        $.fn.showScreenLoader();
                                    },
                                    complete: function (jqXHR, textStatus) {
                                        $.fn.hideScreenLoader();
                                    }
                                });
                            });
                            
                            $('.updateStudyCenter').off('click', '.updateStudyCenter').on('click', function (e) {
                                e.preventDefault();

                                var obj = $(this).closest('.modal-content');
                                var first = obj.find('.firstStudyCenter option:selected').val();
                                var second = obj.find('.secondStudyCenter option:selected').val();
                                var third = obj.find('.thirdStudyCenter option:selected').val();

                                if (first === "" && second === "" && third === "") {
                                    $().General_ShowErrorMessage({message: "Please select atleast one AI center(s)."});
                                    return;
                                }
                                
                                var studyCenters = [];
                                if (first !== "") {
                                    studyCenters.push(first);
                                }
                                if (second !== "") {
                                    studyCenters.push(second);
                                }
                                if (third !== "") {
                                    studyCenters.push(third);
                                }  
                  
                                $.ajax({
                                    type: 'POST',
                                    url: baseHttpPath + '/student/save-study-center',
                                    dataType: 'json',
                                    data: {guid: guid, studyCenters: studyCenters,  _csrf: yii.getCsrfToken()},
                                    success: function (data, textStatus, jqXHR) {
                                        if (data.success == "1") {
                                            window.location = window.location ;
                                        }
                                    },
                                    error: function (jqXHR, textStatus, errorThrown) {
                                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                                    },
                                    beforeSend: function (jqXHR, settings) {
                                        $(this).prop('disabled', true).html('Please Wait...');
                                    },
                                    complete: function (jqXHR, textStatus) {
                                        $(this).prop('disabled', false).html('Update');
                                    }
                                });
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
            });
        },
        updateStudyCenterPostition: function () { 
            $('.updatePreference').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                var studyCenterId = elem.data('id');
                if (typeof studyCenterId === "undefined" || studyCenterId === "") {
                    return;
                }
                if (typeof guid === "undefined" || guid === "") {
                    return;
                }

                return;
                bootbox.confirm({
                    title: "Choose Preference",
                    message: '<div class="form-group"><div class="cog-select"><select class="chzn-select preference"><option value="1">1<option><option value="2">2<option><option value="3">3<option></select></div></div><script>$(".chzn-select").chosen({width: "100%"});</script>',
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
                            
                            var position  = $('.preference').val();
                            
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/student/preference',
                                dataType: 'json',
                                data: {guid: guid, studyCenterId: studyCenterId, preference: position, _csrf: yii.getCsrfToken()},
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
                        }
                    }
                });
            });
        },
        deleteStudyCenter: function () {
            $('.deleteStudyCenter').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                var studyCenterId = elem.data('id');
                if (typeof studyCenterId === "undefined" || studyCenterId === "") {
                    return;
                }
                if (typeof guid === "undefined" || guid === "") {
                    return;
                }

                bootbox.confirm({
                    title: "Confirm",
                    message: 'Do you really want to delete this study center from student?',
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
                                url: baseHttpPath + '/student/delete-study-center',
                                dataType: 'json',
                                data: {guid: guid, studyCenterId: studyCenterId,  _csrf: yii.getCsrfToken()},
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
                        }
                    }
                });
            });
        },
        
        deleteSubject: function () {
            $('.deleteSubject').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var guid = elem.data('guid');
                var subjectCode = elem.data('subjectcode');
                if (typeof subjectCode === "undefined" || subjectCode === "") {
                    return;
                }
                if (typeof guid === "undefined" || guid === "") {
                    return;
                }
                
//                var  message = 
//                    '<div class="form-group has-margin-top-20">'+
//                        '<input type="checkbox" id="ode" name="ode">'+
//                        '<label for="horns"> Delete On-Demand Record</label>'+
//                    '</div>'+
//                    '<div class="form-group has-margin-top-20">'+
//                        '<input type="checkbox" id="public" name="public">'+
//                        '<label for="horns"> Delete Public Exam Record</label>'+
//                    '</div>';
            
                bootbox.confirm({
                    title: "Confirm",
                    message: "Do you really want to delete this subject?",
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
                                url: baseHttpPath + '/student/delete-subject',
                                dataType: 'json',
                                data: {guid: guid, subjectCode: subjectCode,  _csrf: yii.getCsrfToken()},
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
                        }
                    }
                });
            });
        },
        shortFee : function(){
            var accountHead = $('.account-head');
            accountHead.on('change',function(){
                $('.short-fee-type').addClass('hide');
                $('.public-exam-month').addClass('hide');
                $('.e-service').addClass('hide');
                $('.result').addClass('hide');
                var elem = $(this);
                if(elem.val() == 13){
                    $('.short-fee-type').removeClass('hide');
                    $('.public-exam-month').removeClass('hide');
                    $('#shortfee-e_service').val('').trigger('chosen:updated'); 
                    $('#shortfee-result_account_sub_head').val('').trigger('chosen:updated');
                } 
                else if(elem.val() == 14){
                    $('.result').removeClass('hide');
                    $('#shortfee-public_exam_month').val('').trigger('chosen:updated'); 
                    $('#shortfee-short_fee_type').val('').trigger('chosen:updated');
                    $('#shortfee-e_service').val('').trigger('chosen:updated'); 
                }
                else if(elem.val() == 15){
                    $('.short-fee-type').removeClass('hide');
                    $('.e-service').removeClass('hide');
                    $('#shortfee-public_exam_month').val('').trigger('chosen:updated');
                    $('#shortfee-result_account_sub_head').val('').trigger('chosen:updated');
                }
                else{
                    $('#shortfee-public_exam_month').val('').trigger('chosen:updated'); 
                    $('#shortfee-short_fee_type').val('').trigger('chosen:updated');
                    $('#shortfee-e_service').val('').trigger('chosen:updated'); 
                    $('#shortfee-result_account_sub_head').val('').trigger('chosen:updated'); 
                }
            });
            if(accountHead.val() != ""){
                accountHead.trigger('change');       
            }
        },
        addressExport : function(){
            var type = $('.type');
            type.on('change',function(){
                var elem = $(this);
                $.ajax({
                type: 'POST',
                url: baseHttpPath + '/address-export/get-block-code-arr',
                dataType: 'json',
                data: {type: elem.val()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        $('.blockCode').html(data.template);
                        $('.blockCode').trigger("chosen:updated");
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
        if(type.val() != ""){
            type.trigger('change');
        } 
        },
        getSubject: function() {
            $('.course_code').on('change', function (){
                var elem = $(this);
                var courseCode = elem.val();
                if (typeof courseCode === "undefined" || courseCode === "") {
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/common/dropdown-list/get-subject',
                    dataType: 'json',
                    data: {courseCode: courseCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.subject_code').html(data.template);
                            $(".subject_code").trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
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
        getAgniveerSubject: function() {
            $('.js-agniveer-courseCode').on('change', function (){
                var elem = $(this);
                var courseCode = elem.val();
                if (typeof courseCode === "undefined" || courseCode === "") {
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/common/dropdown-list/get-agniveer-subject',
                    dataType: 'json',
                    data: {courseCode: courseCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.js-agniveer-subjectCode').html(data.template);
                            $(".js-agniveer-subjectCode").trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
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
         getlabSubject: function() {
            $('.course_code').on('change', function (){
                var elem = $(this);
                var courseCode = elem.val();
                if (typeof courseCode === "undefined" || courseCode === "") {
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/common/dropdown-list/get-lab-subject',
                    dataType: 'json',
                    data: {courseCode: courseCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.subject_code').html(data.template);
                            $(".subject_code").trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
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
        bulkPayment: function (students, type) {
            if(!students){
                return false;
            }
            var userType = 'study-center';
            var action = 'bulk-payment';
            if (type == 'pmBulkPayment') {
                userType = 'project-manager';
            }
            if (type == 'pmBulkPaymentExamFee') {
                userType = 'project-manager';
                // action = 'bulk-payment-exam-fee';
                action = 'bulk-payment-select-student-subjects';
            }
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you want to pay bulk fee?',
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
                        var url = baseHttpPath + '/modules/' + userType + '/' + action;
                        
                        var mapForm = document.createElement("form");
                        mapForm.method = "POST"; // or "post" if appropriate
                        mapForm.action = url;

                        var mapInput = document.createElement("input");
                        mapInput.type = "hidden";
                        mapInput.name = "students";
                        mapInput.value = students;
                        mapForm.appendChild(mapInput);
                        var mapInput = document.createElement("input");
                        mapInput.type = "hidden";
                        mapInput.name = "_csrf";
                        mapInput.value = yii.getCsrfToken();
                        mapForm.appendChild(mapInput);

                        document.body.appendChild(mapForm);
                        
                        mapForm.submit();
                    }
                }
            });
        },
        reRegisterActive: function() {
            
            $('.js-re-register').on('click', function(e) {
              e.preventDefault();
              var elem = $(this);
              var guid = elem.data('guid');
              if(typeof guid === "undefined" || guid === "") {
                  return;
              }
              
              bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to allow student to re-register?',
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'button blue small'
                    },
                    cancel: {
                        label: 'No',
                        className: 'button grey small'
                    }
                },
                callback: function (result) {
                    if (result == true) {
                        var url = baseHttpPath + '/student/re-register-student';
                        $.ajax({
                            type: 'POST',
                            url: url,
                            dataType: 'json',
                            data: {guid: guid, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    alert('Student is allowed to re-register.');
                                    // $.fn.ShowFlashMessages({
                                    //     type: 'success',
                                    //     message: 'Student is allowed to re-register.'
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
                    }
                }
            });
          });
        },
        unMaskDataCallback: function(_this,e){
            e.preventDefault();
            var elem = $(_this);
            var studentGuid = $('#unMaskDataModal').data('studentguid');
            var action = $('#unMaskDataModal').data('action');
            if(typeof studentGuid === "undefined" || studentGuid === "") {
                return;
            }
            
            var EncStudentGuid = CryptoJS.AES.encrypt(studentGuid, encriptionKey).toString();
            var EncAction = CryptoJS.AES.encrypt(action, encriptionKey).toString();
            var data = {
                studentGuid: EncStudentGuid, 
                action: EncAction
            };

            if(elem.is('#js-submitAuthCode') || elem.is('#unmaskDetailAuthCode')){
                var code = $('#unmaskDetailAuthCode').val();
                if(typeof code === "undefined" || code === "" ) {
                    $().General_ShowErrorMessage({message: "Enter code first."});
                    return;
                }
                Object.assign(
                    data,
                    {code :  CryptoJS.AES.encrypt(code, encriptionKey).toString()}
                );
            }

            var unmaskRequestAjaxObject = null;

            unmaskRequestAjaxObject = $.ajax({
                url: baseHttpPath + '/student/log-un-mask-details',
                method: 'post',
                data: data,
                success: function (data) {
                    if (data.status == 1) {
                        $("#unMaskEmail").text(atob(data.email));
                        $("#unMaskMobile").text(atob(data.mobile));
                        $("#js-studentDetailSection").removeClass('hide');
                        $("#js-userCodeAuthSection").addClass('hide');
                        $("#ShowUnmaskModal").modal();
                        $('#unmaskDetailAuthCode').val('');
                    }
                    if (data.status == 2) {
                        $("#js-studentDetailSection").addClass('hide');
                        $("#js-userCodeAuthSection").removeClass('hide');
                        if(data.hasKey == 0){
                            $('#js-qrCodeSection').removeClass('hide');
                        }
                        $("#userAuthQrCode").attr('src',atob(data.uri));
                        $("#ShowUnmaskModal").modal();
                    }
                    if (data.status == 3) {
                        $("#js-studentDetailSection").addClass('hide');
                        $("#js-userCodeAuthSection").removeClass('hide');
                        if(data.hasKey){
                            $('#js-qrCodeSection').addClass('hide');
                            $("#userAuthQrCode").attr('src','');
                        }
                        $("#ShowUnmaskModal").modal();
                    }
                    if (data.status == 0) {
                        alert(data.message);
                    }
                },
                beforeSend: function (jqXHR, settings) {
                    if(unmaskRequestAjaxObject != null){
                        unmaskRequestAjaxObject.abort();
                    }
                    $().showScreenLoader();
                },
                afterSend:function(jqXHR, settings){
                    $("#ShowUnmaskModal").removeClass('modal');
                    $('#unmaskDetailAuthCode').val('');
                },
                complete: function (jqXHR, textStatus) {
                    $("#ShowUnmaskModal").addClass('modal');
                    $().hideScreenLoader();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    $('#unmaskDetailAuthCode').val('');
                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                },
            });
        },
        getUnMaskData: function() {
            $('#unMaskDataModal,#js-submitAuthCode').on('click', function(e){
                CommonStudentController.unMaskDataCallback(this,e);
            });
            CommonStudentController.checkVerificationCode();
        },
        checkVerificationCode: function(e) {
            $('#unmaskDetailAuthCode').on('keyup', function(e){
                var code = $('#unmaskDetailAuthCode').val();
                if(typeof code === "undefined" || code === "" ) {
                    return;
                }
                if(!code.match('^[0-9]{1,6}$')){
                    code = code.replace(/\D+/g, "");
                    $('#unmaskDetailAuthCode').val(code);
                }
                if(code.match('^[0-9]{6}$')){
                    CommonStudentController.unMaskDataCallback(this,e);
                } 
            });
        },
        changeStudyCenterObe: function () {
            $('.js-regionalCenter').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCenterCode = elem.val();
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/get-obe-study-center',
                    dataType: 'json',
                    data: {regionalCenterCode: regionalCenterCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.js-dropdownStudyCenterObe').html(data.template);
                            $('.chzn-select').trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    }
                });
            });
        },
        
    };
}(jQuery));


CommonStudentController.Listing = (function ($) {
    var attachEvents = function () {
        
        $('.triggerAction').on('click', function (e) {
            e.preventDefault();
            var elem = $(this);
            var students = [];
            $('.checkboxMessages:checked').each(function () {
                students.push(this.value);
            });

            if (students.length <= 0) {
                $().General_ShowErrorMessage({message: "Oops! no students selected for perform this action."});
                return;
            }
            
            var role = $('.selectAction').data('role');
            var isMaker = (role === 'maker') ? 1 : 0;
            
            var selected = $('.selectAction :selected').val();
            if (selected === 'confirm') {
                CommonStudentController.bulkConfirmAdmission(students, 'confirm', isMaker);
            }
            else if (selected === 'provisionalConfirm') {
                CommonStudentController.bulkConfirmAdmission(students, 'provisionalConfirm', isMaker);
            }
            else if (selected === 'sendMessage') {
                CommonStudentController.sendMessage(students);
            }
            else if (selected === 'sendEmail') {
                CommonStudentController.sendEmail(students);
            }
            else if (selected === 'bulkExamReg') {
                CommonStudentController.bulkExamReg(students);
            }
            else if (selected === 'buldIdCard') {
                CommonStudentController.buldIdCard(students);
            }
            else if (selected === 'assignVerifier') {
                CommonStudentController.getUser(students, selected);
            }
            else if (selected === 'assignApprover') {
                CommonStudentController.getUser(students, selected);
            }
            else if (selected === 'downloadAddress') {
                CommonStudentController.downloadAddress(students, selected);
                
            }else if(selected === 'bulkPayment' || selected == 'pmBulkPayment' || selected == 'pmBulkPaymentExamFee'){
                CommonStudentController.bulkPayment(students, selected);
            }
            
        });
        
        CommonStudentController.queueTransaction();
        CommonStudentController.queueReference();
        CommonStudentController.changeStudyCenter();
        CommonStudentController.changeStudyCenterObe();
        CommonStudentController.export();
        CommonStudentController.bulkExamRegSingleAction();

        $('.js-pageSelect').on('change', function(e){
            var elem = $(this);
            var pageSize = elem.val();
            $('#studentsearch-page_size').val(pageSize);
            $(".studentSearchBtn").trigger('click');
        });
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

CommonStudentController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        AcademicYearController.fromDatePicker();
        AcademicYearController.toDatePicker();
        
        CommonStudentController.loadStudyCenter();
        CommonStudentController.updateStudyCenterPostition();
        CommonStudentController.deleteStudyCenter();
        CommonStudentController.deleteSubject();
        CommonStudentController.rejectVideo();
        CommonStudentController.confirmVideo();
        CommonStudentController.rejectApprovedAdmission();
        CommonStudentController.changeIsConsumed();
        CommonStudentController.changeBlock();
        CommonStudentController.getStudyCenter();
        CommonStudentController.callStudent();
        CommonStudentController.verifyStudentFromDigiLocker();
        CommonStudentController.reRegisterActive();
        CommonStudentController.getUnMaskData();
        CommonStudentController.getAgniveerSubject();
        CommonStudentController.getGeoBlockByDistrictCode();
        
        //Filter Validation
        $.each($('.studentSummaryFilters > div').not('.action-button'), function (index, obj) {
            if (index >= 11) {
                $(obj).hide();
            }
        });

        $('.showMoreFilter').on('click', function (e) {
            e.preventDefault();
            var elem = $(this);
            if (elem.hasClass('more')) {
                $('.studentSummaryFilters > div').show(1000);
                elem.removeClass('more').addClass('less');
                elem.html('Less advance filter <i class="fa fa-caret-up"></i>');
            } else {
                $.each($('.studentSummaryFilters > div').not('.action-button'), function (index, obj) {
                    if (index >= 11) {
                        $(obj).hide(1000);
                    }
                });
                elem.addClass('more').removeClass('less');
                elem.html('More advance filter <i class="fa fa-caret-down"></i>');
            }
            setTimeout(function () {
                $(".table__structure-scrollable .scrolling").getNiceScroll().resize().show();
            }, 500);
        });
        

        $('.reset').on('click', function () {
            $('.chzn-select').val('').trigger('chosen:updated');
        });
        
        var courseCode = $(".date_of_birth").data('course');
        var initialDate = $(".date_of_birth").data('initial');
        if(courseCode){
            $(".date_of_birth").datetimepicker({
                format: 'DD-MM-YYYY',
                
                endDate: initialDate
            });
        }
        
        $(".exam__fromDate").datetimepicker({
            format: 'DD-MM-YYYY',
            
        }).on('changeDate', function (selected) {
            var startDate = new Date(selected.date.valueOf());
            $('.exam__toDate').datetimepicker('setStartDate', startDate);
        }).on('clearDate', function (selected) {
            $('.exam__toDate').datetimepicker('setStartDate', null);
        });

        $(".exam__toDate").datetimepicker({
            format: 'DD-MM-YYYY',
            
        }).on('changeDate', function (selected) {
            var endDate = new Date(selected.date.valueOf());
            $('.exam__fromDate').datetimepicker('setEndDate', endDate);
        }).on('clearDate', function (selected) {
            $('.exam__fromDate').datetimepicker('setEndDate', null);
        });

        $(".toc_subject").on("change", function() {
            var elem = $(this);
            var studentGuid= elem.data("studentguid");
            var subjectCode = elem.data("subjectcode");
            var tocType= elem.val();
            $.ajax({
                type: 'POST',
                url: baseHttpPath + '/student/change-subject-toc',
                // url: "http://niosadmin.com/student/change-subject-toc",
                dataType: 'json',
                data: {studentGuid: studentGuid,subjectCode: subjectCode , tocType: tocType,_csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        alert("Subject TOC changed");
                        window.location = window.location;
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                    window.location = window.location;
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