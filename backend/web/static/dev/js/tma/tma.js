var TmaController = (function ($) {
    return {
        listing: function() {
            StudyCenterController.Listing.init();
        },
        createUpdate: function () {
            TmaController.CreateUpdate.init();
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
        
        changeSubject: function () {
            $('.course-code').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var courseCode = elem.val();
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/get-subject',
                    dataType: 'json',
                    data: {courseCode: courseCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.dropdownSubject').html(data.template);
                            $('.chzn-select').trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    }
                });
            });
        },
        
        checkNumber: function(){
             $('.tmaMarks').on('keypress', function(e){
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
              var studentId = elem.data('student-id');
              var maxMarks = elem.data('max-marks');
              var tmaMarks = elem.val();
              if(tmaMarks < 0){
                  $().General_ShowErrorMessage({message: "Marks cannot be negative"}); 
                  $(this).focus();
                  return;
              }
              
              if(maxMarks > 0 && tmaMarks > maxMarks){
                  $().General_ShowErrorMessage({message: "Marks cannot be greater than maximum marks"}); 
                  $(this).focus();
                  return;
              }
              if(typeof subjectCode === "undefined" || subjectCode === "") {
                  return;
              }
              var url = baseHttpPath + '/tma/update-tma-marks';
              $.ajax({
                type: 'POST',
                url: url,
                dataType: 'json',
                data: {subjectCode: subjectCode, studentId: studentId, tmaMarks: tmaMarks,_csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        window.location.reload();
                       /* $.fn.ShowFlashMessages({
                            type: 'success',
                            message: 'Marks updated successfully'
                        })*/;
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
    };
}(jQuery));

TmaController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        TmaController.updateTmaMarks();
        TmaController.changeStudyCenter();
        TmaController.changeSubject();
        TmaController.checkNumber();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

