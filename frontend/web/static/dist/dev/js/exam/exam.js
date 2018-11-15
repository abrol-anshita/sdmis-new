var ExamFeeController = (function ($) {
    return {
        selectSubject: function () {
            $('.checkbox__subject').on('change', function (e) {
                var value = $(this).prop("checked") ? true : false;
                var subjectCode = $(this).val();
                if(value){
                    $('#subject'+subjectCode).val(subjectCode);
                }else{
                    $('#subject'+subjectCode).val('');
                }
            });
            
            $('#state-reset').on('click', function(){
               location.reload(); 
            });
            
            $('#ExamSubjectForm').on('beforeSubmit', function () {
                var selectedSubjects = [];
                $('.subject-field').each(function () {
                    if ($(this).val()) {
                        selectedSubjects.push($(this).val());
                    }
                });
                if (selectedSubjects.length === 0) {
                    bootbox.alert('Please select atleast one subject.');
                    return false;
                }
            });
        }
    };
}(jQuery));