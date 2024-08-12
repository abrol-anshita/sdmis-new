<?php

$searchParams = Yii::$app->request->queryParams;

$this->registerJs("ExamCenterController.getState()");
$this->registerJs("ExamCenterController.getDistrict()");
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'ExamCenterSearchForm',
            'action' => \yii\helpers\Url::toRoute(['exam-center-practical/index']),
            'method' => 'GET',
        ]);

$showSearchCls = (isset($searchParams['ExamCenterSearch']) && array_filter($searchParams['ExamCenterSearch'])) ? "" : "hide";
?>


<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'state_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\location\State::getStateDropdown(), ['class' => 'chzn-select state', 'prompt' => 'Select State']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(FALSE);
            ?>
                </div>
            </div>
        </div>
        
    
            
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'district_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-select district', 'prompt' => 'Select District']
                     )->label(FALSE);
                ?>
                </div>
            </div>
        </div>

            
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'name')->textInput([
                        'placeholder' => 'Search',
                        'class'   =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'maxlength' => true,
                    ])->label(FALSE)
                  ?>
                </div>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
                
            </div>
        </div>
    </div>
 </div>

<?php \yii\bootstrap\ActiveForm::end(); ?>