<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\CenterRegistration;

$category = CenterRegistration::getCategory();
$specialCategory = CenterRegistration::getType();

if ($model->category == CenterRegistration::CATEGORY_OBE) {
    unset($specialCategory[CenterRegistration::TYPE_IS_NEPIA]);
}

$disableClass = $disableClassP1 = '';
$disableClass = !empty($model->email_verified) && !empty($model->mobile_verified) ? ' disabled' : '';
$disableClassP1 = !empty($model->pay_status) ? ' disabled' : '';

$documents = [];
if (!empty($model->id)) {
    $enterRegistrationDocument = \common\models\CenterRegistrationDocument::findByCenterRegistrationId($model->id, [
                'selectCols' => [
                    'media.id AS mediaId', 'media.filename', 'media.cdn_path', 'center_registration_document.*'
                ],
                'joinMedia' => 'innerJoin',
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL]);
    if (!empty($enterRegistrationDocument)) {
        foreach ($enterRegistrationDocument as $docs) {
            $documents[] = [
                'id' => $docs['id'],
                'type' => $docs['type'],
                'mediaId' => $docs['mediaId'],
                'fileName' => $docs['filename'],
                'cdnPath' => $docs['cdn_path']
            ];
        }
    }
}

$boardList[NULL] = 'Any Other';
$boardList = yii\helpers\ArrayHelper::merge($boardList, common\models\Board::getBoardDropdown());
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
<div class="row">
    <div class="col-lg-12">
        <div class="is__steps">
            <ul>
                <li class="selected">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-files-o"></i></span>
                        <span class="is__steps--title">Basic Details</span>
                        <span class="is__steps--abbr">BD</span>
                    </a>
                </li>
                <li class="">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-map-marker"></i></span>
                        <span class="is__steps--title">School Details</span>
                        <span class="is__steps--abbr">SD</span>
                    </a>
                </li>
                <li class=" ">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-columns"></i></span>
                        <span class="is__steps--title">Other Details</span>
                        <span class="is__steps--abbr">OD</span>
                    </a>
                </li>
                <li class="">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-book"></i></span>
                        <span class="is__steps--title">Trust/Society Details</span>
                        <span class="is__steps--abbr">TSD</span>
                    </a>
                </li>
                <li class=" ">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-file"></i></span>
                        <span class="is__steps--title">Bank Details</span>
                        <span class="is__steps--abbr">BD</span>
                    </a>
                </li>
                <li class=" ">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-file"></i></span>
                        <span class="is__steps--title">Document Upload</span>
                        <span class="is__steps--abbr">DU</span>
                    </a>
                </li>
                <!--<li class="">
                    <a>
                        <span class="is__steps--icon"><i class="fa fa-eye"></i></span>
                        <span class="is__steps--title">Review</span>
                        <span class="is__steps--abbr">RV</span>
                    </a>
                </li>-->
            </ul>
        </div>
    </div>
</div>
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
                        ->dropDownList(CenterRegistration::getLevelOfSchool(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Level'])
                        ->label('<span class="is__form__label--title">Level of school</span>');
                ?>
            </div>
            <div class="col-12 col-md-4">
                <?=
                        $form->field($model, 'medium', [
                            'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                            'options' => ['class' => 'form-group ' . $disableClassP1],
                            'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                        ->dropDownList(\common\models\Medium::getStudyMediumDropdown(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Medium'])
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
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                                ->label('<span class="is__form__label--title">Name of the School</span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'principal_name', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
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
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                                ->label('<span class="is__form__label--title">Name of the Second signatory (Vice Principal/PGT)</span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'std_code', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                                ->label('<span class="is__form__label--title">STD Code</span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'phone_no', [
                                    'options' => ['class' => 'form-group ' . $disableClassP1],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                                ->label('<span class="is__form__label--title">Phone Number (School)</span>');
                        ?>
                    </div>
                    <div id="" class="col-12">
                        <?=
                                $form->field($model, 'mobile_no', [
                                    'options' => ['class' => 'form-group ' . $disableClass],
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number', 'placeholder' => 'Mobile Number'])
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
                                ->label('<span class="is__form__label--title">Latitude</span>');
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
                                ->label('<span class="is__form__label--title">House/Flat No</span>');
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
                                ->label('<span class="is__form__label--title">Longitude</span>');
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

        <div class="next-section <?= empty($disableClass) ? 'd-none' : ''; ?>">
            <div class="row">
                <div class="col-12">
                    <div id="" class="is__section-head d2">
                        Other Details
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div id="" class="is__section-subhead mb-3">
                        No. of students in the school
                    </div>
                </div>
                <div id="" class="col-12 col-md-3 secondary secondary-boys">
                    <?=
                            $form->field($model, 'sec_boys', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                            ->label('<span class="is__form__label--title">Boys (Secondary)</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-3 secondary secondary-girls">
                    <?=
                            $form->field($model, 'sec_girls', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                            ->label('<span class="is__form__label--title">Girls (Secondary)</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-3 senior-secondary senior-secondary-boys">
                    <?=
                            $form->field($model, 'srsec_boys', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                            ->label('<span class="is__form__label--title">Boys (Senior Secondary)</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-3 senior-secondary  senior-secondary-girls">
                    <?=
                            $form->field($model, 'srsec_girls', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                            ->label('<span class="is__form__label--title">Girls (Senior Secondary)</span>');
                    ?>
                </div>
                <div class="col-12">
                    <div id="" class="is__section-subhead mb-3">
                        No. of classroom in the school
                    </div>
                </div>
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'classroom', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                            ->label('<span class="is__form__label--title">No. of Classrooms</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'hall', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                            ->label('<span class="is__form__label--title">No. of Halls</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'computers', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                            ->label('<span class="is__form__label--title">No. of Computers</span>');
                    ?>
                </div>
                <div class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'is_library', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Library'])
                            ->label('<span class="is__form__label--title">Library</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-4 library_book <?= ($model->is_library == \common\models\caching\ModelCache::IS_ACTIVE_YES) ? '' : 'd-none' ?>">
                    <?=
                            $form->field($model, 'library_book', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                            ->label('<span class="is__form__label--title">Library Book</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'pgt_tch', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                            ->label('<span class="is__form__label--title">No. of Teachers (PGT)</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'tgt_tch', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field only-number'])
                            ->label('<span class="is__form__label--title">No. of Teachers (TGT)</span>');
                    ?>
                </div>
                <div class="col-12">
                    <div id="" class="is__section-subhead mb-3">
                        Details of Laboratories
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'composite_lab', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                            ->label('<span class="is__form__label--title">Composite Lab</span>');
                    ?>
                </div>
                <div class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'physics_lab', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                            ->label('<span class="is__form__label--title">Physics Lab</span>');
                    ?>
                </div>
                <div class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'chemistry_lab', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                            ->label('<span class="is__form__label--title">Chemistry Lab</span>');
                    ?>
                </div>
                <div class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'biology_lab', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                            ->label('<span class="is__form__label--title">Biology Lab</span>');
                    ?>
                </div>
                <div class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'math_lab', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                            ->label('<span class="is__form__label--title">Math Lab</span>');
                    ?>
                </div>
                <div class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'home_science_lab', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                            ->label('<span class="is__form__label--title">Home Science Lab</span>');
                    ?>
                </div>
                <div class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'computer_lab', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList(CenterRegistration::getSelectOption(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                            ->label('<span class="is__form__label--title">Computer Lab</span>');
                    ?>
                </div>

            </div>
            <div class="row">
                <div class="col-12">
                    <div id="" class="is__section-head d2">
                        Trust/Society Details
                    </div>
                </div>
            </div>
            <div class="row">
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'management_name', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                            ->label('<span class="is__form__label--title">Name of Trust/Society</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-8">
                    <?=
                            $form->field($model, 'management_address', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                            ->label('<span class="is__form__label--title">Address of Trust/Society</span>');
                    ?>
                </div>
                <div class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'registration_year', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList($model->getYear(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Year'])
                            ->label('<span class="is__form__label--title">Year of Registration</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'registration_no', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                            ->label('<span class="is__form__label--title">Registration No.</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'registration_period', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                            ->label('<span class="is__form__label--title">Period of Registration</span>');
                    ?>
                </div>
                <div class="col-12">
                    <div id="" class="is__section-subhead mb-3">
                        Affiliation Details
                    </div>
                </div> 
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'affiliation_board_code', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList($boardList, ['class' => 'chzn-search chznSearchSingle'])
                            ->label('<span class="is__form__label--title">Name of the Board with which affiliated</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-4 other-board <?= (empty($model->affiliation_board_code)) ? '' : 'd-none' ?>">
                    <?=
                            $form->field($model, 'other_board_name', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Other Board Name'])
                            ->label('<span class="is__form__label--title">Other Board Name</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'affiliation_no', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                            ->label('<span class="is__form__label--title">Affiliation No</span>');
                    ?>
                </div>
                <div class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'affiliation_year', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList($model->getYear(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Year'])
                            ->label('<span class="is__form__label--title">Year of Affiliation</span>');
                    ?>
                </div>
                <div class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'affiliation_level', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList(CenterRegistration::getAffiliationLevel(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                            ->label('<span class="is__form__label--title">Level up to which Affiliated</span>');
                    ?>
                </div>
                <div class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'affiliation_type', [
                                'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                            ->dropDownList(CenterRegistration::getAffiliationType(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Option'])
                            ->label('<span class="is__form__label--title">Is the affiliation permanent or temporary?</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-4 affiliation_period <?= ($model->affiliation_type == common\models\CenterRegistration::AFFILIATION_TYPE_SENIOR_Temporary) ? '' : 'd-none' ?>">
                    <?=
                            $form->field($model, 'affiliation_period', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                            ->label('<span class="is__form__label--title">If the affiliation is temporary, up to what period?</span>');
                    ?>
                </div>

            </div>

            <div class="row">
                <div class="col-12">
                    <div id="" class="is__section-head d2">
                        Bank Details
                    </div>
                </div>
            </div>

            <div class="row">
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'bank_account_holder_name', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                            ->label('<span class="is__form__label--title">Bank Account Holder Name</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'bank_name', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                            ->label('<span class="is__form__label--title">Bank Name</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'bank_account_number', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                            ->label('<span class="is__form__label--title">Bank Account Number</span>');
                    ?>
                </div>
                <div id="" class="col-12 col-md-4">
                    <?=
                            $form->field($model, 'ifsc_code', [
                                'options' => ['class' => 'form-group ' . $disableClassP1],
                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                            ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field'])
                            ->label('<span class="is__form__label--title">IFSC Code</span>');
                    ?>
                </div>
                <div class="col-12">
                    <p>The Bank details will not be shared with anyone and will be kept in the encrypted form.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div id="" class="is__section-head d2">
                        Upload Documents
                    </div>
                </div>
            </div>

            <div class="document--section" data-center-registration-guid="<?= $model->guid ?>">
                <div class="row">
                    <div class="col-md-4 col-12">
                        <div class="form-group">
                            <label>Document Type</label>
                            <select class="chzn-search chznSearchSingle document-type">
                                <option value=""> Select Document Type </option>
                                <?php foreach (\common\models\CenterRegistrationDocument::getTypeDropdown() as $id => $name): ?>
                                    <option value="<?= $id ?>"> <?= $name ?> </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="form-group field-registrationform- required">
                            <label>&nbsp;&nbsp;</label>
                            <div class="custom-upload">
                                <input type="text" class="form-control is__form__field inputUploadDoc" placeholder="Upload your file" name="Upload your file"><label>
                                    <span class="custom-upload--button" data-cls="regDynamicDocs">
                                        <i class="fa fa-upload"></i> Browse…<input type="hidden" name="file" value="">
                                        <input type="file"  class="d-none upload docFileUpload" accept="image/x-png,image/jpeg" name="file" >
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <button type="submit" class="button button--small button--radius blue uploadFile" style="margin-top:20px;">Upload</button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-12">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Preview Document</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="addedDocuments">
                                <?php if (!empty($documents)): ?>
                                    <?php foreach ($documents as $uploadedDocument): ?>
                                        <tr>
                                            <td><?= \common\models\CenterRegistrationDocument::getTypeName($uploadedDocument['type']) ?></td>
                                            <td><a href="<?= Yii::$app->amazons3->getPrivateMediaUrl($uploadedDocument['cdnPath']) ?>" target="_blank"><img height="50" width="50" class="img-doc" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($uploadedDocument['cdnPath']) ?>"/></a></td>
                                            <td><a href="javascript:;" class="deleteDocs" data-id="<?= $uploadedDocument['id'] ?>" style="color:red;" title="Remove Document"><i class="fa fa-close"></i></a></td>
                                        </tr> 
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                <tr class="noDocData" style="<?= count($documents) > 0 ? 'display:none;' : '' ?>">
                                    <td colspan="3"><p class="text-center">No documents uploaded yet.</p></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php if (empty($disableClassP1)): ?>
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <div class="checkbox pull-left">
                                <label>
                                    <input id="accept" name="accept" value="1" type="checkbox">
                                    <span for="">I hereby declare that the details furnished above are true and correct to the best of my knowledge</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <?= $form->field($model, 'email_verified')->hiddenInput()->label(false); ?>
            <?= $form->field($model, 'mobile_verified')->hiddenInput()->label(false); ?>
            <div class="row">
                <div class="col-12">
                    <div class="is__button__container is__button__container--right">
                        <button type="button" id="state-reset" class="button button--right-res-full button--small button--radius blue" name="button">Reset</button>
                        <?php if (empty($disableClassP1) && !empty($disableClass)): ?>
                            <?= Html::submitButton('Submit', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'submitButton']) ?>
                        <?php else: ?>
                            <?= Html::submitButton('Submit', ['class' => 'button button--right-res-full button--small button--radius blue d-none', 'id' => 'submitButton']) ?>
                        <?php endif; ?>                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>