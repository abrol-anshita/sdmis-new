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

$this->title = 'Other Details';
$url =  Url::toRoute(['/subject-expert/other-details']);


$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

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
                <div class="adm-c-sectionHeader__label__title fs16__medium">Other Details</div>
            </div>
        </div>
    </div>
</div>



<div class="row">
  
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div id="subject-form-container" class="is__form white--bg">
            <div class="subject-div" id="template-subject" data-form="<?=$subjectCount?>">
                <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr4 col4 row" id="subjectRow_0">

                    <div class="form-grider cop-form design1">
                        <div class="head-wrapper">
                            <div class="head-wrapper__title">
                                <div class="head-wrapper__title-label fs14__medium"  for="subject_name-input">Subject</div>
                            </div>
                        </div>
                        <div class="cop-form--container">
                            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                <select id="subject_name-input" class="chzn-select chznSearchSingle subject-form" name="SubjectExpertForm[subjects][0][subject_name]" onchange="SubjectExpertController.updateSubjectCodeCourse(this)" >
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
                            <div class="head-wrapper__title ">
                                <div class="head-wrapper__title-label fs14__medium" for="subject_code-input">Course</div>
                            </div>
                        </div>
                        <div class="cop-form--container">
                            <div class="dropdowns-customized sumo fs14__regular adm-u-fieldHeight48">
                                <select id="subject_code-input" class="chzn-select subject-code" name="SubjectExpertForm[subjects][0][subject_code][]" multiple>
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
                            <div class="head-wrapper__title ">
                                <div class="head-wrapper__title-label fs14__medium" for="medium_code-input">Medium</div>
                            </div>
                        </div>
                        <div class="cop-form--container">
                            <div class="dropdowns-customized sumo fs14__regular adm-u-fieldHeight48">
                                <select id="medium_code-input" class="chzn-select chznSearchSingle medium-code" name="SubjectExpertForm[subjects][0][medium_code][]" multiple="" size="4" style="display: none;" aria-invalid="false" >
                                    <option value="">Select Medium</option>
                                    <?php foreach($mediumDropdown as $mediumCode => $mediumName): ?>
                                        <?php $selected= (($subjectCount > 0 && in_array($mediumCode, $model->subjects[0]['medium_code']))?'selected':''); ?>
                                        <option value="<?=$mediumCode?>" <?=$selected?>><?=$mediumName?></option>
                                    <?php endforeach; ?>                              
                                </select>
                            </div>
                        </div>
                       <p class="help-block help-block-error"></p>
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
                    <div class="form-grider cop-form design1">
                        <div class="head-wrapper">
                            <div class="head-wrapper__title ">
                                <div class="head-wrapper__title-label fs14__medium" for="subject_name-input<?=$i?>">Subject</div>
                            </div>
                        </div>
                        <div class="cop-form--container">
                            <div class="dropdowns-customized sumo fs14__regular adm-u-fieldHeight48">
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
                        </div>
                       <p class="help-block help-block-error"></p>
                    </div>
                    <div class="form-grider cop-form design1">
                        <div class="head-wrapper">
                            <div class="head-wrapper__title ">
                                <div class="head-wrapper__title-label fs14__medium" for="subject_code-input<?=$i?>">Course</div>
                            </div>
                        </div>
                        <div class="cop-form--container">
                            <div class="dropdowns-customized sumo fs14__regular adm-u-fieldHeight48">
                                <select id="subject_code-input<?=$i?>" class="chzn-select subject-code" name="SubjectExpertForm[subjects][<?=$i?>][subject_code][]" multiple>
                                    <?php foreach($subjectCodeCourseArr as $subjectCode => $courseName): ?>
                                        <?php $selected = (array_key_exists($subjectCode, $model->subjects[$i]['subject_code'])?'selected':''); ?>
                                        <option value="<?=$subjectCode?>" <?=$selected?>><?=$courseName?></option>
                                    <?php endforeach; ?>                                    
                                </select> 
                            </div>
                        </div>
                       <p class="help-block help-block-error"></p>
                    </div>
                    <div class="form-grider cop-form design1">
                        <div class="head-wrapper">
                            <div class="head-wrapper__title ">
                                <div class="head-wrapper__title-label fs14__medium" for="medium_code-input<?=$i?>">Medium</div>
                            </div>
                        </div>
                        <div class="cop-form--container">
                            <div class="dropdowns-customized sumo fs14__regular adm-u-fieldHeight48">
                                <select id="medium_code-input<?=$i?>" class="chzn-select chznSearchSingle" name="SubjectExpertForm[subjects][<?=$i?>][medium_code][]" multiple>
                                    <option value="">Select Medium</option>
                                    <?php foreach($mediumDropdown as $mediumCode => $mediumName): ?>
                                        <?php $selected= ((in_array($mediumCode, $model->subjects[$i]['medium_code']))?'selected':''); ?>
                                        <option value="<?=$mediumCode?>" <?=$selected?>><?=$mediumName?></option>
                                    <?php endforeach; ?> 
                                </select>
                            </div>
                        </div>
                       <p class="help-block help-block-error"></p>
                    </div>
                    <div class="col-12 col-md-2 col-lg-2"><span style="margin: 20%" class="button grey small deleteRow" onclick="$(this).closest('.row').remove();">Delete</span></div>
                </div>
                <?php endfor; endif; ?>
            </div>
            <div class="clearfix"></div>
            <div class="">
                <span class=" btn theme-button adm-u-pad15_10 text-light mb-2 add-subject">ADD</span>            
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
        
        <div class="qualification-div" id="template-university" data-form= <?=$qualificationCount - 1?>>
            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr4 col4 " id="row_0">
                <?=
                    $form->field($model, 'qualifications[0][board_university]', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'autocomplete' => 'off',
                        'placeholder' =>'University',
                        'maxlength' => true,
                        'id' => 'university-input'
                    ])->label('University');
                ?>
                <?=
                    $form->field($model, 'qualifications[0][qualification_degree]', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'autocomplete' => 'off',
                        'placeholder' =>'Degree',
                        'maxlength' => true,
                        'id' => 'degree-input'
                    ])->label('Degree');
                ?>
                <?=
                    $form->field($model, 'qualifications[0][subject]', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'autocomplete' => 'off',
                        'placeholder' =>'Subjects',
                        'maxlength' => true,
                        'id' => 'subject-input'
                    ])->label('Subject');
                ?>
            
                <?=
                    $form->field($model, 'qualifications[0][division]', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                    ])->dropDownList(SubjectExpertQualification::getDivisionDropdown(),['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Division', 'id' => 'division-input']
                    )->label('Division');
                ?>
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
        
            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr4 col4 " id="row<?=$i ?>">  
                <?=
                    $form->field($model,  $universityString, [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' =>'University',
                        'maxlength' => true,
                        'id' => 'University-input'
                    ])->label('University');
                ?>     
                <?=
                    $form->field($model,  $degreeString, [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' =>'Degree',
                        'maxlength' => true,
                        'id' => 'degree-input'
                    ])->label('Degree');
                ?>     
                <?=
                    $form->field($model,  $subjectString, [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' =>'Subjects',
                        'maxlength' => true,
                        'id' => 'subject-input'
                    ])->label('Subject');
                ?>     
        
                <?=
                    $form->field($model, $divisionString, [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title '>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                    ])  ->dropDownList(SubjectExpertQualification::getDivisionDropdown(),['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Division', 'id' => 'division-input']
                    )->label('Division');
                ?>
            </div>
            <?php endfor; endif; ?>
        </div>
        <div class="clearfix"></div>
        <div class="">
            <span class="btn theme-button adm-u-pad15_10 text-light mb-2  blue add-qualification">ADD</span> 
            <div class="clearfix"></div>
        </div>
        
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="is__review-section--title has-margin-top-10">Employment Details</div>
    </div>
    <div class="col-md-12 col-sm-12 col-xs-12">
        
        <div class="employment-div" id="template-employment" data-form= <?=$employmentCount - 1?>>
            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr4 col4 " id="row_1"> 
                <?=
                    $form->field($model, 'employments[0][office_name]', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' =>'Office Name',
                        'maxlength' => true,
                        'id' => 'office_name-input'
                    ])->label('Office Name');
                ?>
                <?=
                    $form->field($model, 'employments[0][designation]', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' =>'Designation',
                        'maxlength' => true,
                        'id' => 'designation-input'
                    ])->label('Designation');
                ?>
                <?=
                    $form->field($model, 'employments[0][start_date]', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date_employ',
                        'placeholder' =>'Start Date',
                        'maxlength' => true,
                        'id' => 'start_date-input'
                    ])->label('Start Date');
                ?>
                <?=
                    $form->field($model, 'employments[0][end_date]', [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date_employ',
                        'placeholder' =>'End Date',
                        'maxlength' => true,
                        'id' => 'end_date-input'
                    ])->label('End Date');
                ?>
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
            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr4 col4 " id="rowEmp<?=$i?>"> 
                <?=
                    $form->field($model, $officeString, [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' =>'Office Name',
                        'maxlength' => true,
                        'id' => 'office_name-input'
                    ])->label('Office Name');
                ?>
                <?=
                    $form->field($model, $designationString, [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                        'placeholder' =>'Designation',
                        'maxlength' => true,
                        'id' => 'designation-input'
                    ])->label('Designation');
                ?>
                <?=
                    $form->field($model, $startDateString, [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date',
                        'placeholder' =>'Start Date',
                        'maxlength' => true,
                        'id' => 'start_date-input'
                    ])->label('Start Date');
                ?>
                <?=
                    $form->field($model, $endDateString, [
                        'options' => ['class' => 'form-grider cop-form design1'],
                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                        'errorOptions' => ['class' => ' cop-form--help-block'],
                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                    ])->textInput([
                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 to__date',
                        'placeholder' =>'End Date',
                        'maxlength' => true,
                        'id' => 'end_date-input'
                    ])->label('End Date');
                ?>
            </div>
            <?php endfor; endif; ?>
        
            <div class="clearfix"></div>
            <div class="">
                <span class="btn theme-button adm-u-pad15_10 text-light mb-2 blue add-employment">ADD</span> 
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
