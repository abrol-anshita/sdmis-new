var ExamCenterController = (function ($) {
    return {
        summary: function () {
            ExamCenterController.Summary.init();
        },
        getExamCalendar: function(){
            function getExamCenterCalendar(options){
                console.log(options);
                $.ajax({
                   url: 'get-calendar-details',
                   method: 'post',
                   data: options,
                   success: function(result){
                       if(result.status === 1){
                           $('#getExamCenterCalendar').html(result.calendar);
                       }
                   }
                });
            }
            
            var publicExamCenterCode = $('#getExamCenterCalendar').data('examcentercode');
            var options;
            if(publicExamCenterCode){
                options = {
                    'publicExamCenterCode' : publicExamCenterCode
                };
                getExamCenterCalendar(options);
            }
            $('#subExamCenterCode').on('change', function(){
                options.subExamCenterCode = $(this).val();
                getExamCenterCalendar(options);
            });
            
            $('#getExamCenterCalendar').on('click', '.next__month', function(){
                options.month = $(this).data('id') ? $(this).data('id') : '';
                options.subExamCenterCode = $('#subExamCenterCode').val();
                getExamCenterCalendar(options);
            });
            $('#getExamCenterCalendar').on('click','.prev__month', function(){
                options.month = $(this).data('id') ? $(this).data('id') : '';
                options.subExamCenterCode = $('#subExamCenterCode').val();
                getExamCenterCalendar(options);
            });
        },
        markAttendance: function () {
            $('#attendanceForm').on('submit', function (e) {
                var attendanceForm = this;
                var presentCount = 0;
                var absentCount = 0;
                var unfairCount = 0;
                var totalCount = 0;
                $('.present').each(function () {
                    totalCount++;
                    if ($(this).prop("checked")) {
                        presentCount++;
                    }
                });

                $('.absent').each(function () {
                    if ($(this).prop("checked")) {
                        absentCount++;
                    }
                });
                $('.unfair').each(function () {
                    if ($(this).prop("checked")) {
                        unfairCount++;
                    }
                });
                if (presentCount === 0 && absentCount === 0 && unfairCount === 0) {
                    bootbox.alert({
                        title: "Alert",
                        className: "modal__wrapper",
                        message: "You have not marked attendance of any student."
                    });
                    e.preventDefault();
                    return;
                }
                
                if ((presentCount + absentCount + unfairCount) !==  totalCount) {
                    bootbox.alert({
                        title: "Alert",
                        className: "modal__wrapper",
                        message: "You have not marked attendance of all student in this page."
                    });
                    e.preventDefault();
                    return;
                }
                
                message = "Do you really want save student(s) attendance & continue ?";
                
                message += '<div class="attendance__wrap">'+
                            '<ul>'+
                             '<li class="total--student">'+
                              'Total'+
                              '<i class="icon fa fa-user-circle"></i>'+
                              '<span>'+ totalCount +'</span>'+
                             '</li>'+
                             '<li class="present--student">'+
                              'Present'+
                              '<i class="icon fa fa-check-circle"></i>'+
                              '<span>' + presentCount + '</span>'+
                             '</li>'+
                             '<li class="absent--student">'+
                              'Absent'+
                              '<i class="icon fa fa-window-close"></i>'+
                              '<span>' + absentCount + '</span>'+ 
                             '</li>'+
                             '<li class="unfair--student">'+
                              'Unfair'+
                              '<i class="icon fa fa-question-circle"></i>'+
                              '<span>' + unfairCount + '</span>'+ 
                             '</li>'+ 
                            '</ul>'+
                           '</div>';

                bootbox.confirm({
                    title: "Confirm",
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
                        if (result) {
                            attendanceForm.submit();
                        }
                        e.preventDefault();
                    }
                });
                return false;
            });
        },
        finalSaveAttendance: function(){
            $('.finalSaveAttendance').on('click', function(){
                var message;
                message = "Do you really want to final save student(s) attendance ?";
                bootbox.confirm({
                    title: "Confirm",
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
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/exam/attendance/freeze-attendance',
                                dataType: 'json',
                                data: {_csrf: yii.getCsrfToken()},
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
        getAllExamCenterSubject: function () {
            $(".start__date").datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
                startDate: new Date(),
            }).on('changeDate', function (selected) {
                var startDate = new Date(selected.date.valueOf());
                $('.end__date').datepicker('setStartDate', startDate);
            }).on('clearDate', function (selected) {
                $('.end__date').datepicker('setStartDate', null);
            });

            $(".course").on('change', function (e){
                e.preventDefault();
                var code = ($(".examCentreCode").val()).toString();
                var streamCode = ($(this).val()).toString();
                if(code === ''){
                    alert('Please Login As a Exam Centre');
                }
                if(streamCode === ''){
                    alert("please Select the Course");
                }
                var encryptedcode = CryptoJS.AES.encrypt(code, encriptionKey).toString();
                var encryptedstreamCode = CryptoJS.AES.encrypt(streamCode, encriptionKey).toString();
                $.ajax({
                    type : 'post',
                    url: baseHttpPath + '/modules/exam-center/get-stream-subject',
                    // url: "http://backend.nios.com/modules/exam-center/get-stream-subject",
                    dataType: 'json',
                    data: {code: encryptedcode, streamCode: encryptedstreamCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.subject').html(data.template);
                            $(".subject").trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().ShowFlashMessages({type: 'error', message: jqXHR.responseText});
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
        getPracticalCenterNStudents: function () {
            $(".subject").on("change", function (e) {
                e.preventDefault();
                var code = $(".examCentreCode").val();
                var streamCode = $('.course').val();
                var subjectCode = $(this).val();

                var encryptedcode = CryptoJS.AES.encrypt(code, encriptionKey).toString();
                var encryptedstreamCode = CryptoJS.AES.encrypt(streamCode, encriptionKey).toString();
                var encryptedsubjectCode = CryptoJS.AES.encrypt(subjectCode, encriptionKey).toString();
                $.ajax({
                    type : 'post',
                    url: baseHttpPath + '/modules/exam-center/get-practical-student-data',
                    // url: "http://backend.nios.com/modules/exam-center/get-practical-student-data",
                    dataType: 'json',
                    data: {code: encryptedcode, subjectCode: encryptedsubjectCode, streamCode: encryptedstreamCode,_csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.practicalCentre').html(data.practicalCentre);
                            $(".practicalCentre").trigger("chosen:updated");
                            $('.student').html(data.studentList);
                            $(".student").trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().ShowFlashMessages({type: 'error', message: jqXHR.responseText});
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
        attendance: function () {
            $(".start__date").datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
            }).on('changeDate', function (selected) {
                var startDate = new Date(selected.date.valueOf());
                $('.end__date').datepicker('setStartDate', startDate);
            }).on('clearDate', function (selected) {
                $('.end__date').datepicker('setStartDate', null);
            });

            $(".end__date").datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
            }).on('changeDate', function (selected) {
                var endDate = new Date(selected.date.valueOf());
                $('.start__date').datepicker('setEndDate', endDate);
            }).on('clearDate', function (selected) {
                $('.start__date').datepicker('setEndDate', null);
            });

            $(".export-csv").on('click', function(){
                $("#practicalAttendanceForm").attr('action', baseHttpPath+'/modules/exam-center/csv-attendance');
                $("#practicalAttendanceForm").find('[type="submit"]').trigger('click');
            });
        },
    };
}(jQuery));

ExamCenterController.Summary = (function ($) {
    var attachEvents = function () {
        ExamCenterController.markAttendance();
        ExamCenterController.getExamCalendar();
        ExamCenterController.finalSaveAttendance();
        ExamCenterController.attendance();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


