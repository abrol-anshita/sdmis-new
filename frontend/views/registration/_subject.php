<?php

use common\models\Course;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;
use common\models\Stream;
use common\models\CourseGroup;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
$studentModel = Yii::$app->student->identity;
$courseGroups = CourseGroup::getCourseGroupDropDown($studentModel->course_code);

//vocational subjects are only for stream 1 students
if($studentModel->stream_code != Stream::STREAM_1CODE){
    unset($courseGroups[CourseGroup::SEC_VOCATIONAL_GROUP]);
    unset($courseGroups[CourseGroup::SR_SEC_VOCATIONAL_GROUP]);
}
$yesNo = frontend\models\RegistrationForm::getYesNO();
$specialCategories = [Student::SPECIAL_CATEGORY_ITI,
                     Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY,
                     Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY,
                     Student:: SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE];

$agniveerCategories = [
                     Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY,
                     Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY,
                     Student:: SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE];

$courseList = \common\models\Subject::getSubjectDropdown($studentModel->course_code, [
    'tradeIsNull' => 1,
    'isToc' => \common\models\Subject::IS_TOC_YES
]);
$itiLabel = '';
if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_ITI){
    $itiLabel = 'ITI';
    unset($yesNo[0]);
    $itiSubjectParams = [
        'isItiToc' => \common\models\Subject::IS_TOC_YES
    ];
    if ($studentModel->pay_status == Student::PAY_STATUS_UNPAID && $studentModel->course_code == Course::SENIOR_SECONDARY) {
        $itiSubjectParams['tradeIsNull'] = 1;
    }
    
    $courseList = \common\models\Subject::getSubjectDropdown($studentModel->course_code, $itiSubjectParams);
}

if(in_array($studentModel->is_special_category,$agniveerCategories)){
    $itiLabel = 'ARMY';
    unset($yesNo[1]);
    $cgparams['specialCategory'] = $studentModel->is_special_category;
    $cgparams['isActive'] = 1;
    if($studentModel->trade_id == 0 || $studentModel->trade_id == null){
       // $cgparams['is_trade'] = 0;
        
    }
   // print_r($cgparams);exit;
    $courseGroups = CourseGroup::getCourseGroupDropDown($studentModel->course_code, $cgparams);
}

if($studentModel->part_admission == Student::IS_PART_ADMISSION_YES || $studentModel->persuing_pilot_licence == Student::IS_PILOT_YES){
    unset($yesNo[1]);
}

$board = \common\models\Board::findByCode($model->previous_board,[
    'selectCols' => [
        'code',
        'name',
        'is_active',
        'toc_min_year_limit',
        'toc_max_year_limit',
        'toc_subjects_limit',
    ],
]);
?>
<?php
$form = ActiveForm::begin([
            'id' => 'SubjectDetailForm',
            'action' => components\Helper::buildUrl("registration/subject", ['token' => $token]),
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'data-board' => !empty($board) ? $board : [],
                'data-is_special_category' => $studentModel->is_special_category,
                'data-course_code' => $studentModel->course_code,
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?=
            $this->render('partials/_tabs.php', ['subject' => 1])
            ?>
            <div class="is__section-head">Online Registration Form For Stream <?= $studentModel->stream_code ?> | 
                <?= \common\models\Course::getNameByCode($studentModel->course_code) ?></div>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-map-marker"></i></span>
                                    <span class="is__accordion__header--title">Choose Subjects</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12 col-lg-6 col-md-6">
                                            <?=
                                                    $form->field($model, 'is_toc', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($yesNo, ['class' => 'chzn-search chznSearchSingle'])
                                                    ->label('<span class="is__form__label--title">Apply For TOC</span>');
                                            ?>
                                        </div>
                                        <div id="previous_board" class="col-12 col-lg-6 col-md-6">
                                            <?=
                                                    $form->field($model, 'previous_board', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(\common\models\Board::getBoardDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Board'])
                                                    ->label('<span class="is__form__label--title">Select The Board From Which You Appeared</span>');
                                            ?>
                                        </div>
                                        <div id="previous_passing_year" class="col-12 col-lg-6 col-md-6" data-academic-year="<?= $studentModel->academic_year_code; ?>">
                                            <?=
                                                    $form->field($model, 'previous_passing_year', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList($model->getYear(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Year'])
                                                    ->label('<span class="is__form__label--title">Year You Appeared</span>');
                                            ?>	
                                        </div>
                                        <div id="previous_roll_number" class="col-12 col-lg-6 col-md-6">
                                            <?=
                                                    $form->field($model, 'previous_roll_number', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Roll Number'])
                                                    ->label('<span class="is__form__label--title">Enter '.$itiLabel.' Roll No</span>');
                                            ?>
                                        </div> 
                                    </div>
                                    <?= $form->field($model, 'not_stream_one')->hiddenInput()->label(false); ?>
                                    <?php if ($studentModel->existing_learner != Student::IS_EXISTING_LEARNER_YES) { ?>
                                        <div id="previous__subject" data-partAdmission="<?= $studentModel->part_admission ?>" data-pilot="<?= $studentModel->persuing_pilot_licence ?>">
                                            <div class="row">
                                                <div class="col-12 col-md-12">
                                                    <div class="is__form__sub-head">
                                                        <div class="is__form__sub-head--title">Please specify subjects you have already studies* (Whether Passed of Failed), *means subjects mentioned in your marksheet. In case these Subjects are not available in the Drop Down Subject. kindly leave the subject Column blank</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 col-md-12">
                                                    <div class="is__form__sub-head bg-warning">
                                                        <div class="is__form__sub-head--title">
                                                            <?php if($studentModel->stream_code < Stream::STREAM_3CODE): ?>
                                                                The learners who had applied for Transfer of Credit (TOC) have to send original failed marksheet along with the application form to the concerned Regional Centre.
                                                            <?php else: ?>
                                                                The learners who had applied for Transfer of Credit (TOC) have to send original failed marksheet along with the application form to Online Cell, NIOS, Room No. 408, A-24-25, Institutional Area, Sector-62, NOIDA-201309, Uttar Pradesh.
                                                            <?php endif;?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 col-md-12">
                                                    <div class="is__form__sub-head bg-warning">
                                                        <div class="is__form__sub-head--title">
                                                            You should fill the subjects which you have studied in your previous board(s)
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row border__btm"> 
                                                <div class="col-12 col-lg-4 col-md-6">
                                                    <?=
                                                            $form->field($model, 'previous_subject1', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label']])
                                                            ->dropDownList($courseList, ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
                                                            ->label('<span class="is__form__label--title">Select Subject 1</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-6">
                                                    <?=
                                                            $form->field($model, 'previous_other_subject1', [
                                                                'options' => ['class' => 'form-group disabled'],
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Other Subject 1'])
                                                            ->label('<span class="is__form__label--title">Other Subject</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_toc1', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label']])
                                                            ->dropDownList($yesNo, ['class' => 'chzn-search prev_toc chznSearchSingle'])
                                                            ->label('<span class="is__form__label--title">Toc</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_theory1', [
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Theory'])
                                                            ->label('<span class="is__form__label--title">Theory</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_practical1', [
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Practical'])
                                                            ->label('<span class="is__form__label--title">Practical</span>');
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="row border__btm"> 
                                                <div class="col-12 col-lg-4 col-md-6">
                                                    <?=
                                                            $form->field($model, 'previous_subject2', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label']])
                                                            ->dropDownList($courseList, ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
                                                            ->label('<span class="is__form__label--title">Select Subject 2</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-6">
                                                    <?=
                                                            $form->field($model, 'previous_other_subject2', [
                                                                'options' => ['class' => 'form-group disabled'],
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Other Subject 2'])
                                                            ->label('<span class="is__form__label--title">Other Subject</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_toc2', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label']])
                                                            ->dropDownList($yesNo, ['class' => 'chzn-search prev_toc chznSearchSingle'])
                                                            ->label('<span class="is__form__label--title">Toc</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_theory2', [
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Theory'])
                                                            ->label('<span class="is__form__label--title">Theory</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_practical2', [
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Practical'])
                                                            ->label('<span class="is__form__label--title">Practical</span>');
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="row border__btm"> 
                                                <div class="col-12 col-lg-4 col-md-6">
                                                    <?=
                                                            $form->field($model, 'previous_subject3', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label']])
                                                            ->dropDownList($courseList, ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
                                                            ->label('<span class="is__form__label--title">Select Subject 3</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-6">
                                                    <?=
                                                            $form->field($model, 'previous_other_subject3', [
                                                                'options' => ['class' => 'form-group disabled'],
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Other Subject 3'])
                                                            ->label('<span class="is__form__label--title">Other Subject</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_toc3', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label']])
                                                            ->dropDownList($yesNo, ['class' => 'chzn-search chznSearchSingle prev_toc'])
                                                            ->label('<span class="is__form__label--title">Toc</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_theory3', [
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Theory'])
                                                            ->label('<span class="is__form__label--title">Theory</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_practical3', [
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Practical'])
                                                            ->label('<span class="is__form__label--title">Practical</span>');
                                                    ?>
                                                </div>
                                            </div>                                            
                                            <div class="row border__btm"> 
                                                <div class="col-12 col-lg-4 col-md-6">
                                                    <?=
                                                            $form->field($model, 'previous_subject4', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label']])
                                                            ->dropDownList($courseList, ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
                                                            ->label('<span class="is__form__label--title">Select Subject 4</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-6">
                                                    <?=
                                                            $form->field($model, 'previous_other_subject4', [
                                                                'options' => ['class' => 'form-group disabled'],
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Other Subject 4'])
                                                            ->label('<span class="is__form__label--title">Other Subject</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_toc4', [
                                                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label']])
                                                            ->dropDownList($yesNo, ['class' => 'chzn-search chznSearchSingle prev_toc'])
                                                            ->label('<span class="is__form__label--title">Toc</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_theory4', [
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Theory'])
                                                            ->label('<span class="is__form__label--title">Theory</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-lg-2 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_practical4', [
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Practical'])
                                                            ->label('<span class="is__form__label--title">Practical</span>');
                                                    ?>
                                                </div>
                                            </div>
                                            <?php if($studentModel->is_special_category !== Student::SPECIAL_CATEGORY_ITI){ ?>
                                                <div class="row border__btm"> 
                                                    <div class="col-12 col-lg-4 col-md-6">
                                                        <?=
                                                                $form->field($model, 'previous_subject5', [
                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                                ->dropDownList($courseList, ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
                                                                ->label('<span class="is__form__label--title">Select Subject 5</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-6">
                                                        <?=
                                                                $form->field($model, 'previous_other_subject5', [
                                                                    'options' => ['class' => 'form-group disabled'],
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Other Subject 5'])
                                                                ->label('<span class="is__form__label--title">Other Subject</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-4">
                                                        <?=
                                                                $form->field($model, 'previous_toc5', [
                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                                ->dropDownList($yesNo, ['class' => 'chzn-search chznSearchSingle prev_toc'])
                                                                ->label('<span class="is__form__label--title">Toc</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-4">
                                                        <?=
                                                                $form->field($model, 'previous_theory5', [
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Theory'])
                                                                ->label('<span class="is__form__label--title">Theory</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-4">
                                                        <?=
                                                                $form->field($model, 'previous_practical5', [
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Practical'])
                                                                ->label('<span class="is__form__label--title">Practical</span>');
                                                        ?>
                                                    </div>
                                                </div>
                                                <div class="row border__btm"> 
                                                    <div class="col-12 col-lg-4 col-md-6">
                                                        <?=
                                                                $form->field($model, 'previous_subject6', [
                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                                ->dropDownList($courseList, ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
                                                                ->label('<span class="is__form__label--title">Select Subject 6</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-6">
                                                        <?=
                                                                $form->field($model, 'previous_other_subject6', [
                                                                    'options' => ['class' => 'form-group disabled'],
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Other Subject 6'])
                                                                ->label('<span class="is__form__label--title">Other Subject</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-4">
                                                        <?=
                                                                $form->field($model, 'previous_toc6', [
                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label ']])
                                                                ->dropDownList($yesNo, ['class' => 'chzn-search chznSearchSingle prev_toc'])
                                                                ->label('<span class="is__form__label--title">Toc</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-4">
                                                        <?=
                                                                $form->field($model, 'previous_theory6', [
                                                                    'labelOptions' => ['class' => 'is__form__label  is__form__label__with-info']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Theory'])
                                                                ->label('<span class="is__form__label--title">Theory</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-4">
                                                        <?=
                                                                $form->field($model, 'previous_practical6', [
                                                                    'labelOptions' => ['class' => 'is__form__label  is__form__label__with-info']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Practical'])
                                                                ->label('<span class="is__form__label--title">Practical</span>');
                                                        ?>
                                                    </div>
                                                </div>
                                                <div class="row border__btm"> 
                                                    <div class="col-12 col-lg-4 col-md-6">
                                                        <?=
                                                                $form->field($model, 'previous_subject7', [
                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label ']])
                                                                ->dropDownList($courseList, ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
                                                                ->label('<span class="is__form__label--title">Select Subject 7</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-6">
                                                        <?=
                                                                $form->field($model, 'previous_other_subject7', [
                                                                    'options' => ['class' => 'form-group disabled'],
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Other Subject 7'])
                                                                ->label('<span class="is__form__label--title">Other Subject</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-4">
                                                        <?=
                                                                $form->field($model, 'previous_toc7', [
                                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label ']])
                                                                ->dropDownList($yesNo, ['class' => 'chzn-search chznSearchSingle prev_toc'])
                                                                ->label('<span class="is__form__label--title">Toc</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-4">
                                                        <?=
                                                                $form->field($model, 'previous_theory7', [
                                                                    'labelOptions' => ['class' => 'is__form__label  is__form__label__with-info']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Theory'])
                                                                ->label('<span class="is__form__label--title">Theory</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-lg-2 col-md-4">
                                                        <?=
                                                                $form->field($model, 'previous_practical7', [
                                                                    'labelOptions' => ['class' => 'is__form__label  is__form__label__with-info']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Practical'])
                                                                ->label('<span class="is__form__label--title">Practical</span>');
                                                        ?>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            
                                        </div>
                                    <?php } ?>
                                    <div id="pilot" class="row">
                                        <div class="col-md-4 col-md-12">
                                            <?=
                                                    $form->field($model, 'ss_pilot', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label ']])
                                                    ->dropDownList(common\models\Subject::getSubjectDropdown($studentModel->course_code, [
                                                        'isPilot' => common\models\Subject::IS_PILOT_YES
                                                    ]), ['class' => 'main__subject s__subject_pilot chzn-search', 'multiple' => 'multiple', 'max_selected_options' => 2])
                                                    ->label('<span class="is__form__label--title">Choose Pilot Subjects</span>');
                                            ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-md-12">
                                            <div class="is__form__sub-head">
                                                <div class="is__form__sub-head--title">Choose Subjects for the Course</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="part-admission" data-partadmission="<?= $studentModel->part_admission == Student::IS_PART_ADMISSION_YES ? 1 : 0 ?>"> 
                                    </div>
                                    <div id="iti-admission" data-itiadmission="<?= $studentModel->is_special_category == Student::SPECIAL_CATEGORY_ITI ? 1 : 0 ?>"> 
                                    </div>
                                  
                                    <?php if ($studentModel->stream_code < Stream::STREAM_3CODE && !in_array($studentModel->is_special_category, $specialCategories)) {  ?>
                                        <div class="row">
                                            <?php
                                            if (!empty($courseGroups)) {
                                                $courseGroupSubjectParams = [
                                                    'courseCode' => $studentModel->course_code,
                                                    'isPilot' => $studentModel->persuing_pilot_licence
                                                ];
                                                
                                                if( empty($studentModel->disability_id) || (!empty($studentModel->disability_id) && $studentModel->disability_id != common\models\ListType::DISABILITY_HEARING_IMPAIRMENT) ){
                                                    $courseGroupSubjectParams['subjectCodeNotIn'] = \common\models\Subject::SUBJECT_INDIAN_SIGN_LANGUAGE;
                                                }
                                                foreach ($courseGroups as $CourseGroupId => $courseGroup) {
                                                    $required = '';
                                                    $labelRequiredClass = '';
                                                    if (!in_array($CourseGroupId, [CourseGroup::SECONDARY_PARENT_GROUP, CourseGroup::SR_SECONDARY_PARENT_GROUP, CourseGroup::SEC_ITI_GROUP, CourseGroup::SR_SEC_ITI_GROUP, CourseGroup::SEC_ODE_GROUP, CourseGroup::SR_SEC_ODE_GROUP])) {
                                                        
                                                        // $labelRequiredClass = ($CourseGroupId == \common\models\CourseGroup::SEC_VOCATIONAL_GROUP || $CourseGroupId == \common\models\CourseGroup::SR_SEC_VOCATIONAL_GROUP) && ($studentModel->part_admission == Student::IS_PART_ADMISSION_NO) && ($courseModel['maximum_subjects'] > 5)? 'is__form__label__required' : '';

                                                        // $vocationalInputDivClass =  $labelRequiredClass ? 'js-vocationalSection' : '';

                                                        $htmlParams = [
                                                            'class' => 'main__subject_single chzn-search js-subjects',
                                                            'data-maxLimit' => $courseGroup['maxLimit'],
                                                            'prompt' => 'Select Subject',
                                                            'data-courseGroupId' => $CourseGroupId
                                                            
                                                        ];
                                                        if ($courseGroup['maxLimit'] > 1) {
                                                            $htmlParams = [
                                                                'class' => 'main__subject chzn-search js-subjects',
                                                                'data-maxLimit' => $courseGroup['maxLimit'],
                                                                'multiple' => 'multiple',
                                                                'data-courseGroupId' => $CourseGroupId
                                                            ];
                                                        }
                                                        ?>
                                                        <div class="col-12 col-md-4 ">
                                                            <?=
                                                                    $form->field($model, "subjects[$CourseGroupId]", [
                                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                        'labelOptions' => ['class' => "is__form__label $labelRequiredClass"]])
                                                                    ->dropDownList(\common\models\CourseGroupSubject::getCourseGroupSubjectDropdown($CourseGroupId, $courseGroupSubjectParams), $htmlParams)
                                                                    ->label('<span class="is__form__label--title">Course ' . $courseGroup['name'] . ' - Maximum Subjects ' . $courseGroup['maxLimit'] . '</span>');
                                                            ?>
                                                        </div>
                                                        <?php
                                                    }
                                                }
                                            }
                                            ?>
                                        </div>
                                        <?php
                                    }
                                    elseif($studentModel->stream_code >= Stream::STREAM_3CODE && !in_array($studentModel->is_special_category, $specialCategories)) {
                                        ?>
                                        <?php
                                        if ($studentModel->existing_learner == Student::IS_EXISTING_LEARNER_YES) {
                                            $subjects = \common\models\Subject::getExistingLearnerSubject([
                                                        'courseCode' => $studentModel->course_code,
                                                        'enrollmentNo' => $studentModel->enrollment_no,
                                                        'studentId' => $studentModel->id
                                            ]);
                                        }
                                        else {
                                            $subjects = \common\models\Subject::getSubjectDropdown($studentModel->course_code, [
                                                        'onDemand' => 1
                                            ]);
                                        }
                                        ?>
                                        <div class="row">
                                            <div class="col-12 col-md-4">
                                                <?=
                                                        $form->field($model, 'ondemand_subject', [
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label ']])
                                                        ->dropDownList($subjects, ['class' => 'main__subject s__subject_ondemand chzn-search', 'multiple' => 'multiple'])
                                                        ->label('<span class="is__form__label--title">Subject (Maximum Subject 7)</span>');
                                                ?>
                                            </div>
                                        </div>
                                    <?php }elseif($studentModel->is_special_category == Student::SPECIAL_CATEGORY_ITI){ ?>
                                        <div class="row">
                                            <div class="col-12 col-md-4">
                                                <?=
                                                        $form->field($model, 'itl_language', [
                                                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label ']])
                                                        ->dropDownList(\common\models\CourseGroupSubject::getLanguageSubjects($studentModel->course_code), ['class' => 'main__subject_single chzn-search', 'prompt' => 'Select'])
                                                        ->label('<span class="is__form__label--title">Select One Language</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <?=
                                                        $form->field($model, 'itl_subject', [
                                                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label ']])
                                                        ->dropDownList(\common\models\CourseGroupSubject::getLanguageSubjects($studentModel->course_code, [
                                                            'notlanguage' => true
                                                        ]), ['class' => 'main__subject_single chzn-search', 'prompt' => 'Select'])
                                                        ->label('<span class="is__form__label--title">Select One Subject</span>');
                                                ?>
                                            </div>
                                        </div>
                                    <?php } elseif(in_array($studentModel->is_special_category, $agniveerCategories)){ 
                                    ?><div class ="row"> 
                                   <?php  if (!empty($courseGroups)) {
                                    //   print_r($courseGroups);exit;
                                                foreach ($courseGroups as $CourseGroupId => $courseGroup) {
                                                    $required = '';
                                                    $labelRequiredClass = '';
                                                    if (!in_array($CourseGroupId, [CourseGroup::SECONDARY_PARENT_GROUP, CourseGroup::SR_SECONDARY_PARENT_GROUP, CourseGroup::SEC_ITI_GROUP, CourseGroup::SR_SEC_ITI_GROUP, CourseGroup::SEC_ODE_GROUP, CourseGroup::SR_SEC_ODE_GROUP])) {
                                                        
                                                        // $labelRequiredClass = ($CourseGroupId == \common\models\CourseGroup::SEC_VOCATIONAL_GROUP || $CourseGroupId == \common\models\CourseGroup::SR_SEC_VOCATIONAL_GROUP) && ($studentModel->part_admission == Student::IS_PART_ADMISSION_NO) && ($courseModel['maximum_subjects'] > 5)? 'is__form__label__required' : '';

                                                        // $vocationalInputDivClass =  $labelRequiredClass ? 'js-vocationalSection' : '';

                                                        $htmlParams = [
                                                            'class' => 'main__subject_single chzn-search js-subjects',
                                                            'data-maxLimit' => $courseGroup['maxLimit'],
                                                            'data-courseGroupId' => $CourseGroupId
                                                            //'prompt' => 'Select Subject',
                                                           // 'required'=>'required'
                                                            
                                                        ];
                                                        if ($courseGroup['maxLimit'] > 1) {
                                                            $htmlParams = [
                                                                'class' => 'main__subject chzn-search js-subjects',
                                                                'data-maxLimit' => $courseGroup['maxLimit'],
                                                                'multiple' => 'multiple',
                                                                'data-courseGroupId' => $CourseGroupId
                                                               // 'required'  => 'required'
                                                            ];
                                                        }
                                                        $cgSubject = [];
                                                        if($courseGroup['is_trade'] == 1){
                                                            $cgSubject['tradeId'] = $studentModel->trade_id;
                                                        }
                                                        ?>
                                                        <div class="col-12 col-md-4 ">
                                                            <?=
                                                                    $form->field($model, "subjects[$CourseGroupId]", [
                                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                        'labelOptions' => ['class' => "is__form__label $labelRequiredClass"]])
                                                                    ->dropDownList(\common\models\CourseGroupSubject::getCourseGroupSubjectDropdown($CourseGroupId, $cgSubject), $htmlParams)
                                                                    ->label('<span class="is__form__label--title required">Course ' . $courseGroup['name'] . ' - Maximum Subjects ' . $courseGroup['maxLimit'] . '</span>');
                                                            ?>
                                                        </div>
                                                        <?php
                                                    }
                                                }
                                            }?>
                                    </div>
                      
                                    <?php }
?>
                                </div>	 
                            </div>
                        </div>
                    </div>

                    <div class="is__accordion__paging white--bg">
                        <?php if(!in_array($studentModel->is_special_category, $agniveerCategories)): ?>
                        <?= Html::a('Previous', ['optional-detail'], ['class' => 'is__accordion__paging--prev', 'name' => 'button']) ?>
                        <?php else: ?>
                        <?= Html::a('Previous', ['basic-detail'], ['class' => 'is__accordion__paging--prev', 'name' => 'button']) ?>
                        <?php endif ?>
                        <?= Html::submitButton('Next', ['class' => 'is__accordion__paging--next active', 'name' => 'button']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
