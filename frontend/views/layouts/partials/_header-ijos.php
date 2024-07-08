<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>

<!-- Begin Header section -->
<div class="header d-print-none">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="header__main">
                    <a href="<?= Yii::$app->homeUrl; ?>" class="header__main--logo">
                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/logo-2024-new.png" alt="NIOS logo" class="img-fluid" />
                    </a>
                    
                    <div class="header__main__rs">
                        
                        <a href="<?= Yii::$app->homeUrl; ?>" class="header__main--sub-logo">
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/ijos-logo-new.jpg" alt="Student portal logo" class="img-fluid" />
                        </a>
                        <span><?php echo (!empty(\Yii::$app->session->get('ip_address'))) ? 'IP : '.\Yii::$app->session->get('ip_address') : '' ;?></span>  
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Begin Responsive Profile -->
<div class="responsive-standalone responsive-standalone-main d-print-none">
    <a href="javascript:;" class="responsive-standalone-close"><span class="close-text"></span><span class="fa fa-close" aria-hidden="true"></span></a>
    <div class="standalone-menu"></div>
</div>
<div class="responsive-standalone-overlay d-print-none"></div>
<!-- //End Responsive Profile -->