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
                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/logo.png" alt="NIOS logo" class="img-fluid" />
                    </a>
                    <a href="<?= Yii::$app->homeUrl; ?>" class="header__main--sub-logo">
                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/student-portal.png" alt="Student portal logo" class="img-fluid" />
                    </a>
                        <span><?php echo (!empty(\Yii::$app->session->get('ip_address'))) ? 'IP : '.\Yii::$app->session->get('ip_address') : '' ;?></span>  
                    <div class="header__main__rs">
                        <div class="header__main__rs__info">
                            <ul>
                                <li>
                                    <span class="icon"><i class="fa fa-phone"></i></span>
                                    <span class="resHide">Toll Free :</span> <span>1800-180-9393</span>
                                </li>
                            </ul>
                        </div>
                        <div class="header__main__rs__login <?= !Yii::$app->student->isGuest ? 'loggedIn' : '' ?>"> 
                            <?php if (Yii::$app->student->isGuest && Yii::$app->user->isGuest) { ?>
                            <a href="https://sdmisadmin.nios.ac.in/auth/login" target="_blank" class="user-info">
                                <span class="icon fa fa-user"></span>
                                <div class="title">AI / Official Login</div>
                            </a>
                            <a href="<?= Url::toRoute(['/auth/login']) ?>" class="user-info">
                                <span class="icon fa fa-user-circle"></span>
                                <div class="title">Student Login</div>
                            </a>
                            <?php } elseif(!Yii::$app->user->isGuest && Yii::$app->user->hasSubjectExpertRole()) { ?>
                            <div class="user-info user-info--loggedIn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="user-image image-covered" style="background-image: url('<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/avatar.png')"></div>
                                <div class="title"><?= Yii::$app->user->identity->firstname; ?></div>
                            </div>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <?= Html::a('<span class="fa fa-home"></span> Dashboard', ['/subject-expert/dashboard']) ?>
                                <?= Html::a('<span class="fa fa-key"></span> Change Password', ['/subject-expert-auth/change-password']) ?>
                                <?= Html::a('<span class="fa fa-sign-out"></span> Logout', ['/subject-expert/logout'], ['data-method' => 'POST', 'data-params' => []]) ?>
                            </div>
                            <?php }  elseif(!Yii::$app->student->isGuest) { ?>
                            <div class="user-info user-info--loggedIn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="user-image image-covered" style="background-image: url('<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/avatar.png')"></div>
                                <div class="title"><?= Yii::$app->student->identity->name; ?></div>
                            </div>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <?= Html::a('<span class="fa fa-home"></span> Dashboard', ['/home/dashboard']) ?>
                                <?= Html::a('<span class="fa fa-key"></span> Change Password', ['/auth/change-password']) ?>
                                <?= Html::a('<span class="fa fa-sign-out"></span> Logout', ['/auth/logout'], ['data-method' => 'POST', 'data-params' => []]) ?>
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
<div class="responsive-standalone responsive-standalone-main d-print-none">
    <a href="javascript:;" class="responsive-standalone-close"><span class="close-text"></span><span class="fa fa-close" aria-hidden="true"></span></a>
    <div class="standalone-menu"></div>
</div>
<div class="responsive-standalone-overlay d-print-none"></div>
<!-- //End Responsive Profile -->