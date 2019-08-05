<?php
$this->title = 'Accreditation System';

use yii\helpers\Url;
?>
<?= $this->render('partials/_navigation.php'); ?>
<div class="clearfix"></div> 
<div class="container-fluid">
    <div class="row">
        <div class="col-12" style="padding: 0px;">
            <div class="streams__wrapper-banner"> 
                <div class="banner--item">
                    <figure>
                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/banner-1.jpg" class="img-fluid">
                    </figure>
                </div>
                <div class="banner--item">
                    <figure>
                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/banner-2.jpg" class="img-fluid">
                    </figure>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="c-registrationstatus">
<a href="<?= Url::toRoute('home/check-registration-status') ?>" class="pulse3">My Registration Status</a>
</div>