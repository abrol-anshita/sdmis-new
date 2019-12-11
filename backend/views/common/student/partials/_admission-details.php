<?php

$blockDate = common\models\BlockDate::findByAcademicYearCode($model->academic_year_code, [
    'streamCode' => $model->stream_code,
    'blockCode' => $model->block_code
]);
?>

<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Admission Details </span>
    <?php if ( \Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasStudyCenterRole() 
            || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasAdmissionVerifierRole()
            || \Yii::$app->user->hasMakerRole() || \Yii::$app->user->hasAdmissionApproverRole()
            || \Yii::$app->user->hasOnDemandMakerRole() || \Yii::$app->user->hasOnDemandCheckerRole()
            || \Yii::$app->user->hasNepiaMakerRole() || \Yii::$app->user->hasNepiaCheckerRole()): ?>
    <a class="icon has-margin-right-20" href="<?= \yii\helpers\Url::toRoute(['comment', 'guid' => $model->guid]) ?>" target="_blank"><span class="fa fa-list"></span> Admin Comments</a>
    <?php endif; ?>
</div>
<ul class="is__review-section__list">
    <li>
        <span class="is__review-section__list--field">Last Registration Date</span>
        <span class="is__review-section__list--detail"><?= !empty($blockDate['extension_date']) ? date('d-m-Y', strtotime($blockDate['extension_date'])) : date('d-m-Y', strtotime($blockDate['end_date']));  ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Last Payment Date</span>
        <span class="is__review-section__list--detail"><?= !empty($blockDate['last_payment_date']) ? date('d-m-Y', strtotime($blockDate['last_payment_date'])) : '' ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Last Verification Date</span>
        <span class="is__review-section__list--detail"><?= !empty($blockDate['last_verification_date']) ? date('d-m-Y', strtotime($blockDate['last_verification_date'])) : '' ?></span>
    </li>
    <li>
        <span class="is__review-section__list--field">Last Confirmation Date</span>
        <span class="is__review-section__list--detail"><?= !empty($blockDate['last_confirm_date']) ? date('d-m-Y', strtotime($blockDate['last_confirm_date'])) : '' ?></span>
    </li>
</ul>
