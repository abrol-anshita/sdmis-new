<?php
$form = \yii\bootstrap\ActiveForm::begin([
    'method' => 'GET',
]);

$showHideDiv = '';
if ($model->course_code > 0 || $model->subject_code > 0) {
    $showHideDiv = 'style="display: block;"';
}
?>
<div class="filters-wrapper  adm-u-pad7_10 " <?= $showHideDiv?>>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
    <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                    $form->field($model, 'course_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            \common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>
                    </div>
            </div>
        </div>
    <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">   
             <?=
                    $form->field($model, 'subject_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            \common\models\Subject::getSubjectDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                    )->label(FALSE);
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
    <?php \yii\bootstrap\ActiveForm::end(); ?>	
</div>
