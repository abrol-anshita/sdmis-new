<!-- Begin Header section -->
<div class="header">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="header__main">
                    <a class="header__main--logo">
                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/nios-logo-main.png" alt="NIOS logo" class="img-fluid" />
                    </a>
                    <div class="header__main__rs">
                        <div class="header__main__rs__info">
                            <ul>
                                <li>
                                    <span class="icon"><i class="fa fa-envelope"></i></span>
                                    <a href="mailto:sap.nios@gmail.com">sap.nios@gmail.com</a>
                                </li>
                                <li>
                                    <span class="icon"><i class="fa fa-phone"></i></span>
                                    Toll Free : <span>1800-180-9393</span>
                                </li>
                            </ul>
                        </div>
                        <div class="header__main__rs__login loggedIn">
                            <div class="user-info dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="icon fa fa-user-circle"></span>
                                <div class="title">Login</div>
                            </div>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <a href="#">Action</a>
                                <a href="#">Another action</a>
                                <a href="#">Something else here</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Header section -->
<div class="clearfix"></div>
<div class="page-bodySection">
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
</div>
<div class="clearfix"></div>
<!-- Begin Footer section -->
<div class="footer">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="footer__top">
                    <span>Headquarters :</span>
                    National Institute of Open Schooling, A-24/25, Institutional Area, Sector - 62, NOIDA, District. Gautam Budh Nagar, Uttar Pradesh - 201 309
                </div>
            </div>
        </div>
    </div>
    <div class="footer__bottom">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="footer__bottom__main">
                        <div class="footer__bottom__main--ls">&copy; 2018 The National Institute of Open Schooling. All Rights Reserved.</div>
                        <div class="footer__bottom__main--rs">
                            <a href="javascript:;">Disclaimer</a>
                            <a href="javascript:;">Privacy Policy</a>
                            <a href="javascript:;">Term &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Footer section -->