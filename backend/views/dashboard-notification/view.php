<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>
<section class="widget__wrapper">
<div class="adm-c-mainContainer">
    <div class="fullwidth">
        <a class="button blue pull-right small" href="<?= Url::toRoute(['dashboard-notification/index']) ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
    </div>
<div class="clearfix"></div>
<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Notification Details</div>
         
        </div>
      </div>
    </div>
    <div class="adm-c-readOnly__screen__container">
              <ul class="adm-c-readOnly__screen__container__grid col2">
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Notification</div>
                  <div class="field-value"><?= $model->title ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Type</div>
                  <div class="field-value"><?= !empty($model->category_id) ? \common\models\ListType::getListTypeName($model->category_id) : "-"; ?></div>
                </li>
                <?php if (!empty($model->media)): ?>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Media</div>
                  <div class="field-value"><?= Html::a("<span class='fa fa-image'><span class='title'></span>", Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path), ['class' => 'media', 'title' => $model->media->filename, 'data-fancybox' => '']); ?></div>
                </li>
                <?php endif; ?>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Start Date</div>
                  <div class="field-value"> <?= (!empty($model->start_date)) ? date("d-m-Y", strtotime($model->start_date)) : ""; ?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">End Date</div>
                  <div class="field-value"><?= (!empty($model->end_date)) ? date("d-m-Y", strtotime($model->end_date)) : ""; ?></div>
                </li>
              </ul>
            </div>
  </div>
</div>
</div>
</section>