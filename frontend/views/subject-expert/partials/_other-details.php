<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\SubjectExpert;
use common\models\SubjectExpertQualification;
use common\models\MstQualification;
use common\models\MstUniversity;
use common\models\Subject;
use common\models\Medium;

$subjectCount = 1;
$qualificationCount = 1;
$employmentCount = 1;
if(!empty($model->subjects)){
    $subjectCount = count($model->subjects);
}
if(!empty($model->qualifications)){
    $qualificationCount = count($model->qualifications);
}
if(!empty($model->employments)){
    $employmentCount = count($model->employments);
}

$this->registerJs('SubjectExpertController.createUpdate();');

?>
<?php
$form = ActiveForm::begin([
            'id' => 'SubjectExpertForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter c-form--registrationForm',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?= $this->render('_tabs.php', ['optionalDetail' => 1]) ?>            
            <div class="is__accordion">
                <div id="accordion">
                <div class="card">
                        <div class="card-header is__accordion__header" id="headingThree">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title">Subject Details</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseThree" class="collapse show" aria-labelledby="headingThree" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="subject-div" id="template-subject" data-form= <?=$subjectCount - 1?>>
                                        <div class="row" id="subjectRow_0"> 
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'subjects[0][subject_code]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(Subject::getSubjectDropdown(), ['class' => 'chzn-search chznSearchSingle subject-form', 'prompt' => 'Select Subject', 'id'=> 'subject_code-input'])
                                                    ->label('<span class="is__form__label--title">Subject</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'subjects[0][medium_code]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(Medium::getStudyMediumDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Medium', 'id' => 'medium_code-input'])
                                                    ->label('<span class="is__form__label--title">Medium</span>');
                                                ?>
                                            </div>                                            
                                        </div>  
                                    </div>
                                    <div class="subject-data">
                                        <?php
                                            if($subjectCount > 1) : 
                                                for($i = 1; $i < $subjectCount; $i++) : 
                                                    $subjectString = 'subjects['. $i .'][subject_code]';
                                                    $mediumString = 'subjects['. $i .'][medium_code]';
                                        ?>
                                        <div  class="row" id="subjectRow<?=$i ?>">
                                        <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $subjectString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(Subject::getSubjectDropdown(), ['class' => 'chzn-search chznSearchSingle subject-form', 'prompt' => 'Select Subject', 'id'=> 'subject_code-input'])
                                                    ->label('<span class="is__form__label--title">Subject</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $mediumString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(Medium::getStudyMediumDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Medium', 'id' => 'medium_code-input'])
                                                    ->label('<span class="is__form__label--title">Medium</span>');
                                                ?>
                                            </div>
                                        </div>
                                    <?php endfor; endif; ?>
                                </div>
                                <div class="clearfix"></div>
                                <div class="">
                                    <span class="button button--left-res-full button--small button--radius blue add-subject">ADD</span>
                                    <div class="clearfix"></div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title">Qualification Details</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="qualification-div" id="template-university" data-form= <?=$qualificationCount - 1?>>
                                        <div class="row" id="row_0"> 
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'qualifications[0][board_university_id]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(MstUniversity::getUniversityDropdown(), ['class' => 'chzn-search chznSearchSingle university-form', 'prompt' => 'Select University', 'id'=> 'university-input'])
                                                    ->label('<span class="is__form__label--title">University</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'qualifications[0][qualification_degree_id]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(MstQualification::getQualificationDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Course', 'id' => 'degree-input'])
                                                    ->label('<span class="is__form__label--title">Degree</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'qualifications[0][subject]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Subjects', 'id' => 'subject-input'])
                                                    ->label('<span class="is__form__label--title">Subject</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'qualifications[0][division]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(SubjectExpertQualification::getDivisionDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Division',  'id' => 'division-input'])
                                                    ->label('<span class="is__form__label--title">Division</span>');
                                                ?>
                                            </div>
                                        </div>  
                                    </div>
                                    <div class="qualification-data">
                                        <?php
                                            if($qualificationCount > 1) : 
                                                for($i = 1; $i < $qualificationCount; $i++) : 
                                                    $universityString = 'qualifications['. $i .'][board_university_id]';
                                                    $degreeString = 'qualifications['. $i .'][qualification_degree_id]';
                                                    $divisionString = 'qualifications['. $i .'][division]';
                                                    $subjectString = 'qualifications['. $i .'][subject]';
                                        ?>
                                        <div  class="row" id="row<?=$i ?>">
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $universityString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(MstUniversity::getUniversityDropdown(), ['class' => 'chzn-search chznSearchSingle university-form', 'prompt' => 'Select University', 'id'=> 'university-input'])
                                                    ->label('<span class="is__form__label--title">University</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $degreeString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList(MstQualification::getQualificationDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Course', 'id' => 'degree-input'])
                                                    ->label('<span class="is__form__label--title">Degree</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $subjectString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Subjects', 'id' => 'subject-input'])
                                                    ->label('<span class="is__form__label--title">Subject</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $divisionString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(SubjectExpertQualification::getDivisionDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Division',  'id' => 'division-input'])
                                                    ->label('<span class="is__form__label--title">Division</span>');
                                                ?>
                                            </div>
                                        </div>
                                    <?php endfor; endif; ?>
                                </div>
                                <div class="clearfix"></div>
                                <div class="">
                                    <span class="button button--left-res-full button--small button--radius blue add-qualification">ADD</span> 
                                    <div class="clearfix"></div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingTwo">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title">Employment Details</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="employment-div" id="template-employment" data-form= <?=$employmentCount - 1?>>
                                        <div class="row" id="row_1"> 
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'employments[0][office_name]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Office Name', 'id' => 'office_name-input'])
                                                    ->label('<span class="is__form__label--title">Office Name</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'employments[0][designation]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Designation', 'id' => 'designation-input'])
                                                    ->label('<span class="is__form__label--title">Designation</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'employments[0][start_date]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field from__date', 'placeholder' => 'Start Date', 'id' => 'start_date-input'])
                                                    ->label('<span class="is__form__label--title">Start Date</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, 'employments[0][end_date]', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field to__date', 'placeholder' => 'End Date', 'id' => 'end_date-input'])
                                                    ->label('<span class="is__form__label--title">End Date</span>');
                                                ?>
                                            </div>
                                        </div>  
                                    </div>
                                    <div class="employment-data">
                                    <?php
                                        if($employmentCount > 1) : 
                                            for($i = 1; $i < $employmentCount; $i++) : 
                                                $officeString = 'employments['. $i .'][office_name]';
                                                $designationString = 'employments['. $i .'][designation]';
                                                $startDateString = 'employments['. $i .'][start_date]';
                                                $endDateString = 'employments['. $i .'][end_date]';
                                    ?>
                                        <div class="row" id="rowEmp<?=$i?>"> 
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $officeString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Office Name', 'id' => 'office_name-input'])
                                                    ->label('<span class="is__form__label--title">Office Name</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $designationString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Designation', 'id' => 'designation-input'])
                                                    ->label('<span class="is__form__label--title">Designation</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $startDateString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field from__date', 'placeholder' => 'Start Date', 'id' => 'start_date-input'])
                                                    ->label('<span class="is__form__label--title">Start Date</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-3 col-lg-3">
                                                <?=
                                                    $form->field($model, $endDateString, [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field to__date', 'placeholder' => 'End Date', 'id' => 'end_date-input'])
                                                    ->label('<span class="is__form__label--title">End Date</span>');
                                                ?>
                                            </div>
                                        </div>
                                    <?php endfor; endif; ?>
                                </div>
                                <div class="clearfix"></div>
                                <div class="">
                                    <span class="button button--left-res-full button--small button--radius blue add-employment">ADD</span> 
                                    <div class="clearfix"></div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="is__accordion__paging white--bg">
                        <?= Html::a('Previous', ['basic-details'], ['class' => 'is__accordion__paging--prev', 'name' => 'button']) ?>
                        <?= Html::submitButton('Next', ['class' => 'is__accordion__paging--next active', 'name' => 'button']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
<style>
.chosen-container {
    width: 100% !important;
}
</style>
