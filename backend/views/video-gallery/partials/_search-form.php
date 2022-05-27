<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'VideoGalleryForm',
    'action' => \yii\helpers\Url::toRoute(['video-gallery/index']),
    'method' => 'GET',
    'options' => ['class'  => 'widget__wrapper-searchFilter'],
]);
?>

<div class="filters-wrapper hide adm-u-pad7_10 " <?= (isset($searchParams['VideoGallerySearch']) && !empty($searchParams['VideoGallerySearch'])) ? "style='display:block;'": "" ?>>
  <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
    <div class="form-grider design1">
      <div class="cop-form--container">
        <div class="form-group field-cmsgroupsearch-name">
          <?=
                $form->field($model, 'title')->textInput([
                    'placeholder' => 'Title',
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                    
                ])->label(FALSE)
            ?>
        </div>
      </div>
    </div>
    <div class="filters-wrapper__action">
      <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
    </div>
    <div class="adm-c-button cml-10">
    <?= \yii\helpers\Html::submitButton('Reset', ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1', 'type' => 'submit']) ?>
  </diV>
  </div>
</div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
</div>
