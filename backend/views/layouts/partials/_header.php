<div class="pageHeader hidden-print">
    <div class="pageHeader__inner">
        <div class="open-menu">
            <span class="sr-only">Toggle navigation</span>
            <span class="item-1"></span>
            <span class="item-2"></span>
            <span class="item-3"></span>
        </div>
        <div class="skew-menu">
            <span class="sr-only">Toggle navigation</span>
            <span class="item-1"></span>
            <span class="item-2"></span>
            <span class="item-3"></span>
        </div>
        <div class="pageHeader__inner-logo">
            <a href="/">
                <span class="desktop"><?= strtoupper(Yii::$app->params['brand']) ?></span>
                <span class="responsive">NIOS</span>
                <?php if (\Yii::$app->user->isGuest): ?>
                    <span class="logo"><img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/logo.png" alt="National institute of open learning" class="img-responsive" /></span>
                <?php endif; ?>
            </a>
        </div>
        <?php if (!\Yii::$app->user->isGuest && Yii::$app->user->hasSubjectExpertRole() && Yii::$app->user->identity->status == 10) { ?>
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
        <?php } ?>
    </div>
</div>
<?= $this->render('_study-center-info.php') ?>