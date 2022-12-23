var StudentResultCorrectionController = (function($) {
    return {              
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
                            url: baseHttpPath + '/student-result-correction/send-message',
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
                            url: baseHttpPath + '/student-result-correction/send-email',
                            dataType: 'json',
                            data: {students: students, message: message, subject: subject, _csrf: yii.getCsrfToken()},
                            success: function(data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    StudentResultCorrectionController.uncheckAllStudent();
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
                          var url = baseHttpPath + '/student-result-correction/call-student';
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
          }
        
        
    };
}(jQuery));

StudentResultCorrectionController.CreateUpdate = (function($) {
    var attachEvents = function() {
        StudentResultCorrectionController.callStudent();
    };
    return {
        init: function() {
            attachEvents();
        }
    };
}(jQuery));

