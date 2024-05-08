<?php
use common\models\Student;
use common\models\AuthItem;

?>

<?php if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasAdmissionVerifierRole()): ?>
    <?php $url = Yii::$app->user->hasVerifierRole() ?  "modules/verifier" : "modules/admission-verifier"; ?>
<?php elseif (Yii::$app->user->hasStudyCenterProjectRole()): ?>
    <?php $url =  "modules/admission-verifier" ;  ?>
<?php elseif (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdmissionApproverRole()): ?>
    <?php $url = Yii::$app->user->hasMakerRole() ?  "modules/maker" : "modules/admission-approver"; ?>
<?php elseif(Yii::$app->user->hasOnDemandMakerRole()):?> 
    <?php $url = "ondemand/maker"; ?>
<?php elseif(Yii::$app->user->hasOnDemandCheckerRole()):?> 
    <?php $url = "ondemand/checker"; ?>
<?php elseif(Yii::$app->user->hasNepiaMakerRole()):?> 
    <?php $url = "nepia/maker"; ?>
<?php elseif(Yii::$app->user->hasNepiaCheckerRole()):?> 
    <?php $url = "nepia/checker"; ?>
<?php elseif(Yii::$app->user->hasTocManagerRole()):?> 
    <?php $url = "modules/toc-manager"; ?>
<?php elseif (Yii::$app->user->hasAdminRole() ||  Yii::$app->user->hasSubAdminRole()): ?>
    <?php $url = "student"; ?>
<?php endif; ?>

<div class="action-btn" data-url="<?=$url; ?>">
    <?php if ($model->application_status == Student::APPLICATION_STATUS_VERIFIED): ?>
        <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Verified</button>
    <?php endif; ?>
    <?php if ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
        <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Confirmed</button>
    <?php endif; ?>
    <?php if ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
        <button href="javascript:void(0);" class="btn btn-info small pull-right">Provisional Admission Confirmed</button>
    <?php endif; ?>
    <?php if ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
        <button href="javascript:void(0);" class="btn btn-danger small pull-right has-margin-right-10">Admission Rejected</button>
    <?php endif; ?>
    <?php if ($model->application_status == Student::APPLICATION_STATUS_PENDING && Yii::$app->user->hasTocManagerRole()): ?>
        <button href="javascript:void(0);" class="btn btn-info small pull-right has-margin-right-10">Admission Pending</button>
    <?php endif; ?>
    <?php if(Yii::$app->user->can(AuthItem::VERIFY_ADM)): ?>
        <button href="javascript:void(0);" class="btn btn-info small pull-right verifyAdmission" data-guid='<?= $model->guid ?>'> Verify Admission</button>
    <?php endif; ?>
    <?php if(Yii::$app->user->can(AuthItem::REJECT_ADM)): ?>
        <button href="javascript:void(0);" class="btn btn-danger small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</button>
    <?php endif; ?>
    <?php if(Yii::$app->user->can(AuthItem::SEND_MESSAGE)): ?>
        <button href="javascript:void(0);" class="btn btn-secondary small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</button>
    <?php endif; ?>
    <?php if(Yii::$app->user->can(AuthItem::VERIFY_ADM) && Yii::$app->user->can(AuthItem::ALLOCATE_CENTRE)): ?>
    <button href="javascript:void(0);" class="btn btn-info small pull-right confirmAdmission has-margin-right-10" data-status='<?= Student::APPLICATION_STATUS_APPROVED ?>' data-guid='<?= $model->guid ?>'> Confirm Admission</button>
    <?php endif; ?>
    <?php if($model->application_status === Student::APPLICATION_STATUS_VERIFIED && Yii::$app->user->can(AuthItem::CANCEL_VERIFICATION)): ?>
        <button href="javascript:void(0);" class="btn btn-danger small pull-right cancelVerification has-margin-right-10" data-guid='<?= $model->guid ?>'>Cancel Verification</button>
    <?php endif; ?>
    <?php if ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
        <?php if(Yii::$app->user->can(AuthItem::UNREJECT_ADM)): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right unrejectAdmission" data-guid='<?= $model->guid ?>'>Un Reject Admission</button>
        <?php endif; ?>
        <?php if(Yii::$app->user->can(AuthItem::VERIFY_ADM) && Yii::$app->user->can(AuthItem::ALLOCATE_CENTRE)): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right confirmAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Re Confirm Admission</button>
        <?php endif; ?>
    <?php endif; ?>
    
</div>


