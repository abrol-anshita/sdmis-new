<?php
use common\models\CenterRegistration;
$this->title = 'View Center Registration';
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
                            <div class="is__review-section--title"><span class="text">Basic Details</span> </div> 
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
                                    <span class="is__review-section__list--detail"><?= $model->regional_center_code ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Study Medium</span>
                                    <span class="is__review-section__list--detail">-</span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Gender</span>
                                    <span class="is__review-section__list--detail"><?= CenterRegistration::getGenderName($model->gender) ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">With Science</span>
                                    <span class="is__review-section__list--detail"><?= CenterRegistration::getSelectOptionName($model->is_science) ?></span>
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
                                    <span class="is__review-section__list--field">State/UT</span>
                                    <span class="is__review-section__list--detail"><?= common\models\location\State::getName($model->state_code) ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">District</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\location\District::getName($model->district_code) ?></span>
                                </li>
                            </ul> 
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>