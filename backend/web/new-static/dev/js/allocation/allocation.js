
var AllocationController = (function ($) {
    return {
        summary: function () {
            AllocationController.Summary.init();
        },
        mapWithOtherDistrict: function() {
            $('.js-mapOtherDistrict').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var allocateLocationId = $(elem).data('id');
                var isMedium = $(elem).data('medium');
                if (typeof allocateLocationId === "undefined" || allocateLocationId === "") {
                    return;
                }
                
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/allocation/load-district-modal',
                    dataType: 'json',
                    data: {allocateLocationId: allocateLocationId, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#examCenterModal').html(data.template);
                            $('#examCenterModal').modal('show');
                          
                            $(".chzn-select").chosen({width: '100%'});
                            $('.js-updateStudyCenter').off('click', '.js-updateStudyCenter').on('click', function () {
                                e.preventDefault();
                                var that = $(this);
                                var districtCode = $('#js-district option:selected').val();
                                if (typeof districtCode === "undefined" || districtCode === "") {
                                    $().General_ShowErrorMessage({message: "Please select a District."});
                                    return;
                                }
                                var studyCentreId = $('#js-studyCentre option:selected').val();
                
                                $.ajax({
                                    type: 'POST',
                                    url: baseHttpPath + '/api/allocation/update-study-center',
                                    dataType: 'json',
                                    data: {allocateLocationId: allocateLocationId, studyCentreId: studyCentreId, districtCode: districtCode, isMedium: isMedium,  _csrf: yii.getCsrfToken()},
                                    success: function (data, textStatus, jqXHR) {
                                        if (data.success == "1") {
                                            location.reload();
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
        },
        increaseCapacity: function () {
            $('.js-increaseCapacity').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var allocateLocationId = $(elem).data('id');
                var remaining = $(elem).data('remaining');
                if (typeof allocateLocationId === "undefined" || allocateLocationId === "") {
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/allocation/load-capacity-modal',
                    dataType: 'json',
                    data: {allocateLocationId: allocateLocationId, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#examCenterModal').html(data.template);
                            $('#examCenterModal').modal('show');
                            
                            $('#js-examCentreInput').on('change', function(e){
                                e.preventDefault();
                                var totCapacity =  $(this).find(':selected').data('capacity');
                                if(totCapacity !== "" && totCapacity > 0) {
                                    $('#js-totalCapacity').val(totCapacity);
                                    $('#js-totalCapacity').prop("disabled", true);
                                }
                                else {
                                    $('#js-totalCapacity').val(0);
                                }
                            });
                          
                            $(".chzn-select").chosen({width: '100%'});
                            $('.js-updateExamCentre').off('click', '.js-updateExamCentre').on('click', function () {
                                e.preventDefault();
                                var that = $(this);
                                var examCenterId = $('#js-examCentreInput option:selected').val();
                                
                                
                                var capacity = $('#js-capacityInput').val();
                                if (typeof capacity === "undefined" || capacity === "") {
                                    $().General_ShowErrorMessage({message: "Capacity can not be blank."});
                                    return;
                                }
                                if (typeof examCenterId === "undefined" || examCenterId === "") {
                                    $().General_ShowErrorMessage({message: "Please select a exam centre."});
                                    return;
                                }

                                $.ajax({
                                    type: 'POST',
                                    url: baseHttpPath + '/api/allocation/update-exam-center',
                                    dataType: 'json',
                                    data: {allocateLocationId: allocateLocationId, examCenterId: examCenterId, capacity: capacity,  _csrf: yii.getCsrfToken()},
                                    success: function (data, textStatus, jqXHR) {
                                        if (data.success == "1") {
                                            location.reload();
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
        },
        checkAllocationState: function() {
            $('#allocationform-regional_code').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCode = elem.val();

                if (regionalCode == "") {
                    $('.mapDataBtn').removeClass('d-none');
                    $('.processDataBtn').addClass('d-none');
                } else {
                    $.ajax({
                        type: 'POST',
                        url: baseHttpPath+'/allocation/load-data',
                        dataType: 'json',
                        data: {regionalCode: regionalCode, _csrf: yii.getCsrfToken()},
                        success: function (data, textStatus, jqXHR) {
                            if (data.success == "1") {
                                $('.js-loadData').html(data.html);
                                
                                
                                
                                AllocationController.allocationProcess();
                                AllocationController.flushAllocation();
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
                }
            });
        },
        flushAllocation: function () {
            $('.js-flushAllocation').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCode = $(elem).data('regional');
                if (typeof regionalCode === "undefined" || regionalCode === "") {
                    $.fn.General_ShowErrorMessage({
                        title: 'Message',
                        message: 'Sorry, Regional Centre can not be empty',
                    });
                    return;
                }

                bootbox.confirm({
                    title: "Confirm",
                    message: 'Do you really want to flush mapped & allocated regional centre data?',
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Yes',
                            className: 'c-button c-button-rounded c-button-info'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'c-button c-button-rounded c-button-inverse'
                        }
                    },
                    callback: function (result) {
                        if (result === true) {
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/allocation/flush-allocation',
                                dataType: 'json',
                                data: {regionalCode: regionalCode, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Message',
                                            message: 'Allocation data flush completed successfully.',
                                            eventCallback: function () {
                                                window.location = window.location;
                                            }
                                        });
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
                        }

                    }
                });
            });
        },
        flushFinalAllocation: function () {
            $('.js-flushFinalAllocation').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCode = $(elem).data('regional');
                if (typeof regionalCode === "undefined" || regionalCode === "") {
                    $.fn.General_ShowErrorMessage({
                        title: 'Message',
                        message: 'Sorry, Regional Centre can not be empty',
                    });
                    return;
                }

                bootbox.confirm({
                    title: "Confirm",
                    message: 'Do you really want to flush allocated regional centre data?',
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Yes',
                            className: 'c-button c-button-rounded c-button-info'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'c-button c-button-rounded c-button-inverse'
                        }
                    },
                    callback: function (result) {
                        if (result === true) {
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/allocation/flush-final-allocation',
                                dataType: 'json',
                                data: {regionalCode: regionalCode, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Message',
                                            message: 'Allocation data flush completed successfully.',
                                            eventCallback: function () {
                                                location.reload();
                                            }
                                        });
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
                        }

                    }
                });
            });
        },
        allocationProcess: function () {
            $('.js-startAllocation').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);

                var districts = [];
                $('input[name="districts"]:checked').each(function () {
                    districts.push(this.value);
                });
                
                if(districts.length <= 0) {
                    $.fn.General_ShowErrorMessage({
                        title: 'Message',
                        message: 'Sorry, Please select atleast one district for allocation.',
                    });
                    return;
                }
                
                var regionalCode = $(elem).data('regional');
                 if(typeof regionalCode === "undefined" || regionalCode === "") {
                    $.fn.General_ShowErrorMessage({
                        title: 'Message',
                        message: 'Sorry, Regional Centre can not be empty',
                    });
                    return;
                }
                

                var errorMessages = [];
                $().showScreenLoader();
                AllocationController._recursive(districts, regionalCode, errorMessages).then(function (responseErrorMsg) {
                     $().hideScreenLoader();
                    if (responseErrorMsg.length <= 0) {
                        $.fn.General_ShowErrorMessage({
                            title: 'Message',
                            message: 'Allocation Process completed successfully.',
                            eventCallback: function () {
                                window.location = baseHttpPath+'/allocation/index';
                            }
                        });
                    } else {
                        var messages = 'While allocation some district raise error below. </br>';
                        for (var i in responseErrorMsg) {
                            messages += responseErrorMsg[i] + '</br>';
                        }
                        $.fn.General_ShowErrorMessage({
                            title: 'Alert',
                            message: messages,
                            eventCallback: function () {
                                window.location = window.location;
                            }
                        });
                    }
                });
            });
        },
        _recursive: function (districts, regionalCode, errorMessages) {

            var $def = $.Deferred();
            var chunk = districts.splice(0, 1);
            var payload = {};

            payload.districts = chunk;
            payload.regionalCode = regionalCode;
            if (payload.districts.length == 0) {
                return $def.resolve(errorMessages).promise();
            }

            var url = baseHttpPath + '/allocation/start-allocation';
            
            return $.post(url, payload)
                    .success(function (response) {
                        if (response.success == '1') {
                            if (response.failed.length > 0) {
                                for (var i in response.failed) {
                                    errorMessages.push(response.failed[i]);
                                }
                            }
                        }
                    })
                    .fail(function (response) {
                        $def.reject(response.responseText);
                    })
                    .then(function () {
                        return AllocationController._recursive(districts, regionalCode, errorMessages);
                    });
        },
        viewStudyCentreModal: function() {
            $('.js-studyCentreModal').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var allocateLocationId = $(elem).data('id');
                var type = $(elem).data('type');
                if (typeof allocateLocationId === "undefined" || allocateLocationId === "") {
                    $.fn.General_ShowErrorMessage({
                        title: 'Message',
                        message: 'Sorry, Something went wrong',
                    });
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/allocation/get-study-center',
                    dataType: 'json',
                    data: {allocateLocationId: allocateLocationId, type: type, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                           $('#examCenterModal').html(data.template);
                           $('#examCenterModal').removeClass('size-600').addClass('size-900');
                            $('#examCenterModal').modal('show');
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
        },
        viewExamCentreModal: function() {
            $('.js-examCentreModal').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var allocateLocationId = $(elem).data('id');
                var type = $(elem).data('type');
                if (typeof allocateLocationId === "undefined" || allocateLocationId === "") {
                    $.fn.General_ShowErrorMessage({
                        title: 'Message',
                        message: 'Sorry, Something went wrong',
                    });
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/allocation/get-exam-center',
                    dataType: 'json',
                    data: {allocateLocationId: allocateLocationId, type: type, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#examCenterModal').html(data.template);
                            $('#examCenterModal').removeClass('size-600').addClass('size-900');
                            $('#examCenterModal').modal('show');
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
        },
        viewAllocationStats : function() {
            $('.js-allocationStats').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var code = $(elem).closest('.c-shortcounterwrap__countergroup').data('regional');
                var type = $(elem).data('type');
                if (typeof code === "undefined" || code === "") {
                    $.fn.General_ShowErrorMessage({
                        title: 'Message',
                        message: 'Sorry, Something went wrong',
                    });
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/allocation/get-allocation-stats',
                    dataType: 'json',
                    data: {code: code, type: type, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('#examCenterModal').html(data.template);
                            $('#examCenterModal').removeClass('size-600').addClass('size-900');
                            $('#examCenterModal').modal('show');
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
        }
        
    };
}(jQuery));
AllocationController.Summary = (function ($) {
    var attachEvents = function () {
        AllocationController.increaseCapacity();  
        AllocationController.mapWithOtherDistrict();  
        
        AllocationController.allocationProcess();
        
        AllocationController.flushAllocation();
        AllocationController.flushFinalAllocation();
        AllocationController.viewStudyCentreModal();
        AllocationController.viewExamCentreModal();
        AllocationController.viewAllocationStats();
        
        $('#allDestrict').on("change", function (e) {
            e.preventDefault();
            var elem = $(this);
            if (elem.is(":checked")) {
                $.each($("input[name='districts']"), function (index, obj) {
                    $(obj).prop("checked", true);
                });
            } else {
                $.each($("input[name='districts']"), function (index, obj) {
                    $(obj).prop("checked", false);
                });
            }
        });
        
        $('.js-addMediumCentre').on('click', function (e) {
            e.preventDefault();
            var elem = $(this);

            var locationId = elem.data('id');
            if (typeof locationId === "undefined" || locationId === "") {
                return;
            }

            $.ajax({
                type: 'POST',
                url: baseHttpPath + '/api/allocation/load-medium-modal',
                dataType: 'json',
                data: {allocateLocationId: locationId, _csrf: yii.getCsrfToken()},
                success: function (data, textStatus, jqXHR) {
                    if (data.success == "1") {
                        $('#examCenterModal').html(data.template);
                        $('#examCenterModal').modal('show');

                        $(".chzn-select").chosen({width: '100%'});
                        $('.js-updateMediumExamCentre').off('click', '.js-updateMediumExamCentre').on('click', function () {
                            e.preventDefault();
                            var that = $(this);
                            
                            var examCenters = [];
                            $.each($('#js-mediumExamCentreInput option:selected'), function(indx, obj){
                                examCenters.push($(obj).val());
                            });
                            
                           // var examCentreId = $('#js-mediumExamCentreInput option:selected').val();
                            if (examCenters.length <= 0) {
                                $().General_ShowErrorMessage({message: "Please select a medium exam centre."});
                                return;
                            }
                           
                            $.ajax({
                                type: 'POST',
                                url: baseHttpPath + '/api/allocation/update-medium-exam-center',
                                dataType: 'json',
                                data: {allocateLocationId: locationId, examCenters: examCenters, _csrf: yii.getCsrfToken()},
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        location.reload();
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
        
        $('.js-generateCode').on('click', function (e) {
            e.preventDefault();
            bootbox.confirm({
                title: "Confirm",
                message: 'Do you really want to generate exam centre code?',
                className: "modal__wrapper",
                buttons: {
                    confirm: {
                        label: 'Yes',
                        className: 'c-button c-button-rounded c-button-info'
                    },
                    cancel: {
                        label: 'Cancel',
                        className: 'c-button c-button-rounded c-button-inverse'
                    }
                },
                callback: function (result) {
                    if (result === true) {
                        window.location = baseHttpPath + '/allocation/generate-code';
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