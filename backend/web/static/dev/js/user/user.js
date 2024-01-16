var UserController = (function ($) {
    return {
        permission: function () {
            UserController.Permission.init();
        },
        getRole: function () {
            $('#userform-role_id').on('change', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var roleId = elem.val();
                $('.examCenter,.regional,.studyCenter, .publicExamCenter, .capacity, .stream').addClass('hide');
                if (roleId == '3') {
                    $('.regional, .publicExamCenter').addClass('hide');
                    $('.studyCenter').addClass('hide');
                    $('.examCenter').removeClass('hide');
                    $(".regional").val('').trigger("chosen:updated");
                } else if (roleId == '4' || roleId == '9' || roleId == '10' || roleId == '23' || roleId == '21' || roleId == '22' || roleId == '25' || roleId == '26' || roleId == '27' || roleId == '43' || roleId == '46') {
                    $('.examCenter, .publicExamCenter').addClass('hide');
                    $('.regional').removeClass('hide');
                    $('.studyCenter').addClass('hide');
                    $(".examCenter").val('').trigger("chosen:updated");
                } else if (roleId == '12' || roleId == '24') {
                    $('.studyCenter').removeClass('hide');
                    $('.examCenter, .publicExamCenter').addClass('hide');
                    $('.regional').addClass('hide');                    
                    $(".studyCenter").val('').trigger("chosen:updated");
                }
                else if (roleId == '17') {
                    $('.regional').addClass('hide');
                    $('.studyCenter').addClass('hide');
                    $('.publicExamCenter').removeClass('hide');
                    $(".regional, .studyCenter, .examCenter").val('').trigger("chosen:updated");
                }
                else if (roleId == '34' || roleId == '35') {
                    $('.capacity').removeClass('hide');
                    $('.stream').removeClass('hide');
                }
                else if (roleId == '36') {
                    $('.co-ordinator').removeClass('hide');
                }
            });
        },
        individualPermission: function() {
            $('.permission-checkbox').on('change', function (e) {
                e.preventDefault();
                var guid = $("#authitem-guid").val();
                if(typeof guid === "undefined" || guid === "") {
                    return;
                }
                
                $.ajax({type: 'post',
                    url: baseHttpPath + '/api/user-permission/add-permission',
                    dataType: 'json',
                    data: {permission: $(this).val(), guid: guid, type: "user",_csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
    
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
        },
    };
}(jQuery));

UserController.Permission = (function ($) {
    var attachEvents = function () {
        $('.permission').on('change', function () {
            var elem = $(this);
            if (elem.is(':checked') && elem.hasClass('view')) {
                return;
            }
            // now check with user other permission
            if (elem.is(':checked')) {
                var isChecked = elem.closest('tr').find('.view').is(':checked');
                if (!isChecked) {
                    elem.closest('tr').find('.view').prop("checked", true);
                }
            }
        });
        $('.permission-checkbox').on('change', function (e) {
            e.preventDefault();
            var guid = $("#authitem-guid").val();

            $.ajax({type: 'post',
                url: baseHttpPath + '/common/user-permission/add-permission',
                dataType: 'json',
                data: {permission: $(this).val(), guid: guid, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {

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
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));