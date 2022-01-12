<?php

use common\models\SubjectExpert;
use common\models\location\Country;
use common\models\Course;
use common\models\location\District;
use common\models\location\State;
use common\models\Subject;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->registerJs('SubjectExpertController.createUpdate();');
$subjectList = [];
if(!empty($model->level)){
    $subjectList = Subject::getAllSubjectDropdown(['courseCode' => $model->level]);
}
$form = ActiveForm::begin([
                'id' => 'SubjectExpertForm',
                'options' => [
                    'class' => 'widget__wrapper-searchFilter',
                    'autocomplete' => 'off'
                ],            
            ]);

?>
<div class="container">
      <div class="row">
        <div class="col-12">
            <?= $this->render('_tabs.php', ['model' => $model, 'basicDetail' => 1]) ?> 
            <div id="consentMessage" class="is__section-head">
                <h2 class="g-elem_28__head">You are registering for SubjectExpert</h2>
            </div>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title">Basic Details</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion" data-validate-otp ="<?= !empty($project['is_mobile_email_verification']) ? 1 : 0 ?>"  data-time="<?= common\models\OtpLogs::VALIDATION_TIME?>">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">                                        
                                        <div class="col-12 col-md-4">
                                            <?=
                                                $form->field($model, 'type', [
                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                    'options' => ['class' => 'form-group '],
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(SubjectExpert::getTypeDrodown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Applying For', 'multiple' => true])
                                                ->label('<span class="is__form__label--title">Applying For ?</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                $form->field($model, 'name', [
                                                    'template' => "{label}\n {input}\n{hint}\n{error}",
                                                    'options' => ['class' => 'form-group ' . $disableClass],
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field text-uppercase', 'placeholder' => 'Name'])
                                                    ->label('<span class="is__form__label--title">Name</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                $form->field($model, 'date_of_birth', [
                                                        'options' => ['class' => 'form-group ' . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'date_of_birth form-control is__form__field', 'placeholder' => 'yyyy-mm-dd'])
                                                    ->label('<span class="is__form__label--title">Date of Birth</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'gender', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group ' . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(SubjectExpert::getGenderDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Gender'])
                                                    ->label('<span class="is__form__label--title">Gender</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                $form->field($model, 'level', [
                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                    'options' => ['class' => 'form-group ' . $disableClass],
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(Course::getSubjectExpertCourseDropDown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Level'])
                                                ->label('<span class="is__form__label--title">Level</span>');
                                            ?>
                                        </div>
                                        <!-- <div class="col-12 col-md-4">
                                            <?=
                                                $form->field($model, 'subject_code', [
                                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                    'options' => ['class' => 'form-group ' . $disableClass],
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                ->dropDownList(Subject::getSubjectDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Subjects', 'multiple' => true])
                                                ->label('<span class="is__form__label--title">Subjects</span>');
                                            ?>
                                        </div> -->
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'mobile', [
                                                        'options' => ['class' => 'form-group ' . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Mobile Number'])
                                                    ->label('<span class="is__form__label--title">Mobile Number</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="You can register only three times with a single mobile no."><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'email', [
                                                        'options' => ['class' => 'form-group ' . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Email'])
                                                    ->label('<span class="is__form__label--title">Email id</span>
                                                <span class="is__form__label--info" data-toggle="tooltip" title="Email should be a valid email and unique. It would be used for further updates"><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'designation', [
                                                        'options' => ['class' => 'form-group ' . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Designation'])
                                                    ->label('<span class="is__form__label--title">Designation</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'experience_year', [
                                                        'options' => ['class' => 'form-group ' . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Years of Experience'])
                                                    ->label('<span class="is__form__label--title">Years of Experience</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'aadhaar_no', [
                                                        'options' => ['class' => 'form-group ' . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Aadhar Number'])
                                                    ->label('<span class="is__form__label--title">Aadhar Number</span>');
                                            ?>
                                        </div>
                                        <div class="col-sm-12 col-md-4">
                                            <div>&nbsp;</div>
                                            <label class="control-label">Is Retired ? </label>
                                            <input type="checkbox" value="is_retired" id="is_retired" <?= !empty($model->retirement_date) ? 'checked' : '' ;?> class="" >
                                        </div>   
                                        <div class="col-sm-12 col-md-4 retiredDate" style="display:<?= !empty($model->retirement_date) ? 'block;' : 'none;' ;?>">
                                                
                                                <?=
                                                    $form->field($model, 'retirement_date', [
                                                        'options' => ['class' => 'form-group ' . $disableClass],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__with-info']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field extension__date', 'placeholder' => 'Retirement Date'])
                                                    ->label('<span class="is__form__label--title">Retirement Date</span>');
                                                ?>
                                        </div>
                                        <?php if (!$model->email_verified || !$model->mobile_verified) { ?>
                                            <div class="row vocalBtnAdjust">
                                                <div class="col-12">
                                                    <?= Html::button('Generate OTP', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'GenerateOTP']) ?>
                                                    <div class="clearfix"></div>
                                                </div>
                                            </div>  
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>             
                    </div>
                    <div class="card">
                            <div class="card-header is__accordion__header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button id="addressBlock" class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                                        <span class="is__accordion__header--icon"><i class="fa fa-address-card-o"></i></span>
                                        <span class="is__accordion__header--title">Address</span>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                <div class="card-body">
                                    <div class="is__form white--bg">                                        
                                        <div class="row">
                                            <div class="col-12 col-md-6">
                                                <div class="is__form__sub-head">
                                                    <div class="is__form__sub-head--title">Permanent Address</div>
                                                </div>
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
                                                                        ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT'])
                                                                ->label('<span class="is__form__label--title">State/UT</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'state_code', [
                                                                    'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList(\common\models\location\State::getStateDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District'])
                                                                ->label('<span class="is__form__label--title">District</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'district_code', [
                                                                    'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList(\common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District'])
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
                                            <div class="col-12 col-md-6">
                                                <div class="is__form__sub-head">
                                                    <div class="is__form__sub-head--title">Correspondence Address</div>
                                                        <div class="is__form__sub-head--optionSet">
                                                        <div class="c-formhead">
                                                            <h2>Correspondence Address  <label for="same_as_permanent" style="float:right;">
                                                            <input type="checkbox" id="same_as_permanent" class="sqare permission-checkbox" name="SubjectExpertForm[same_as_permanent]" value="1" <?= ($model->same_as_permanent) ? "checked" : "" ?>>same as permanent</label>
                                                            </h2></div> 
                                                            <!-- <div class="checkbox pull-left field-RememberMe">                                                                
                                                                <label>
                                                                    <input id="same_as_permanent_address" name="SubjectExpertForm[same_as_permanent]" value="1" type="checkbox">
                                                                    <span for="RememberMe">Same as Permanent Address</span>
                                                                </label>
                                                            </div> -->
                                                        </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'cores_address1', [
                                                                    'options' => ['class' => 'form-group ' . $disableClass],
                                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'House/Door/Flat No'])
                                                                ->label('<span class="is__form__label--title">House/Door/Flat No</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'cores_address2', [
                                                                    'options' => ['class' => 'form-group ' . $disableClass],
                                                                    'labelOptions' => ['class' => 'is__form__label']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Street'])
                                                                ->label('<span class="is__form__label--title">Street/Locality/Area Name</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'cores_address3', [
                                                                    'options' => ['class' => 'form-group ' . $disableClass],
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Village/Ward No/Landmark'])
                                                                ->label('<span class="is__form__label--title">Village/Ward No/Landmark</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">                                                        
                                                        <?=
                                                                $form->field($model, 'cores_country_code', [
                                                                    'options' => ['class' => 'form-group ' . $disableClass],
                                                                    'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList(\common\models\location\Country::getCountryDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT'])
                                                                ->label('<span class="is__form__label--title">State/UT</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">                                                        
                                                        <?=
                                                                $form->field($model, 'cores_state_code', [
                                                                    'options' => ['class' => 'form-group ' . $disableClass],
                                                                    'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList(\common\models\location\State::getStateDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT'])
                                                                ->label('<span class="is__form__label--title">State/UT</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">                                                       
                                                        <?=
                                                                $form->field($model, 'cores_district_code', [
                                                                    'options' => ['class' => 'form-group ' . $disableClass],
                                                                    'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                                ->dropDownList(\common\models\location\District::getDistrictDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District'])
                                                                ->label('<span class="is__form__label--title">District</span>');
                                                        ?>
                                                    </div>
                                                    <div class="col-12 col-md-12">
                                                        <?=
                                                                $form->field($model, 'cores_pincode', [
                                                                    'options' => ['class' => 'form-group ' . $disableClass],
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
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                    <div class="is__accordion__paging white--bg">
                        <?= Html::a('Previous', ['index'], ['class' => 'is__accordion__paging--prev ' . $disableClass, 'name' => 'button']) ?>
                        <?= Html::submitButton('Next', ['class' => 'is__accordion__paging--next active', 'id' => 'basicSubmitButton']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>