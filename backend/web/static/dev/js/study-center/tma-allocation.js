var TmaAllocationController = (function ($) {
    return {
        createUpdate: function () {
            TmaAllocationController.CreateUpdate.init();
        },
        
        allocate: function () {
            
            $('.tmaAllocationClass').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === "") {
                    return;
                }
                 bootbox.confirm({
                    title: "Allocate TMA",
                    message: 'Are You sure You want To allocate TMA to Subject Expert?',
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Allocate',
                            className: 'button blue small'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'button grey small'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            $.ajax({
                                url: url,
                                type: "GET",
                                dataType: 'json',
                                
                                success: function (data) {
                                    if (data.success == "1") {
                                       $.fn.General_ShowErrorMessage({
                                                title: 'Message',
                                                message: 'TMA Allocated successfully.',
                                                eventCallback: function() {
                                                    window.location = window.location;
                                                }
                                            });
                                    } else {
                                       $.fn.General_ShowErrorMessage({
                                                title: 'Message',
                                                message: 'Failed to allocate TMA',
                                                eventCallback: function() {
                                                    window.location = window.location;
                                                }
                                            });
                                    }
                                },
                                error: function (jqXHR, textStatus, errorThrown) {
                                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-book');
                                },
                                beforeSend: function (jqXHR, settings) {
                                    elem.find('.fa').addClass('fa-spin fa-spinner').removeClass('fa-book');
                                },
                                complete: function (jqXHR, textStatus) {
                                    elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-book');
                                }
                            });
                        }
                    }
                });

//                $.ajax({
//                    url: url,
//                    type: "GET",
//                    dataType: 'json',
//                    success: function (data) {
//                        if (data.success == '1') {
//                            var $modal = $('#ShowModal');
//                            $modal.html(data.template);
//                            $modal.modal('show');
//                            $(".chzn-select").chosen({width: '100%', disable_search: true});
//
//                            $('#createCalendarForm').unbind().on('submit', function(e){
//                                e.preventDefault();
//                                var message = 'Batch Save Successfully!';
//                                sectionAjaxForm($(this), $modal, message);
//                                return false;
//                            });
//                        }
//                    },
//                    error: function (jqXHR, textStatus, errorThrown) {
//                        elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-book');
//                    },
//                    beforeSend: function (jqXHR, settings) {
//                        elem.find('.fa').addClass('fa-spin fa-spinner').removeClass('fa-book');
//                    },
//                    complete: function (jqXHR, textStatus) {
//                        elem.find('.fa').removeClass('fa-spin fa-spinner').addClass('fa-book');
//                    }
//                });
            });

            $('.tmaReAllocationClass').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === "") {
                    return;
                }
                 bootbox.confirm({
                    title: "Re-Allocate TMA",
                    message: 'Are you sure you want to re-allocate TMA?',
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Proceed',
                            className: 'button blue small'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'button grey small'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            window.location = url;
                        }
                    }
                });


            });

            $('.js-reallocateTma').on('click', function (e) {
                e.preventDefault();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === "") {
                    $.fn.General_ShowErrorMessage({
                        title: 'Error',
                        message: 'URL cannot be blank.'
                    });
                    return;
                }
                
                var mediumCode = elem.data('medium-code');
                if (typeof mediumCode === 'medium-code' || mediumCode === "") {
                    $.fn.General_ShowErrorMessage({
                        title: 'Error',
                        message: 'Medium cannot be blank.'
                    });
                    return;
                }

                var subjectCode = elem.data('subject-code');
                if (typeof subjectCode === 'subject-code' || subjectCode === "") {
                    $.fn.General_ShowErrorMessage({
                        title: 'Error',
                        message: 'Subject cannot be blank.'
                    });
                    return;
                }
                
                var studyCentre = elem.data('study-centre');
//                if (typeof studyCentre === 'study-centre' || studyCentre === "") {
//                    $.fn.General_ShowErrorMessage({
//                        title: 'Error',
//                        message: 'Study Centre cannot be blank.'
//                    });
//                    return;
//                }

                var regionalCode = elem.data('regional-code');
                if (typeof regionalCode === 'regional-code' || regionalCode === "") {
                   $.fn.General_ShowErrorMessage({
                        title: 'Error',
                        message: 'Regional Centre cannot be blank.'
                    });
                    return;
                }
                
                var subjectExperts = [];
                $.each($('.js-subjectExpert option:selected'), function (indx, obj) {
                    subjectExperts.push($(obj).val());
                });

                if (subjectExperts.length <= 0) {
                    $().General_ShowErrorMessage({message: "Please select atleast one subject expert for student reallocation."});
                    return;
                }
                //alert(subjectExperts);
                var postData = {
                    mediumCode: mediumCode,
                    subjectCode: subjectCode,
                    studyCentre: studyCentre,
                    regionalCode: regionalCode,
                    subjectExperts: subjectExperts,
                    _csrf: yii.getCsrfToken()
                };

                 bootbox.confirm({
                    title: "Re-Allocate TMA",
                    message: 'Are you sure you want to re-allocate TMA to the Subject Experts?',
                    className: "modal__wrapper",
                    buttons: {
                        confirm: {
                            label: 'Proceed',
                            className: 'button blue small'
                        },
                        cancel: {
                            label: 'Cancel',
                            className: 'button grey small'
                        }
                    },
                    callback: function (result) {
                        if (result == true) {
                            $.ajax({
                                type: 'POST',
                                url: url,
                                dataType: 'json',
                                data: postData,
                                success: function (data, textStatus, jqXHR) {
                                    if (data.success == "1") {
                                        
                                            $.fn.General_ShowErrorMessage({
                                                title: 'Message',
                                                message: 'Student TMA\'s Re-Allocated successfully.',
                                                eventCallback: function () {
                                                    window.location = window.location;
                                                }
                                            });  
                                            
                                    } else {
                                        
                                        $.fn.General_ShowErrorMessage({
                                            title: 'Alert',
                                            message: 'Failed To Re-Allocate Student Tma\'s.',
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
        tmaRadioCheck: function () {
            $(".js-tmaChecked").on('click', function (e) {
                var elem = $(".js-regionalCenterSelect");
                if(this.checked && this.value == 'other') {
                    $('.js-tmaListContainer').removeClass('hide')
                    $('.regionalDiv').removeClass('hide')
                    elem.find('.js-rcOthers').removeClass('hide');
                    
                    $('.js-regionalCenterSelect').val('');
                    // $('.js-regionalCenterSelect').trigger('change');
                    $('.js-regionalCenterSelect').trigger("chosen:updated");
                }else{
                    $('.regionalDiv').addClass('hide');
                    $('.js-tmaListContainer').addClass('hide')
                    elem.find('.js-rcOthers').addClass('hide');

                    $('.js-regionalCenterSelect').val($('.js-regionalCenterSelect .js-self').val());
                    $('.js-regionalCenterSelect').trigger('change');
                    $('.js-regionalCenterSelect').trigger("chosen:updated");
                   
                   // elem.find('.js-self').attr('selected',true);
                }
            });
        },
        
        tmaLevelCheck: function () {
            $(".js-tmaLevel").on('click', function (e) {
                //alert('sdfg');
                var container = $(".js-tmaListContainer");
                var type  =  $(".js-tmaChecked").val();
                 
                if(this.checked) {
                    if(this.checked && this.value == 'ai') {
                        $('.js-subjectExpert').html('');
                        container.removeClass('hide');
                        container.find('.js-allocateToAi').removeClass('hide');
                    }else if (this.checked && this.value == 'rc') {
                        $('.js-subjectExpert').html('');
                        if($('.js-regionalCenterSelect').val() == ''){
                            alert('Please Select Regional Center');
                            return false;
                        }
                        container.find('.js-allocateToAi').addClass('hide');
                        TmaAllocationController.getSubjectExpertRC();
                    }
                    //container.trigger("chosen:updated");
                }else{
                    container.addClass('hide');
                }
                container.trigger("chosen:updated");
            });
        },

        changeStudyCenter: function () {
            $('.regionalCenter').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCenterCode = (elem.val()).toString();
                var data = {
                    regionalCenterCode: CryptoJS.AES.encrypt(regionalCenterCode, encriptionKey).toString(), _csrf: yii.getCsrfToken()
                };
                var mediumCode = ($('#rcLevel').data('medium-code')).toString();
                var subjectCode = ($('#rcLevel').data('subject-code')).toString();
                 
                data['mediumCode'] = CryptoJS.AES.encrypt(mediumCode, encriptionKey).toString();
                data['subjectCode'] = CryptoJS.AES.encrypt(subjectCode, encriptionKey).toString();
                
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/get-study-center',
                    dataType: 'json',
                    data: data,
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.dropdownStudyCenter').html(data.template);
                            $('.chzn-select').trigger("chosen:updated");
                            $('.dropdownStudyCenter')[0].sumo.reload();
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
        
        getSubjectExpertRC: function () {
            $('.regionalCenter').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCenterCode = (elem.val()).toString();
                var data = {
                    regionalCode: CryptoJS.AES.encrypt(regionalCenterCode, encriptionKey).toString(), _csrf: yii.getCsrfToken()
                };
                var mediumCode = ($('#rcLevel').data('medium-code')).toString();
                var subjectCode = ($('#rcLevel').data('subject-code')).toString();
               
                data['mediumCode'] = CryptoJS.AES.encrypt(mediumCode, encriptionKey).toString();
                data['subjectCode'] = CryptoJS.AES.encrypt(subjectCode, encriptionKey).toString();
                
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/student/get-subject-expert-data',
                    dataType: 'json',
                    data: data,
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.js-subjectExpert').html(data.template);
                            
                            $('.js-subjectExpert').SumoSelect({
                                placeholder: 'Select Subject Experts',
                                csvDispCount: 3,
                                selectAll: true,
                                search: true,
                                searchText: 'Search Subject Experts...',
                                noMatch: 'No Subject Expert found.',
                                okCancelInMulti : true
                            });

                            $('.js-subjectExpert')[0].sumo.reload();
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
            $(".regionalCenter").trigger("change");
        },
        
        getSubjectExpertStudyCentre: function () {
            $('.dropdownStudyCenter').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var studyCentreID = (elem.val()).toString();
                var data = {
                    studyCentreId: CryptoJS.AES.encrypt(studyCentreID, encriptionKey).toString(), _csrf: yii.getCsrfToken()
                };
                var mediumCode = ($('#rcLevel').data('medium-code')).toString();
                var subjectCode = ($('#rcLevel').data('subject-code')).toString();
                
                data['mediumCode'] = CryptoJS.AES.encrypt(mediumCode, encriptionKey).toString();
                data['subjectCode'] = CryptoJS.AES.encrypt(subjectCode, encriptionKey).toString();
                
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/student/get-subject-expert-data',
                    dataType: 'json',
                    data: data,
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.js-subjectExpert').html(data.template);
                            $('.js-subjectExpert').SumoSelect({
                                placeholder: 'Select Subject Experts',
                                csvDispCount: 3,
                                selectAll: true,
                                search: true,
                                searchText: 'Search Subject Experts...',
                                noMatch: 'No Subject Expert found.',
                                okCancelInMulti : true
                            });
                            $('.js-subjectExpert')[0].sumo.reload();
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
           // $(".dropdownStudyCenter").trigger("change");
        },

        changeFilterStudyCenter: function () {
            $('.js-regionalCenterFilter').on('change', function (e) {
                e.preventDefault();
                var elem = $(this);
                var regionalCenterCode = (elem.val()).toString();
                var encryptedregionalCenterCode = CryptoJS.AES.encrypt(regionalCenterCode, encriptionKey).toString();
                $.ajax({
                    type: 'POST',
                    url: baseHttpPath + '/api/get-study-center',
                    dataType: 'json',
                    data: {regionalCenterCode: encryptedregionalCenterCode, _csrf: yii.getCsrfToken()},
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            $('.js-dropdownStudyCenterFilter').html(data.template);
                            $('.chzn-select').trigger("chosen:updated");
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    }
                });
            });
        },
       
    };
}(jQuery));



TmaAllocationController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        TmaAllocationController.allocate();
        TmaAllocationController.tmaRadioCheck();
        TmaAllocationController.changeStudyCenter();
        //TmaAllocationController.getSubjectExpertRC();
        TmaAllocationController.getSubjectExpertStudyCentre();
        TmaAllocationController.tmaLevelCheck();
        TmaAllocationController.changeFilterStudyCenter();
        
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


