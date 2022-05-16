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
<div class="filters-wrapper" <?= (isset($searchParams['BlockDateSearch']) && !empty($searchParams['BlockDateSearch'])) ? "style='display:block;'": "" ?>>
    <ul>
        <?php if (Yii::$app->user->hasAdminRole()): ?>
        <li>
            <?=
                    $form->field($model, 'RCCode', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select regionalCenter', 'prompt' => 'Select Regional Centre']
                    )->label(FALSE);
            ?>
        </li>
        <?php endif; ?>
        <?php if ((Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminRole()) && empty($model->rc_level)) : ?>
        <li>
            <?=
                    $form->field($model, 'AiCode', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($studyCenterList, ['class' => 'chzn-select dropdownStudyCenter', 'prompt' => 'Select Study Centre']
                    )->label(FALSE);
            ?>
        </li>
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
        <li>
            <?=
                    $form->field($model, 'subjCode', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Subject::getSubjectDropdown(null,['isSecSrSecOnly'=>true]), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'tma_medium_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Medium::getStudyMediumDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Medium']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'stuEnroll')->textInput([
                    'class' => 'c9n-ippt',
                    'placeholder' => 'Enrollment Number',
                    'autocomplete' => 'off'
                ])->label(FALSE);
            ?>
        </li>
        <li>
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
        </li>
        
        
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-btn"><a href="<?= \yii\helpers\Url::toRoute($route) ?>" class="small button grey">Reset</a></li>
        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()): ?>
            <li class="action-button">
                <input type="submit" class="button blue small " value="Export" formaction="/student/export-allocated-and-unevaluated-tma">
            </li>
        <?php endif; ?>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>
