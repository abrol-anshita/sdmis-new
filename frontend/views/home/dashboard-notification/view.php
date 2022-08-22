<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>
<section class="widget__wrapper" style="background: white;">
    <div class="is__review-container">
            <div class="fullwidth">
                <a class="button blue pull-right small" href="<?= Url::toRoute(['home/dashboard-notifications']) ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div> 
        <div class="is__review-section has-margin-top-20">        
            <div class="is__review-section--title has-margin-top-10">
                <span class="text">Notification Details </span>            
            </div> 
            <ul class="is__review-section__list">                
                <li>
                    <span class="is__review-section__list--field">Notification</span>
                    <span class="is__review-section__list--detail"><?= $model->title ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Type</span>
                    <span class="is__review-section__list--detail"><?= !empty($model->category_id) ? \common\models\ListType::getListTypeName($model->category_id) : "-"; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Media</span>
                    <span class="is__review-section__list--detail"><?= Html::a("<span class='fa fa-image'><span class='title'></span>", Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path), ['class' => 'media', 'title' => $model->media->filename, 'data-fancybox' => '']); ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Start Date</span>
                    <span class="is__review-section__list--detail"><?= (!empty($model->start_date)) ? date("d-m-Y", strtotime($model->start_date)) : ""; ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">End Date</span>
                    <span class="is__review-section__list--detail"><?= (!empty($model->end_date)) ? date("d-m-Y", strtotime($model->end_date)) : ""; ?></span>
                </li>
            </ul>
        </div>
    </div>
</section>



