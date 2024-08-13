<?php
$this->registerJs('CommonStudentController.createUpdate();');
$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'ResultCorrectionUserReportForm',
    'action' => \yii\helpers\Url::toRoute(['auth/result-correction-user-wise-report']),
    'method' => 'GET',
]);
?>
<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">                               
   <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">       
                    <?=
                        $form->field($model, 'username')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'User Name',
                            'autocomplete' => 'off',
                            'maxlength' => true,
                        ])->label(FALSE);
                    ?>   
            </div>
        </div>
    </div>
    <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">                  
                    <?=
                        $form->field($model, 'request_id')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'placeholder' => 'Request Id',
                            'autocomplete' => 'off',
                            'maxlength' => true,
                        ])->label(FALSE);
                    ?>   
            </div>
        </div>
    </div>
    <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">  
                    <?=
                        $form->field($model, 'result_correction_status', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\StudentResultCorrection::getStatus(), ['class' => 'chzn-select', 'prompt' => 'Result Correction Status']
                        )->label(FALSE);
                    ?>
            </div>
        </div>
    </div>
   <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'result_correction_type', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                                common\models\ResultCorrection::getList(), ['class' => 'chzn-select', 'prompt' => 'Result Correction Type']
                        )->label(FALSE);
                    ?>
            </div>
        </div>
    </div>
    <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">        
                    <?=
                        $form->field($model, 'enrollment_no')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                            'placeholder' => 'Enrollment No',
                            'autocomplete' => 'off',
                            'maxlength' => true,
                        ])->label(FALSE);
                    ?>   
            </div>
        </div>
    </div>
    <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'rc_from_date')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                            'placeholder' => 'Request From Date',
                            'autocomplete' => 'off',
                            
                        ])->label(FALSE);
                    ?>
            </div>
        </div>
    </div>
    <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'rc_to_date')->textInput([
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
                            'placeholder' => 'Request To Date',
                            'autocomplete' => 'off',
                             
                        ])->label(FALSE);
                    ?>
            </div>
        </div>
    </div>
    <div class="filters-wrapper__action">
        <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'style'=>"background: #193170;", 'type' => 'submit']) ?>
            <?= \yii\helpers\Html::a('Reset', ['auth/result-correction-user-wise-report'], ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1', 'style' =>'color: #fff', 'type' => 'reset']) ?>
        </div>
    </div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
</div>