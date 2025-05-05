<div class="adm-c-header__wrapper adm-c-header__wrapper-xs design2">
    <div class="adm-c-header__wrapper__ls">
        <a href="javascript:;" class="adm-c-header__wrapper__responsiveLogo">
            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/NIOSlogo_MoE_without_ISO_2025.png" class="img-fluid" alt="National institute of open learning">
        </a>
        <div class="adm-c-header__wrapper__brandingName"><?= strtoupper(Yii::$app->params['brand']) ?></div>
    </div>
    <div class="adm-c-header__wrapper__rs">
        <a href="javascript:;" class="adm-c-header__wrapper__hamburgerIcon">
            <span class="fa fa-bars icon"></span>
        </a>
        <!-- <?php if (!\Yii::$app->user->isGuest && Yii::$app->user->hasSubjectExpertRole() && Yii::$app->user->identity->status == 10) { ?>
            <div class="pageHeader__inner-top-menu">
                <ul>
                    <li class="hide">
                        <div class="profile__wrapper">
                            <div class="profile__wrapper-icon image-covered" style="background-image: url('')"></div>
                            <div class="profile__wrapper-name" data-toggle="dropdown"><?= ucfirst(\Yii::$app->user->identity->firstname) . ' ' . ucfirst(\Yii::$app->user->identity->lastname) ?><span class="caret"></span></div>
                            <ul class="dropdown-menu">
                                <li><a href="#">Edit Profile</a></li>
                            </ul>
                        </div>
                    </li>
                    <li>
                        <a href="javascript:void();"><?php echo (!empty(\Yii::$app->session->get('ip_address'))) ? 'IP : '.\Yii::$app->session->get('ip_address') : '' ;?></a>  
                    </li>
                    <li>
                        <a href="<?= yii\helpers\Url::toRoute(['auth/logout']) ?>" class="logoutBtn"><i class="fa fa-power-off"></i></a>
                    </li>
                </ul>
            </div>
        
        <?php } elseif(!\Yii::$app->user->isGuest){ ?>
            <div class="pageHeader__inner-top-menu">
                <ul>
                    <li class="hide">
                        <div class="profile__wrapper">
                            <div class="profile__wrapper-icon image-covered" style="background-image: url('')"></div>
                            <div class="profile__wrapper-name" data-toggle="dropdown"><?= ucfirst(\Yii::$app->user->identity->firstname) . ' ' . ucfirst(\Yii::$app->user->identity->lastname) ?><span class="caret"></span></div>
                            <ul class="dropdown-menu">
                                <li><a href="#">Edit Profile</a></li>
                            </ul>
                        </div>
                    </li>
                    <li>
                        <a href="javascript:void();"><?php echo (!empty(\Yii::$app->session->get('ip_address'))) ? 'IP : '.\Yii::$app->session->get('ip_address') : '' ;?></a>  
                    </li>
                    <li>
                        <a href="<?= yii\helpers\Url::toRoute(['auth/logout']) ?>" class="logoutBtn"><i class="fa fa-power-off"></i></a>
                    </li>
                </ul>
            </div>
        <?php } ?> -->
        <div class="mr-3 d-none d-md-flex font-weight-bold text-info"><?php echo (!empty(\Yii::$app->session->get('ip_address'))) ? 'IP : '.\Yii::$app->session->get('ip_address') : '' ;?></div>
        <div class="adm-c-header__wrapper__userInfo dropdown">
            <a href="javascript:;" class="dropdown-toggle user-image u-radius50 image-covered" data-toggle="dropdown" style="background-image: url('<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/person.jpg')"><!-- Blank text --></a>
            <div class="dropdown-menu dropdown-menu-right">
                <div class="user-info">
                
                    <div class="user-info__image u-radius50 image-covered" style="background-image: url('<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/person.jpg')"></div>
                    <div class="user-info__content">
                        <div class="user-info__content__label"><?= ucfirst(\Yii::$app->user->identity->firstname) . ' ' . ucfirst(\Yii::$app->user->identity->lastname) ?> </div>
                    </div>
                </div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item logout" href="<?= yii\helpers\Url::toRoute(['auth/logout']) ?>">Logout</a>
            </div>
        </div>
    </div>
</div>
<?= $this->render('_study-center-info.php') ?>