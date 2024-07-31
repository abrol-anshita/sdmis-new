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
                
                if(marks == 'null'){
                    elem.attr('prevMarks', '');
                    elem.val('');
                }else{
                    elem.attr('prevMarks', marks);
                }
                TocController.calculateSum(type, marks, studentId, subjectCode)
            });
        },
        updateStatus: function () {
            $('.toc-status').on('change', function (e) {
                var elem = $(this);
                var studentId = (elem.attr('studentId')).toString();
                var subjectCode = (elem.attr('subjectCode')).toString();
                var status = (elem.val()).toString();

                var encryptedstudentId = CryptoJS.AES.encrypt(studentId, encriptionKey).toString();
                var encryptedsubjectCode = CryptoJS.AES.encrypt(subjectCode, encriptionKey).toString();
                var encryptedstatus = CryptoJS.AES.encrypt(status, encriptionKey).toString();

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
                                data: {
                                    status: encryptedstatus, 
                                    studentId : encryptedstudentId, 
                                    subjectCode: encryptedsubjectCode, 
                                    _csrf: yii.getCsrfToken(),
                                },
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
        calculateSum: function(type, marks, studentId, subjectCode){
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
        uploadFile: function(){
            $('.upload').on('click', function(){
                $('#prevSubjectsModal').modal();
                $('.student').val($(this).attr('studentId'));
            });
        },
        addComment: function(){
            $('.add-comment').on('click', function(){
                $('#commentModal').modal();
                $('.student').val($(this).attr('studentId'));
            });
        },
        changeDetails: function(studentId, subjectCode, board, year, roll_no, th, pr, status){
            if(!studentId || !board || !year || !roll_no){
                return false;
            }
            var encryptedstudentId = CryptoJS.AES.encrypt((studentId).toString(), encriptionKey).toString();
            var encryptedsubjectCode = CryptoJS.AES.encrypt((subjectCode).toString(), encriptionKey).toString();
            var encryptedboard = CryptoJS.AES.encrypt((board).toString(), encriptionKey).toString();
            var encryptedstatus = CryptoJS.AES.encrypt((status).toString(), encriptionKey).toString();
            $.ajax({type: 'post',
                url: baseHttpPath + '/toc-manager/update-details',
                dataType: 'json',
                data: {
                    studentId : encryptedstudentId, 
                    subjectCode: encryptedsubjectCode, 
                    board: encryptedboard, 
                    year: year, 
                    roll_no: roll_no, 
                    th: th, 
                    pr: pr, 
                    status: encryptedstatus, 
                    _csrf: yii.getCsrfToken()
                },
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
        },
        exportList: function(){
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
        },
        editRow: function(){
            $('.edit-row').on('click', function(){
               var elem = $(this);
               var studentId = elem.attr('studentId');
               var SubjectCode = elem.attr('subjectCode');
               var compositKey = studentId + SubjectCode;
               elem.addClass('hide');
               elem.closest('tr').addClass('bg__green');
               $('#'+compositKey+'_save').removeClass('hide');
               $('#'+compositKey+'_board').removeAttr('disabled');
               $('#'+compositKey+'_year').removeAttr('disabled');
               $('#'+compositKey+'_roll_no').removeAttr('disabled');
               $('#'+compositKey+'_th').removeAttr('disabled');
               $('#'+compositKey+'_pr').removeAttr('disabled');
               $('#'+compositKey+'status').removeAttr('disabled');
            });
        },
        
        saveRow: function(){
            $('.save-row').on('click', function(){
                var elem = $(this);
                var studentId = elem.attr('studentId');
                var subjectCode = elem.attr('subjectCode');
                var compositKey = studentId + subjectCode;
                bootbox.confirm({
                    title: "Confirm",
                    message: 'Do you really want to change the row details ?',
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
                            var board = $('#'+compositKey+'_board').val();
                            var year = $('#'+compositKey+'_year').val();
                            var roll_no= $('#'+compositKey+'_roll_no').val();
                            var th = $('#'+compositKey+'_th').val();
                            var pr = $('#'+compositKey+'_pr').val();
                            var status = $('#'+compositKey+'status').val();
                            TocController.changeDetails(studentId, subjectCode, board, year, roll_no, th, pr, status);
                        }
                    }
                });
           });
        },
        marksheetStatus: function(){
            $('.updateMarksheetStatus').on('click', function (e) {
                var elem = $(this);
                var studentId = elem.attr('studentId');
                var url = elem.data('url');

                if (url === "") {
                    return false;
                }
                
                bootbox.confirm({
                    title: "Confirm",
                    message: 'Do you really want to change marksheet status?',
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
                                url: baseHttpPath + url,
                                dataType: 'json',
                                data: {studentId : studentId, _csrf: yii.getCsrfToken()},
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
        }
    };
}(jQuery));

TocController.Summary = (function ($) {
    var attachEvents = function () {
       TocController.addMarks();
//       TocController.updateStatus();
       TocController.uploadFile();
       TocController.addComment();
       TocController.exportList();
       TocController.editRow();
       TocController.saveRow();
       TocController.marksheetStatus();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));
