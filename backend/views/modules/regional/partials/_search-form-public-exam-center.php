<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'PublicExamAttendanceSearchForm',
    'action' => \yii\helpers\Url::toRoute(['modules/regional/public-exam-center']),
    'method' => 'GET',
]);

$showSearchCls = (isset($searchParams['PublicExamCenterSearch']) && array_filter($searchParams['PublicExamCenterSearch'])) ? "" : "hide";
?>

<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
  <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
    <div class="form-grider design1">
      <div class="cop-form--container">
          <div class="form-group field-cmsgroupsearch-name">
                 <?=
                    $form->field($model, 'regional_code', [
                        'template' => "<div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                    ])
                    ->dropDownList(common\models\Regional::getRegionalCenterDropdown([
                        'forceCache' => TRUE,
                        'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                    ]), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(FALSE);
                  ?>    
             </div>
        </div>
    </div>
    <div class="filters-wrapper__action">
      <div class="adm-c-button cml-10">
        <?= \yii\helpers\Html::submitButton('Submit', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
      </div>
    </diV>
  </div>
</div>


<?php \yii\bootstrap\ActiveForm::end(); ?>