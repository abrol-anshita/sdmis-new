<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
?>

<?php
$form = ActiveForm::begin([
            'id' => 'searchForm',
            'method' => 'GET',
            'options' => [
                'autocomplete' => 'off'
            ],
        ]);

$searchParams = Yii::$app->request->queryParams;
$showSearchCls = (isset($searchParams['OtpSearch']) && array_filter($searchParams['OtpSearch'])) ? "" : "hide";
?>
<div class="clearfix"></div>


<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?> ">
  <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
    <div class="form-grider design1">
      <div class="cop-form--container">
          <div class="form-group field-cmsgroupsearch-name">
            <?=
                $form->field($model, 'sent_to')->textInput([
                    'autofocus' => true,
                    'maxlength' => true,
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Sent To',
                ])->label(False)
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



<?php ActiveForm::end(); ?>