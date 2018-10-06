var AttendanceController = (function ($) {
    return {
        getSubExamCenter: function () {
            $('.regional-center').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCode = elem.val();
                if (regionalCode === "") {
                    $(".sub-exam-center").val('');
                    $(".sub-exam-center").trigger("chosen:updated");
                    return;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/admin/exam/attendance/get-sub-exam-center',
                    dataType: 'json',
                    data: {regionalCode: regionalCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $(".sub-exam-center").html(data.template);
                            $(".sub-exam-center").trigger("chosen:updated");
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
        }
    };
}(jQuery));