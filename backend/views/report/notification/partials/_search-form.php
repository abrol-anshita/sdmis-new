<?php 
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;

$this->registerJs('CommonStudentController.createUpdate();');
$searchParams = Yii::$app->request->queryParams;

$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'norificationForm',
            'action' => $action,
                'method' => 'GET',
                'options' => [
                    'autocomplete' => 'off'
                ],
        ]);

$showSearchCls = (isset($searchParams['notificationSearchForm']) && array_filter($searchParams['notificationSearchForm'])) ? "" : "hide";
?>


<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($searchModel, 'regional_center_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            $regionalCentres, ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(FALSE);
            ?>
                </div>
            </div>
        </div>
        
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($searchModel, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            $academicYears, ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
            ?>
                </div>
            </div>
        </div>
        
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($searchModel, 'block_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            $blockCodes, ['class' => 'chzn-select', 'prompt' => 'Select Block Code']
                    )->label(FALSE);
            ?>
                </div>
            </div>
        </div>

        
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Print', ['class' => 'btn theme-button adm-u-pad15_22 text-light', 'type' => 'submit','target' => '_blank']) ?>
             </div>
        </div>

     </div>
   </div>

<?php \yii\bootstrap\ActiveForm::end(); ?>

