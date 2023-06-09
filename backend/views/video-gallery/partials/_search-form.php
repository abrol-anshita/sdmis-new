<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'VideoGalleryForm',
    'action' => \yii\helpers\Url::toRoute(['video-gallery/index']),
    'method' => 'GET',
    'options' => ['class'  => 'widget__wrapper-searchFilter'],
]);
$showSearchCls = (isset($searchParams['VideoGallerySearch']) && array_filter($searchParams['VideoGallerySearch'])) ? "" : "hide";
?>

<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
  <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
    <div class="form-grider design1">
      <div class="cop-form--container">
        <div class="form-group field-cmsgroupsearch-name">
          <?=
            $form->field($model, 'title')->textInput([
                'placeholder' => 'Title',
                'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                'maxlength' => true,
                
            ])->label(FALSE)
          ?>
        </div>
      </div>
    </div>
    <div class="filters-wrapper__action">
      <div class="adm-c-button cml-10">
        <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
        <a href="/video-gallery/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
      </div>
    </diV>
  </div>
</div>

<?php \yii\bootstrap\ActiveForm::end(); ?>

