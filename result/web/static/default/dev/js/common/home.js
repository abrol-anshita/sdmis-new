var HomeController = (function ($) {
    return {
        uploadResult: function () {
            HomeController.Dashboard.init();
            $('.datepicker').datepicker();
            $('#uploadPublicExam').uploadFile({
                beforeSend: function (file, xhr, formData) {
                    
                    var resultDate = $('#result_date').val();
                    var resultType = $('#result_type').val();
                    var examYear = $('#exam_year').val();
                    var examBlock = $('#exam_block').val();
                    if (typeof resultDate === "undefined" || resultDate === "") {
                        $.fn.ShowFlashMessages({
                            type: 'error',
                            message: 'Result declared date can not be blank.'
                        });
                        throw 'Result declared date can not be blank.';
                    }
                    if (typeof resultType === "undefined" || resultType === "") {
                        $.fn.ShowFlashMessages({
                            type: 'error',
                            message: 'Please select a result type'
                        });
                        throw 'Result type can not be blank.';
                    }
                    if (typeof examYear === "undefined" || examYear === "") {
                        $.fn.ShowFlashMessages({
                            type: 'error',
                            message: 'Please select exam year'
                        });
                        throw 'Exam Year can not be blank.';
                    }
                    if (typeof examBlock === "undefined" || examBlock === "") {
                        $.fn.ShowFlashMessages({
                            type: 'error',
                            message: 'Please select exam block'
                        });
                        throw 'Exam Block can not be blank.';
                    }
                    
                    formData.append('date', resultDate);
                    formData.append('result_type', resultType);
                    formData.append('exam_year', examYear);
                    formData.append('exam_block', examBlock);
                },
                onComplete: function () {
                    $.fn.ShowFlashMessages({
                        type: 'success',
                        message: 'Thank you for uploading your exam result file. It will process in the background and you will be notified once the process completes.'
                    });
                }
            });

        },
        dashboard: function () {
            HomeController.Dashboard.init();
        }
    };
}(jQuery));
HomeController.Dashboard = (function ($) {
    var attachEvents = function () {
        $('#result_type').change(function(){
            $('#exam_block').html('');
            var html = '<select><option>Select Exam Block</option>';
            if ($(this).val() == 1) {
                html += '<option value="104">April-May (Public Exam)</option><option value="110">October-November (Public Exam)</option>';
            } else if($(this).val() == 2) {
                var currentYear = new Date().getFullYear();
                var odeBlocks = {
                    101: 'January (1-15)',
                    201: 'January (16-31)',
                    102: 'Februrary (1-15)',
                    202: 'Februrary (16-28/29)',
                    103: 'March (1-15)',
                    203: 'March (16-31)',
                    104: 'April-May (Public Exam)',
                    107: 'July (1-15)',
                    207: 'July (16-31)',
                    108: 'August (1-15)',
                    208: 'August (16-31)',
                    109: 'September (1-15)',
                    209: 'September (16-31)',
                    112: 'December (1-15)',
                    212: 'December (16-31)',
                }
                for (var odeBlock in odeBlocks) {
                    html += '<option value="' + odeBlock + '">' + odeBlocks[odeBlock] + '</option>'
                }
            }
            html += '</select>';
            $('#exam_block').html(html);
            $('#exam_block').trigger("chosen:updated"); ;
        })
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));