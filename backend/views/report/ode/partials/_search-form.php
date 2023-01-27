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

if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
    $userConnection = UserConnection::findByUserId(Yii::$app->user->id);
    if(!empty($userConnection)){
        $regionalCenterCode = $userConnection['regional_code'];
        $examCenterList = ExamCenter::getExamCenterDropdown(['regionalCode' => $regionalCenterCode]);
        $regionalList = Regional::getRegionalCenterDropdown(['code' => $regionalCenterCode]);
        $model->regional_code = $regionalCenterCode;
    }
}


$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'publicExamSearchForm',
            'method' => 'GET',
        ]);

$showSearchCls = (isset($searchParams['OdeReport']) && array_filter($searchParams['OdeReport'])) ? "" : "hide";        
?>

<div class="filters-wrapper adm-u-pad7_10 <?= $showSearchCls ?>">
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton">
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'regional_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList(
                            $regionalList  , ['class' => 'chzn-select', 'prompt' => 'Select Regional Center']
                          )->label(FALSE);
                    ?>
              </div>
            </div>
        </div>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                    <?=
                        $form->field($model, 'exam_center_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($examCenterList, ['class' => 'chzn-select', 'prompt' => 'Select Exam Centre']
                        )->label(FALSE);
                    ?>
              </div>
            </div>
        </div>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                  <?=
                        $form->field($model, 'exam_date')->textInput([
                            'class'  => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date js-examDate',
                            'placeholder' =>  'Exam Date',
                            'autocomplete' => 'off'
                        ])->label(FALSE)
                    ?>
              </div>
            </div>
        </div>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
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
              </div>
            </div>
        </div>
        <div class="form-grider cop-form design1">
            <div class="cop-form--container">
                <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <?=
                        $form->field($model, 'subject_code', [
                            'template' => "{label}\n{input}\n{hint}\n{error}",
                        ])
                        ->dropDownList($subjectList, ['class' => 'chzn-select subject_code', 'prompt' => 'Select Subject']
                        )->label(FALSE);
                    ?>
              </div>
            </div>
        </div>
        <div class="filters-wrapper__action">
            <div class="adm-c-button cml-10">
            <?= \yii\helpers\Html::submitButton('Search', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'type' => 'submit']) ?>
            <?= \yii\helpers\Html::a('Reset', $target, ['class' => 'btn btn-dark  adm-u-pad15_22 mb-1 resetForm', 'type' => 'reset']) ?>
            </div>
            
        </div>
    </div>
</div>

<?php \yii\bootstrap\ActiveForm::end(); ?>

