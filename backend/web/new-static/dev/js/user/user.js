var UserController = (function ($) {
    return {
        summary: function () {
            UserController.Summary.init();
        },
        createUpdate: function () {
            UserController.CreateUpdate.init();
        },
        group: function() {
            UserController.Group.init();
        },
        unlinkStudyCenter: function () {
            $('.deleteUserStudyCenter').off('click', '.deleteUserStudyCenter').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var id = $(elem).data('id');
                var isNewRecord = $(elem).data('new');
                var userGuid = $('#userform-guid').val();
                if (isNewRecord) {
                    elem.closest('.badge').remove();
                    return;
                }

                bootbox.confirm({
                    title: "Confirm",
                    message: 'Do you really want to unlinked this study centre?',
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
                                url: baseHttpPath + '/api/user/delete-study-center',
                                dataType: 'json',
                                data: {studyCenterId: id, userGuid: userGuid, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        elem.closest('.badge').remove();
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
        },
        unlinkRegionalCenter: function () {
            $('.deleteUserRegionalCenter').off('click', '.deleteUserRegionalCenter').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var code = $(elem).data('code');
                var isNewRecord = $(elem).data('new');
                var userGuid = $('#userform-guid').val();
                if (isNewRecord) {
                    elem.closest('.badge').remove();
                    return;
                }

                bootbox.confirm({
                    title: "Confirm",
                    message: 'Do you really want to unlinked this regional centre?',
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
                                url: baseHttpPath + '/api/user/delete-regional-center',
                                dataType: 'json',
                                data: {regionalCode: code, userGuid: userGuid, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        elem.closest('.badge').remove();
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
        },
        deleteUser: function () {
            $('.deleteUserGroup').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var userId = $(elem).data('id');
                var groupGuid = $('#groupform-guid').val();
                if (typeof userId === "undefined" || userId === "") {
                    return;
                }
                if (typeof groupGuid === "undefined" || groupGuid === "") {
                    return;
                }

                bootbox.confirm({
                    title: "Confirm",
                    message: 'Do you really want to revoke this user?',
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
                                url: baseHttpPath + '/api/user/revoke-user',
                                dataType: 'json',
                                data: {groupGuid: groupGuid, userId: userId, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        elem.closest('.badge').remove();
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

UserController.Summary = (function ($) {
    var attachEvents = function () {
        $('.uploadProfilePhoto').uploadFile({
            onSuccess: function (file, response) {
                if(response.success == "1") {
                   $('.uploadProfilePhoto').append('<img src="'+response.media.cdnPath+'"  />');
                   $('#userform-profile_media_id').val(response.media.orig);
                   $('.c-uploadwrap__textsection').addClass("d-none");
                   
                } 
            }
        });
        $('.deleteUserMedia').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            var elem = $(this);
            
            var mediaId = $('#userform-profile_media_id').val();
            var userGuid = $('#userform-guid').val();
            if(typeof mediaId === "undefined" || mediaId === "" || typeof userGuid === "undefined" || userGuid === "" ) {
                return;
            }
            
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to delete this profile media?',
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
                            url: baseHttpPath + '/api/user/delete-media',
                            dataType: 'json',
                            data: {mediaId: mediaId, userGuid: userGuid, _csrf: yii.getCsrfToken()},
                            success: function (data, textStatus, jqXHR) {
                                if (data.success == "1") {
                                    $('.c-uploadwrap_action').addClass('d-none');
                                    $('.c-uploadwrap__textsection').removeClass('d-none');
                                    $('.profile-image').remove();
                                    $('.uploadProfilePhoto').removeClass('c-uploadwrap--borderradius'); 
                                    $('.uploadProfilePhoto').removeClass('c-uploadwrap--withthemeblue');
                                    $('.uploadProfilePhoto').removeClass('js-addimg');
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
UserController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        $('.addStudyCentre').on('click', function (e) {
            e.preventDefault();
            var studyCentreId = $(".study-center-dropdown :selected").val();
            var studyCentreName = $(".study-center-dropdown :selected").text();
            if (studyCentreId === "") {
                bootbox.alert("Study Centre can not be empty.");
                return;
            }
            
            $('.regional-center-dropdown').prop('disabled', true).trigger("liszt:updated");
            $('.regional-center-dropdown').prop('disabled', true).trigger("chosen:updated");
            $('.addRegionalCentre').prop('disabled', true);
            
            var selector = 'studyCenter'+studyCentreId;
            
            if ($('#' + selector).length <= 0) {
                var html = Handlebars.compile(userStudyCentrerTemplate);
                var template = html({id: studyCentreId, name: studyCentreName});
                $('.studyCentreData').append(template);
                UserController.unlinkStudyCenter();
                
            } else {
                bootbox.alert("Oops! Study Centre already added.");
            }
        });
        
         $('.addRegionalCentre').on('click', function (e) {
            e.preventDefault();
            var regionalCentreId = $(".regional-center-dropdown :selected").val();
            var regionalCentreName = $(".regional-center-dropdown :selected").text();
            if (regionalCentreId === "") {
                bootbox.alert("Regional Centre cannot be empty.");
                return;
            }
            
            $('.study-center-dropdown').prop('disabled', true).trigger("liszt:updated");
            $('.study-center-dropdown').prop('disabled', true).trigger("chosen:updated");
            $('.addStudyCentre').prop('disabled', true);
            
            var selector = 'regionalCenter'+regionalCentreId;
            
            if($('#'+selector).length <= 0) {
                var html = Handlebars.compile(userRegionalCentrerTemplate);
                var template = html({code: regionalCentreId, name: regionalCentreName});
                $('.regionalCentreData').append(template);
                UserController.unlinkRegionalCenter();
            }
            else {
                bootbox.alert("Oops! Regional Centre already added."); 
            }
        });
        
        UserController.unlinkRegionalCenter();
        UserController.unlinkStudyCenter();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));

UserController.Group = (function ($) {
    var attachEvents = function () {
        UserController.deleteUser();
        $('.addGroupUser').on('click', function (e) {
            e.preventDefault();
            var guid = $("#groupform-guid").val();
            var userId = $(".select-user :selected").val();
            var userName = $(".select-user :selected").text();
            if (userId === "") {
                bootbox.alert("User cannot be empty.");
                return;
            }

            $.ajax({type: 'post',
                url: baseHttpPath + '/user-group/add-user',
                dataType: 'json',
                data: {userId: userId, guid: guid, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        var html = Handlebars.compile(groupUserTemplate);
                        var template = html({userId: userId, name: userName});
                        $('.userData').append(template);
                        UserController.deleteUser();
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    $.fn.General_ShowErrorMessage({type: 'error', message: jqXHR.responseText});
                },
                beforeSend: function (jqXHR, settings) {
                    $.fn.showScreenLoader();
                },
                complete: function (jqXHR, textStatus) {
                    $.fn.hideScreenLoader();
                }
            });

        });
        
        $('.permission-checkbox').on('change', function (e) {
            e.preventDefault();
            var guid = $("#groupform-guid").val();
            $.ajax({type: 'post',
                url: baseHttpPath + '/user-group/add-permission',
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