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

$documents = [];
if ($model->id > 0) {    
    $DocModel = common\models\SubjectExpertDocument::findBySubjectExpertId($model->id, [
                'selectCols' => [
                    'subject_expert_document.*', 'media.cdn_path', 'media.filename'
                ],
                'joinMedia' => 'innerJoin',
                'resultCount' => common\models\caching\ModelCache::RETURN_ALL
    ]);
    if (!empty($DocModel)) {
        foreach ($DocModel as $doc) {
            $documents[$doc['type']]['url'] = Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']);
            $documents[$doc['type']]['name'] = $doc['filename'];
        }

    }
}

$disbled = !empty($model->guid) ? true : false;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'userForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<?= Html::activeHiddenInput($model, 'id') ?>
<?= Html::activeHiddenInput($model, 'guid') ?>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="is__review-section--title has-margin-top-10">Basic Details</div>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12">
        <?=
            $form->field($model, 'type', [
                'template' => "{label}\n{input}\n{hint}\n{error}",
            ])
            ->dropDownList(SubjectExpert::getTypeDrodown(), ['class' => 'chzn-select', 'multiple' => true]
            )->label('Type');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'name')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Name',
            'disabled' => $disbled,
            'maxlength' => true,
        ])->label("Name");
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'email')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Email',
            'disabled' => $disbled,
            'maxlength' => true,
        ])
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'mobile')->textInput([
            'autofocus' => true,
            'maxlength' => 10,
            'minlength' => 10,
            'class' => 'c9n-ippt',
            'placeholder' => 'Mobile',
            'disabled' => $disbled
        ])
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'password')->passwordInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Password'
        ])
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'verifypassword')->passwordInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Verify Password'
        ])->label('Verify Password')
        ?>
    </div>
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'date_of_birth', [
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                ->textInput(['maxlength' => true, 'class' => 'date_of_birth form-control is__form__field', 'placeholder' => 'yyyy-mm-dd'])
                ->label('<span class="is__form__label--title">Date of Birth</span>');
        ?>
    </div>
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'gender', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(SubjectExpert::getGenderDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Gender'])
                ->label('<span class="is__form__label--title">Gender</span>');
        ?>
    </div>
    <div class="col-md-6 col-sm-12">
        <?=
                $form->field($model, 'level', [
                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList(Course::getSubjectExpertCourseDropDown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Level'])
                ->label('<span class="is__form__label--title">Level</span>');
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'designation')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Designation',
            'disabled' => $disbled,
            'maxlength' => true,
        ])
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'experience_year')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Experience Years',
            'disabled' => $disbled,
            'maxlength' => true,
        ])
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'aadhaar_no')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Aadhaar No',
            'disabled' => $disbled,
            'maxlength' => true,
        ])
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <div>&nbsp;</div>
        <label class="control-label">Is Retired ? </label>
        <input type="checkbox" value="is_retired" id="is_retired" <?= !empty($model->retirement_date) ? 'checked' : '' ;?> class="" >
    </div>
    <div class="clear"></div>
    <div class="col-md-6 col-sm-6 col-xs-6 retiredDate" style="display:<?= !empty($model->retirement_date) ? 'block;' : 'none;' ;?>">
        <?=
            $form->field($model, 'retirement_date', [
                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
            ->textInput(['maxlength' => true, 'class' => 'retirement_date form-control is__form__field extension__date', 'placeholder' => 'yyyy-mm-dd'])
            ->label('<span class="is__form__label--title">Retirement Date</span>');
        ?>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="is__review-section--title has-margin-top-10">Address</div>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <div class="is__review-section--title has-margin-top-10">Permanent Address</div>
        <div class="row">
            <div class="col-12 col-md-12">
                <?=
                        $form->field($model, 'address1', [
                            'labelOptions' => ['class' => 'is__form__label']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'House/Door/Flat No'])
                        ->label('<span class="is__form__label--title">House/Door/Flat No</span>
                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                ?>
            </div>
            <div class="col-12 col-md-12">
                <?=
                        $form->field($model, 'address2', [
                            'labelOptions' => ['class' => 'is__form__label']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Street'])
                        ->label('<span class="is__form__label--title">Street/Locality/Area Name</span>
                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                ?>
            </div>
            <div class="col-12 col-md-12">
                <?=
                        $form->field($model, 'address3', [
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Village/Ward No/Landmark'])
                        ->label('<span class="is__form__label--title">Village/Ward No/Landmark</span>
                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                ?>
            </div>
            <div class="col-12 col-md-12">
                <?=
                        $form->field($model, 'country_code', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group'],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(\common\models\location\Country::getCountryDropdown([
                                    'isPermanent' => 1
                                ]), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Country'])
                        ->label('<span class="is__form__label--title">Country</span>');
                ?>
            </div>
            <div class="col-12 col-md-12">
                <?=
                        $form->field($model, 'state_code', [
                            'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(\common\models\location\State::getStateDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select State'])
                        ->label('<span class="is__form__label--title">State/UT</span>');
                ?>
            </div>
            <div class="col-12 col-md-12">
                <?=
                        $form->field($model, 'district_code', [
                            'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(\common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select District'])
                        ->label('<span class="is__form__label--title">District</span>');
                ?>
            </div>
            <div class="col-12 col-md-12">
                <?=
                        $form->field($model, 'pincode', [
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => 6, 'class' => 'form-control is__form__field pincode', 'placeholder' => 'Pincode'])
                        ->label('<span class="is__form__label--title">Pincode</span>
                <span class="is__form__label--info" data-toggle="tooltip" title="Enter a valid pincode of 6 digits as per State"><i class="fa fa-question-circle-o"></i></span>');
                ?>
            </div>                                                    
        </div>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <div class="is__review-section--title has-margin-top-10">
            Correspondance Address
            <div style="margin: 0;" class="checkbox pull-right field-RememberMe">                                                                
                <label>
                    <input class="sqare permission-checkbox" id="same_as_permanent" name="SubjectExpertForm[same_as_permanent]" value="1" type="checkbox" <?=(($model->same_as_permanent == 1) ? 'checked' : '')?>>
                    <span for="RememberMe">Same as Permanent Address</span>
                </label>
            </div>            
        </div>
        <div class="row">
            <div class="col-12 col-md-12">
                <?=
                        $form->field($model, 'cores_address1', [
                            'options' => ['class' => 'form-group ' . $disbled],
                            'labelOptions' => ['class' => 'is__form__label']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'House/Door/Flat No'])
                        ->label('<span class="is__form__label--title">House/Door/Flat No</span>
                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                ?>
            </div>
            <div class="col-12 col-md-12">
                <?=
                        $form->field($model, 'cores_address2', [
                            'options' => ['class' => 'form-group ' . $disbled],
                            'labelOptions' => ['class' => 'is__form__label']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Street'])
                        ->label('<span class="is__form__label--title">Street/Locality/Area Name</span>
                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                ?>
            </div>
            <div class="col-12 col-md-12">
                <?=
                        $form->field($model, 'cores_address3', [
                            'options' => ['class' => 'form-group ' . $disbled],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Village/Ward No/Landmark'])
                        ->label('<span class="is__form__label--title">Village/Ward No/Landmark</span>
                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                ?>
            </div>
            <div class="col-12 col-md-12">                                                        
                <?=
                        $form->field($model, 'cores_country_code', [
                            'options' => ['class' => 'form-group ' . $disbled],
                            'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(\common\models\location\Country::getCountryDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Country'])
                        ->label('<span class="is__form__label--title">Country</span>');
                ?>
            </div>
            <div class="col-12 col-md-12">                                                        
                <?=
                        $form->field($model, 'cores_state_code', [
                            'options' => ['class' => 'form-group ' . $disbled],
                            'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(\common\models\location\State::getStateDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select State/UT'])
                        ->label('<span class="is__form__label--title">State/UT</span>');
                ?>
            </div>
            <div class="col-12 col-md-12">                                                       
                <?=
                        $form->field($model, 'cores_district_code', [
                            'options' => ['class' => 'form-group ' . $disbled],
                            'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(\common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select District'])
                        ->label('<span class="is__form__label--title">District</span>');
                ?>
            </div>
            <div class="col-12 col-md-12">
                <?=
                        $form->field($model, 'cores_pincode', [
                            'options' => ['class' => 'form-group ' . $disbled],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                        ->textInput(['maxlength' => 6, 'class' => 'form-control is__form__field', 'placeholder' => 'Pincode'])
                        ->label('<span class="is__form__label--title">Pincode</span>
                <span class="is__form__label--info" data-toggle="tooltip" title="Enter a valid pincode of 6 digits as per State"><i class="fa fa-question-circle-o"></i></span>');
                ?>
            </div>                                                                                                                                                          
            <?= $form->field($model, 'same_as_permanent')->hiddenInput()->label(false); ?>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="is__review-section--title has-margin-top-10">Subject Details</div>
    </div>
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="is__form white--bg">
            <div class="subject-div" id="template-subject" data-form= <?=$subjectCount - 1?>>
                <div class="row" id="subjectRow_0"> 
                    <div class="col-12 col-md-3 col-lg-3">
                        <?=
                            $form->field($model, 'subjects[0][subject_code]', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'labelOptions' => ['class' => 'is__form__label']])
                            ->dropDownList(Subject::getSubjectDropdown(), ['class' => 'chzn-select chznSearchSingle subject-form', 'prompt' => 'Select Subject', 'id'=> 'subject_code-input'])
                            ->label('<span class="is__form__label--title">Subject</span>');
                        ?>
                    </div>
                    <div class="col-12 col-md-3 col-lg-3">
                        <?=
                            $form->field($model, 'subjects[0][medium_code]', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'labelOptions' => ['class' => 'is__form__label']])
                            ->dropDownList(Medium::getStudyMediumDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Medium', 'id' => 'medium_code-input'])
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
                            ->dropDownList(Subject::getSubjectDropdown(), ['class' => 'chzn-select chznSearchSingle subject-form', 'prompt' => 'Select Subject', 'id'=> 'subject_code-input'])
                            ->label('<span class="is__form__label--title">Subject</span>');
                        ?>
                    </div>
                    <div class="col-12 col-md-3 col-lg-3">
                        <?=
                            $form->field($model, $mediumString, [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'labelOptions' => ['class' => 'is__form__label']])
                            ->dropDownList(Medium::getStudyMediumDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Medium', 'id' => 'medium_code-input'])
                            ->label('<span class="is__form__label--title">Medium</span>');
                        ?>
                    </div>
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
                            $form->field($model, 'qualifications[0][board_university_id]', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'labelOptions' => ['class' => 'is__form__label']])
                            ->dropDownList(MstUniversity::getUniversityDropdown(), ['class' => 'chzn-select chznSearchSingle university-form', 'prompt' => 'Select University', 'id'=> 'university-input'])
                            ->label('<span class="is__form__label--title">University</span>');
                        ?>
                    </div>
                    <div class="col-12 col-md-3 col-lg-3">
                        <?=
                            $form->field($model, 'qualifications[0][qualification_degree_id]', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'labelOptions' => ['class' => 'is__form__label']])
                            ->dropDownList(MstQualification::getQualificationDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Course', 'id' => 'degree-input'])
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
                            ->dropDownList(MstUniversity::getUniversityDropdown(), ['class' => 'chzn-select chznSearchSingle university-form', 'prompt' => 'Select University', 'id'=> 'university-input'])
                            ->label('<span class="is__form__label--title">University</span>');
                        ?>
                    </div>
                    <div class="col-12 col-md-3 col-lg-3">
                        <?=
                            $form->field($model, $degreeString, [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'labelOptions' => ['class' => 'is__form__label']])
                            ->dropDownList(MstQualification::getQualificationDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Course', 'id' => 'degree-input'])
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
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="is__review-section--title has-margin-top-10">Upload Documents</div>
    </div>
    <div class="col-12 col-md-3">        
        <?= 
            $form->field($model, "profile_media", [
                'template' => "{label}\n<div class='fileuploadsection'><div class='file-upload-wrapper'>
                        {input} \n
                        </div></div>\n{error}\n{hint}",
                ])
                ->fileInput(['class' => ' file-upload-field'])
            ->label("<p class='mb-0' aria-hidden='true'>Upload Profile Photo</p>");
        ?>
        <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[SubjectExpertDocument::TYPE_PHOTO]['url']) ? $documents[SubjectExpertDocument::TYPE_PHOTO]['url'] : "javascript:;" ?>" target="_blank" rel="noopener noreferrer"><?= !empty($documents[SubjectExpertDocument::TYPE_PHOTO]['name']) ? $documents[SubjectExpertDocument::TYPE_PHOTO]['name'] : "" ?></a>
    </div>
    <div class="col-12 col-md-3">        
        <?= 
            $form->field($model, "aadhaar_media", [
                'template' => "{label}\n<div class='fileuploadsection'><div class='file-upload-wrapper'>
                        {input} \n
                        </div></div>\n{error}\n{hint}",
                ])
                ->fileInput(['class' => ' file-upload-field'])
            ->label("<p class='mb-0' aria-hidden='true'>Upload Aadhaar Photo</p>");
        ?>
        <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[SubjectExpertDocument::TYPE_AADHAAR]['url']) ? $documents[SubjectExpertDocument::TYPE_AADHAAR]['url'] : "javascript:;" ?>" target="_blank" rel="noopener noreferrer"><?= !empty($documents[SubjectExpertDocument::TYPE_AADHAAR]['name']) ? $documents[SubjectExpertDocument::TYPE_AADHAAR]['name'] : "" ?></a>
    </div>
    <div class="col-12 col-md-3">        
        <?= 
            $form->field($model, "document_media", [
                'template' => "{label}\n<div class='fileuploadsection'><div class='file-upload-wrapper'>
                        {input} \n
                        </div></div>\n{error}\n{hint}",
                ])
                ->fileInput(['class' => ' file-upload-field'])
            ->label("<p class='mb-0' aria-hidden='true'>Highest Qualification Document</p>");
        ?>
        <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[SubjectExpertDocument::TYPE_DOCUMENT]['url']) ? $documents[SubjectExpertDocument::TYPE_DOCUMENT]['url'] : "javascript:;" ?>" target="_blank" rel="noopener noreferrer"><?= !empty($documents[SubjectExpertDocument::TYPE_DOCUMENT]['name']) ? $documents[SubjectExpertDocument::TYPE_DOCUMENT]['name'] : "" ?></a>
    </div>
    <div class="col-12 col-md-3">        
        <?= 
            $form->field($model, "employment_media", [
                'template' => "{label}\n<div class='fileuploadsection'><div class='file-upload-wrapper'>
                        {input} \n
                        </div></div>\n{error}\n{hint}",
                ])
                ->fileInput(['class' => ' file-upload-field'])
            ->label("<p class='mb-0' aria-hidden='true'>Employment Certificate / Experience Certificate</p>");
        ?>
        <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['url']) ? $documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['url'] : "javascript:;" ?>" target="_blank" rel="noopener noreferrer"><?= !empty($documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['name']) ? $documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['name'] : "" ?></a>
    </div>
</div>
    <hr/>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <?php if (!$profile): ?>
                    <a href="<?= Url::toRoute(['user/index']) ?>" class="button grey small">Cancel</a> 
                <?php endif; ?>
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
<style>
    .fileuploadsection {
  position: relative;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
  -webkit-box-align: center;
  -moz-box-align: center;
  box-align: center;
  -webkit-align-items: center;
  -moz-align-items: center;
  -ms-align-items: center;
  -o-align-items: center;
  align-items: center;
  -ms-flex-align: center;
  display: -webkit-box;
  display: -moz-box;
  display: box;
  display: -webkit-flex;
  display: -moz-flex;
  display: -ms-flexbox;
  display: flex;
  -webkit-box-pack: center;
  -moz-box-pack: center;
  box-pack: center;
  -webkit-justify-content: center;
  -moz-justify-content: center;
  -ms-justify-content: center;
  -o-justify-content: center;
  justify-content: center;
  -ms-flex-pack: center;
  background-color: #e1e1e1;
  /* background-image: -webkit-linear-gradient(bottom left, #bf7a6b 0%, #e6d8a7 100%);
  background-image: linear-gradient(to top right,#bf7a6b 0%, #e6d8a7 100%); */
}

.form {
  width: 100%;
}

.file-upload-wrapper {
  position: relative;
  width: 100%;
  height: 40px;
}
.file-upload-wrapper:after {
  content: attr(data-text);
  font-size: 11px;
  position: absolute;
  top: 0;
  left: 0;
  /* background: #fff; */
  padding: 10px 15px;
  display: block;
  width: calc(100% - 40px);
  pointer-events: none;
  z-index: 20;
  height: 40px;
  line-height: 40px;
  color: #999;
  border-radius: 5px 10px 10px 5px;
  font-weight: 300;
}
.file-upload-wrapper:before {
  content: "Upload";
  position: absolute;
  top: 0;
  right: 0;
  display: inline-block;
  height: 40px;
  background: #962d22;
  color: #fff;
  font-weight: 700;
  z-index: 25;
  font-size: 16px;
  line-height: 40px;
  padding: 0 15px;
  text-transform: uppercase;
  pointer-events: none;
  /* border-radius: 0 5px 5px 0; */
}
.file-upload-wrapper:hover:before {
  background: #962d22;
}
.file-upload-wrapper input {
  opacity: 0;
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
  z-index: 99;
  height: 40px;
  margin: 0;
  padding: 0;
  display: block;
  cursor: pointer;
  width: 100%;
}
.file-upload-input {
    width: calc(100% - 120px);
    color: #333;
    font-size: 16px;
    padding: 11px 17px;
    border: none;
    background-color: #e1e1e1;
    -moz-transition: all .2s ease-in;
    -o-transition: all .2s ease-in;
    -webkit-transition: all .2s ease-in;
    transition: all .2s ease-in;
    float: left;
}
p {
    font-size: 15px;
    line-height: 1.4rem;
    margin-bottom: 15px;
    color: #000;
}
.c-accordion__panel{margin-bottom:0.5rem}.c-accordion__panel-header a{position:relative;display:block;padding:0.75rem 0.5rem;font-size:1.100rem;line-height:1.05rem;font-weight:500;border-bottom:1px #e0e0e0 solid}.c-accordion__panel-header a:after{font-family:"FontAwesome";position:absolute;right:8px}.c-accordion__panel-header a:hover{text-decoration:none}.c-accordion__panelbody{padding:0.75rem 0.5rem}.c-accordion--withicon .c-accordion__panel-header a:after{content:""}.c-accordion--withicon .c-accordion__panel-header a[aria-expanded=true]:after{content:""}.c-accordion--withplusicon .c-accordion__panel-header a:after{content:""}.c-accordion--withplusicon .c-accordion__panel-header a[aria-expanded=true]:after{content:""}.c-accordion--titlebg-primary .c-accordion__panel-header a{border:none;background:#4099ff;color:#fff}.c-accordion--titlebg-primary .c-accordion__panel-header a:hover{background:#1783ff}.c-accordion--titlebg-primary .c-accordion__panel-header a:active{background:#0059c0}.c-accordion--titlebg-primary .c-accordion__panel-header a:focus{background:#0059c0}.c-accordion--titlebg-primary .c-accordion__panelbody{border:1px #4099ff solid}.c-accordion--titlebg-success .c-accordion__panel-header a{border:none;background:#2ed8b6;color:#fff}.c-accordion--titlebg-success .c-accordion__panel-header a:hover{background:#23ba9c}.c-accordion--titlebg-success .c-accordion__panel-header a:active{background:#15715f}.c-accordion--titlebg-success .c-accordion__panel-header a:focus{background:#15715f}.c-accordion--titlebg-success .c-accordion__panelbody{border:1px #2ed8b6 solid}.c-accordion--titlebg-info .c-accordion__panel-header a{border:none;background:#00bcd4;color:#fff}.c-accordion--titlebg-info .c-accordion__panel-header a:hover{background:#0098ab}.c-accordion--titlebg-info .c-accordion__panel-header a:active{background:#004b55}.c-accordion--titlebg-info .c-accordion__panel-header a:focus{background:#004b55}.c-accordion--titlebg-info .c-accordion__panelbody{border:1px #00bcd4 solid}.c-accordion--titlebg-warning .c-accordion__panel-header a{border:none;background:#ffb64d;color:#fff}.c-accordion--titlebg-warning .c-accordion__panel-header a:hover{background:#ffa524}.c-accordion--titlebg-warning .c-accordion__panel-header a:active{background:#cd7900}.c-accordion--titlebg-warning .c-accordion__panel-header a:focus{background:#cd7900}.c-accordion--titlebg-warning .c-accordion__panelbody{border:1px #ffb64d solid}.c-accordion--titlebg-danger .c-accordion__panel-header a{border:none;background:#ff5370;color:#fff}.c-accordion--titlebg-danger .c-accordion__panel-header a:hover{background:#ff2a4e}.c-accordion--titlebg-danger .c-accordion__panel-header a:active{background:#d30023}.c-accordion--titlebg-danger .c-accordion__panel-header a:focus{background:#d30023}.c-accordion--titlebg-danger .c-accordion__panelbody{border:1px #ff5370 solid}.c-accordion--titlebg-inverse .c-accordion__panel-header a{border:none;background:#37474f;color:#fff}.c-accordion--titlebg-inverse .c-accordion__panel-header a:hover{background:#263137}.c-accordion--titlebg-inverse .c-accordion__panel-header a:active{background:#030304}.c-accordion--titlebg-inverse .c-accordion__panel-header a:focus{background:#030304}.c-accordion--titlebg-inverse .c-accordion__panelbody{border:1px #37474f solid}.c-accordion--titlebg-inverse .c-accordion__panel-header a{border:none;background:#37474f;color:#fff}.c-accordion--titlebg-inverse .c-accordion__panel-header a:hover{background:#263137}.c-accordion--titlebg-inverse .c-accordion__panel-header a:active{background:#030304}.c-accordion--titlebg-inverse .c-accordion__panel-header a:focus{background:#030304}.c-accordion--titlebg-inverse .c-accordion__panelbody{border:1px #37474f solid}.c-accordion--titlebg-themeblue .c-accordion__panel-header a{border:none;background:#315efb;color:#fff}.c-accordion--titlebg-themeblue .c-accordion__panel-header a:hover{background:#093ffa}.c-accordion--titlebg-themeblue .c-accordion__panel-header a:active{background:#0328a9}.c-accordion--titlebg-themeblue .c-accordion__panel-header a:focus{background:#0328a9}.c-accordion--titlebg-themeblue .c-accordion__panelbody{border:1px #315efb solid}.c-accordion--titlebg-themegrey .c-accordion__panel-header a{border:none;background:#757575;color:#fff}.c-accordion--titlebg-themegrey .c-accordion__panel-header a:hover{background:#616161}.c-accordion--titlebg-themegrey .c-accordion__panel-header a:active{background:#353535}.c-accordion--titlebg-themegrey .c-accordion__panel-header a:focus{background:#353535}.c-accordion--titlebg-themegrey .c-accordion__panelbody{border:1px #757575 solid}.c-accordion--titlebg-themelightgrey .c-accordion__panel-header a{border:none;background:#7a8198;color:#fff}.c-accordion--titlebg-themelightgrey .c-accordion__panel-header a:hover{background:#666d83}.c-accordion--titlebg-themelightgrey .c-accordion__panel-header a:active{background:#404453}.c-accordion--titlebg-themelightgrey .c-accordion__panel-header a:focus{background:#404453}.c-accordion--titlebg-themelightgrey .c-accordion__panelbody{border:1px #7a8198 solid}
</style>