<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\CenterRegistration;

$category = CenterRegistration::getCategory();
$specialCategory = CenterRegistration::getType();

$schoolLevelArr = CenterRegistration::getLevelOfSchool();
if ($model->category == CenterRegistration::CATEGORY_VOCATIONAL) {
    $schoolLevelArr = CenterRegistration::getLevelOfSchoolForVoactional();
}
if ($model->category == CenterRegistration::CATEGORY_OBE) {
    unset($specialCategory[CenterRegistration::TYPE_IS_NEPIA]);
    $schoolLevelArr = CenterRegistration::getLevelOfSchoolForOBE();
}
?>
<?php
$form = ActiveForm::begin([
            'id' => 'AccreditationForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data'
            ],
        ]);
?>
<div class="col-12">
    <div id="" class="is__section-head">
        You are registering for <?= isset($category[$model->category]) ? $category[$model->category] : '' ?> <?= isset($specialCategory[$model->special_category]) ? $specialCategory[$model->special_category] : '' ?>
    </div>
    <div class="is__form white--bg is__form-designTwo">
        <div class="row">
            <div class="col-12">
                <div id="" class="is__section-head d2">
                    Basic Details
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'category', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group disabled' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList($category, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Category'])
                        ->label('<span class="is__form__label--title">Select Category</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'special_category', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group disabled' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList($specialCategory, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Type'])
                        ->label('<span class="is__form__label--title">Type</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'school_level', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList($schoolLevelArr, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Level'])
                        ->label('<span class="is__form__label--title">Level of school</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'medium', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(\common\models\Medium::getStudyMediumDropdown(), ['class' => 'chzn-multi chznSearchSingle', 'multiple' => 'multiple'])
                        ->label('<span class="is__form__label--title">Study Medium</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'gender', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(CenterRegistration::getGender(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Gender'])
                        ->label('<span class="is__form__label--title">Select Gender</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'is_science', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                        ->label('<span class="is__form__label--title">With Science</span>');
                ?>
            </div>
            <!-- If NEPIA, specify the Command Centre -->
            <div class="col-12 col-md-4 command_id <?= ($model->special_category == CenterRegistration::TYPE_IS_NEPIA) ? '' : 'd-none' ?>">
                <?=
                        $form->field($model, 'command_id', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(CenterRegistration::getCommandId(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                        ->label('<span class="is__form__label--title">Specify the Command Centre</span>');
                ?>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div id="" class="is__section-head d2">
                    School Details
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-12">
                <div class="row">
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'name', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-alphabet'])
                                ->label('<span class="is__form__label--title">Name of the School</span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'principal_name', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-alphabet'])
                                ->label('<span class="is__form__label--title">Name of the Principal (as coordinator)</span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'viceprincipal_name', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                                ->label('<span class="is__form__label--title">Name of the Vice Principal (as coordinator)</span>
                                            <span class="is__form__label--info" data-toggle="tooltip" title="In case the Principal is not available"><i class="fa fa-question-circle-o"></i></span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'coordinator_name', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-alphabet'])
                                ->label('<span class="is__form__label--title">Name of the Second signatory (Vice Principal/PGT)</span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'std_code', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => 5, 'class' => 'form-control is__form__field only-number'])
                                ->label('<span class="is__form__label--title">STD Code</span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'phone_no', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => 7, 'class' => 'form-control is__form__field only-number'])
                                ->label('<span class="is__form__label--title">Phone Number (School)</span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'mobile_no', [
                                    'options' => ['class' => 'form-group ' . $disableClass],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['minlength' => 10, 'maxlength' => 10, 'class' => 'form-control is__form__field only-number', 'placeholder' => 'Mobile Number'])
                                ->label('<span class="is__form__label--title">Mobile Number</span>
                                            <span class="is__form__label--info" data-toggle="tooltip" title="You can register only three times with a single mobile no."><i class="fa fa-question-circle-o"></i></span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'lat', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number', 'placeholder' => 'Latitude'])
                                ->label('Latitude');
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="row">
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'address1', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                                ->label('House/Flat No');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'address2', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                                ->label('Village / City / Town');
                        ?>
                    </div>
                    <div class="col-12">
                        <?=
                                $form->field($model, 'country_code', [
                                    'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                    'options' => ['class' => 'form-group'],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->dropDownList(\common\models\location\Country::getCountryDropdown([
                                            'isStudyCenterState' => 1
                                        ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Country'])
                                ->label('<span class="is__form__label--title">Country</span>');
                        ?>
                    </div>
                    <div class="col-12">
                        <?=
                                $form->field($model, 'state_code', [
                                    'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                    'options' => ['class' => 'form-group'],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->dropDownList(\common\models\location\State::getStateDropdown([
                                            'isStudyCenterState' => 1
                                        ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT'])
                                ->label('<span class="is__form__label--title">State/UT</span>');
                        ?>
                    </div>
                    <div class="col-12">
                        <?=
                                $form->field($model, 'district_code', [
                                    'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                    'options' => ['class' => 'form-group'],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->dropDownList(\common\models\location\District::getDistrictDropdown([
                                            'isStudyCenterDistrict' => 1
                                        ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District'])
                                ->label('<span class="is__form__label--title">District</span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'pincode', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                                ->label('<span class="is__form__label--title">Pin Code</span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'email', [
                                    'options' => ['class' => 'form-group ' . $disableClass],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Email'])
                                ->label('<span class="is__form__label--title">Email</span>
                                            <span class="is__form__label--info" data-toggle="tooltip" title="You can register only one time with a single email."><i class="fa fa-question-circle-o"></i></span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'lng', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number', 'placeholder' => 'Longitude'])
                                ->label('Longitude');
                        ?>
                    </div>
                    <?php if (empty($disableClass)): ?>
                        <div id="" class="col-12">
                            <div class="is__button__container is__button__container--right mt-3">
                                <button type="text" id="GenerateOTP" class="button button--right-res-full button--small button--radius orange" data-toggle="modal" data-target="#OTPModal">Generate OTP</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?= $form->field($model, 'email_verified')->hiddenInput()->label(false); ?>
        <?= $form->field($model, 'mobile_verified')->hiddenInput()->label(false); ?>
        <div class="next-section <?= empty($disableClass) ? 'd-none' : ''; ?>">

            <div class="row">
                <div class="col-12">
                    <div class="is__button__container is__button__container--right">
                        <?php if (empty($disableClassP1) && !empty($disableClass)): ?>
                            <?= Html::submitButton('Next', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'submitButton']) ?>
                        <?php else: ?>
                            <?= Html::submitButton('Next', ['class' => 'button button--right-res-full button--small button--radius blue d-none', 'id' => 'submitButton']) ?>
                        <?php endif; ?>                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>