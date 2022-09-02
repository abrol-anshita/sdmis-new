<?php

$searchParams = Yii::$app->request->queryParams;
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'ExamCenterCalendarSearchForm',
            'action' => \yii\helpers\Url::toRoute(['exam-center-practical/exam-seats']),
            'method' => 'GET',
        ]);

$showSearchCls = (isset($searchParams['ExamCenterCalendarSearch']) && array_filter($searchParams['ExamCenterCalendarSearch'])) ? "" : "hide";
?>

<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'exam_center_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            common\models\ExamCentrePractical::getExamCenterDropdown(), ['class' => 'chzn-select state', 'prompt' => 'Select State']
                    )->label(FALSE);
                ?>
                </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'from_date')->textInput([
                        'placeholder' => 'From Date',
                        'class'   =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 selectdatePicker'
                    ])->label(FALSE)
                  ?>
                </div>
            </div>
        </div>

        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                    $form->field($model, 'to_date')->textInput([
                        'placeholder' => 'To Date',
                        'class'   =>  'cop-form--container-field fs14__regular adm-u-fieldHeight48 selectdatePicker'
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