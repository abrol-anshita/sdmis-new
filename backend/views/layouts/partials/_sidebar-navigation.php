<div class="adm-c-sideBar adm-c-sideBar-xs">
    <div class="adm-c-sideBar__overlay"></div>
    <div class="adm-c-sideBar__container">
        <div class="close-icon">
            <a class="icon--responsive" href="javascript:;">
                <span class="fa fa-times"></span>
            </a>
            <a class="icon--expanded" href="javascript:;">
                <span class="fa fa-bars"></span>
            </a>
            <a class="icon--colapsed" href="javascript:;">
                <span class="icon fas fa-times"></span>
            </a>
        </div>
        <!-- <div class="page__sidebar--logo">
            <figure>
            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/images/nios-logo.png" alt="Redox Logo" />
            </figure>
        </div> -->
        <div class="adm-c-sideBar__header" >
            <div class="caption">
                <a href="<?= \yii\helpers\Url::toRoute(['user/profile']) ?>" class="adm-c-sideBar__header__logo">
                    <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/logo.png" alt="NIOS logo" class="img-fluid logo-large" />
                </a>
            </div>
        </div>
        <?= \backend\widgets\AdminSidebarWidget::widget(); ?>
    </div>
</div>



<!-- Begin Responsive Profile -->
<div class="responsive-standalone">
    <a href="javascript:;" class="responsive-standalone-close"><span class="close-text">Close</span><span class="fa fa-close" aria-hidden="true"></span></a>
    <div class="standalone-menu"></div>
</div>
<div class="responsive-standalone-overlay"></div>
<!-- //End Responsive Profile -->
<div class="adm-c-sideBar adm-c-sideBar-xs hide" >
    <div class="adm-c-sideBar__overlay"></div>
    <div class="adm-c-sideBar__container">
        <div class="close-icon">
            <a class="icon--responsive" href="javascript:;">
                <span class="fa fa-times"></span>
            </a>
            <a class="icon--expanded" href="javascript:;">
                <span class="fa fa-bars"></span>
            </a>
            <a class="icon--colapsed" href="javascript:;">
                <span class="icon fas fa-times"></span>
            </a>
        </div>
        <!-- <div class="page__sidebar--logo">
            <figure>
            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/images/nios-logo.png" alt="Redox Logo" />
            </figure>
        </div> -->
        <div class="adm-c-sideBar__header" >
            <div class="caption">
                <a href="<?= \yii\helpers\Url::toRoute(['user/profile']) ?>" class="adm-c-sideBar__header__logo">
                    <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/logo.png" alt="NIOS logo" class="img-fluid logo-large" />
                </a>
            </div>
        </div>
        <?= \backend\widgets\AdminSidebarWidget::widget(); ?>
    </div>
</div>