
var ExamController = (function ($) {
    return {
        createUpdate: function () {
            ExamController.CreateUpdate.init();
        },
        getExamCenter: function() {
            $('#attendancesheetsearch-regional_center_code').on('change', function (){
                var elem = $(this);
                var regionalCenterCode = elem.val();
                if (typeof regionalCenterCode === "undefined" || regionalCenterCode === "") {
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/exam/attendance-sheet/get-exam-center',
                    dataType: 'json',
                    data: {regionalCenterCode: regionalCenterCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#attendancesheetsearch-exam_center_id').html(data.template);
                            $("#attendancesheetsearch-exam_center_id").trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
                        }else{
                            $('#attendancesheetsearch-exam_center_id').html('');
                            $("#attendancesheetsearch-exam_center_id").trigger("chosen:updated");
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
//            $('#attendancesheetsearch-regional_center_code').trigger('change');
        },
        getExamSubCenter: function() {
            $('#attendancesheetsearch-exam_center_id').on('change', function (){
                var elem = $(this);
                var examCenterId = elem.val();
                if (typeof examCenterId === "undefined" || examCenterId === "") {
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/exam/attendance-sheet/get-exam-sub-center',
                    dataType: 'json',
                    data: {examCenterId: examCenterId, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#attendancesheetsearch-exam_center_code').html(data.template);
                            $("#attendancesheetsearch-exam_center_code").trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
                            
                            $('#attendancesheetsearch-subject_code').html(data.subjectTemplate);
                            $("#attendancesheetsearch-subject_code").trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
                            
                            $('#attendancesheetsearch-date').html(data.dateTemplate);
                            $("#attendancesheetsearch-date").trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
                        }else{
                            $('#attendancesheetsearch-exam_center_code').html('');
                            $("#attendancesheetsearch-exam_center_code").trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
                            
                            $('#attendancesheetsearch-subject_code').html('');
                            $("#attendancesheetsearch-subject_code").trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
                            
                            $('#attendancesheetsearch-date').html('');
                            $("#attendancesheetsearch-date").trigger("chosen:updated");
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
//            $('#attendancesheetsearch-exam_center_id').trigger('change');
        },
        getDatePicker: function() {
            $(".exam__date").datepicker({
                format: 'dd-mm-yyyy',
                autoclose: true,
            });
        }
    };
}(jQuery));
ExamController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        ExamController.getExamCenter();
        ExamController.getExamSubCenter();
        ExamController.getDatePicker();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));