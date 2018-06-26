<?php
use yii\helpers\Url;

$menu = Yii::$app->params['adminSidebar'];
if(Yii::$app->user->hasExaminerUser()) {
    $menu = Yii::$app->params['examinerSidebar'];
}
?>
<aside class="page__sidebar hidden-print">
    <div class="page__sidebar-wrapper navbar-collapse ">
<!--        <div class="page__sidebar--logo">
            <figure>
                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/images/nios-logo.png" alt="Redox Logo" />
            </figure>
        </div>-->
        <div class="page__sidebar-profile text-center image-covered" style="background-image: url('<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/profile_Bg.png');">
            <div class="caption">
                <a href="javascript:void(0);">
                    <div class="caption__avatar">
                        <img class="caption__avatar-picture image-covered profileIcon" data-name="<?= ucfirst(\Yii::$app->user->identity->username) ?>"/>
                    </div>
                    <div class="caption__username">
                        <span class="profile__wrapper-name"><?= ucfirst(\Yii::$app->user->identity->username) ?></span>
                    </div>
                </a>
            </div>
        </div>
        
        <div class="page__sidebar-standaloneNav">
            <ul class="page__sidebar-standaloneNav-listing">
                <?php foreach ($menu as $item): ?>
                    <?php
                    $active = '';
                    $url = \yii\helpers\Url::to([Yii::$app->controller->id . '/' . Yii::$app->controller->action->id]);
                    if ($url == $item['url']) {
                        $active = 'active';
                    }
                    ?>
                    <li class=" <?= $active ?> <?= (isset($item['children']))?'sub-children' : '' ?>">
                        <a href="<?= $item['url'] ?>">
                            <i class="<?= $item['icon'] ?>"></i>
                            <span class="title"><?= $item['name'] ?></span>
                        </a>
                            <?php if (isset($item['children'])): ?>
                                <ul class="sub-nav">
                                    <?php foreach ($item['children'] as $child): ?>

                                        <li>
                                            <a href="<?= $child['url'] ?>">
                                                <i class="<?= $child['icon'] ?>"></i>
                                                <span class="title"><?= $child['name'] ?></span>
                                            </a>
                                        </li>

                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</aside>



<!-- Begin Responsive Profile -->
<div class="responsive-standalone">
    <a href="javascript:;" class="responsive-standalone-close"><span class="close-text">Close</span><span class="fa fa-close" aria-hidden="true"></span></a>
    <div class="standalone-menu"></div>
</div>
<div class="responsive-standalone-overlay"></div>
<!-- //End Responsive Profile -->
