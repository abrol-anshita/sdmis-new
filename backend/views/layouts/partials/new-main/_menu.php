<?php

use common\models\Permission;
$menuItems = new \backend\widgets\AdminSidebarWidget();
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
                <?php foreach ($menuItems->menu as $item): ?>
                    <?php
                    $active = '';
                    $url = \yii\helpers\Url::to([Yii::$app->controller->id . '/' . Yii::$app->controller->action->id]);
                    if ($url == $item['url']) {
                        $active = 'active';
                    }
                    ?>
                    <li class="<?= $active;?> <?= (isset($item['children'])) ? 'treeview dropdown' : '' ?>">
                        <a href="<?= $item['url'] ?>" target="<?= (isset($item['target'])) ? $item['target'] : '_self'?>">
                            <i class="<?= $item['icon'] ?>"></i>
                            <span><?= $item['name'] ?></span>
                            <i class="fa fa-angle-left pull-right"></i>
                        </a>
                        <?php if (isset($item['children'])): ?>
                            <ul class="treeview-menu sub-menu">
                                <?php foreach ($item['children'] as $child): ?>
                                    <li>
                                        <a href="<?= $child['url'] ?>" target="<?= (isset($child['target'])) ? $child['target'] : '_self'?>">
                                            <i class="<?= $child['icon'] ?>"></i> <?= $child['name'] ?>
                                        </a>
                                    </li>
                                <?php endforeach;?>
                            </ul>
                        <?php endif;?>
                    </li>
                <?php endforeach; ?>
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