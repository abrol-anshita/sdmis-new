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
                'class' => '',
                'autocomplete' => 'off',
            ],
        ]);
?>
<?= Html::activeHiddenInput($model, 'id') ?>
<?= Html::activeHiddenInput($model, 'guid') ?>

<div class="adm-c-sectionHeader design4">
        <div class="adm-c-sectionHeader__container">
            <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Basic Details</div>
            </div>
        </div>
    </div>


    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <?=
        $form->field($model, 'type', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(SubjectExpert::getTypeDrodown(), ['class' => 'chzn-select chznSearchSingle', 'multiple' => true, 'prompt' => 'Select Type'])
        ->label('<span class="is__form__label--title">Type</span>');
    ?>

       <?=
        $form->field($model, 'name', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Name',
            'maxlength' => true,
        ])->label('Name');
    ?>
     <?=
        $form->field($model, 'email', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'autocomplete' => 'off',
            'placeholder' => 'Email',
            'maxlength' => true,
        ])->label('Email');
    ?>
     <?=
        $form->field($model, 'mobile', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
            'maxlength' => 10,
            'minlength' => 10,
            'autocomplete' => 'off',
            'placeholder' => 'Mobile'
        ])->label('Mobile');
    ?>
      <?=
        $form->field($model, 'date_of_birth', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date ',
            'autocomplete' => 'off',
            'maxlength' => true, 
            'placeholder' => 'dd-mm-yyyy'
        ])->label('Date of Birth');
    ?>
      <?=
        $form->field($model, 'gender', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(SubjectExpert::getGenderDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Gender'])
        ->label('<span class="is__form__label--title">Gender</span>');
    ?>
      <?=
        $form->field($model, 'level', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(Course::getSubjectExpertCourseDropDown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Level'])
        ->label('<span class="is__form__label--title">Level</span>');
    ?>
      <?=
        $form->field($model, 'designation', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 ',
            'autocomplete' => 'off',
            'maxlength' => true, 
            'placeholder' => 'Designation'
        ])->label('Designation');
    ?>
      <?=
        $form->field($model, 'experience_year', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48  ',
            'autocomplete' => 'off',
            'maxlength' => true, 
            'placeholder' => 'Experience Year'
        ])->label('Experience Year');
    ?>
     <?=
        $form->field($model, 'aadhaar_no', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48  ',
            'autocomplete' => 'off',
            'maxlength' => true, 
            'placeholder' => 'Aadhaar No'
        ])->label('Aadhaar No');
    ?>


    <div class="col-md-6 col-sm-6 col-xs-6">
        <div>&nbsp;</div>
        <label class="control-label">Is Retired ? </label>
        <input type="checkbox" value="is_retired" id="is_retired" <?= !empty($model->retirement_date) ? 'checked' : '' ;?> class="" >
    </div>
    <div class="clear"></div>
    <div class="col-md-6 col-sm-6 col-xs-6 retiredDate" style="display:<?= !empty($model->retirement_date) ? 'block;' : 'none;' ;?>">
    <?=
        $form->field($model, 'retirement_date', [
            'options' => ['class' => ''],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48 from__date ',
            'autocomplete' => 'off',
            'maxlength' => true, 
            'placeholder' => 'dd-mm-yyyy'
        ])->label('Retirement Date  ');
    ?>
        
    </div>
</div>
<div class="adm-c-sectionHeader design4">
        <div class="adm-c-sectionHeader__container">
            <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Address</div>
            </div>
        </div>
 </div>
<br>
 <div class="adm-c-sectionHeader design4">
        <div class="adm-c-sectionHeader__container">
            <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Permanent Address</div>
            </div>
        </div>
    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
    <?=
        $form->field($model, 'address1', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48  ',
            'autocomplete' => 'off',
            'maxlength' => true, 
            'placeholder' => 'House/Door/Flat No'
        ]) ->label('<span class="is__form__label--title">House/Door/Flat No</span>
        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
    ?>
        
        <?=
        $form->field($model, 'address2', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48  ',
            'autocomplete' => 'off',
            'maxlength' => true, 
            'placeholder' => 'Street/Locality/Area Name'
        ]) ->label('<span class="is__form__label--title">Street/Locality/Area Name</span>
        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
    ?>
          <?=
        $form->field($model, 'address3', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48  ',
            'autocomplete' => 'off',
            'maxlength' => true, 
            'placeholder' => 'Village/Ward No/Landmark'
        ]) ->label('<span class="is__form__label--title">Village/Ward No/Landmark</span>
        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
    ?>
     <?=
        $form->field($model, 'country_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(\common\models\location\Country::getCountryDropdown([
            'isPermanent' => 1
        ]), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Country'])
        ->label('<span class="is__form__label--title">Country</span>');
    ?>
      <?=
        $form->field($model, 'state_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(\common\models\location\State::getStateDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select State'])
        ->label('<span class="is__form__label--title">State/UT</span>');
    ?>
     <?=
        $form->field($model, 'district_code', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])   ->dropDownList(\common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select District'])
        ->label('<span class="is__form__label--title">District</span>');
    ?>
 <?=
        $form->field($model, 'pincode', [
            'options' => ['class' => 'form-grider cop-form design1'],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48  ',
            'autocomplete' => 'off',
            'maxlength' => 6, 
            'placeholder' => 'Pincode'
        ])  ->label('<span class="is__form__label--title">Pincode</span>
        <span class="is__form__label--info" data-toggle="tooltip" title="Enter a valid pincode of 6 digits as per State"><i class="fa fa-question-circle-o"></i></span>');
    ?>
     </div>                                                     
 </div>
<div class="adm-c-sectionHeader design4">
 <div class="adm-c-sectionHeader__container">
         <div class="adm-c-sectionHeader__label">
            <div class="adm-c-sectionHeader__label__title fs16__medium">  Correspondance Address</div>
        </div>
         <label>
            <input class="sqare permission-checkbox" id="same_as_permanent" name="SubjectExpertForm[same_as_permanent]" value="1" type="checkbox" <?=(($model->same_as_permanent == 1) ? 'checked' : '')?>>
            <span for="RememberMe">Same as Permanent Address</span>
        </label>
     </div>
 </div>
  <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
        <?=
        $form->field($model, 'cores_address1', [
            'options' => ['class' => 'form-grider cop-form design1' . $disbled],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48  ',
            'autocomplete' => 'off',
            'maxlength' => 6, 
            'placeholder' => 'House/Door/Flat No'
        ])  ->label('<span class="is__form__label--title">House/Door/Flat No</span>
        <span class="is__form__label--info" data-toggle="tooltip" title="Enter a valid pincode of 6 digits as per State"><i class="fa fa-question-circle-o"></i></span>');
    ?>

  <?=
        $form->field($model, 'cores_address2', [
            'options' => ['class' => 'form-grider cop-form design1' . $disbled],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48  ',
            'autocomplete' => 'off',
            'maxlength' => 6, 
            'placeholder' => 'Street'
        ]) ->label('<span class="is__form__label--title">Street/Locality/Area Name</span>
        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
    ?>

   <?=
        $form->field($model, 'cores_address3', [
            'options' => ['class' => 'form-grider cop-form design1'. $disbled],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48  ',
            'autocomplete' => 'off',
            'maxlength' => 6, 
            'placeholder' => 'Street'
        ]) ->label('<span class="is__form__label--title">Village/Ward No/Landmark</span>
        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
    ?>
      <?=
        $form->field($model, 'cores_country_code', [
            'options' => ['class' => 'form-grider cop-form design1'. $disbled],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])    ->dropDownList(\common\models\location\Country::getCountryDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Country'])
        ->label('<span class="is__form__label--title">Country</span>');
    ?>
       <?=
        $form->field($model, 'cores_state_code', [
            'options' => ['class' => 'form-grider cop-form design1'. $disbled],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])    ->dropDownList(\common\models\location\State::getStateDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select State/UT'])
        ->label('<span class="is__form__label--title">State/UT</span>');
    ?>
      <?=
        $form->field($model, 'cores_district_code', [
            'options' => ['class' => 'form-grider cop-form design1'. $disbled],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
        ])  ->dropDownList(\common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select District'])
        ->label('<span class="is__form__label--title">District</span>');
    ?>
    

   <?=
        $form->field($model, 'cores_pincode', [
            'options' => ['class' => 'form-grider cop-form design1'. $disbled],
            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
            'errorOptions' => ['class' => ' cop-form--help-block'],
            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
        ])->textInput([
            'autofocus' => true,
            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48  ',
            'autocomplete' => 'off',
            'maxlength' => 6, 
            'placeholder' => 'Pincode'
        ])  ->label('<span class="is__form__label--title">Pincode</span>
        <span class="is__form__label--info" data-toggle="tooltip" title="Enter a valid pincode of 6 digits as per State"><i class="fa fa-question-circle-o"></i></span>');
    ?>
 

      <?= $form->field($model, 'same_as_permanent')->hiddenInput()->label(false); ?>
      </div>
       
      <div class="action-button">
            <div class="adm-c-button">
            <a href="<?= Url::toRoute(['subject-expert/index']) ?>" class="btn btn-primary adm-u-pad10_30 theme-button ml-3 text-white mb-3">Cancel</a>
                <?= Html::submitButton('Next', ['class' => 'btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary pull-right', 'name' => 'button']) ?>                
            </div>
        </diV>
         
                                                                                                                                                       
          
        </div>

<?php ActiveForm::end(); ?>
