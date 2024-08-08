var UserController = (function ($) {
    return {
        permission: function () {
            UserController.Permission.init();
        },
        summary: function () {
            UserController.Summary.init();
        },
        encrypt: function() {
            $('#userForm').on('beforeSubmit', function(e){
                //console.log('sss');
                var password = $('#userform-password').val();
                var verifyPassword = $('#userform-verifypassword').val();
                var encryptedPassword = CryptoJS.AES.encrypt(password, encriptionKey).toString();
                var encryptedVerifyPassword = CryptoJS.AES.encrypt(verifyPassword, encriptionKey).toString();
                
                $('#userform-verifypassword').val(encryptedVerifyPassword);
                $('#userform-password').val(encryptedPassword);
                
                return true;
            });
        },
        aiEncrypt: function() {
            
            $('#TransactionSearchForm').on('beforeSubmit', function(e){
                var password = $('#resetstudycenterpassword-new_password').val();
                var verifyPassword = $('#resetstudycenterpassword-confirm_new_password').val();
                var encryptedPassword = CryptoJS.AES.encrypt(password, encriptionKey).toString();
                var encryptedVerifyPassword = CryptoJS.AES.encrypt(verifyPassword, encriptionKey).toString();
                
                $('#resetstudycenterpassword-confirm_new_password').val(encryptedVerifyPassword);
                $('#resetstudycenterpassword-new_password').val(encryptedPassword);
                
                return true;
            });
        },
        seEncrypt: function() {
            
            $('#userForm').on('beforeSubmit', function(e){
                var password = $('#resetsubjectexpertpassword-new_password').val();
                var verifyPassword = $('#resetsubjectexpertpassword-confirm_new_password').val();
                var encryptedPassword = CryptoJS.AES.encrypt(password, encriptionKey).toString();
                var encryptedVerifyPassword = CryptoJS.AES.encrypt(verifyPassword, encriptionKey).toString();
                
                $('#resetsubjectexpertpassword-confirm_new_password').val(encryptedVerifyPassword);
                $('#resetsubjectexpertpassword-new_password').val(encryptedPassword);
                
                return true;
            });
        },
        getRole: function () {
            $('#userform-role_id').on('change', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var roleId = elem.val();
                $('.examCenter,.regional,.studyCenter, .publicExamCenter, .capacity, .stream').addClass('hide');
                if (roleId.indexOf('EXAMCENTER') !== -1) {
                    $('.regional, .publicExamCenter').addClass('hide');
                    $('.studyCenter').addClass('hide');
                    $('.examCenter').removeClass('hide');
                    $(".regional").val('').trigger("chosen:updated");
                } else if (roleId.filter(value => ['REGIONALCENTER', 'VERIFIER', 'MAKER', 'STUDENT_ESERVICE_MAKER', 'STUDENT_ESERVICE_VERIFIER', 'RC_EXAMINATION', 'TOC_MANAGER', 'STUDENT_ESERVICE_VIEWER', 'STUDENT_ESERVICE_APPROVER', 'RESULT_CORRECTION_VE', 'SPOT_EVALUATION_CENTRE'].includes(value)).length > 0) {
                    $('.examCenter, .publicExamCenter').addClass('hide');
                    $('.regional').removeClass('hide');
                    $('.studyCenter').addClass('hide');
                    $(".examCenter").val('').trigger("chosen:updated");
                } else if (roleId.indexOf('STUDYCENTER') !== false || roleId.indexOf('NODAL_CENTER') !== false) {
                    $('.studyCenter').removeClass('hide');
                    $('.examCenter, .publicExamCenter').addClass('hide');
                    $('.regional').addClass('hide');                    
                    $(".studyCenter").val('').trigger("chosen:updated");
                }
                else if (roleId.indexOf('PUBLIC_EXAM_CENTER') !== false) {
                    $('.regional').addClass('hide');
                    $('.studyCenter').addClass('hide');
                    $('.publicExamCenter').removeClass('hide');
                    $(".regional, .studyCenter, .examCenter").val('').trigger("chosen:updated");
                }
                else if (roleId.indexOf('ADMISSION_VERIFIER') !== false || roleId.indexOf('ADMISSION_APPROVER') !== false) {
                    $('.capacity').removeClass('hide');
                    $('.stream').removeClass('hide');
                }
                else if (roleId.indexOf('COORDINATOR') !== false) {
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
UserController.Summary = (function ($) {
    var attachEvents = function () {
         UserController.encrypt();  
         UserController.aiEncrypt();
         UserController.seEncrypt();
    };
    return {
        init: function () {
            attachEvents();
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