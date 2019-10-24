<?php

use common\models\Permission;

?>

<!-- Navigation -->
<div class="c-navigation c-navigation-md">
    <div class="c-navigation__main">
        <div class="c-navigation__main-profile">
            <div class="user__block">
                <a href="javascript:;">
                    <div class="user__block-avatar">
                        <span class="user--avatar">NA</span>
                    </div>
                    <div class="user__block-username">
                        <span class="user--name"><?= Yii::$app->user->identity->firstname . ' ' . Yii::$app->user->identity->lastname ?></span>
                    </div>
                </a>
            </div>
        </div>
        <div class="c-navigation__main-menu">
            <ul class="menu--section menu--breakup menu--breakup-xl menu--breakup-lg menu--breakup-cmd">
                <li>
                    <a href="<?= \yii\helpers\Url::toRoute(['home/index']) ?>">
                        <i class="fa fa-dashboard"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

    </div>
</div>



<!-- Begin Responsive Profile -->
<div class="responsive__standalone responsive__standalone-md">
    <a href="javascript:;" class="responsive__standalone-close"><span class="close-text">Close</span><span class="fa fa-close" aria-hidden="true"></span></a>
    <div class="standalone-menu"></div>
</div>
<div class="responsive__standalone-overlay responsive__standalone-overlay-md"></div>
<!-- //End Responsive Profile -->