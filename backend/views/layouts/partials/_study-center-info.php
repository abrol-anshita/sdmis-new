<?php if(!Yii::$app->user->isGuest && Yii::$app->user->hasStudyCenterRole()): 
$userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
if ($userConnectionModel != NULL && !empty($userConnectionModel['study_center_id'])):            
    $studyCenterModel = \common\models\StudyCenter::findById($userConnectionModel['study_center_id']);
if(empty($studyCenterModel['is_email_verified']) || empty($studyCenterModel['is_mobile_verified']) || empty($studyCenterModel['bank_account_holder_name']) || 
    empty($studyCenterModel['bank_name']) || empty($studyCenterModel['bank_account_number']) || empty($studyCenterModel['ifsc_code'])):
?>
<div class="text-center has-margin-top-15">
    <div class="c-notification c-notification-inline c-notification-danger">
        Dear <?= rtrim(Yii::$app->user->identity->firstname, ',') ?>, Kindly update your contact information/bank details.
        <a class="text__cyan" href="<?= \yii\helpers\Url::toRoute(['/modules/study-center/edit-profile']) ?>">Click Here</a>
    </div>
</div>
<?php
endif;
endif;
endif;
?>