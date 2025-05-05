<?php
use common\models\search\AttendanceSheetSearch;

$form = \yii\bootstrap\ActiveForm::begin([
    'id' => 'PracticalAttendanceSheetForm',
    'action' => \yii\helpers\Url::toRoute(['exam/attendance-sheet/print-practical']),
    'method' => 'GET',
]);
$this->registerJs('CommonStudentController.createUpdate();');
?>
<div class="filters-wrapper" style="display: block;">
    <ul>
        <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()):?>
            <li>
                <?=
                    $form->field($model, 'regional_center_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Regional Centre']
                    )->label(FALSE);
                ?>
            </li>
        <?php endif;?>
            
        <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminViewRole()):?>
            <li>
                <?=
                    $form->field($model, 'study_center_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\StudyCenter::getStudyCenterDropdown(['regionalCenterCode' => $model->regional_center_code, 'isPracticalCenter' => true]), ['class' => 'chzn-select', 'prompt' => 'Select Study Center']
                    )->label(FALSE);
                ?>
            </li>
        <?php endif;?>
        
        <li>
            <?=
                $form->field($model, 'type', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList([AttendanceSheetSearch::TYPE_Practical => 'Practical'], ['class' => 'chzn-select']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'date')->textInput([
                    'class' => 'c9n-ippt from__date',
                    'placeholder' => 'Date',
                    'autocomplete' => 'off'
                ])->label(FALSE)
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'course_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(\common\models\Course::getCourseDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select Course']
                )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'subject_code', [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                ])
                ->dropDownList(\common\models\Subject::getSubjectDropdown(NULL, ['isPractical' => 1]), ['class' => 'chzn-select', 'prompt' => 'Select Subject']
                )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Submit', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>