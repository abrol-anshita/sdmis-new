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
                <?php if(!empty($banner['external_link'])): ?>
                    <a href="<?= $banner['external_link']; ?>" target="_blank" rel="noopener noreferrer">
                        <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($banner['cdn_path']); ?>" class="img-fluid">
                    </a>
                <?php else: ?>
                    <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($banner['cdn_path']); ?>" class="img-fluid">
                <?php endif; ?>
            </figure>
        </div>
    <?php 
        endforeach; 
        endif;
    ?>
</div>


