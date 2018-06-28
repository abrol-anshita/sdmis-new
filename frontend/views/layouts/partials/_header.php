<?php

use yii\helpers\Html;
use yii\helpers\Url;
?>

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
                        <div class="header__main__rs__login <?= !Yii::$app->student->isGuest ? 'loggedIn' : '' ?>">
                            <?php if (Yii::$app->student->isGuest) { ?>
                            <a href="<?= Url::toRoute(['/auth/login']) ?>" class="user-info">
                                    <span class="icon fa fa-user-circle"></span>
                                    <div class="title">Login</div>
                                </a>
                            <?php } else { ?>
                            <div class="user-info dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="icon fa fa-user-circle"></span>
                                <div class="title"><?= Yii::$app->student->identity->name; ?></div>
                            </div>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <?= Html::a('Logout', ['/auth/logout'], ['data-method' => 'POST', 'data-params' => []]) ?>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Begin Responsive Profile -->
<div class="responsive-standalone responsive-standalone-main">
    <a href="javascript:;" class="responsive-standalone-close"><span class="close-text">Close</span><span class="fa fa-close" aria-hidden="true"></span></a>
    <div class="standalone-menu"></div>
</div>
<div class="responsive-standalone-overlay"></div>
<!-- //End Responsive Profile -->