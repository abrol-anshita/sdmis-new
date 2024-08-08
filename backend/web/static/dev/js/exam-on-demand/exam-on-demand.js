
var ExamOnDemandController = (function ($) {
    return {
        createUpdate: function () {
            ExamOnDemandController.CreateUpdate.init();
        }
    };
}(jQuery));

ExamOnDemandController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        getStudentSubject();
    };
    
    var getStudentSubject = function(){
        $('.enrollno').on('change',function(e) {
            e.preventDefault();
            var elem = $(this);
            var enr_no = elem.val();
            if (enr_no === "" || enr_no === "undefined" ) {
                $(".subcode").val('');
                return;
            }
            var encryptedenrno = CryptoJS.AES.encrypt(enr_no, encriptionKey).toString();
            $.ajax({type: 'post',
                    url: baseHttpPath + '/exam-on-demand/get-subject',
                    dataType: 'json',
                    data: {enrollment_no: encryptedenrno, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $(".subcode").html(data.template);
                            $(".subcode").trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $.fn.ShowFlashMessages({type: 'error', message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                        $.fn.showScreenLoader();
                    },
                    complete: function (jqXHR, textStatus) {
                        $.fn.hideScreenLoader();
                    }
                });
        });
        
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));