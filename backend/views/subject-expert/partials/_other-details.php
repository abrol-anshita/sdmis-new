<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\SubjectExpert;
use common\models\Course;
use common\models\SubjectExpertQualification;
use common\models\SubjectExpertDocument;
use common\models\MstQualification;
use common\models\MstUniversity;
use common\models\Subject;
use common\models\Medium;

$subjectCount = 0;
$qualificationCount = 1;
$employmentCount = 1;
if(!empty($model->subjects) && !empty($model->subjects[0]['subject_code'])){
    $subjectCount = count($model->subjects);
}
if(!empty($model->qualifications) && !empty($model->qualifications[0])){
    $qualificationCount = count($model->qualifications);
}
if(!empty($model->employments) && !empty($model->employments[0])){
    $employmentCount = count($model->employments);
}

$subjectCodeCourseArr = [];
if ($subjectCount == 1) {
    // print_r($model->subjects);die;
    $subjectCodeCourseArr = $model->subjects[0]['subject_code'];
}

$disbled = !empty($model->guid) ? true : false;

$subjectDropdown = Subject::getSubjectExpertDropdown();
$mediumDropdown = Medium::getStudyMediumDropdown();

$form = ActiveForm::begin([
            'id' => 'userForm',
            'action' => Url::toRoute(['subject-expert/other-details', 'guid' => $model->guid]),
            'options' => [
                'class' => '',
                'autocomplete' => 'off'
            ],
        ]);
?>
<?= Html::activeHiddenInput($model, 'id') ?>
<?= Html::activeHiddenInput($model, 'guid') ?>
<div class="adm-c-readOnly__screen design1">
      <div class="adm-c-sectionHeader design4">
         <div class="adm-c-sectionHeader__container">
            <div class="adm-c-sectionHeader__label">
               <div class="adm-c-sectionHeader__label__title fs16__medium">Subject Details</div>
            </div>
         </div>
      </div>
</div>



<div class="row">
  
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div id="subject-form-container" class="is__form white--bg">
            <div class="subject-div" id="template-subject" data-form="<?=$subjectCount?>">
             <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr3 col3 " id="subjectRow_0">

                 <div class="form-grider cop-form design1">
                     <div class="head-wrapper">
                        <div class="head-wrapper__title">
                          <div class="head-wrapper__title-label fs14__medium">Subject</div>
                        </div>

                      </div>
                      <div class="cop-form--container">
                        <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                            <select id="subject_name-input" class="chzn-select chznSearchSingle subject-form" name="SubjectExpertForm[subjects][0][subject_code]" onchange="SubjectExpertController.updateSubjectCodeCourse(this)" >
                                  <option value="">Select Subject</option>
                                    <?php $subjectCodeCourseArr=[]; foreach($subjectDropdown as $subjectCodeCourseStr => $subjectName): ?>
                                        <?php $selected = '';
                                            if ($subjectCount > 0 && $subjectName == $model['subjects'][0]['subject_name']):
                                                $subjectCodeCourseArr = Subject::parseSujectCodeCourseStr($subjectCodeCourseStr);
                                                $selected = 'selected';
                                            endif; 
                                        ?>
                                        <option value="<?=$subjectCodeCourseStr?>" <?=$selected?>><?=$subjectName?></option>
                                    <?php endforeach; ?>
                            
                          </select>
                        </div>
                     </div>
                      <p class="help-block help-block-error"></p>
                    </div>



                    <div class="form-grider cop-form design1">
                     <div class="head-wrapper">
                        <div class="head-wrapper__title">
                          <div class="head-wrapper__title-label fs14__medium">Course</div>
                        </div>

                      </div>
                      <div class="cop-form--container">
                        <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <select id="subject_code-input" class="chzn-select subject-code" name="SubjectExpertForm[subjects][0][subject_code][]" multiple >
                            <?php  if($subjectCount > 0): ?>
                                    <?php foreach($subjectCodeCourseArr as $subjectCode => $courseName): ?>
                                    <?php $selected = (array_key_exists($subjectCode, $model->subjects[0]['subject_code'])?'selected':''); ?>
                                        <option value="<?=$subjectCode?>" <?=$selected?>><?=$courseName?></option>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                          </select>
                        </div>
                     </div>
                      <p class="help-block help-block-error"></p>
                    </div>

                    <div class="form-grider cop-form design1">
                     <div class="head-wrapper">
                        <div class="head-wrapper__title">
                          <div class="head-wrapper__title-label fs14__medium">Course</div>
                        </div>
                      </div>
                      <div class="cop-form--container">
                        <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                            <select id="subject_code-input" class="chzn-select subject-code" name="SubjectExpertForm[subjects][0][subject_code][]" multiple >
                            <?php  if($subjectCount > 0): ?>
                                    <?php foreach($subjectCodeCourseArr as $subjectCode => $courseName): ?>
                                    <?php $selected = (array_key_exists($subjectCode, $model->subjects[0]['subject_code'])?'selected':''); ?>
                                        <option value="<?=$subjectCode?>" <?=$selected?>><?=$courseName?></option>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                          </select>
                        </div>
                     </div>
                      <p class="help-block help-block-error"></p>
                    </div>



                <div class="row" id="subjectRow_0">

                    <div class="col-12 col-md-4 col-lg-4">
                        <div class="form-group field-subject_code-input required">
                            <label class="is__form__label" for="subject_code-input"><span class="is__form__label--title">Course</span></label>
                            <div class="">
                                <select id="subject_code-input" class="chzn-select subject-code" name="SubjectExpertForm[subjects][0][subject_code][]" multiple>
                                    <?php  if($subjectCount > 0): ?>
                                    <?php foreach($subjectCodeCourseArr as $subjectCode => $courseName): ?>
                                    <?php $selected = (array_key_exists($subjectCode, $model->subjects[0]['subject_code'])?'selected':''); ?>
                                        <option value="<?=$subjectCode?>" <?=$selected?>><?=$courseName?></option>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <p class="help-block help-block-error"></p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-lg-3">
                        <div class="form-group field-medium_code-input required has-success">
                            <label class="is__form__label" for="medium_code-input"><span class="is__form__label--title">Medium</span></label>
                            <div class="">
                                <select id="medium_code-input" class="chzn-select chznSearchSingle medium-code" name="SubjectExpertForm[subjects][0][medium_code][]" multiple="" size="4" style="display: none;" aria-invalid="false" >
                                    <option value="">Select Medium</option>
                                    <?php foreach($mediumDropdown as $mediumCode => $mediumName): ?>
                                        <?php $selected= (($subjectCount > 0 && in_array($mediumCode, $model->subjects[0]['medium_code']))?'selected':''); ?>
                                        <option value="<?=$mediumCode?>" <?=$selected?>><?=$mediumName?></option>
                                    <?php endforeach; ?>                              
                                </select>
                            </div>
                            <p class="help-block help-block-error"></p>
                        </div>
                    </div>
                </div>
                </div>
            </div>
            <div class="subject-data">
                <?php
                    if($subjectCount > 1) : 
                        for($i = 1; $i < $subjectCount; $i++) : 
                            $subjectNameString = 'subjects['. $i .'][subject_name]';
                            $subjectCodeString = 'subjects['. $i .'][subject_code]';
                ?>
                <div class="row" id="subjectRow<?=$i?>">
                    <div class="col-12 col-md-3 col-lg-3">
                        <div class="form-group field-subject_name-input required">
                            <label class="is__form__label" for="subject_name-input<?=$i?>"><span class="is__form__label--title">Subject</span></label>
                            <div class="">
                                <select id="subject_name-input<?=$i?>" class="chzn-select chznSearchSingle subject-form" name="SubjectExpertForm[subjects][<?=$i?>][subject_name]" onchange="SubjectExpertController.updateSubjectCodeCourse(this)">
                                    <option value="">Select Subject</option>
                                    <?php $subjectCodeCourseArr=[]; foreach($subjectDropdown as $subjectCodeCourseStr => $subjectName): ?>
                                        <?php $selected = '';
                                        if ($subjectCount > 0 && $subjectName == $model['subjects'][$i]['subject_name']):
                                            $subjectCodeCourseArr = Subject::parseSujectCodeCourseStr($subjectCodeCourseStr);
                                            $selected = 'selected';
                                        endif; 
                                    ?>
                                        <option value="<?=$subjectCodeCourseStr?>" <?=$selected?>><?=$subjectName?></option>
                                    <?php endforeach; ?>                               
                                </select>
                            </div>
                            <p class="help-block help-block-error"></p>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 col-lg-4">
                        <div class="form-group field-subject_code-input required">
                            <label class="is__form__label" for="subject_code-input<?=$i?>"><span class="is__form__label--title">Course</span></label>
                            <div class="">
                                <select id="subject_code-input<?=$i?>" class="chzn-select subject-code" name="SubjectExpertForm[subjects][<?=$i?>][subject_code][]" multiple>
                                    <?php foreach($subjectCodeCourseArr as $subjectCode => $courseName): ?>
                                        <?php $selected = (array_key_exists($subjectCode, $model->subjects[$i]['subject_code'])?'selected':''); ?>
                                        <option value="<?=$subjectCode?>" <?=$selected?>><?=$courseName?></option>
                                    <?php endforeach; ?>                                    
                                </select>                        
                            </div>
                            <p class="help-block help-block-error"></p>
                        </div>
                    </div>
                    <div class="col-12 col-md-3 col-lg-3">
                        <div class="form-group field-medium_code-input required has-success">
                            <label class="is__form__label" for="medium_code-input<?=$i?>"><span class="is__form__label--title">Medium</span></label>
                            <div class="">
                                <select id="medium_code-input<?=$i?>" class="chzn-select chznSearchSingle" name="SubjectExpertForm[subjects][<?=$i?>][medium_code][]" multiple>
                                    <option value="">Select Medium</option>
                                    <?php foreach($mediumDropdown as $mediumCode => $mediumName): ?>
                                        <?php $selected= ((in_array($mediumCode, $model->subjects[$i]['medium_code']))?'selected':''); ?>
                                        <option value="<?=$mediumCode?>" <?=$selected?>><?=$mediumName?></option>
                                    <?php endforeach; ?> 
                                </select>
                            </div>
                            <p class="help-block help-block-error"></p>
                        </div>
                    </div>
                    <div class="col-12 col-md-2 col-lg-2"><span style="margin: 20%" class="button grey small deleteRow" onclick="$(this).closest('.row').remove();">Delete</span></div>
                </div>
                <?php endfor; endif; ?>
            </div>
            <div class="clearfix"></div>
            <div class="">
                <span class="button blue small add-subject">ADD</span>            
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="is__review-section--title has-margin-top-10">Qualification Details</div>
    </div>
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="is__form white--bg">
            <div class="qualification-div" id="template-university" data-form= <?=$qualificationCount - 1?>>
                <div class="row" id="row_0">                    
                    <div class="col-12 col-md-3 col-lg-3">
                        <?=
                            $form->field($model, 'qualifications[0][board_university]', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'labelOptions' => ['class' => 'is__form__label']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'University', 'id' => 'university-input'])
                            ->label('<span class="is__form__label--title">University</span>');
                        ?>
                    </div>
                    <div class="col-12 col-md-3 col-lg-3">
                        <?=
                            $form->field($model, 'qualifications[0][qualification_degree]', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'labelOptions' => ['class' => 'is__form__label']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Degree', 'id' => 'degree-input'])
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
                                ->dropDownList(SubjectExpertQualification::getDivisionDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Division',  'id' => 'division-input'])
                            ->label('<span class="is__form__label--title">Division</span>');
                        ?>
                    </div>
                </div>  
            </div>
            <div class="qualification-data">
                <?php
                    if($qualificationCount > 1) : 
                        for($i = 1; $i < $qualificationCount; $i++) : 
                            $universityString = 'qualifications['. $i .'][board_university]';
                            $degreeString = 'qualifications['. $i .'][qualification_degree]';
                            $divisionString = 'qualifications['. $i .'][division]';
                            $subjectString = 'qualifications['. $i .'][subject]';
                ?>
                <div  class="row" id="row<?=$i ?>">                   
                    <div class="col-12 col-md-3 col-lg-3">
                        <?=
                            $form->field($model, $universityString, [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'labelOptions' => ['class' => 'is__form__label']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'University', 'id' => 'university-input'])
                            ->label('<span class="is__form__label--title">University</span>');
                        ?>
                    </div>
                    <div class="col-12 col-md-3 col-lg-3">
                        <?=
                            $form->field($model, $degreeString, [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'labelOptions' => ['class' => 'is__form__label']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Degree', 'id' => 'degree-input'])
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
                                ->dropDownList(SubjectExpertQualification::getDivisionDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Division',  'id' => 'division-input'])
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
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="is__review-section--title has-margin-top-10">Employment Details</div>
    </div>
    <div class="col-md-12 col-sm-12 col-xs-12">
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

    <hr/>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <a href="<?= Url::toRoute(['basic-details', 'guid' => $model->guid]) ?>" class="button grey small">Back</a> 
                <?= Html::submitButton('Next', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>                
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
