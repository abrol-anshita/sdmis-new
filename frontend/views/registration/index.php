<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Stream;
use common\models\Block;
use common\models\Student;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
$countryDropDownList = \common\models\location\Country::getCountryDropdown();
if(!empty($token) && !empty($countryCode)){
    $countryDropDownList = [
        $countryCode => $countryDropDownList[$countryCode]
    ];
}
$courseDropdown =   \common\models\Course::getCourseDropdown();
//if(!empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_SSSLSG ){
//    $courseDropdown =  \common\models\Course::getProjectCourseDropdown();
//} else{
//  $courseDropdown =   \common\models\Course::getCourseDropdown();
//}

//echo components\Helper::buildUrl("registration/index", ['token' => $token]);exit;
$getParams = Yii::$app->request->get();
$getParams['token'] = $token;
if(!empty($getParams) && isset($getParams['special_category']) && $getParams['special_category'] == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY ){
    //$courseDropdown =  array(common\models\Course::SECONDARY => 'Secondary', common\models\Course::SENIOR_SECONDARY => 'Senior Secondary');
     $courseDropdown =  array(common\models\Course::SENIOR_SECONDARY => 'Senior Secondary');
} 
?>
<?php
$form = ActiveForm::begin([
            'id' => 'StateSelection',
            'action' => components\Helper::buildUrl("registration/index", $getParams),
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
            $this->render('partials/_tabs.php', [
                'filled_state' => NULL
            ])
            ?>
            <?php
             $identityTypes = \frontend\models\RegistrationForm::getIdentityType();
            if(!empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_TEJASVINI):
                $identityTypes = \frontend\models\RegistrationForm::getTejaswiniIdentityType();
            endif;
             if(!empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_CORRECTION_HOME):
                $identityTypes = \frontend\models\RegistrationForm::getCCIIdentityType();
            endif;
            if(!empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE):
                $identityTypes = \frontend\models\RegistrationForm::getAgniveerIdAirForceType();
            endif;
            if(!empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY):
                $identityTypes = \frontend\models\RegistrationForm::getAgniveerIdArmyType();
            endif;
            if(!empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY):
                $identityTypes = \frontend\models\RegistrationForm::getAgniveerIdNavyType();
            endif;
            ?>
            <div id="consentMessage" class="is__section-head">
                You are registering for  <?= $model->stream_code <= Stream::STREAM_2CODE ? "Stream {$model->stream_code}" : '' ?>
                <?= $model->stream_code > Stream::STREAM_2CODE ? 'On Demand' : '' ?>
                <?= !empty($model->block_code) ? Block::getNameByCode($model->block_code) : '' ?>
                <?php echo "-". $academic_year_code;?> 
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_NEPIA ? ' under NEPIA registration programme' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_JAIL ? ' under JAIL inmates registration programme' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_SPQEM ? ' under SPQEM registration programme' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_ITI ? ' under ITI registration programme' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_SSSLSG ? ' under SSSLSG registration programme' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_TEJASVINI ? ' under Tejaswini Registration Program' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE ? ' under Airforce Registration Program' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY ? ' under Army Registration Program' : '' ?>
                <?= !empty($model->is_special_category) && $model->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY ? ' under Navy Registration Program' : '' ?>
            </div>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-map-marker"></i></span>
                                    <span class="is__accordion__header--title">Please Choose the following</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <?php if(in_array($model->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE])  && !empty($token)): ?>
                                            <div class="col-12 col-md-4">
                                                <?=
                                                        $form->field($model, 'study_center_country', [
                                                            'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                        ->dropDownList($countryDropDownList, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Country']
                                                        )->label('<span class="is__form__label--title">Country</span>');
                                                ?>
                                            </div>
                                        <?php endif;?>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'state_code', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\location\State::getStateDropdown([
                                                                'isPermanent' => 1
                                                            ]), ['class' => 'chzn-search chznSearchSingle js-state', 'prompt' => 'Select State/UT']
                                                    )->label('<span class="is__form__label--title">State/UT</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'identity_type', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($identityTypes, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Identity Type']
                                                    )->label('<span class="is__form__label--title">Identity Type</span>');
                                            ?>
                                        </div>
                                        <?php  if(isset($getParams['special_category']) && ($getParams['special_category'] == Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY)){ ?>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'trade_id', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::AGNIVEER_NAVY), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Stream/Trade']
                                                    )->label('<span class="is__form__label--title">Stream/Trade</span>');
                                            ?>
                                        </div>
                                         <?php   }  ?>
                                         <?php  if(isset($getParams['special_category']) && ($getParams['special_category'] == Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE)){ ?>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'trade_id', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\ListType::getListTypeDropdown(\common\models\ListType::AGNIVEER_AIRFORCE), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Stream/Trade']
                                                    )->label('<span class="is__form__label--title">Stream/Trade</span>');
                                            ?>
                                        </div>
                                   <?php   }  ?>
                                        <div id="other-identity-name" class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'other_identity_name', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['class' => 'form-control is__form__field'])
                                                    ->label('<span class="is__form__label--title">Other Identity Document Name</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'identity_no', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['class' => 'form-control is__form__field'])
                                                    ->label('<span class="is__form__label--title">Identity No</span>');
                                            ?>
                                        </div>
                                        <div id="existing__learner" class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'existing_learner', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\frontend\models\RegistrationForm::getYesNo(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select']
                                                    )->label('<span class="is__form__label--title">Are You an Existing NIOS Learner</span>');
                                            ?>
                                        </div>
                                        <div id="enrolment__no" class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'enrolment_no', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['class' => 'form-control is__form__field'])
                                                    ->label('<span class="is__form__label--title">Enrolment No</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <?=
                                                    $form->field($model, 'course_code', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($courseDropdown, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Course']
                                                    )->label('<span class="is__form__label--title">Course Applying For</span>');
                                            ?>
                                        </div>
                                        <?php if ($model->is_special_category == Student::SPECIAL_CATEGORY_NEPIA) { ?>
                                            <div class="col-12 col-md-4">
                                                <?=
                                                        $form->field($model, 'command_id', [
                                                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                        ->dropDownList(\frontend\models\RegistrationForm::getCommandCenter(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Command']
                                                        )->label('<span class="is__form__label--title">Command Name</span>');
                                                ?>
                                            </div>
                                        <?php } ?>
                                        <?= $form->field($model, 'stream_code')->hiddenInput()->label(false); ?>
                                        <?= $form->field($model, 'is_special_category')->hiddenInput()->label(false); ?>
                                    </div>
                                    <div class="row">
                                        <div class="col-12"> 
                                            <div class="is__button__container is__button__container--right">
                                                <?= Html::button('Reset', ['class' => 'button button--right-res-full button--small button--radius blue', 'name' => 'button', 'id' => 'state-reset']) ?>
                                                <?= Html::submitButton('Submit', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'stateButton']) ?>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="page__head mt-5">
                                        <h4>Instructions:</h4>
                                        <div class="page__head-detail">
                                            <p>Your admission can be rejected even at later stage if:</p>
                                        </div> 
                                    </div> 
                                    <div class="data--table">
                                        <table class="table table-bordered table-responsive"> 
                                            <tbody>
                                                <tr>
                                                    <td><strong>1</strong></td>  
                                                    <td>In case required supporting documents are missing.</td> 
                                                </tr> 
                                                <tr>
                                                    <td><strong>2</strong></td>  
                                                    <td>In case false documents or incomplete information or wrong information is submitted.</td> 
                                                </tr> 
                                                <tr>
                                                    <td><strong>3</strong></td>  
                                                    <td>In case a candidate conceals/hides the requisite information.</td> 
                                                </tr> 
                                                <tr>
                                                    <td><strong>4</strong></td>  
                                                    <td>In case required educational qualifications or the minimum age criterion is not fulfilled.</td> 
                                                </tr> 
                                                <tr>
                                                    <td><strong>5</strong></td>  
                                                    <td>In case the Secondary examination is not passed from a recognised Board.</td> 
                                                </tr> 
                                                <tr>
                                                    <td><strong>Note:</strong></td>  
                                                    <td> Admission once cancelled will not be re-considered. Fee will not be refunded in such cases.</td>                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
