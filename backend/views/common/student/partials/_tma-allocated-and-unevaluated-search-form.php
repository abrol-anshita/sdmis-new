<?php
$searchParams = Yii::$app->request->queryParams;

$studyCenterDropdownParams = [];
if(!empty($regionalCenterCode)){
    $studyCenterDropdownParams = [
        'regionalCenterCode' => $regionalCenterCode
    ];
}
$studyCenterList = \common\models\StudyCenter::getStudyCenterDropdown($studyCenterDropdownParams);

$this->registerJs('CommonStudentController.listing();');
$this->registerJs('TmaController.createUpdate()');

$route = ['allocated-and-un-evaluated-tma'];
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'BlockDateForm',
            'action' => \yii\helpers\Url::toRoute($route),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper hide adm-u-pad7_10" <?= (isset($searchParams['BlockDateSearch']) && !empty($searchParams['BlockDateSearch'])) ? "": "hide" ?>>
    
        <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()): ?>
        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                    $form->field($model, 'RCCode', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select regionalCenter', 'prompt' => 'Select Regional Centre']
                    )->label(FALSE);
            ?>
        </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if ((Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()) && empty($model->rc_level)) : ?>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                    $form->field($model, 'AiCode', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($studyCenterList, ['class' => 'chzn-select dropdownStudyCenter', 'prompt' => 'Select Study Centre']
                    )->label(FALSE);
            ?>
       </div>
            </div>
        </div>
        <?php endif; ?>
        <!-- <li>
            </?=
                $form->field($model, 'subExpName')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Subject Expert Name',
                    'autocomplete' => 'off'
                ])->label(FALSE);
            ?>
        </li> -->
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                    $form->field($model, 'subjCode', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Subject::getSubjectDropdown(null,['isSecSrSecOnly'=>true]), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                    )->label(FALSE);
            ?>
        </div>
            </div>
        </div>
       <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                    $form->field($model, 'tma_medium_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Medium::getStudyMediumDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Medium']
                    )->label(FALSE);
            ?>
        </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                $form->field($model, 'stuEnroll')->textInput([
                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                    'placeholder' => 'Enrollment Number',
                    'autocomplete' => 'off'
                ])->label(FALSE);
            ?>
        </div>
            </div>
        </div>
        <div class="form-grider design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
            <?=
                $form->field($model, 'no_of_days', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(
                        [
                            1 => 'Less than 10 Days', 
                            2 => 'Greater than 10 Days',
                            3 => 'Greater than 20 Days',
                            4 => 'Greater than 30 Days',
                        
                        ], ['class' => 'chzn-select', 'prompt' => 'No. of Days']
                )->label(FALSE);
            ?>
        </div>
    </div>
</div>
   <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
       
        <a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="btn btn-dark  adm-u-pad15_22 mb-1">Reset</a>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()): ?>
            
                <input type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1" value="Export" formaction="/student/export-allocated-and-unevaluated-tma">
           
        <?php endif; ?>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
</div>