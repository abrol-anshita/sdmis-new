<?php

use common\models\ExamCenter;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use common\models\ExamOnDemand;
use common\models\Regional;
use common\models\UserConnection;

$this->registerJs('CommonStudentController.createUpdate();');
$this->registerJs("ReportController.summary()");
$searchParams = Yii::$app->request->queryParams;
$regionalList = common\models\Regional::getRegionalCenterDropdown();
$examCenterList = [];
$subjectList = [];
if(!empty($model->regional_code) && !empty($model->exam_date)){
    $examCenterList = ExamOnDemand::getExamCentreDropdown(['examCenterRegional' => $model->regional_code, 'confirmDate' => date("Y-m-d", strtotime($model->exam_date))]);
    if(!empty($model->exam_center_code)){
        $subjectList = ExamOnDemand::getSubjectDropdown(['examCenterCode' => $model->exam_center_code,  'confirmDate' => date("Y-m-d", strtotime($model->exam_date))]);
    }
}
if(Yii::$app->user->hasExamCenterRole()){
    $userConnection = UserConnection::findByUserId(Yii::$app->user->id, ['notNullExamCenterCode']);
    if(!empty($userConnection)){
        $examCenterCode = $userConnection['exam_center_code'];
        $examCenterList = ExamCenter::getExamCenterDropdown(['code' => $examCenterCode]);
        $regionalCode = ExamCenter::findByRegionalCode($examCenterCode);
        $regionalList = Regional::getRegionalCenterDropdown(['code' => $regionalCode]);
        $model->exam_center_code = $examCenterCode;
        $model->regional_code = $regionalCode;
    }
}



$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'publicExamSearchForm',
            'method' => 'GET',
        ]);
?>
<div class="filters-wrapper" <?= (isset($searchParams['OdeReport']) && !empty($searchParams['OdeReport'])) ? "style='display:block;'" : "" ?>>
    <ul>
        <li>
            <?=
                    $form->field($model, 'regional_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(
                      $regionalList  , ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'exam_center_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($examCenterList, ['class' => 'chzn-select', 'prompt' => 'Select Exam Centre']
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
            $form->field($model, 'exam_date')->textInput([
                'class' => 'c9n-ippt from__date js-examDate',
                'placeholder' => 'Exam Date',
                'autocomplete' => 'off'
            ])->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'course_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList(\common\models\Course::getCourseDropdown(), [
                        'class' => 'chzn-select course_code', 
                        'data-exam-date' => !empty($model->exam_date) ? $model->exam_date : '',
                        'data-exam-center-code' => !empty($model->exam_center_code) ? $model->exam_center_code : '',
                        'prompt' => 'Select Course'
                        ]
                    )->label(FALSE);
            ?>
        </li>
        <li>
            <?=
                    $form->field($model, 'subject_code', [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                    ])
                    ->dropDownList($subjectList, ['class' => 'chzn-select subject_code', 'prompt' => 'Select Subject']
                    )->label(FALSE);
            ?>
        </li>
        

        <li class="action-button">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'button blue small', 'type' => 'submit']) ?>
        </li>


        <!-- <li class="action-button">
            <input type="submit" class="button blue small exportStudent" value="Export" formaction="<?= Url::to([$export]); ?>">
        </li> -->
        <li class="action-button">
            <?= \yii\helpers\Html::a('Reset', $target, ['class' => 'button blue small resetForm', 'type' => 'reset']) ?>
        </li>

    </ul>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>

