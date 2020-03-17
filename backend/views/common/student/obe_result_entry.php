<?php

use common\models\StudentSubject;
use common\models\Student;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;
use common\models\StudentResult;

$url = 'student';
if (Yii::$app->user->hasMakerRole()) {
    $url = 'modules/maker';
}
if (Yii::$app->user->hasVerifierRole()) {
    $url = 'modules/verifier';
}
$grades = StudentResult::getGradeDropDown();
$resultGrades = StudentResult::getResultDropDown();
$talents = StudentResult::getTalentDropDown();
$virtues = StudentResult::getVirtueDropDown();
$subjectParams = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
    'orderBy' => ['student_subject.subject_code' => SORT_ASC],
    'notToc' => 1
];
$studentSubjects = StudentSubject::findByStudentId($student['id'], $subjectParams);
$form = ActiveForm::begin([
            'id' => 'resultEntryForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="is__review-section">
    <ul class="is__review-section__list">
        <li>
            <span class="is__review-section__list--field">Reference No</span>
            <span class="is__review-section__list--detail"><?= $student['reference_no'] ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Enrollment No</span>
            <span class="is__review-section__list--detail"><?= $student['enrollment_no'] ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Student Name</span>
            <span class="is__review-section__list--detail"><?= $student['name'] ?></span>
        </li>
        <li>
            <span class="is__review-section__list--field">Academic Year</span>
            <span class="is__review-section__list--detail"><?= \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE) ?></span>
        </li>
    </ul>
    <div class="is__review-section--title"><span class="text">Subject Details</span></div>
    <div class="table__structure">
       
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Subject</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($studentSubjects)): ?>
                    <?php foreach ($studentSubjects as $key => $subject): ?>
                        <tr>
                            <td><?= ++$key; ?></td>
                            <td><?= $subject->subjectCode->name ?>-<?= $subject->subject_code ?></td>
                            <td><?=
                                        $form->field($model, 'subjects[' . $subject->subject_code . ']', [
                                            'template' => "{label}\n{input}\n{hint}\n{error}",
                                        ])
                                        ->dropDownList($grades, ['class' => 'chzn-select', 'prompt' => 'Select Grade']
                                        )->label('');
                                ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td><?= ++$key; ?></td>
                        <td>Talent 1</td>
                        <td><?=
                                    $form->field($model, 'subjects[3144]', [
                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                    ])
                                    ->dropDownList($talents, ['class' => 'chzn-select', 'prompt' => 'Select Talent 1']
                                    )->label('');
                            ?></td>                               
                    </tr>
                    <tr>
                        <td><?= ++$key; ?></td>
                        <td>Talent 2</td>
                        <td><?=
                                    $form->field($model, 'subjects[3145]', [
                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                    ])
                                    ->dropDownList($virtues, ['class' => 'chzn-select', 'prompt' => 'Select Talent 2']
                                    )->label('');
                            ?></td>                               
                    </tr>
                     <tr>
                        <td><?= ++$key; ?></td>
                        <td>Virtue 1</td>
                        <td><?=
                                    $form->field($model, 'subjects[3146]', [
                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                    ])
                                    ->dropDownList($virtues, ['class' => 'chzn-select', 'prompt' => 'Select Virtue 1']
                                    )->label('');
                            ?></td>                               
                    </tr>
                     <tr>
                        <td><?= ++$key; ?></td>
                        <td>Virtue 2</td>
                        <td><?=
                                    $form->field($model, 'subjects[3147]', [
                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                    ])
                                    ->dropDownList($virtues, ['class' => 'chzn-select', 'prompt' => 'Select Virtue 2']
                                    )->label('');
                            ?></td>                               
                    </tr>
                     <tr>
                        <td><?= ++$key; ?></td>
                        <td>Virtue 3</td>
                        <td><?=
                                    $form->field($model, 'subjects[3148]', [
                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                    ])
                                    ->dropDownList($talents, ['class' => 'chzn-select', 'prompt' => 'Select Virtue 3']
                                    )->label('');
                            ?></td>                               
                    </tr>
                    <tr>
                        <td><?= ++$key; ?></td>
                        <td>Result </td>
                        <td><?=
                                    $form->field($model, 'result', [
                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                    ])
                                    ->dropDownList($resultGrades, ['class' => 'chzn-select', 'prompt' => 'Select Result']
                                    )->label('');
//                                        yii\bootstrap\Html::dropDownList("result", NULL, $resultGrades, [
//                                            'class' => 'main__subject_single chznSearchSingle chzn-search result_grade',
//                                            'prompt' => 'Select Result',
//                                            'required' => true   
//                                        ]);
                            ?></td>                               
                    </tr>
                <?php else: ?> 
                    <tr>No subject(s) Found.</tr>   
                <?php endif; ?>

            </tbody>
        </table>
        <div class="row " style='margin:10px'>
            <div class="col-12">
                <div class="is__form white--bg">

                    <?= Html::submitButton('Save', ['class' => 'button button--right-res-full button--small button--radius blue']) ?>
                </div>
            </div>
        </div>
        
    </div>   
</div>
<?php ActiveForm::end(); ?>