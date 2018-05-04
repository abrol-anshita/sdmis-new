
var UpgradeController = (function ($) {
    return {
        createUpdate: function () {
            UpgradeController.CreateUpdate.init();
        }
    };
}(jQuery));

UpgradeController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        createUpdateAppVersion();
    };

    $('.changeSchoolBox').on('change', function (e) {
        e.preventDefault();
        var elem = $(this);
        var schoolId = $(this).val();
        var fromRequest = $(this).data('type');
        $.ajax({
            type: 'POST',
            data: {schoolId: schoolId, _csrf: yii.getCsrfToken()},
            url: baseHttpPath + '/upgrade/version',
            dataType: 'json',
            success: function (data, textStatus, jqXHR) {
                if (data.success == "1") {

                    $(elem).closest('form').find('.app-version-id').val(data.model.id)
                    $(elem).closest('form').find('.app-version-unqid').val(data.model.unqid);

                    if (fromRequest === 'android-student') {
                        $('#appversion-android_student_current_version').val(data.model.android_student_current_version);
                        $('#appversion-android_student_stable_version').val(data.model.android_student_stable_version);
                    } else if (fromRequest === 'ios-student') {
                        $('#appversion-ios_student_current_version').val(data.model.ios_student_current_version);
                        $('#appversion-ios_student_stable_version').val(data.model.ios_student_stable_version);

                    } else if (fromRequest === 'android-staff') {
                        $('#appversion-android_staff_current_version').val(data.model.android_staff_current_version);
                        $('#appversion-android_staff_stable_version').val(data.model.android_staff_stable_version);
                    } else if (fromRequest === 'ios-staff') {
                        $('#appversion-ios_staff_current_version').val(data.model.ios_staff_current_version);
                        $('#appversion-ios_staff_stable_version').val(data.model.ios_staff_stable_version);

                    }
                }
                else {
                     $(elem).closest('form').find("input[type=text]").val(""); 
                     $(elem).closest('form').find(".app-version-id").val(""); 
                     $(elem).closest('form').find(".app-version-unqid").val(""); 
                 }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                toastr.error(jqXHR.responseText);
            },
            beforeSend: function (jqXHR, settings) {
                $('#globalLoader').show();
            },
            complete: function (jqXHR, textStatus) {
                $('#globalLoader').hide();
            }
        });
    });


    var createUpdateAppVersion = function () {

        $('#AppVersionForm').on('beforeSubmit', function (e) {

            AppVersionAjaxForm($(this));
        }).on('submit', function (e) {
            e.preventDefault();
        });
    };


    var AppVersionAjaxForm = function (elem) {
        var url = elem.attr("action");
        var postData = elem.serialize();

        if (elem.find('.has-error').length) {
            return false;
        }

        $.ajax({
            url: url,
            type: "POST",
            data: postData,
            dataType: 'json',
            success: function (data) {
                if (data.success == '1') {
                    var message = (data.isUpdate) ? 'Record updated successfully.' : 'Record inserted successfully.'
                    toastr.success(message);
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                $('.appVersionSubmitBtn').prop('disabled', false).html('Save');
                toastr.error(jqXHR.responseText);
                 //$().General_ShowErrorMessage({message: jqXHR.responseText});
            },
            beforeSend: function (jqXHR, settings) {
                $('.appVersionSubmitBtn').prop('disabled', true).html('Please Wait...');
            },
            complete: function (jqXHR, textStatus) {
                $('.appVersionSubmitBtn').prop('disabled', false).html('Save');
                 
            }
        });
    };


    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));