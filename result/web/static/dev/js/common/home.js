var HomeController = (function ($) {
    return {
        dashboard: function () {
            HomeController.Dashboard.init();
        }
    };
}(jQuery));
HomeController.Dashboard = (function ($) {
    var attachEvents = function () {
        new Dropzone("#public_exam_dropzone", {
            maxFiles: 1,
            paramName: "file",
            addRemoveLinks: 1,
            //maxFilesize: 1,
           // acceptedFiles: opts.acceptedFiles,
            url: baseHttpPath + "/upload-file/upload",
            init: function () {
                this.on("addedfile", function (file) {
//                    if (opts.beforeAdded && typeof opts.beforeAdded === 'function') {
//                        opts.beforeAdded(file);
//                    }
                });
                this.on("sending", function (file, xhr, formData) {
                    // formData.append('cloudUpload', 1);
//                    if (opts.beforeSend && typeof opts.beforeSend === 'function') {
//                        opts.beforeSend(file, xhr, formData);
//                    }
                });
                this.on("success", function (file, response) {
//                    if (opts.onSuccess && typeof opts.onSuccess === 'function') {
//                        opts.onSuccess(file, response);
//                    }
                });
                this.on("complete", function (file) {
//                    if (opts.onComplete && typeof opts.onComplete === 'function') {
//                        opts.onComplete(file);
//                    }
                });
            }
        });

    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));