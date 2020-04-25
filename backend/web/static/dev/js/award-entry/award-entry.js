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
    };
}(jQuery));