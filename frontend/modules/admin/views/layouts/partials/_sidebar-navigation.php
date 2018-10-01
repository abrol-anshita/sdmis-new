<aside class="page__sidebar hidden-print">
    <div class="page__sidebar-wrapper navbar-collapse ">
        <!--        <div class="page__sidebar--logo">
                    <figure>
                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/images/nios-logo.png" alt="Redox Logo" />
                    </figure>
                </div>-->
        <div class="page__sidebar-profile text-center image-covered" style="background-image: url('<?= \Yii::$app->params['staticHttpPath'] ?>/admin/dist/images/profile_Bg.png');">
            <div class="caption">
                <a href="<?= \yii\helpers\Url::toRoute(['user/profile']) ?>">
                    <div class="caption__avatar">
                        <img class="caption__avatar-picture image-covered profileIcon" data-name="<?= ucfirst(\Yii::$app->user->identity->firstname) . ' ' . ucfirst(\Yii::$app->user->identity->lastname) ?>"/>
                    </div>
                    <div class="caption__username">
                        <span class="profile__wrapper-name"><?= ucfirst(\Yii::$app->user->identity->firstname) . ' ' . ucfirst(\Yii::$app->user->identity->lastname) ?></span>
                    </div>
                </a>
            </div>
        </div>
        <?= \frontend\widgets\AdminSidebarWidget::widget(); ?>
    </div>
</aside>



<!-- Begin Responsive Profile -->
<div class="responsive-standalone">
    <a href="javascript:;" class="responsive-standalone-close"><span class="close-text">Close</span><span class="fa fa-close" aria-hidden="true"></span></a>
    <div class="standalone-menu"></div>
</div>
<div class="responsive-standalone-overlay"></div>
<!-- //End Responsive Profile -->
