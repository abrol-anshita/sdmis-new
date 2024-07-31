
var SummativeAssessmentController = (function($) {
    
    return {
        summary: function(){
            SummativeAssessmentController.Summary.init();
        },
        getStudyCenterSubject: function() {
            $('#courseCode').on('change', function (){
                var studyCentre = ($('#studyCentreId').val()).toString();
                var elem = $(this);
                var courseCode = (elem.val()).toString();
                if(studyCentre == ""){
                    bootbox.alert("Invalid StudyCentre", function(){
                        elem.val('');
                        elem.trigger("chosen:updated");
                    })
                    return ;
                }
                if(courseCode == ""){
                    bootbox.alert("Invalid Course");
                    return;
                }
                var assessmenttype = ($('#assessmentType').val()).toString();
                var encryptedCourseCode = CryptoJS.AES.encrypt(courseCode, encriptionKey).toString();
                var encryptedAssessmenttype = CryptoJS.AES.encrypt(assessmenttype, encriptionKey).toString();
                var encryptedStudyCentre = CryptoJS.AES.encrypt(studyCentre, encriptionKey).toString();
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/summative-assessment/get-exam-centre-subject',
                    dataType: 'json',
                    data: {examCentreCode: encryptedStudyCentre,courseCode: encryptedCourseCode,assessmenttype: encryptedAssessmenttype, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#subjectCode').html(data.template);
                            $('#subjectCode').trigger("chosen:updated");
                        }
                        var subjectCode = $('#subjectCode').data('subject-code');
                        if(subjectCode !== ""){
                            $('#subjectCode').val(subjectCode);
                            $('#subjectCode').trigger("chosen:updated");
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
    }
    
}(jQuery));

SummativeAssessmentController.Summary = (function($) {
    var attachEvents = function () {
        
        SummativeAssessmentController.getStudyCenterSubject();
        
        $('#regionalCode').on('change',function(){
            var elem = $(this);
            var regionalCode = (elem.val()).toString();
            var assessmenttype = ($('#assessmentType').val()).toString();

            var encryptedRegionalCode = CryptoJS.AES.encrypt(regionalCode, encriptionKey).toString();
            var encryptedAssessmenttype = CryptoJS.AES.encrypt(assessmenttype, encriptionKey).toString();
            $.ajax({
                type: 'POST',
                url: baseHttpPath + '/summative-assessment/get-study-centre-by-regional-code',
                dataType: 'json',
                data: {regionalcode: encryptedRegionalCode,assessmenttype: encryptedAssessmenttype, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        $('#studyCentreId').html(data.template);
                        $('#studyCentreId').trigger("chosen:updated");
                    }
                    var studyCentreId = $('#studyCentreId').data('study-centre-id');
                    if(typeof studyCentreId !==  "undefined" && studyCentreId !== ""){
                        $('#studyCentreId').val(studyCentreId);
                        $('#studyCentreId').trigger("chosen:updated");
                        if($('#studyCentreId').val() !== "" && $('#courseCode').val() !== ""){
                            $('#courseCode').trigger('change');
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
        });
        if($('#studyCentreId').val() !== "" && $('#courseCode').val() !== ""){
            $('#courseCode').trigger('change');
        }
        if($('#regionalCode').val() !== ""){
            $('#regionalCode').trigger('change');
        }  
        $('#downloadFormat').on('click',function(){
           $('#isDownloadFormat').val(1);
        });
        $('#downloadData').on('click',function(){
           $('#isDownloadData').val(1);
        });
        $('#freeze').on('click',function(e){
            if($('#isFreeze').val() != 1){
                var subjectCode = $('#subjectCode').val();
                if (subjectCode == "") {
                    bootbox.alert("Please Select Subject");
                    return;
                }
                $('#isFreeze').val(1);
            }
            else{
                bootbox.alert("Subject data already freezed");
                e.preventDefault();
                return;
            }
            
        });
        
        function saveSummativeRecord(guid,sumMarks,attendanceType,examinerId){
            var sumMarksData = (sumMarks).toString();
            var examinerIdData = (examinerId).toString();
            var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
            var encryptedSumMarks = CryptoJS.AES.encrypt(sumMarksData, encriptionKey).toString();
            var encryptedAttendanceType = CryptoJS.AES.encrypt(attendanceType, encriptionKey).toString();
            var encryptedExaminerId = CryptoJS.AES.encrypt(examinerIdData, encriptionKey).toString();
            $.ajax({type: 'post',
                url: baseHttpPath + '/summative-assessment/update',
                dataType: 'json',
                data: {guid:encryptedguid,sumMarks:encryptedSumMarks,attendanceType:encryptedAttendanceType,examinerId:encryptedExaminerId, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        if (data.attendanceType == 'Absent') {
                            $('#sumMarks-'+data.id).val('').prop('disabled',true);
                            if(data.sumMarks != ''){
                                $('#sumMarks-'+data.id).trigger('change');
                            }
                        }
                        else{
                            $('#sumMarks-'+data.id).val(data.sumMarks).prop('disabled',false);
                        }
                    }else{
                        $.fn.General_ShowErrorMessage({
                            title: 'Invalid Marks',
                            message: data.errors.summative_marks,
                        });
                        elem.val('');
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    $().ShowFlashMessages({type: 'error', message: jqXHR.responseText});
                },
            });   
        }
        if($(".update-examiner").val() != ""){
            $(".update-examiner").change();
        }
        
        $(".update-examiner").on('change',function(){
            var elem = $(this);
            var guid= elem.data('guid');
            var id = elem.data('id');
            var sumMarks = $('#sumMarks-'+id).val();
            var attendanceType = $('#attendance-'+id).val();
            var examinerId = $(this).val();
            
            saveSummativeRecord(guid,sumMarks,attendanceType,examinerId);
               
        });  
        
        $(".update-award").on('change',function(){
            var elem = $(this);
            var guid= elem.data('guid');
            var id = elem.data('id');
            var sumMarks = elem.val();
            var attendanceType = $('#attendance-'+id).val();
            var examinerId = $('#examiner-'+id).val();  
            
             saveSummativeRecord(guid,sumMarks,attendanceType,examinerId);
        });   
        
        $(".update-attendance").on('change',function(){
            var elem = $(this);
            var guid= elem.data('guid');
            var id = elem.data('id');
            var sumMarks = $('#sumMarks-'+id).val();
            var attendanceType = elem.val();
            var examinerId = $('#examiner-'+id).val();  
            
             saveSummativeRecord(guid,sumMarks,attendanceType,examinerId);
        });   
    }
    
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

