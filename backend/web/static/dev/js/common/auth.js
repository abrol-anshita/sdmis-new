var AuthController = (function ($) {
    return {
        authenticate: function () {
            AuthController.Authenticate.init();
        },
        encrypt: function(){
            $('#admin-login-form').on('beforeSubmit', function(e){
                var username = $('#loginform-username').val();
                var password = $('#loginform-password').val();
                
                var encryptedUsername = CryptoJS.AES.encrypt(username, encriptionKey).toString();
                var encryptedPassword = CryptoJS.AES.encrypt(password, encriptionKey).toString();
                
                $('#loginform-username').val(encryptedUsername);
                $('#loginform-password').val(encryptedPassword);
                
                return true;
            });
            },
        encryptReset: function(){
            $('#reset-password-form').on('beforeSubmit', function(e){
                var password = $('#resetpasswordform-password').val();
                var confirmPassword = $('#resetpasswordform-confirm_password').val();
                
                var encryptedPassword = CryptoJS.AES.encrypt(password, encriptionKey).toString();
                var encryptedconfirmPassword = encryptedPassword;
                
                $('#resetpasswordform-password').val(encryptedPassword);
                $('#resetpasswordform-confirm_password').val(encryptedconfirmPassword);
                
                return true;
            });
        }
    };
}(jQuery));

AuthController.Authenticate = (function ($) {
    var attachEvents = function () {
        AuthController.encrypt();
        AuthController.encryptReset();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


