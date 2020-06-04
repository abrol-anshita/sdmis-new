<?php
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\caching\ModelCache;

$banners = common\models\MstBanner::getBannerDropdown();
?>
<div class="streams__wrapper-banner">
    <?php 
        if(!empty($banners)):
        foreach ($banners as $key => $banner): 
    ?>
        <div class="banner--item">
            <figure>
                <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($banner['cdn_path']); ?>" class="img-fluid">
            </figure>
        </div>
    <?php 
        endforeach; 
        endif;
    ?>
</div>


