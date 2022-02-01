var TmaAllocationController = (function ($) {
    return {
        createUpdate: function () {
            TmaAllocationController.CreateUpdate.init();
        },
        
        allocate: function () {
            
            $('.tmaAllocationClass').on('click', function (e) {
                alert("clicked");
                e.preventDefault();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === "") {
                    return;
                }

                $.ajax({
                    url: url,
                    type: "GET",
                    dataType: 'json',
                    success: function (data) {
                        if (data.success == '1') {
                            var $modal = $('#ShowModal');
                            $modal.html(data.template);
                            $modal.modal('show');
                            $(".chzn-select").chosen({width: '100%', disable_search: true});

                            $('#createCalendarForm').unbind().on('submit', function(e){
                                e.preventDefault();
                                var message = 'Batch Save Successfully!';
                                sectionAjaxForm($(this), $modal, message);
                                return false;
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
            });
        },
       
    };
}(jQuery));



TmaAllocationController.CreateUpdate = (function ($) {
    var attachEvents = function () {
        TmaAllocationController.allocate();
       
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


