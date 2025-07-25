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
                $('.examCenter,.regional,.studyCenter, .publicExamCenter, .capacity, .stream, .js-projectManager').addClass('hide');
                if (roleId.indexOf('EXAMCENTER') !== -1) {
                    $('.regional, .publicExamCenter, .js-projectManager').addClass('hide');
                    $('.studyCenter').addClass('hide');
                    $('.examCenter').removeClass('hide');
                    $(".regional").val('').trigger("chosen:updated");
                    $(".publicExamCenter").val('').trigger("chosen:updated");
                    $(".studyCenter").val('').trigger("chosen:updated");
                    $(".examCenter").val('').trigger("chosen:updated");
                    $(".js-projectManager").val('').trigger("chosen:updated");
                } else if (roleId.filter(value => ['REGIONALCENTER', 'VERIFIER', 'MAKER', 'STUDENT_ESERVICE_MAKER', 'STUDENT_ESERVICE_VERIFIER', 'RC_EXAMINATION', 'TOC_MANAGER', 'STUDENT_ESERVICE_VIEWER', 'STUDENT_ESERVICE_APPROVER', 'RESULT_CORRECTION_VE', 'SPOT_EVALUATION_CENTRE'].includes(value)).length > 0) {
                    $('.examCenter, .publicExamCenter, .js-projectManager').addClass('hide');
                    $('.regional').removeClass('hide');
                    $('.studyCenter').addClass('hide');
                    $(".examCenter").val('').trigger("chosen:updated");
                    $(".regional").val('').trigger("chosen:updated");
                    $(".publicExamCenter").val('').trigger("chosen:updated");
                    $(".studyCenter").val('').trigger("chosen:updated");
                    $(".js-projectManager").val('').trigger("chosen:updated");
                } else if (roleId.indexOf('STUDYCENTER') !== -1 || roleId.indexOf('NODAL_CENTER') !== -1) {
                    $('.studyCenter').removeClass('hide');
                    $('.examCenter, .publicExamCenter, .js-projectManager').addClass('hide');
                    $('.regional').addClass('hide');                    
                    $(".studyCenter").val('').trigger("chosen:updated");
                    $(".js-projectManager").val('').trigger("chosen:updated");
                }
                else if (roleId.indexOf('PUBLIC_EXAM_CENTER') !== -1) {
                    $('.regional').addClass('hide');
                    $('.studyCenter').addClass('hide');
                    $('.publicExamCenter').removeClass('hide');
                    $(".regional, .studyCenter, .examCenter, .js-projectManager").val('').trigger("chosen:updated");
                }
                else if (roleId.indexOf('ADMISSION_VERIFIER') !== -1 || roleId.indexOf('ADMISSION_APPROVER') !== -1) {
                    $('.capacity').removeClass('hide');
                    $('.stream').removeClass('hide');
                }
                else if (roleId.indexOf('COORDINATOR') !== -1) {
                    $('.co-ordinator').removeClass('hide');
                }
                else if (roleId.indexOf('PROJECT_MANAGER') !== -1) {
                    $('.publicExamCenter, .js-projectManager').addClass('hide');
                    $('.studyCenter').addClass('hide');
                    $('.examCenter').addClass('hide');
                    $('.js-projectManager').removeClass('hide');
                    $('.regional').removeClass('hide');
                    $(".publicExamCenter").val('').trigger("chosen:updated");
                    $(".studyCenter").val('').trigger("chosen:updated");
                    $(".examCenter").val('').trigger("chosen:updated");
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
        delinkGoogleAuthenticator:function(){
            $('.delinkGoogleAuthKeyConfirmation').off('click').on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var url = elem.attr('href');
                if (typeof url === 'undefined' || url === '') {
                    return;
                }
                bootbox.confirm({
                    title: "Confirm",
                   message: 'Are you sure you want to Delink Google Authenticator for this user?',
                    className: "modal__wrapper adm-u-bootbox-customizedV2 design2",
                    buttons: {
                        confirm: {
                            label: 'Yes',
                            className: 'btn c-button c-button-rounded c-button-success bootbox-accept btn-primary'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'btn c-button c-button-rounded c-button-inverse bootbox-cancel btn-default '
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            $.ajax({type: 'post',
                                url: url,
                                dataType: 'json',
                                data: {_csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        elem.remove();
                                        $().ShowFlashMessages({type: 'success', message: "Google Authenticator Key De-Linked Successfully."});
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
        }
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