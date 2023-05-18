var AuthController = (function ($) {
    return {
        authenticate: function () {
            AuthController.Authenticate.init();
        },
        encrypt: function(){
            $('#login-form').on('beforeSubmit', function(e){
                var username = $('#loginform-username').val();
                var password = $('#loginform-password').val();
                
                var encryptedUsername = CryptoJS.AES.encrypt(username, encriptionKey).toString();
                var encryptedPassword = CryptoJS.AES.encrypt(password, encriptionKey).toString();
                
                $('#loginform-username').val(encryptedUsername);
                $('#loginform-password').val(encryptedPassword);
                
                return true;
            });
            
            $('#change-password-form').on('beforeSubmit', function(e){
                var currentPassword = $('#changepasswordform-current_password').val();
                var newPassword = $('#changepasswordform-new_password').val();
                var confirmNewPassword = $('#changepasswordform-confirm_new_password').val();
                
                var encryptedCurrentPassword = CryptoJS.AES.encrypt(currentPassword, encriptionKey).toString();
                var encryptedNewPassword = CryptoJS.AES.encrypt(newPassword, encriptionKey).toString();
                var encryptedConfirmNewPassword = CryptoJS.AES.encrypt(confirmNewPassword, encriptionKey).toString();
                
                $('#changepasswordform-current_password').val(encryptedCurrentPassword);
                $('#changepasswordform-new_password').val(encryptedNewPassword);
                $('#changepasswordform-confirm_new_password').val(encryptedConfirmNewPassword);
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


