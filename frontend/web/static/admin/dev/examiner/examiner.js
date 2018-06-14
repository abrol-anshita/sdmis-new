var ExaminerController = (function ($) {
    return {
        summary: function () {
            ExaminerController.Summary.init();
        },
        updateStatus: function () {
            $('.updateExamPaper').on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === '') {
                    return;
                }

                $.ajax({
                    type: 'GET',
                    url: url,
                    dataType: 'json',
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            if (data.status == "1") {
                                elem.attr('title', 'Verified');
                                elem.removeClass('updateExamPaper');
                                elem.html("<span class='badge badge-success'><span class='title'>Verified</span> <i class='fa fa-spin fa-spinner spinner'></i></span>");
                            } else {
                                elem.attr('title', 'Pending');
                                elem.html("<span class='badge badge-danger'><span class='title'>Pending</span> <i class='fa fa-spin fa-spinner spinner'></i></span>");
                            }
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        elem.find('.badge').removeClass('badge--spins');
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                        elem.find('.badge').addClass('badge--spins');
                    },
                    complete: function (jqXHR, textStatus) {
                        elem.find('.badge').removeClass('badge--spins');
                    }
                });
            });
        }
    };
}(jQuery));

ExaminerController.Summary = (function ($) {
    var attachEvents = function () {
        ExaminerController.updateStatus();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


