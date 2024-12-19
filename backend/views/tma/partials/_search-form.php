<?php
$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'TmaSearchForm',
    'action' => \yii\helpers\Url::toRoute(['tma/index']),
    'method' => 'GET',
]);

$showSearchCls = (isset($searchParams['TmaSearch']) && array_filter($searchParams['TmaSearch'])) ? "" : "hide";
?>
<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider cop-form design1">
             <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                     <?=
                        $form->field($model, 'academic_year_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' =>true,'isAllowFilter' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                        )->label(FALSE)
                     ?>
                  </div>
             </div>
        </div>
        <div class="form-grider cop-form design1">
             <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                    $form->field($model, 'subject_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                    )->label(FALSE)
                    ?>
                  </div>
             </div>
        </div>
        <div class="form-grider cop-form design1">
             <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                    $form->field($model, 'medium_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                        common\models\Medium::getStudyMediumDropdown(NULL, [
                            'forceCache' => TRUE,
                            'cacheTime' => common\components\caching\base\Cache::CACHE_FOR_1DAY
                        ]), ['class' => 'chzn-select', 'prompt' => 'Select Medium']
                    )->label(FALSE);
                    ?>
                  </div>
             </div>
        </div>
        <div class="form-grider cop-form design1">
             <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                    $form->field($model, 'is_verified', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Tma::getStatusDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Status']
                    )->label(False)
                    ?>
                  </div>
             </div>
        </div>
        <div class="form-grider cop-form design1">
             <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                    $form->field($model, 'is_active', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Tma::getActiveStatusDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Active Status']
                    )->label(False)
                    ?>
                  </div>
             </div>
        </div>
            <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
               <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>       
                 <a href="/tma/index" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
            </div>
        </div>
    </div>        
</div>
  

<?php \yii\bootstrap\ActiveForm::end(); ?>