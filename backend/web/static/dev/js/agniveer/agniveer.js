var AgniveerController = (function ($) {
    return {
        createUpdate: function () {
            AgniveerController.CreateUpdate.init();
        },
        
        checkNumber: function(){
            $('.marks').on('keypress', function(e){
                    var keycode = e.which;
                if (!(keycode >= 48 && keycode <= 57)) {
                    e.preventDefault();
                }
            });
        },
        
        updateTmaMarks: function() {
          $('.tmaMarks').off().on('change', function(e) {
                e.preventDefault();
                var elem = $(this);
                var subjectCode = elem.data('subject-code');
                var studentGuid = elem.data('student-guid');
                var maxMarks = parseInt(elem.data('tma-marks'));
                var tmaMarks = parseInt(elem.val());
                if(tmaMarks < 0){
                    $().General_ShowErrorMessage({message: "Tma Marks cannot be negative"}); 
                    $(this).focus();
                    elem.val('');
                    return;
                }
                if(maxMarks > 0 && tmaMarks > maxMarks){
                    $().General_ShowErrorMessage({message: "Tma Marks cannot be greater than maximum marks"}); 
                    $(this).focus();
                    elem.val('');
                    return;
                }
                if(typeof subjectCode === "undefined" || subjectCode === "") {
                    return;
                }
                var url = baseHttpPath + '/student/add-tma-marks';
                $.ajax({
                    type: 'POST',
                    url: url,
                    dataType: 'json',
                    data: {subjectCode: subjectCode, studentGuid: studentGuid, tmaMarks: tmaMarks,_csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            window.location.reload();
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

        updateTheoryMarks: function() {
            $('.theoryMarks').off().on('change', function(e) {
                e.preventDefault();
                var elem = $(this);
                var subjectCode = elem.data('subject-code');
                var studentGuid = elem.data('student-guid');
                var maxMarks = parseInt(elem.data('theory-marks'));
                var theoryMarks = parseInt(elem.val());
                if(theoryMarks < 0){
                    $().General_ShowErrorMessage({message: "Theory Marks cannot be negative"}); 
                    $(this).focus();
                    elem.val('');
                    return;
                }
                if(maxMarks > 0 && theoryMarks > maxMarks){
                    $().General_ShowErrorMessage({message: "Theory Marks cannot be greater than maximum marks"}); 
                    $(this).focus();
                    elem.val('');
                    return;
                }
                if(typeof subjectCode === "undefined" || subjectCode === "") {
                    return;
                }
                var url = baseHttpPath + '/student/add-theory-marks';
                $.ajax({
                    type: 'POST',
                    url: url,
                    dataType: 'json',
                    data: {subjectCode: subjectCode, studentGuid: studentGuid, theoryMarks: theoryMarks,_csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            window.location.reload();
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

        updatePracticalMarks: function() {
            $('.practMarks').off().on('change', function(e) {
                e.preventDefault();
                var elem = $(this);
            
                var subjectCode = elem.data('subject-code');
                var studentGuid = elem.data('student-guid');
                var maxMarks = parseInt(elem.data('practical-marks'));
                var practicalMarks = parseInt(elem.val());
                if(practicalMarks < 0){
                    $().General_ShowErrorMessage({message: "Practical Marks cannot be negative"}); 
                    $(this).focus();
                    elem.val('');
                    return;
                }
                if(maxMarks > 0 && practicalMarks > maxMarks){
                    $().General_ShowErrorMessage({message: "Practical Marks cannot be greater than maximum marks"}); 
                    $(this).focus();
                    elem.val('');
                    return;
                }
                if(typeof subjectCode === "undefined" || subjectCode === "") {
                    return;
                }
                var url = baseHttpPath + '/student/add-practical-marks';
                $.ajax({
                    type: 'POST',
                    url: url,
                    dataType: 'json',
                    data: {subjectCode: subjectCode, studentGuid: studentGuid, practicalMarks: practicalMarks,_csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            window.location.reload();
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
        markAttendance: function() {
            $('.markAttendance').on('change', function(e) {
                e.preventDefault();
                var elem = $(this);
            
                var subjectCode = elem.data('subject-code');
                var studentGuid = elem.data('student-guid');
                var attendance = elem.val();
                
                if(typeof subjectCode === "undefined" || subjectCode === "") {
                    return;
                }
                var url = baseHttpPath + '/student/mark-agniveer-attendance';
                bootbox.confirm({
                    title: "Mark Absent",
                    message: 'Are you sure you want to mark this student Absent? The marks which you have entered for this will be deleted',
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
                            $.ajax({
                                type: 'POST',
                                url: url,
                                dataType: 'json',
                                data: {subjectCode: subjectCode, studentGuid: studentGuid, attendance: attendance,_csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        window.location.reload();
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
                        }
                    }
                });
            });
        },
        uncheckAllStudent: function () {
            $('.select-on-check-all').prop('checked', false);
            $.each($('.checkboxMessages'), function (index, obj) {
                $(obj).prop('checked', false);
            });
        },
        agniveerAwardEntry: function() {
            $('.js-triggerAction').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var studentSubjectIds = [];
                
                $('.checkboxMessages:checked').each(function () {
                    studentSubjectIds.push(this.value);
                });

                if (studentSubjectIds.length <= 0) {
                    $().General_ShowErrorMessage({message: "Oops! no students selected for perform this action."});
                    return;
                }
                
                var selected = $('.selectAction :selected').val();
                if (selected === 'agniveerVerify') {
                    AgniveerController.bulkVerifyAgniveerAwardEntry(studentSubjectIds);
                }else if(selected === 'agniveerReject'){
                    AgniveerController.bulkRejectAgniveerAwardEntry(studentSubjectIds);
                }
                
            });
        },
        bulkVerifyAgniveerAwardEntry: function (studentSubjectIds) {
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to verify the awards of selected students?',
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
                            url: baseHttpPath + '/student/bulk-verify-agniveer-award-entry',
                            dataType: 'json',
                            data: {
                                studentSubjectIds: studentSubjectIds, 
                                _csrf: yii.getCsrfToken()
                            },
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    AgniveerController.uncheckAllStudent();
                                    $(".selectAction").val('').trigger("liszt:updated");
                                    
                                    $.fn.ShowFlashMessages({
                                        type: 'success',
                                        message: "Student(s) Award Entry Verified successfully."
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
        bulkRejectAgniveerAwardEntry: function (studentSubjectIds) {
            var  message = '<div class="form-group has-margin-top-20">'+
                            '<textarea class="form-conrol message" placeholder="Write a reason..."></textarea>'+
                        '</div>';
            bootbox.confirm({
                title: "Do you really want to reject the awards of selected students?",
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
                         
                        
                        var message = $('.message').val();
                        if(typeof message === "undefined" || message === "") {
                           $().General_ShowErrorMessage({message: "Sorry, Reason cannot be empty."}); 
                           return;
                        }
                        messageLenght = $('.message').val().length;
                        if(messageLenght > 255) {
                            $().General_ShowErrorMessage({message: "Sorry, Reason cannot be more then 255 characters."}); 
                            return;
                        }
                        
                        $.ajax({
                            type: 'POST',
                            url: baseHttpPath + '/student/bulk-reject-agniveer-award-entry',
                            dataType: 'json',
                            data: {
                                studentSubjectIds: studentSubjectIds, 
                                message: message, 
                                _csrf: yii.getCsrfToken()
                            },
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    AgniveerController.uncheckAllStudent();
                                    $(".selectAction").val('').trigger("liszt:updated");
                                    
                                    $.fn.ShowFlashMessages({
                                        type: 'success',
                                        message: "Student(s) Award Entry Rejected successfully."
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
        rejectAgniveerAwardEntry: function() {
            $('.js-rejectAwardEntry').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === '') {
                    return;
                }
                var studentId = elem.data('student-id');
                if (typeof studentId === 'undefined' || studentId === '') {
                    return;
                }
                var subjectCode = elem.data('subject-code');
                if (typeof subjectCode === 'undefined' || subjectCode === '') {
                    return;
                }
                var  message = '<div class="form-group has-margin-top-20">'+
                            '<textarea class="form-conrol message" placeholder="Write a reason..."></textarea>'+
                        '</div>';
                bootbox.confirm({
                    title: "Do you really want to reject the awards of selected student?",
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
                            var message = $('.message').val();
                            if(typeof message === "undefined" || message === "") {
                                $().General_ShowErrorMessage({message: "Sorry, Reason cannot be empty."}); 
                                return;
                            }
                            messageLenght = $('.message').val().length;
                            if(messageLenght > 255) {
                                $().General_ShowErrorMessage({message: "Sorry, Reason cannot be more then 255 characters."}); 
                                return;
                            }
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/student/reject-award-entry',
                                dataType: 'json',
                                data: {
                                    studentId: studentId, 
                                    subjectCode: subjectCode, 
                                    message: message, 
                                    _csrf: yii.getCsrfToken()
                                },
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        $.fn.ShowFlashMessages({
                                            type: 'success',
                                            message: "Student Award Entry Rejected successfully."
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
            });
        },
        viewRejectedComments: function() {
            $('.js-viewComments').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var comments = elem.data('comments');
                if (typeof comments === 'undefined' || comments === '') {
                    return;
                }
                
                bootbox.alert({
                    title: "Reason For The Rejection of Award Entry Agniveer?",
                    message: comments,
                    className: "modal__wrapper",
                    size: 'medium',
                });
            });
        },
    };
}(jQuery));

AgniveerController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        AgniveerController.updateTmaMarks();
        AgniveerController.updateTheoryMarks();
        AgniveerController.updatePracticalMarks();
        AgniveerController.checkNumber();
        AgniveerController.changeStudyCenter();
        AgniveerController.markAttendance();
        AgniveerController.agniveerAwardEntry();
        AgniveerController.rejectAgniveerAwardEntry();
        AgniveerController.viewRejectedComments();
        
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

