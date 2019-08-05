<?php
$this->title = 'Accreditation System';

use yii\helpers\Url;
?>
<?= $this->render('partials/_navigation.php'); ?>
<div class="clearfix"></div> 

<div class="login__main">
    <div class="login__content is__form">
        <form class="login__content-form">
            <h3 class="login__content-form-title">Check My Registration Status</h3>


            <div class="form-group field-checkstatus-enrollment_no">
                <label class="is__form__label is__form__label__required" for="checkstatus-registration_no"><label class="is__form__label">Registration No</label></label>
                <div class='input-icon'><i class='fa fa-file'></i><input type="text" id="checkstatus-registration_no" class="form-control is__form__field" name="" autofocus placeholder="Registration No"> </div> 

                <p class="help-block help-block-error"></p>
            </div>        <div class="is__button__container">
                <a id="state-reset" class="button button--right-res-full button--small button--radius blue" name="button" href="/registration/check-admission-status">Reset</a>            <button type="submit" class="button blue button--small button--block button--radius" name="login-button">Submit</button>        </div>

        </form>
    </div>
</div>

