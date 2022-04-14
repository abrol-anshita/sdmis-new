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
                    message: 'Are You sure You want To re-allocate TMA to Subject Expert?',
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
        },
        tmaRadioCheck: function () {
            $(".js-tmaChecked").on('click', function (e) {
                // alert('sdfg');
                var elem = $(".js-regionalCenterSelect");
                if(this.checked && this.value == 'other') {
                    elem.find('.js-rcOthers').removeClass('hide');
                }else{
                    window.location.reload();
                    // elem.find('.js-rcOthers').addClass('hide');
                    // elem.find('.js-self').attr('selected',true);
                }
                elem.trigger("chosen:updated");
            });
        },
       
    };
}(jQuery));



TmaAllocationController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        TmaAllocationController.allocate();
        TmaAllocationController.tmaRadioCheck();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


