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
          $('.tmaMarks').on('change', function(e) {
                e.preventDefault();
                var elem = $(this);
                var subjectCode = elem.data('subject-code');
                var studentGuid = elem.data('student-guid');
                var maxMarks = elem.data('tma-marks');
                var tmaMarks = elem.val();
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
            $('.theoryMarks').on('change', function(e) {
                e.preventDefault();
                var elem = $(this);
                var subjectCode = elem.data('subject-code');
                var studentGuid = elem.data('student-guid');
                var maxMarks = elem.data('theory-marks');
                var theoryMarks = elem.val();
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
            $('.practMarks').on('change', function(e) {
                e.preventDefault();
                var elem = $(this);
            
                var subjectCode = elem.data('subject-code');
                var studentGuid = elem.data('student-guid');
                var maxMarks = elem.data('practical-marks');
                var practicalMarks = elem.val();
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
                    title: "Un-Allocate Student TMA",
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
        
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

