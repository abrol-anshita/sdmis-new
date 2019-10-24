
var PageController = (function ($) {
    return {
        summary: function () {
            PageController.Summary.init();
        },
        ckeditor: function () {
            CKEDITOR.replace('editor', {
                height: 800,
                toolbar: [
                    {name: 'document', items: ['Source']},
                    {name: 'basicstyles', groups: ['basicstyles'], items: ['Bold', 'Italic', 'Underline', '-', 'Strike', '-', 'RemoveFormat', 'CopyFormatting', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-', 'Link', 'Unlink']},
                    {clipboard: 'clipboard', items: ['PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']},
                    {name: 'paragraph', groups: ['list', 'indent', 'blocks', 'align', 'bidi'], items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote']},
                    {name: 'styles', items: ['Styles', 'Format', 'FontSize']},
                    {name: 'insert', items: ['Table', 'HorizontalRule', 'SpecialChar', '-', 'Embed', '-', 'UploadImage']},
                    {name: 'tools', items: ['Maximize']}
                ],
                allowedContent: true,
                extraPlugins: 'justify,uploadimage,autogrow,image2,customstyles',
                removePlugins: 'liststyle,tabletools,scayt,contextmenu',
                autoGrow_minHeight: 400,
                autoGrow_maxHeight: 1800,
                autoGrow_onStartup: true,
                disableNativeSpellChecker: false
            });

            CKEDITOR.on('instanceReady', function () {
                $.each(CKEDITOR.instances, function (instance) {
                       this.document.on("keyup", function (e) {
                        for (instance in CKEDITOR.instances) {
                           CKEDITOR.instances[instance].updateElement();
                        }
                    });
                       this.document.on("paste", function (e) {
                        for (instance in CKEDITOR.instances) {
                           CKEDITOR.instances[instance].updateElement();
                        }
                    });
                });
            });
        }
    };
}(jQuery));


PageController.Summary = (function ($) {
    var attachEvents = function () {
        PageController.ckeditor();
        $('.uploadPagePhoto').uploadFile({
            onSuccess: function (file, response) {
                if(response.success == "1") {
                   $('.uploadPagePhoto').append('<img src="'+response.media.cdnPath+'"  />');
                   $('#pageform-page_media_id').val(response.media.orig);
                   $('.c-uploadwrap__textsection').addClass("d-none");
                   
                } 
            }
        });
        $('.deletePageMedia').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            var elem = $(this);
            var mediaId = elem.data('mediaid');
            var pageGuid = $('#pageform-guid').val();
            if(typeof mediaId === "undefined" || mediaId === "" || typeof pageGuid === "undefined" || pageGuid === "" ) {
                return;
            }
            
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to delete this page media?',
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'c-button c-button-rounded c-button-success'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'c-button c-button-rounded c-button-inverse'
                    }
                },
                callback: function (result) {
                    if (result == true) {
                        $.ajax({type: 'post',
                            url: baseHttpPath + '/page/delete-media',
                            dataType: 'json',
                            data: {mediaId: mediaId, pageGuid: pageGuid, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                   window.location = window.location ;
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
                    }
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


