<?php
use common\models\Student;
use common\models\Stream;

//$isVerifier = Yii::$app->user->hasAdminRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandCheckerRole();
//$isMaker = Yii::$app->user->hasAdminRole() || Yii::$app->user->hasMakerRole()|| Yii::$app->user->hasOnDemandMakerRole();
$streamCodes = [
    Stream::STREAM_1CODE,
    Stream::STREAM_2CODE
]
?>
<?php if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasAdmissionVerifierRole()): ?>
    <?php $url = Yii::$app->user->hasVerifierRole() ?  "modules/verifier" : "modules/admission-verifier"; ?>
    <div class="action-btn" data-url="<?=$url; ?>">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_VERIFIED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Verified</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Provisional Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right has-margin-right-10">Admission Rejected</button>
        <?php else: ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right verifyAdmission" data-guid='<?= $model->guid ?>'> Verify Admission</button>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</button>
            <button href="javascript:void(0);" class="btn btn-secondary small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</button>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if (Yii::$app->user->hasStudyCenterProjectRole()): ?>
    <?php $url =  "modules/admission-verifier" ;  ?>
    <div class="action-btn" data-url="<?=$url; ?>">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_VERIFIED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Verified</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Provisional Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right has-margin-right-10">Admission Rejected</button>
        <?php else: ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right verifyAdmission" data-guid='<?= $model->guid ?>'> Verify Admission</button>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</button>
            <button href="javascript:void(0);" class="btn btn-secondary small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</button>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdmissionApproverRole()): ?>
    <?php $url = Yii::$app->user->hasMakerRole() ?  "modules/maker" : "modules/admission-approver"; ?>
    <div class="action-btn" data-url="<?= $url; ?>">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Provisional Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right has-margin-right-10">Admission Rejected</button>
        <?php else: ?>
            <?php if(in_array($model->stream_code, $streamCodes)):?>
                <!--<a href="javascript:void(0);" class="btn black small pull-right provisionalConfirmAdmission" data-status='<?php //echo Student::APPLICATION_STATUS_PROVISIONAL_APPROVED ?>' data-guid='<?php //echo $model->guid ?>'> Provisional Confirm Admission</a>-->
            <?php endif; ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right confirmAdmission has-margin-right-10" data-status='<?= Student::APPLICATION_STATUS_APPROVED ?>' data-guid='<?= $model->guid ?>'> Confirm Admission</button>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</button>

            <button href="javascript:void(0);" class="btn btn-secondary small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</button>
            
            <?php if($model->application_status === Student::APPLICATION_STATUS_VERIFIED): ?>
                <button href="javascript:void(0);" class="btn btn-danger small pull-right cancelVerification has-margin-right-10" data-guid='<?= $model->guid ?>'>Cancel Verification</button>
            <?php endif; ?>
                
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if(Yii::$app->user->hasOnDemandMakerRole()):?> 
    <div class="action-btn" data-url="ondemand/maker">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Provisional Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right has-margin-right-10">Admission Rejected</button>
        <?php else: ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right confirmAdmission has-margin-right-10" data-status="<?= Student::APPLICATION_STATUS_APPROVED ?>" data-guid='<?= $model->guid ?>'> Confirm Admission</button>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</button>

            <button href="javascript:void(0);" class="btn btn-secondary small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</button>
            
            <?php if($model->application_status === Student::APPLICATION_STATUS_VERIFIED): ?>
                <button href="javascript:void(0);" class="btn btn-danger small pull-right cancelVerification has-margin-right-10" data-guid='<?= $model->guid ?>'>Cancel Verification</button>
            <?php endif; ?>

       <?php endif; ?>
    </div>
<?php endif; ?>
<?php if(Yii::$app->user->hasOnDemandCheckerRole()):?> 
    <div class="action-btn" data-url="ondemand/checker">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_VERIFIED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Verified</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Provisional Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right has-margin-right-10">Admission Rejected</button>
        <?php else: ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right verifyAdmission" data-guid='<?= $model->guid ?>'> Verify Admission</button>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</button>

            <button href="javascript:void(0);" class="btn btn-secondary small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</button>

        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if(Yii::$app->user->hasNepiaMakerRole()):?> 
    <div class="action-btn" data-url="nepia/maker">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Provisional Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right has-margin-right-10">Admission Rejected</button>
        <?php else: ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right confirmAdmission has-margin-right-10" data-status="<?= Student::APPLICATION_STATUS_APPROVED ?>" data-guid='<?= $model->guid ?>'> Confirm Admission</button>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</button>

            <button href="javascript:void(0);" class="btn btn-secondary small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</button>
            
            <?php if($model->application_status === Student::APPLICATION_STATUS_VERIFIED): ?>
                <button href="javascript:void(0);" class="btn btn-danger small pull-right cancelVerification has-margin-right-10" data-guid='<?= $model->guid ?>'>Cancel Verification</button>
            <?php endif; ?>

       <?php endif; ?>
    </div>
<?php endif; ?>
<?php if(Yii::$app->user->hasNepiaCheckerRole()):?> 
    <div class="action-btn" data-url="nepia/checker">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_VERIFIED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Verified</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Provisional Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right has-margin-right-10">Admission Rejected</button>
        <?php else: ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right verifyAdmission" data-guid='<?= $model->guid ?>'> Verify Admission</a>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</button>

            <button href="javascript:void(0);" class="btn btn-secondary small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</button>

        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if(Yii::$app->user->hasTocManagerRole()):?> 
    <div class="action-btn" data-url="modules/toc-manager">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_VERIFIED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Verified</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Provisional Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right has-margin-right-10">Admission Rejected</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PENDING): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right has-margin-right-10">Admission Pending</button>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if (Yii::$app->user->hasAdminRole() ||  Yii::$app->user->hasSubAdminRole()): ?>
    <div class="action-btn" data-url="student">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Provisional Admission Confirmed</button>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right unrejectAdmission" data-guid='<?= $model->guid ?>'>Un Reject Admission</button>
            <button href="javascript:void(0);" class="btn btn-info small pull-right confirmAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Re Confirm Admission</button>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right has-margin-right-10">Admission Rejected</button>
        <?php else: ?>
            <?php if(in_array($model->stream_code, $streamCodes)):?>
                <!--<a href="javascript:void(0);" class="btn black small pull-right provisionalConfirmAdmission" data-status='<?php //echo Student::APPLICATION_STATUS_PROVISIONAL_APPROVED ?>' data-guid='<?php //echo $model->guid ?>'> Provisional Confirm Admission</a>-->
            <?php endif;?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right confirmAdmission has-margin-right-10" data-status='<?= Student::APPLICATION_STATUS_APPROVED ?>' data-guid='<?= $model->guid ?>'> Confirm Admission</button>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</button>

            <button href="javascript:void(0);" class="btn btn-secondary small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</button>

        <?php endif; ?>
    </div>
<?php endif; ?>



