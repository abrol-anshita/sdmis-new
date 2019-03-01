var TmaController = (function ($) {
    return {
        listing: function() {
            StudyCenterController.Listing.init();
        },
        createUpdate: function () {
            TmaController.CreateUpdate.init();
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
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

