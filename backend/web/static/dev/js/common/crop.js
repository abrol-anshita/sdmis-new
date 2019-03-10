var cropImageModal = $('#cropImageModal');
var CropController = (function ($) {
    return {
        crop: function () {
            CropController.CropImage.init();
        }
    };
}(jQuery));


CropController.CropImage = (function ($) {
    var attachEvents = function () {

        $('.croppingImages').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var elem = $(this);

            var image = elem.data('path');
            if (typeof image === "undefined" || image === "") {
                return;
            }
            var mediaId = elem.data('id');
            if (typeof mediaId === "undefined" || mediaId === "") {
                return;
            }

            $('#cropImageBlock').attr('src', image);
            cropImageModal.modal('show');
            $('.cropMediaId').val(mediaId);
        });


        var cropBoxData;
        var canvasData;
        var cropper;
        var image = document.querySelector('#cropImageBlock');
        cropImageModal.on('shown.bs.modal', function () {
            cropper = new Cropper(image, {
                movable: false,
                zoomable: false,
                scalable: false
            });

        }).on('hidden.bs.modal', function () {
            cropBoxData = cropper.getCropBoxData();
            canvasData = cropper.getCanvasData();
            cropper.destroy();
        });

        cropImageModal.off('click', '.rotateImage');
        cropImageModal.on('click', '.rotateImage', function (e) {
            cropper.rotate(90);
        });

        cropImageModal.on('click', '.rotateReset', function (e) {
            cropper.reset();
        });

        var btnClicked = false;
        cropImageModal.off('click', 'button.btnSubmitCrop');
        cropImageModal.on('click', 'button.btnSubmitCrop', function (e) {
            e.preventDefault();
            e.stopPropagation();

            if (btnClicked) {
                return;
            }

            btnClicked = true;
            var btnObj = $(this);
            
            var mediaId = $('.cropMediaId').val();
            if (typeof mediaId === "undefined" || mediaId === "") {
                return;
            }

            var data = cropper.getData();
            data.mediaId = mediaId;
            data._csrf = yii.getCsrfToken();

            $.ajax({
                url: baseHttpPath + '/api/crop-media',
                type: 'post',
                data: data,
                dataType: 'json',
                success: function (data) {
                    btnClicked = false;
                    if (data.success == 1) {

                    } else {
                        $().General_ShowNotification({message: 'Successfully cropped'});
                    }
                    $('#ModalCropImage').modal('hide');
                },
                error: function (jqXHR, textStatus, errorThrown) {
                     $.fn.ShowFlashMessages({type: 'error', message: jqXHR.responseText});
                },
                beforeSend: function (jqXHR, settings) {
                    $(btnObj).html('<i class="fa fa-spin fa-spinner"></i> Please wait...');
                },
                complete: function (jqXHR, textStatus) {
                    $(btnObj).html('<i class="fa fa-save"></i> Save');
                    btnClicked = false;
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

