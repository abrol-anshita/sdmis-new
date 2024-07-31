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
                var practical_marks = ($('#' + guid + 'pr' ).val()).toString();
                var marks = ($('#' + guid + 'mr' ).val()).toString();
                var prevMarks = elem.attr('prevMarks');

                if (marks === "" && practical_marks === "") {
                    return false;
                }

                var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                var encryptedPracticalMarks = CryptoJS.AES.encrypt(practical_marks, encriptionKey).toString();
                var encryptedMarks = CryptoJS.AES.encrypt(marks, encriptionKey).toString();

                $.ajax({type: 'post',
                    url: baseHttpPath + '/award-entry/add-marks',
                    dataType: 'json',
                    data: {
                        marks: encryptedMarks, 
                        practical_marks : encryptedPracticalMarks, 
                        guid : encryptedguid, 
                        _csrf: yii.getCsrfToken()
                    },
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
                var courseCode = (elem.val()).toString();
                if (typeof courseCode === "undefined" || courseCode === "") {
                    return;
                }
                var encryptedcourseCode = CryptoJS.AES.encrypt(courseCode, encriptionKey).toString();
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/award-entry/get-subject-code',
                    dataType: 'json',
                    data: {
                        courseCode: encryptedcourseCode, 
                        _csrf: yii.getCsrfToken()
                    },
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
                var subjectCode = (elem.val()).toString();
                var regionalCode = ($('.regional_code').val()).toString();
                var academicYearCode = ($('.academic-year').val()).toString();
                var blockCode = ($('.block').val()).toString();

                if (typeof subjectCode === "undefined" || subjectCode === "") {
                    return;
                }
                if (typeof regionalCode === "undefined" || regionalCode === "") {
                    return;
                }
                var encryptedsubjectCode = CryptoJS.AES.encrypt(subjectCode, encriptionKey).toString();
                var encryptedregionalCode = CryptoJS.AES.encrypt(regionalCode, encriptionKey).toString();
                var encryptedacademicYearCode = CryptoJS.AES.encrypt(academicYearCode, encriptionKey).toString();
                var encryptedblockCode = CryptoJS.AES.encrypt(blockCode, encriptionKey).toString();
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/award-entry/get-serial-code',
                    dataType: 'json',
                    data: {
                        subjectCode: encryptedsubjectCode, 
                        regionalCode : encryptedregionalCode, 
                        academicYearCode: encryptedacademicYearCode, 
                        blockCode: encryptedblockCode, 
                        _csrf: yii.getCsrfToken(),
                    },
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