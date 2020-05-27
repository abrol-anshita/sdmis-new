var TocController = (function ($) {
    return {
        summary: function () {
            TocController.Summary.init();
        },
        addMarks: function () {
            $('.add_marks').on('blur', function (e) {
                e.preventDefault();
                var elem = $(this);
                var studentId = elem.attr('studentId');
                var subjectCode = elem.attr('subjectCode');
                var type = elem.attr('type');
                var marks = elem.val();
                var prevMarks = elem.attr('prevMarks');

                if (marks === "" || marks == prevMarks) {
                    return false;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/toc-manager/add-marks',
                    dataType: 'json',
                    data: {marks: marks, studentId : studentId, subjectCode: subjectCode, type: type, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            if(marks == 'null'){
                                elem.attr('prevMarks', '');
                                elem.val('');
                            }else{
                                elem.attr('prevMarks', marks);
                            }
                            TocController.calculateSum(type, marks, studentId, subjectCode)
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                        elem.val(prevMarks)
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
        updateStatus: function () {
            $('.toc-status').on('change', function (e) {
                var elem = $(this);
                var studentId = elem.attr('studentId');
                var subjectCode = elem.attr('subjectCode');
                var status = elem.val();

                if (status === "") {
                    return false;
                }
                
                bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to change status?',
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
                            $.ajax({type: 'post',
                                url: baseHttpPath + '/toc-manager/update-status',
                                dataType: 'json',
                                data: {status: status, studentId : studentId, subjectCode: subjectCode, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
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
                        }
                    }
                });
                
            });
        },
        calculateSum : function(type, marks, studentId, subjectCode){
            if(type == 1){
                var theory_marks = marks;
                var practical_marks = $('#'+studentId+subjectCode+'_pr').val();
            }else if(type == 2){
                var theory_marks = $('#'+studentId+subjectCode+'_th').val();
                var practical_marks = marks == 'null' ? '0' : marks;
            }
            theory_marks = parseInt(theory_marks);
            practical_marks = parseInt(practical_marks);
            var total = theory_marks+practical_marks;
            $('#'+studentId+subjectCode+'_tot').html(total);
        },
        uploadFile : function(){
            $('.upload').on('click', function(){
                $('#prevSubjectsModal').modal();
                $('.student').val($(this).attr('studentId'));
            });
        },
        addComment : function(){
            $('.add-comment').on('click', function(){
                $('#commentModal').modal();
                $('.student').val($(this).attr('studentId'));
            });
        },
        previousDetailsChange: function(){
            $('.prev-board').on('change', function (e) {
                var elem = $(this);
                var studentId = elem.attr('studentId');
                var board = elem.val();
                if (board === "" || studentId === "") {
                    return false;
                }
                
                bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to change previous board ?',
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
                            $.ajax({type: 'post',
                                url: baseHttpPath + '/toc-manager/update-board',
                                dataType: 'json',
                                data: {board: board, studentId : studentId, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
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
                        }
                    }
                });
            });
            
            $('.prev-year').on('change', function (e) {
                var elem = $(this);
                var studentId = elem.attr('studentId');
                var year = elem.val();
                if (year === "" || studentId === "") {
                    return false;
                }
                
                bootbox.confirm({
                    title: "Confirm",
                    message: 'Do you really want to change previous year ?',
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
                            $.ajax({type: 'post',
                                url: baseHttpPath + '/toc-manager/update-year',
                                dataType: 'json',
                                data: {year: year, studentId : studentId, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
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
                        }
                    }
                });
            });
            
            $('.prev-roll').on('blur', function (e) {
                e.preventDefault();
                var elem = $(this);
                var studentId = elem.attr('studentId');
                var roll_no = elem.val();
                var prevRoll = elem.attr('prevRoll');

                if (roll_no === "" || roll_no == prevRoll) {
                    return false;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/toc-manager/update-roll-no',
                    dataType: 'json',
                    data: {roll_no: roll_no, studentId : studentId, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            window.location = window.location;
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                        elem.val(prevRoll)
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
        exportList : function(){
            $('.export').on('click', function(e){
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
                $('#selectedStudents').val(students);
                $('#exportForm').submit();
            })
        }
    };
}(jQuery));

TocController.Summary = (function ($) {
    var attachEvents = function () {
       TocController.addMarks();
       TocController.updateStatus();
       TocController.uploadFile();
       TocController.previousDetailsChange();
       TocController.addComment();
       TocController.exportList();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));
