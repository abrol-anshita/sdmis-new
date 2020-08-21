var AuthController = (function ($) {
    return {
        authenticate: function () {
            AuthController.Authenticate.init();
        },
        encrypt: function(){
            $('#admin-login-form').on('beforeSubmit', function(e){
                var username = $('#loginform-username').val();
                var password = $('#loginform-password').val();
                
                var encryptedUsername = CryptoJS.AES.encrypt(username, "27kozQaXwGuNJ35t").toString();
                var encryptedPassword = CryptoJS.AES.encrypt(password, "27kozQaXwGuNJ35t").toString();
                
                $('#loginform-username').val(encryptedUsername);
                $('#loginform-password').val(encryptedPassword);
                
                return true;
            });
        }
    };
}(jQuery));

AuthController.Authenticate = (function ($) {
    var attachEvents = function () {
        AuthController.encrypt();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


