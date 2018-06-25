
    <div class="login__content is__form">
        <form class="login__content-form">
            <h3 class="login__content-form-title">Login to your account</h3>                        
            <div class="form-group has-error">
                <label class="is__form__label">Username / Email</label>
                <div class="input-icon">
                    <i class="fa fa-user"></i>
                    <input type="text" class="form-control is__form__field" placeholder="Username / Email">
                    <p class="help-block help-block-error">Error message here</p>
                </div>
            </div>
            <div class="form-group">
                <label class="is__form__label">Password</label>
                <div class="input-icon">
                    <i class="fa fa-user"></i>
                    <input type="password" class="form-control is__form__field" placeholder="Password">
                    <p class="help-block help-block-error">Enter correct pasword</p>
                </div>
            </div>
            <div class="form-group">
                <div class="checkbox pull-left field-RememberMe">
                    <label>
                        <input id="same_as_permanent_address" name="RegistrationForm[same_as_permanent_address]" value="1" type="checkbox">
                        <span for="RememberMe">Remember Me</span>
                    </label>
                </div>
            </div>
            <button type="submit" class="button blue button--small button--block button--radius" name="login-button">Login</button>
        </form>
    </div>
    <!-- Begin Error section -->
<!--    <div class="error__theme">
        <figure>
            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/error.svg" alt="icon">
        </figure>
        <div class="error__theme__content">
            <h2>404</h2>
            <p>Page not found.</p>
        </div>
    </div>-->
    <!-- End Error section -->