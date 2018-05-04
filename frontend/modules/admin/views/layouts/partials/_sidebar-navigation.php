<?php
use yii\helpers\Url;

$menu = [
    [
        'url' => Url::toRoute(['school/index']), 
        'icon' => 'fa fa-home', 
        'name' => 'Study Center'
    ],
    [
        'url' => Url::toRoute(['upgrade/index']), 
        'icon' => 'fa fa-dropbox',  
        'name' => 'Regional Center'
    ],
    [
        'url' => Url::toRoute(['log/migration']), 
        'icon' => 'fa fa-cog',  
        'name' => 'Registration'
    ],
    [
        'url' => Url::toRoute(['beanstalkd/index']), 
        'icon' => 'fa fa-compass',  
        'name' => 'Publisher'
    ],
]
?>
<aside class="page__sidebar hidden-print">
    <div class="page__sidebar-wrapper navbar-collapse ">
        <div class="page__sidebar--logo">
            <figure>
                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/redox_logo.png" alt="Redox Logo" />
            </figure>
        </div>
        <div class="page__sidebar-profile text-center image-covered" style="background-image: url('<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/profile_Bg.png');">
            <div class="caption">
                <a href="javascript:void(0);">
                    <div class="caption__avatar">
                        <div class="caption__avatar-picture image-covered" style="background-image: url()"></div>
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
                    <li class=" <?= $active ?>">
                        <a href="<?= $item['url'] ?>">
                            <i class="<?= $item['icon'] ?>"></i>
                            <span class="title"><?= $item['name'] ?></span>
                        </a>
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
