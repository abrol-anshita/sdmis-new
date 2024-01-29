<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');

$studentModel = Yii::$app->student->identity;
$existStudyCentre = \common\models\StudentStudyCenter::findByStudentId($studentModel->id, [
    'existOnly' => true
]);
$studyCenterGuid = "";
if (!empty($token)) {
    $user = \common\models\User::findByToken($token);
    if (!empty($user)) {
        $connection = \common\models\UserConnection::findByUserId($user['id'], ['notNullstudyCenterId' => true]);
        if (!empty($connection)) {
            $studyCenter = common\models\StudyCenter::findById($connection['study_center_id']);
            $model->study_center_state = $studyCenter['state_code'];
            $model->study_center_district = $studyCenter['district_code'];
            $studyCenterGuid = $studyCenter['guid'];
        }
    }
}

$specialCategories = [\common\models\Student::SPECIAL_CATEGORY_NEPIA,
                       \common\models\Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY,
                       \common\models\Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY,
                        \common\models\Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE]
?>
<?php
$form = ActiveForm::begin([
            'id' => 'StudyCenterForm',
            'action' => components\Helper::buildUrl("registration/study-center", ['token' => $token]),
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?= $this->render('partials/_tabs.php', ['studyCenter' => 1]) ?>
            <div class="is__section-head">Online Registration Form For Stream <?= $studentModel->stream_code ?> | 
            <?= \common\models\Course::getNameByCode($studentModel->course_code) ?></div>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-map-marker"></i></span>
                                    <span class="is__accordion__header--title">Study Center Preference</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <?php if(!in_array($studentModel->is_special_category, $specialCategories)){ ?>
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="is__form__sub-head">
                                                    <div class="is__form__sub-head--title">
                                                        These study centres are displayed as per your correspondence address.<br>
                                                        You can change the district to get a different set of study centres to select from.
                                                    </div>
                                                    <?php if($existStudyCentre): ?>
                                                        <a href="javascript:;" data-guid ="<?= $studentModel->guid ?>" class="btn btn-danger white--color btn-sm delete-ai">Delete Study Centres</a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-md-4">
                                                <?=
                                                        $form->field($model, 'study_center_country', [
                                                            'options' => ['class' => 'form-group disabled'],
                                                            'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(\common\models\location\Country::getCountryDropdown(), ['class' => 'chzn-search chznSearchSingle showStudyCenter', 'prompt' => 'Select Country'])
                                                        ->label('<span class="is__form__label--title">Country</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <?=
                                                        $form->field($model, 'study_center_state', [
                                                            'options' => ['class' => 'form-group disabled'],
                                                            'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(\common\models\location\State::getStateDropdown([
                                                                    'isStudyCenterState' => 1
                                                                ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT'])
                                                        ->label('<span class="is__form__label--title">State/UT</span>');
                                                ?>
                                            </div>
                                            <div class="col-12 col-md-4">
                                                <?=
                                                        $form->field($model, 'study_center_district', [
                                                            'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label']])
                                                        ->dropDownList(\common\models\location\District::getDistrictDropdown([
                                                                    'isStudyCenterDistrict' => 1,
                                                                    'data-study-center-guid' => $studyCenterGuid
                                                                ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District'])
                                                        ->label('<span class="is__form__label--title">District</span>');
                                                ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="is__form__sub-head">
                                                <div class="is__form__sub-head--title">Please Choose your Study Center(s)</div>
                                            </div>
                                            <div class="clearfix"></div>
                                            <div id="studyCenterList" data-specialCategory="<?= $studentModel->is_special_category ?>" data-commandid="<?= $studentModel->command_id ?>">

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="is__accordion__paging white--bg">
                        <?= Html::a('Previous', ['subject'], ['class' => 'is__accordion__paging--prev', 'name' => 'button']) ?>
                        <?= Html::submitButton('Next', ['class' => 'is__accordion__paging--next active', 'name' => 'button', 'id' => 'submitStudyCenter']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
