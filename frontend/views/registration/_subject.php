<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'SubjectDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?=
            $this->render('partials/_tabs.php', ['subject' => 1])
            ?>
            <div class="is__section-head">Online Registration Form For Stream <?= Yii::$app->student->identity->stream_code ?> | 
            <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?></div>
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
                                                    ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-search chznSearchSingle'])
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
                                        <div id="previous_passing_year" class="col-12 col-lg-6 col-md-6" data-academic-year="<?= \common\models\AcademicYear::getActiveAcademicYearCode()?>">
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
                                                    ->label('<span class="is__form__label--title">Enter Roll No</span>');
                                            ?>
                                        </div> 
                                    </div>
                                    <?= $form->field($model, 'not_stream_one')->hiddenInput()->label(false); ?>
                                    <?php if(Yii::$app->student->identity->existing_learner != 1){ ?>
                                    <div id="previous__subject" data-partAdmission="<?= Yii::$app->student->identity->part_admission ?>" data-pilot="<?= Yii::$app->student->identity->persuing_pilot_licence ?>">
                                        <div class="row">
                                            <div class="col-12 col-md-12">
                                                <div class="is__form__sub-head">
                                                    <div class="is__form__sub-head--title">Please specify subjects you have already studies* (Whether Passed of Failed), *means subjects mentioned in your marksheet. In case these Subjects are not available in the Drop Down Subject. kindly leave the subject Column blank</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row border__btm"> 
                                            <div class="col-12 col-lg-4 col-md-6">
                                                <?=
                                                        $form->field($model, 'previous_subject1', [
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(\common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code), ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-search prev_toc chznSearchSingle'])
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(\common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code), ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-search prev_toc chznSearchSingle'])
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(\common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code), ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-search chznSearchSingle prev_toc'])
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(\common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code), ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-search chznSearchSingle prev_toc'])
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
                                        <div class="row border__btm"> 
                                            <div class="col-12 col-lg-4 col-md-6">
                                                <?=
                                                        $form->field($model, 'previous_subject5', [
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(\common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code), ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-search chznSearchSingle prev_toc'])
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(\common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code), ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label ']])
                                                        ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-search chznSearchSingle prev_toc'])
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label ']])
                                                        ->dropDownList(\common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code), ['class' => 'prev__subject chzn-search chznSearchSingle', 'prompt' => 'Select Subject'])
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
                                                            'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label ']])
                                                        ->dropDownList([0 => 'No', 1 => 'Yes'], ['class' => 'chzn-search chznSearchSingle prev_toc'])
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
                                    </div>
                                    <?php } ?>
                                    <div id="pilot" class="row">
                                        <div class="col-md-4 col-md-12">
                                            <?=
                                                    $form->field($model, 'ss_pilot', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label ']])
                                                    ->dropDownList([311 => 'Mathematics' . '-311', 312 => 'Physics-312'], ['class' => 'main__subject s__subject_pilot chzn-search', 'multiple' => 'multiple', 'max_selected_options' => 2])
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
                                    <div id="part-admission" data-partadmission="<?= Yii::$app->student->identity->part_admission == Student::IS_PART_ADMISSION_YES ? 1 : 0 ?>"> 
                                    </div>
                                    <?php if (Yii::$app->student->identity->stream_code < 3) { ?>
                                        <?php if (Yii::$app->student->identity->course_code == \common\models\Course::SECONDARY) { ?>
                                            <div class="row">
                                                <div class="col-12 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_group_aa', [
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label ']])
                                                            ->dropDownList(\common\models\CourseGroupSubject::getCourseGroupSubjectDropdown(\common\models\CourseGroupSubject::SECONDARY_COURSE_GROUP_AA), ['class' => 'main__subject chzn-search prev_subject_aa', 'multiple' => 'multiple', 'max_selected_options' => 2])
                                                            ->label('<span class="is__form__label--title">Group A - A - Maximum Subjects 2</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_group_ab', [
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label ']])
                                                            ->dropDownList(\common\models\CourseGroupSubject::getCourseGroupSubjectDropdown(\common\models\CourseGroupSubject::SECONDARY_COURSE_GROUP_AB), ['class' => 'main__subject_single chznSearchSingle chzn-search', 'prompt' => 'Select Subject'])
                                                            ->label('<span class="is__form__label--title">Group A - B - Maximum Subjects 1</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <?=
                                                            $form->field($model, 'previous_group_b', [
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label ']])
                                                            ->dropDownList(\common\models\CourseGroupSubject::getCourseGroupSubjectDropdown(\common\models\CourseGroupSubject::SECONDARY_COURSE_GROUP_B), ['class' => 'main__subject chzn-search prev_subject_b', 'multiple' => 'multiple'])
                                                            ->label('<span class="is__form__label--title">Group B - Maximum Subjects 5</span>');
                                                    ?>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php if (Yii::$app->student->identity->course_code == \common\models\Course::SENIOR_SECONDARY) { ?>
                                            <div class="row">
                                                <div class="col-12 col-md-4">
                                                    <?=
                                                            $form->field($model, 'ss_group_aa', [
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label ']])
                                                            ->dropDownList(\common\models\CourseGroupSubject::getCourseGroupSubjectDropdown(\common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_AA), ['class' => 'main__subject s__subject_aa chzn-search', 'multiple' => 'multiple'])
                                                            ->label('<span class="is__form__label--title">Course Group A-A Maximum Subject 2</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <?=
                                                            $form->field($model, 'ss_group_ab', [
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label ']])
                                                            ->dropDownList(\common\models\CourseGroupSubject::getCourseGroupSubjectDropdown(\common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_AB), ['class' => 'main__subject_single chznSearchSingle chzn-search', 'prompt' => 'Select Subject'])
                                                            ->label('<span class="is__form__label--title">Course Group A-B Maximum Subject 1</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <?=
                                                            $form->field($model, 'ss_group_b', [
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label ']])
                                                            ->dropDownList(\common\models\CourseGroupSubject::getCourseGroupSubjectDropdown(\common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_B), ['class' => 'main__subject s__subject_b chzn-search', 'multiple' => 'multiple'])
                                                            ->label('<span class="is__form__label--title">Course Group B Maximum Subject 4</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <?=
                                                            $form->field($model, 'ss_group_c', [
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label ']])
                                                            ->dropDownList(\common\models\CourseGroupSubject::getCourseGroupSubjectDropdown(\common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_C), ['class' => 'main__subject_single chznSearchSingle chzn-search', 'prompt' => 'Select Subject'])
                                                            ->label('<span class="is__form__label--title">Course Group C Maximum Subject 1</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <?=
                                                            $form->field($model, 'ss_group_d', [
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label ']])
                                                            ->dropDownList(\common\models\CourseGroupSubject::getCourseGroupSubjectDropdown(\common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_D), ['class' => 'main__subject_single chznSearchSingle chzn-search', 'prompt' => 'Select Subject'])
                                                            ->label('<span class="is__form__label--title">Course Group D Maximum Subject 1</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <?=
                                                            $form->field($model, 'ss_group_e', [
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label ']])
                                                            ->dropDownList(\common\models\CourseGroupSubject::getCourseGroupSubjectDropdown(\common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_E), ['class' => 'main__subject_single chznSearchSingle chzn-search', 'prompt' => 'Select Subject'])
                                                            ->label('<span class="is__form__label--title">Course Group E Maximum Subject 1</span>');
                                                    ?>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <?=
                                                            $form->field($model, 'ss_group_f', [
                                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label ']])
                                                            ->dropDownList(\common\models\CourseGroupSubject::getCourseGroupSubjectDropdown(\common\models\CourseGroupSubject::SENIOR_SECONDARY_CG_F), ['class' => 'main__subject_single chznSearchSingle chzn-search', 'prompt' => 'Select Subject'])
                                                            ->label('<span class="is__form__label--title">Course Group F Maximum Subject 1</span>');
                                                    ?>
                                                </div>
                                            </div>
                                        <?php } ?> 
                                    <?php }else{ ?>
                                    <?php
                                        if(Yii::$app->student->identity->existing_learner == 1){
                                            $subjects = \common\models\Subject::getExistingLearnerSubject([
                                                'courseCode' => Yii::$app->student->identity->course_code,
                                                'enrollmentNo' => Yii::$app->student->identity->enrollment_no,
                                                'studentId' => Yii::$app->student->identity->id
                                            ]);
                                        }else{
                                           $subjects = \common\models\Subject::getSubjectDropdown(Yii::$app->student->identity->course_code,
                                                   [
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
                                    <?php } ?>

                                </div>	 
                            </div>
                        </div>
                    </div>

                    <div class="is__accordion__paging white--bg">
                        <?= Html::a('Previous', ['optional-detail'], ['class' => 'is__accordion__paging--prev', 'name' => 'button']) ?>
                        <?= Html::submitButton('Next', ['class' => 'is__accordion__paging--next active', 'name' => 'button']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
