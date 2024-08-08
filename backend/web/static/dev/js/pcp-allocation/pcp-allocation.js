
var PcpAllocationController = (function ($) {
    return {
        createUpdate: function () {
            PcpAllocationController.CreateUpdate.init();
        },
        locationUpdate: function () {
            $('.state').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var statecode = (elem.val()).toString();
                if (statecode === "") {
                    $(".regional").val('');
                    $(".district").val('');
                    $(".regional").trigger("chosen:updated");
                    $(".district").trigger("chosen:updated");
                    return;
                }
                var encryptedstatecode = CryptoJS.AES.encrypt(statecode, encriptionKey).toString();
                $.ajax({type: 'post',
                    // url: 'http://sdmisadmin.com/api/get-regional',
                    url: baseHttpPath + '/api/get-regional',
                    dataType: 'json',
                    data: {statecode: encryptedstatecode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $(".regional").html(data.template);
                            $(".regional").trigger("chosen:updated");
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


            $('.regional').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regional = (elem.val()).toString();
                if (regional === "") {
                    $(".district").val('');
                    $(".district").trigger("chosen:updated");
                    return;
                }
                var encryptedregional = CryptoJS.AES.encrypt(regional, encriptionKey).toString();
                $.ajax({type: 'post',
                    // url: 'http://sdmisadmin.com/api/get-district-by-regional',
                    url: baseHttpPath + '/api/get-district-by-regional',
                    dataType: 'json',
                    data: {regional: encryptedregional, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $(".district").html(data.template);
                            $(".district").trigger("chosen:updated");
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
        updateStatus: function () {
            $('.autoAllocate').on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === '') {
                    return;
                }

                var  message = '<div class="form-group has-margin-top-20">'+
                    
                '</div>';

                bootbox.confirm({
                    title: "Are You Sure You Want To Allocate ?",
                    message: message,
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Yes',
                            className: 'button blue small'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'button grey small'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            var message = $('.message').val();
                            $.ajax({
                                type: 'GET',
                                url: url,
                                dataType: 'json',
                                data: {message: message, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        window.location = window.location;
                                    }
                                },
                                error: function (jqXHR, textStatus, errorThrown) {
                                    elem.find('.badge').removeClass('badge--spins');
                                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                                },
                                beforeSend: function (jqXHR, settings) {
                                    //elem.find('.badge').addClass('badge--spins');
                                    $.fn.showScreenLoader();
                                },
                                complete: function (jqXHR, textStatus) {
                                   // elem.find('.badge').removeClass('badge--spins');
                                    $.fn.hideScreenLoader();
                                }
                            });
                        }
                    }
                });

                
            });
            
            $('.updateStudentCentre').on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === '') {
                    return;
                }

                var  message = '<div class="form-group has-margin-top-20">'+
                    
                '</div>';

                bootbox.confirm({
                    title: "Are you sure you want to update Student PCP Centre",
                    message: message,
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Yes',
                            className: 'button blue small'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'button grey small'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            var message = $('.message').val();
                            $.ajax({
                                type: 'GET',
                                url: url,
                                dataType: 'json',
                                data: {message: message, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        window.location = window.location;
                                    }
                                },
                                error: function (jqXHR, textStatus, errorThrown) {
                                    elem.find('.badge').removeClass('badge--spins');
                                    $().General_ShowErrorMessage({message: jqXHR.responseText});
                                },
                                beforeSend: function (jqXHR, settings) {
                                    //elem.find('.badge').addClass('badge--spins');
                                    $.fn.showScreenLoader();
                                },
                                complete: function (jqXHR, textStatus) {
                                   // elem.find('.badge').removeClass('badge--spins');
                                    $.fn.hideScreenLoader();
                                }
                            });
                        }
                    }
                });

                
            });
        },
        getStudyCenter: function() {
            $('.ai_district').on('change', function (){
                var elem = $(this);
                var districtCode = (elem.val()).toString();
                var courseCode = (elem.data('coursecode')).toString();
                if (typeof districtCode === "undefined" || districtCode === "") {
                    return;
                }
                var guid = $(this).data('guid');
                var updateai = $(this).data('updateid');
                var assessmentcenter = $(this).data('assessmentcenter');

                var encrypteddistrictCode = CryptoJS.AES.encrypt(districtCode, encriptionKey).toString();
                var encryptedcourseCode = CryptoJS.AES.encrypt(courseCode, encriptionKey).toString();
                var encryptedguid = CryptoJS.AES.encrypt(guid, encriptionKey).toString();
                $.ajax({
                    type: 'POST',
                    // url: 'http://sdmisadmin.com/modules/pcp-allocation/get-study-centre',
                    url: baseHttpPath + '/modules/pcp-allocation/get-study-centre',
                    dataType: 'json',
                    data: {
                        districtCode: encrypteddistrictCode, 
                        courseCode: encryptedcourseCode,
                        guid: encryptedguid,
                        _csrf: yii.getCsrfToken()
                    },
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#'+updateai).html(data.template);
                            $('#'+updateai).trigger("chosen:updated");
                            $(".chzn-select").chosen({width: '100%'});
                            var assessment = $('.'+assessmentcenter).data('assessment');
                            if(assessment){
                               $('#'+updateai).val(assessment);
                               $('#'+updateai).trigger("chosen:updated");
                            }
                        }else{
                            $('#'+updateai).html('');
                            $('#'+updateai).trigger("chosen:updated");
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
            $('.ai_district').trigger('change');
        },
        changeType: function(){
            $("input:radio[name='PcpCentreAllocation[sec_type]']").on('change', function(){

                if($(this).val() == 2 && $(this).prop('checked')){
                    $('#sec').removeClass('hide');
                }else{
                    $('#sec').addClass('hide');
                } 
            });
            $("input:radio[name='PcpCentreAllocation[sec_type]']").trigger('change');
            
            $("input:radio[name='PcpCentreAllocation[sr_sec_type]']").on('change', function(){
                if($(this).val() == 2 && $(this).prop('checked')){
                    $('#sr_sec').removeClass('hide');
                }else{
                    $('#sr_sec').addClass('hide');
                } 
            });
            $("input:radio[name='PcpCentreAllocation[sr_sec_type]']").trigger('change');
            
            $('.same_as_sec').on('click', function(){
                if ($(this).is(':checked')) {
                    $('.sr_sec_type').addClass('hide');
                }else{
                    $('.sr_sec_type').removeClass('hide');
                }
            });
        }
    };
}(jQuery));
PcpAllocationController.CreateUpdate = (function ($) {
    var attachEvents = function () {        
        PcpAllocationController.changeType();
        PcpAllocationController.getStudyCenter();
        PcpAllocationController.updateStatus();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));