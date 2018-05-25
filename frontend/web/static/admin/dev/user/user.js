var UserController = (function ($) {
    return {
        permission: function () {
            UserController.Permission.init();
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
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));