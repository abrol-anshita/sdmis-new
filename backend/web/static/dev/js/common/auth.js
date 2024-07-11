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
        stdencrypt: function() {
            $('#reset-password-form').on('beforeSubmit', function(e){
                //console.log('sss');
                var password = $('#changepasswordform-new_password').val();
                var verifyPassword = $('#changepasswordform-confirm_new_password').val();
                var encryptedPassword = CryptoJS.AES.encrypt(password, encriptionKey).toString();
                var encryptedVerifyPassword = CryptoJS.AES.encrypt(verifyPassword, encriptionKey).toString();
                
                $('#changepasswordform-new_password').val(encryptedVerifyPassword);
                $('#changepasswordform-confirm_new_password').val(encryptedPassword);
                
                return true;
            });
        },
        resetpasswordencrypt: function() {
            $('#reset-password-form').on('beforeSubmit', function(e){
                var password = $('#resetpasswordform-password').val();
                var verifyPassword = $('#resetpasswordform-confirm_password').val();
                var encryptedPassword = CryptoJS.AES.encrypt(password, encriptionKey).toString();
                var encryptedVerifyPassword = CryptoJS.AES.encrypt(verifyPassword, encriptionKey).toString();
                
                $('#resetpasswordform-password').val(encryptedVerifyPassword);
                $('#resetpasswordform-confirm_password').val(encryptedPassword);
                
                return true;
            });
        }
    };
}(jQuery));

AuthController.Authenticate = (function ($) {
    var attachEvents = function () {
        AuthController.encrypt();
        AuthController.stdencrypt();
        AuthController.resetpasswordencrypt();
    };
    return {
        init: function () {
            attachEvents();
        }
    };
}(jQuery));


