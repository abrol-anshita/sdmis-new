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

$disbled = !empty($model->guid) ? true : false;
$actionURL = Url::toRoute(['subject-expert/basic-details']);
if (!empty($model->guid)) {
    $actionURL = Url::toRoute(['subject-expert/basic-details', 'guid' => $model->guid]);
}
$form = ActiveForm::begin([
            'id' => 'subjectExpertForm',
            'action' => $actionURL,
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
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
        ])->label("Name");
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'email')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Email',
            // 'disabled' => $disbled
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
            // 'disabled' => $disbled
        ])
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
            // 'disabled' => $disbled
        ])
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'experience_year')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Experience Years',
            // 'disabled' => $disbled
        ])
        ?>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-6">
        <?=
        $form->field($model, 'aadhaar_no')->textInput([
            'autofocus' => true,
            'class' => 'c9n-ippt',
            'placeholder' => 'Aadhaar No',
            // 'disabled' => $disbled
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

    <hr/>
<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
            <a href="<?= Url::toRoute(['subject-expert/index']) ?>" class="button grey small">Cancel</a>
                <?= Html::submitButton('Next', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>                
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
