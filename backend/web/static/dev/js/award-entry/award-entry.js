(function ($) {
    $.fn.uploadFile = function (options) {
        var defaults = {
            maxFilesize: 10,
            uploadMultiple: false,
            addRemoveLinks: true,
            acceptedFiles: "image/*",
            onSuccess: function () {},
            onError: function () {},
            beforeSend: function () {},
            beforeAdded: function () {},
            onComplete: function () {}
        };

        var opts = $.extend({}, defaults, options);
        Dropzone.autoDiscover = false;
        return this.each(function () {
            var elem = $(this);
            $.fn.upload(elem, opts);
        });
    };

    $.fn.upload = function (elem, opts) {
        var id = elem.attr('id');
        new Dropzone('#'+id, {
            //  maxFiles: opts.maxImage,
            paramName: "file",
            // addRemoveLinks: opts.addRemoveLinks,
            //  maxFilesize: opts.maxFilesize,
            //  uploadMultiple: opts.uploadMultiple,
            //acceptedFiles: '.DBF,.dbf',
            url: baseHttpPath + "/common/upload-file/upload-award-entry",
            init: function () {
                this.on("addedfile", function (file) {
                    if (opts.beforeAdded && typeof opts.beforeAdded === 'function') {
                        opts.beforeAdded(file);
                    }
                });
                this.on("sending", function (file, xhr, formData) {
                    if (opts.beforeSend && typeof opts.beforeSend === 'function') {
                        opts.beforeSend(file, xhr, formData);
                    }
                });
                this.on("success", function (file, response) {
                    if (opts.onSuccess && typeof opts.onSuccess === 'function') {
                        opts.onSuccess(file, response);
                    }
                });
                this.on("complete", function (file) {
                    if (opts.onComplete && typeof opts.onComplete === 'function') {
                        opts.onComplete(file);
                    }
                });
            }
        });
    };

}(jQuery));
var AwardEntryController = (function ($) {
    return {
        uploadEntries: function () {
            $('#uploadAwardEntries').uploadFile({
                beforeSend: function (file, xhr, formData) {
                   
                },
                onComplete: function () {
                    $.fn.ShowFlashMessages({
                        type: 'success',
                        message: 'Thank you for uploading your exam result file. It will process in the background and you will be notified once the process completes.'
                    });
                }
            });

        },
        
        addMarks: function () {
            $('.add_marks').on('blur', function (e) {
                e.preventDefault();
                var elem = $(this);
                //var marks  = elem.val();
                var guid = elem.attr('guid');
                var practical_marks = $('#' + guid + 'pr' ).val();
                var marks = $('#' + guid + 'mr' ).val();
                var prevMarks = elem.attr('prevMarks');

                if (marks === "" && practical_marks === "") {
                    return false;
                }

                $.ajax({type: 'post',
                    url: baseHttpPath + '/award-entry/add-marks',
                    dataType: 'json',
                    data: {marks: marks, practical_marks : practical_marks, guid : guid, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            if(marks == 'null'){
                                elem.val('');
                            }
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                        elem.val(prevMarks);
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
        
        getSubjectCode: function() {
            $('.course_code').on('change', function (){
                var elem = $(this);
                var courseCode = elem.val();
                if (typeof courseCode === "undefined" || courseCode === "") {
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/award-entry/get-subject-code',
                    dataType: 'json',
                    data: {courseCode: courseCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.subject_code').html(data.template);
                            $(".subject_code").trigger("chosen:updated");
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
        },
        
        getSerialCode: function() {
            $('.subject_code').on('change', function (){
                var elem = $(this);
                var subjectCode = elem.val();
                var regionalCode = $('.regional_code').val();
                var academicYearCode = $('.academic-year').val();
                var blockCode = $('.block').val();
                if (typeof subjectCode === "undefined" || subjectCode === "") {
                    return;
                }
                if (typeof regionalCode === "undefined" || regionalCode === "") {
                    return;
                }
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/award-entry/get-serial-code',
                    dataType: 'json',
                    data: {subjectCode: subjectCode, regionalCode : regionalCode, academicYearCode: academicYearCode, blockCode: blockCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.sheet_serial_no').html(data.template);
                            $(".sheet_serial_no").trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
                            
                            var value = $('.sheet_serial_no').data('value');
                            if(value){
                                $('.sheet_serial_no').val(value);
                                $(".sheet_serial_no").trigger("chosen:updated");
                                $(".chzn-select").chosen({width: '100%'});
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
            $('.subject_code').trigger('change');        
        },
        
    
    };
}(jQuery));