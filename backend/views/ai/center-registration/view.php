<?php
use common\models\CenterRegistration;
$this->title = 'View Center Registration';

$this->registerJs('CenterRegistrationController.view();');
$centerMedium = \common\models\CenterRegistrationCourseTradeMedium::findByCenterRegistrationId($model->id);
$centerLab = \common\models\CenterRegistrationLab::findByCenterRegistrationId($model->id, [
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
]);
?>
<?= $this->render('/layouts/partials/_breadcrumb.php', ['backUrl' => \yii\helpers\Url::toRoute(['ai/center-registration/index'])]) ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <div class="is__review-container">
                        <div class="is__review-section">
                            <div class="is__review-section--title">
                                <span class="text">Basic Details</span>
                                <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
                                    <a class="icon has-margin-right-20" href="<?= \yii\helpers\Url::toRoute(['change-password', 'guid' => $model->guid]) ?>"><span class="fa fa-key"></span></a>
                                <?php endif; ?>
                            </div> 
                            <ul class="is__review-section__list">
                                <li>
                                    <span class="is__review-section__list--field">Category</span>
                                    <span class="is__review-section__list--detail"><?= CenterRegistration::getCategoryName($model->category); ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Type</span>
                                    <span class="is__review-section__list--detail"><?= CenterRegistration::getTypeName($model->special_category) ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Level of school</span>
                                    <span class="is__review-section__list--detail"><?= CenterRegistration::getLevelOfSchoolName($model->school_level) ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Study Medium</span>
                                    <span class="is__review-section__list--detail"><?= isset($centerMedium['medium_code']) ? \common\models\Medium::getName($centerMedium['medium_code']) : '-' ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Gender</span>
                                    <span class="is__review-section__list--detail"><?= CenterRegistration::getGenderName($model->gender) ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">With Science</span>
                                    <span class="is__review-section__list--detail"><?= empty($model->is_science) ? 'No' : 'Yes' ?></span>
                                </li>
                            </ul>
                            <div class="is__review-section--title"><span class="text">Address</span></div>
                            <ul class="is__review-section__list">
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">House/Flat No</span>
                                    <span class="is__review-section__list--detail"><?= $model->address1 ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Village / City / Town</span>
                                    <span class="is__review-section__list--detail"><?= $model->address2 ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Country</span>
                                    <span class="is__review-section__list--detail"><?= $model->countryCode->countryCode->name ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">State/UT</span>
                                    <span class="is__review-section__list--detail"><?= common\models\location\State::getName($model->state_code) ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">District</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\location\District::getName($model->district_code) ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Pin Code</span>
                                    <span class="is__review-section__list--detail"><?= $model->pincode ?></span>
                                </li>
                            </ul> 
                            <div class="is__review-section--title"><span class="text">School Details</span></div>
                            <ul class="is__review-section__list">
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Name of the School</span>
                                    <span class="is__review-section__list--detail"><?= $model->name ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Name of the Principal (as coordinator)</span>
                                    <span class="is__review-section__list--detail"><?= $model->principal_name ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Name of the Vice Principal (as coordinator)</span>
                                    <span class="is__review-section__list--detail"><?= $model->viceprincipal_name ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Name of the Second signatory (Vice Principal/PGT)</span>
                                    <span class="is__review-section__list--detail"><?= $model->coordinator_name ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Email</span>
                                    <span class="is__review-section__list--detail"><?= \components\Helper::emailMasking($model->email); ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Mobile</span>
                                    <span class="is__review-section__list--detail"><?= $model->mobile_no ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">STD Code</span>
                                    <span class="is__review-section__list--detail"><?= $model->std_code ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Phone Number (School)</span>
                                    <span class="is__review-section__list--detail"><?= $model->phone_no ?></span>
                                </li>
                            </ul>
                            <div class="is__review-section--title"><span class="text">No. of students in the school</span></div>
                            <ul class="is__review-section__list">
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Boys (Secondary)</span>
                                    <span class="is__review-section__list--detail"><?= $model->sec_boys ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Girls (Secondary)</span>
                                    <span class="is__review-section__list--detail"><?= $model->sec_girls ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Boys (Senior Secondary)</span>
                                    <span class="is__review-section__list--detail"><?= $model->srsec_boys ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Girls (Senior Secondary)</span>
                                    <span class="is__review-section__list--detail"><?= $model->srsec_girls ?></span>
                                </li>
                            </ul>
                            <div class="is__review-section--title"><span class="text">No. of classrooms in the school</span></div>
                            <ul class="is__review-section__list">
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">No. of Classrooms</span>
                                    <span class="is__review-section__list--detail"><?= $model->classroom ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">No. of Halls</span>
                                    <span class="is__review-section__list--detail"><?= $model->hall ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">No. of Computers</span>
                                    <span class="is__review-section__list--detail"><?= $model->computers ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Library</span>
                                    <span class="is__review-section__list--detail"><?= $model->is_library ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">No. of Teachers (PGT)</span>
                                    <span class="is__review-section__list--detail"><?= $model->pgt_tch ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">No. of Teachers (TGT)</span>
                                    <span class="is__review-section__list--detail"><?= $model->tgt_tch ?></span>
                                </li>
                            </ul>
                            <?php if(!empty($centerLab)): ?>
                            <div class="is__review-section--title"><span class="text">Details of Laboratories</span></div>
                            <ul class="is__review-section__list">
                                <?php foreach ($centerLab as $lab): ?>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field"><?= \common\models\CenterRegistrationLab::getLabName($lab['lab_type']) ?></span>
                                    <span class="is__review-section__list--detail"><?= empty($lab['is_available']) ? 'No' : 'Yes' ?></span>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>
                            <div class="is__review-section--title"><span class="text">Trust/Society Details</span></div>
                            <ul class="is__review-section__list">
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Name of Trust/Society</span>
                                    <span class="is__review-section__list--detail"><?= $model->management_name ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Address of Trust/Society</span>
                                    <span class="is__review-section__list--detail"><?= $model->management_address ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Year of Registration</span>
                                    <span class="is__review-section__list--detail"><?= $model->registration_year ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Registration No.</span>
                                    <span class="is__review-section__list--detail"><?= $model->registration_no ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Period of Registration</span>
                                    <span class="is__review-section__list--detail"><?= $model->registration_period ?></span>
                                </li>
                            </ul>
                            <div class="is__review-section--title"><span class="text">Affiliation Details</span></div>
                            <ul class="is__review-section__list">
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Name of the Board with which affiliated</span>
                                    <span class="is__review-section__list--detail"><?= $model->affiliation_board_code ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Affiliation No</span>
                                    <span class="is__review-section__list--detail"><?= $model->management_address ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Year of Affiliation</span>
                                    <span class="is__review-section__list--detail"><?= $model->affiliation_year ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Level up to which Affiliated</span>
                                    <span class="is__review-section__list--detail"><?= $model->affiliation_level ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Is the affiliation permanent or temporary?</span>
                                    <span class="is__review-section__list--detail"><?= $model->affiliation_type ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">If the affiliation is temporary, up to what period?</span>
                                    <span class="is__review-section__list--detail"><?= $model->affiliation_period ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Certificate to be Enclosed</span>
                                    <span class="is__review-section__list--detail"><?= $model->certificate_enclosed ?></span>
                                </li>
                            </ul>
                            <div class="is__review-section--title"><span class="text">Bank Details</span></div>
                            <ul class="is__review-section__list">
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Bank Account Holder Name</span>
                                    <span class="is__review-section__list--detail"><?= \ai\models\form\RegistrationForm::decrypt($model->bank_account_holder_name) ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Bank Name</span>
                                    <span class="is__review-section__list--detail"><?= \ai\models\form\RegistrationForm::decrypt($model->bank_name) ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Bank Account Number</span>
                                    <span class="is__review-section__list--detail"><?= \ai\models\form\RegistrationForm::decrypt($model->bank_account_number) ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">IFSC Code</span>
                                    <span class="is__review-section__list--detail"><?= \ai\models\form\RegistrationForm::decrypt($model->ifsc_code) ?></span>
                                </li>
                            </ul>
                        </div>
                        <?= $this->render('partials/_fee-details', ['model' => $model]) ?>
                        <?= $this->render('partials/_transaction-details', ['model' => $model]) ?>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>