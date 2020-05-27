<?php
use yii\bootstrap\ActiveForm;
use common\models\Regional;
use common\models\StudentSubject;
use common\models\Student;
use common\models\Eservice;

$regionalArr = Regional::getRegionalCenterDropdown();

if(!empty($regionalCode)){
    if($regionalCode == Regional::REGION_CODE_RANCHI){
        unset($regionalArr[$regionalCode]);
    }elseif ($regionalCode == Regional::REGION_CODE_GANDHINAGAR) {
       $regionalArr = [
           Regional::REGION_CODE_RANCHI => $regionalArr[Regional::REGION_CODE_RANCHI]
       ];
    }
}
?>

<?php
$form = ActiveForm::begin([
            'id' => 'OndemandSearchForm',
            'action' => \yii\helpers\Url::toRoute(['toc-manager/index']),
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper">
    <ul>
        <li>
         <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\AcademicYear::getAcademicYearDropdown(['disallowStatus' => true]), ['class' => 'chzn-select', 'prompt' => 'Select Academic Year']
                    )->label(FALSE);
            ?>               
        </li>
        <li>
            <?=
                    $form->field($model, 'block_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(common\models\Block::getBlockStreamDropdown([ 'streamName' => true ]), ['class' => 'chzn-select', 'prompt' => 'Select Block ']
                    )->label(FALSE);
            ?>
        </li>
        <?php if(!Yii::$app->user->hasMakerRole()): ?>
            <li>
                <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($regionalArr, ['class' => 'chzn-select regional_code', 'prompt' => 'Select Regional code']
                        )->label(FALSE);
                ?>
            </li>
        <?php endif; ?>
        <li>
            <?=
                $form->field($model, 'enrollment_no')->textInput([
                    'autofocus' => false,
                    'class' => 'c9n-ippt',
                    'autocomplete' => 'off',
                    'placeholder' => 'Enrollment No'
                ])->label(FALSE);;
            ?>
        </li>
        <li>
            <?=
                $form->field($model, 'reference_no')->textInput([
                    'autofocus' => false,
                    'class' => 'c9n-ippt',
                    'autocomplete' => 'off',
                    'placeholder' => 'Reference No'
                ])->label(FALSE);;
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'course_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Course::getCourseDropdown(), ['class' => 'chzn-select course_code', 'prompt' => 'Select Course']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'subject_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Subject::getSubjectDropdown(NULL, [
                        'tradeIsNull' => true
                    ]), ['class' => 'chzn-select subject_code', 'prompt' => 'Select Subject']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'eservice_id', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                            Eservice::getEserviceDropdown(), ['class' => 'chzn-select', 'prompt' => 'Select E-service']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'status', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($statusList, ['class' => 'chzn-select subject_code', 'prompt' => 'Select TOC Status']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'marksheet_status', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList([Student::MARSHEET_RECEIVED_YES => 'Received', Student::MARSHEET_RECEIVED_NO => 'Not Received'], ['class' => 'chzn-select subject_code', 'prompt' => 'Select Marksheet Status']
                    )->label(FALSE);
            ?>
        </li>
        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>
        <li class="action-button">
            <a href="<?= yii\helpers\Url::toRoute(['/toc-manager/index']) ?>" class="button grey small">Reset</a>
        </li>
        <?php 
            $exportLink = '/award-entry/get-award-entry-export'; 
            $printLink = '/award-entry/award-entry-print';
        ?>
        <li class="action-button">
            <input type="submit" class="button blue small exportStudent" value="Export" formaction="<?= $exportLink; ?>">
        </li>
        <li class="action-button">
            <input type="submit" class="button blue small printReord" value="Print" formaction="<?= $printLink; ?>">
        </li>
    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>