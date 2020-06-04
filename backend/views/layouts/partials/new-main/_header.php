<?php
$profileMedia = Yii::$app->params['newStaticHttpPath'].'/images/icons/avatar.png';
if(!empty(Yii::$app->user->identity->profile_media_id)) {
  $profileMedia =   Yii::$app->amazons3->getPrivateMediaUrl(Yii::$app->user->identity->profileMedia->cdn_path);
}
?>

<header class="c-header c-header-md c-header-sm c-header-xs">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 p-0">
                <div class="c-header__main">
                    <div class="c-header__main-toggler">
                        <span class="c-header__main-toggler--item c-header__main-toggler--item--image">
                            <img src="<?= Yii::$app->params['newStaticHttpPath'] ?>/images/logo-favicon.png" alt="NIOS" class="img-fluid logo--favicon">
                        </span>
                        <span class="c-header__main-toggler--item c-header__main-toggler--item--icon">
                            <button class="menu--toggler"><span></span></button>
                        </span>
                    </div>
                    <div class="c-header__main-titlebar">
                        <span class="c-header__main-titlebar--title">NIOS</span>
                        <span class="c-header__main-titlebar--subtitle">National Institute of Open School</span>
                    </div>
                    <?php if (!Yii::$app->user->isGuest): ?>
                        <div class="c-header__main-toolbar">
                            <div class="c-header__main-toolbar-item c-header__main-toolbar-item--user dropdown">
                                <div class="c-header__main-toolbar-wrapper dropdown-toggle dropdown-menu-left" id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-offset="10,20">
                                    <span class="user--name"><?= Yii::$app->user->identity->firstname.' '. Yii::$app->user->identity->lastname?></span><span class="user--avatar covered" style="background: url('<?= $profileMedia?>');"></span>
                                </div>
                                <div class="dropdown-menu" aria-labelledby="userDropdown">
                                    <a class="dropdown-item" href="<?= yii\helpers\Url::toRoute(['/user/profile']) ?>"><span class="fa fa-cubes"></span> Update Profile</a>
                                    <a class="dropdown-item" href="<?= yii\helpers\Url::toRoute(['auth/logout']) ?>"><span class="fa fa-power-off"></span> Logout</a>
                                </div>
                            </div>
                            <div class="c-header__main-toolbar-item c-header__main-toolbar-item--logout">
                                <a class="c-header__main-toolbar-item--link" href="<?= yii\helpers\Url::toRoute(['auth/logout']) ?>"><span class="fa fa-power-off"></span> Logout</a>
                            </div>
                            <div class="c-header__main-toolbar-item c-header__main-toolbar-item--menu c-header__main-toolbar-item-md">
                                <button class="menu--toggler"><span></span></button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</header>
<?= $this->render('_menu.php') ?>
