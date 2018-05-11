(function ($) {
    $.fn.updateStatus = function (options) {
        var defaults = {
            onSuccess: function () {},
            onError: function () {},
            beforeSend: function () {},
            onComplete: function () {}
        };
        var opts = $.extend({}, defaults, options);
        return this.each(function () {
            var obj = $(this);
            $(obj).on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var elem = $(this);
                var url = elem.data('url');
                if (typeof url === 'undefined' || url === '') {
                    return;
                }

                $.ajax({
                    type: 'GET',
                    url: url,
                    dataType: 'json',
                    success: function (data, textStatus, jqXHR) {
                        if (data.success == "1") {
                            if (data.status == "1") {
                                elem.attr('title', 'Active');
                                elem.html("<span class='badge badge-success'>Active</span><i class='fa fa-spin fa-spinner hide'></i>");
                            } else {
                                elem.attr('title', 'Inactive');
                                elem.html("<span class='badge badge-danger'>Inactive</span><i class='fa fa-spin fa-spinner hide'></i>");
                            }
                        }
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        elem.find('.badge').removeClass('hide');
                        elem.find('.fa').addClass('hide');
                        $().General_ShowErrorMessage({message: jqXHR.responseText});
                    },
                    beforeSend: function (jqXHR, settings) {
                        elem.find('.badge').addClass('hide');
                        elem.find('.fa').removeClass('hide');
                    },
                    complete: function (jqXHR, textStatus) {
                        elem.find('.badge').removeClass('hide');
                        elem.find('.fa').addClass('hide');
                    }
                });
            });
        });
    };
    $('.updateStatus').updateStatus();
}(jQuery));