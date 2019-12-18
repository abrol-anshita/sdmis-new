<?php
use common\models\Student;
use common\models\Stream;

$isVerifier = Yii::$app->user->hasAdminRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandCheckerRole();
$isMaker = Yii::$app->user->hasAdminRole() || Yii::$app->user->hasMakerRole()|| Yii::$app->user->hasOnDemandMakerRole();
$streamCodes = [
    Stream::STREAM_1CODE,
    Stream::STREAM_2CODE
]
?>
<?php if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasAdmissionVerifierRole()): ?>
    <?php $url = Yii::$app->user->hasVerifierRole() ?  "modules/verifier" : "modules/admission-verifier"; ?>
    <div class="action-btn" data-url="<?=$url; ?>">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_VERIFIED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Admission Verified</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Provisional Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <a href="javascript:void(0);" class="button red small pull-right has-margin-right-10">Admission Rejected</a>
        <?php else: ?>
            <a href="javascript:void(0);" class="button blue small pull-right verifyAdmission" data-guid='<?= $model->guid ?>'> Verify Admission</a>
            <a href="javascript:void(0);" class="button red small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</a>
            <a href="javascript:void(0);" class="button grey small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdmissionApproverRole()): ?>
    <?php $url = Yii::$app->user->hasMakerRole() ?  "modules/maker" : "modules/admission-approver"; ?>
    <div class="action-btn" data-url="<?= $url; ?>">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Provisional Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <a href="javascript:void(0);" class="button red small pull-right has-margin-right-10">Admission Rejected</a>
        <?php else: ?>
            <?php if(in_array($model->stream_code, $streamCodes)):?>
                <!--<a href="javascript:void(0);" class="button black small pull-right provisionalConfirmAdmission" data-status='<?php //echo Student::APPLICATION_STATUS_PROVISIONAL_APPROVED ?>' data-guid='<?php //echo $model->guid ?>'> Provisional Confirm Admission</a>-->
            <?php endif; ?>
            <a href="javascript:void(0);" class="button blue small pull-right confirmAdmission has-margin-right-10" data-status='<?= Student::APPLICATION_STATUS_APPROVED ?>' data-guid='<?= $model->guid ?>'> Confirm Admission</a>
            <a href="javascript:void(0);" class="button red small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</a>

            <a href="javascript:void(0);" class="button grey small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</a>
            
            <?php if($model->application_status === Student::APPLICATION_STATUS_VERIFIED): ?>
                <a href="javascript:void(0);" class="button red small pull-right cancelVerification has-margin-right-10" data-guid='<?= $model->guid ?>'>Cancel Verification</a>
            <?php endif; ?>
                
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if(Yii::$app->user->hasOnDemandMakerRole()):?> 
    <div class="action-btn" data-url="ondemand/maker">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Provisional Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <a href="javascript:void(0);" class="button red small pull-right has-margin-right-10">Admission Rejected</a>
        <?php else: ?>
            <a href="javascript:void(0);" class="button blue small pull-right confirmAdmission has-margin-right-10" data-status="<?= Student::APPLICATION_STATUS_APPROVED ?>" data-guid='<?= $model->guid ?>'> Confirm Admission</a>
            <a href="javascript:void(0);" class="button red small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</a>

            <a href="javascript:void(0);" class="button grey small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</a>
            
            <?php if($model->application_status === Student::APPLICATION_STATUS_VERIFIED): ?>
                <a href="javascript:void(0);" class="button red small pull-right cancelVerification has-margin-right-10" data-guid='<?= $model->guid ?>'>Cancel Verification</a>
            <?php endif; ?>

       <?php endif; ?>
    </div>
<?php endif; ?>
<?php if(Yii::$app->user->hasOnDemandCheckerRole()):?> 
    <div class="action-btn" data-url="ondemand/checker">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_VERIFIED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Admission Verified</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Provisional Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <a href="javascript:void(0);" class="button red small pull-right has-margin-right-10">Admission Rejected</a>
        <?php else: ?>
            <a href="javascript:void(0);" class="button blue small pull-right verifyAdmission" data-guid='<?= $model->guid ?>'> Verify Admission</a>
            <a href="javascript:void(0);" class="button red small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</a>

            <a href="javascript:void(0);" class="button grey small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</a>

        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if(Yii::$app->user->hasNepiaMakerRole()):?> 
    <div class="action-btn" data-url="nepia/maker">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Provisional Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <a href="javascript:void(0);" class="button red small pull-right has-margin-right-10">Admission Rejected</a>
        <?php else: ?>
            <a href="javascript:void(0);" class="button blue small pull-right confirmAdmission has-margin-right-10" data-status="<?= Student::APPLICATION_STATUS_APPROVED ?>" data-guid='<?= $model->guid ?>'> Confirm Admission</a>
            <a href="javascript:void(0);" class="button red small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</a>

            <a href="javascript:void(0);" class="button grey small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</a>
            
            <?php if($model->application_status === Student::APPLICATION_STATUS_VERIFIED): ?>
                <a href="javascript:void(0);" class="button red small pull-right cancelVerification has-margin-right-10" data-guid='<?= $model->guid ?>'>Cancel Verification</a>
            <?php endif; ?>

       <?php endif; ?>
    </div>
<?php endif; ?>
<?php if(Yii::$app->user->hasNepiaCheckerRole()):?> 
    <div class="action-btn" data-url="nepia/checker">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_VERIFIED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Admission Verified</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Provisional Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <a href="javascript:void(0);" class="button red small pull-right has-margin-right-10">Admission Rejected</a>
        <?php else: ?>
            <a href="javascript:void(0);" class="button blue small pull-right verifyAdmission" data-guid='<?= $model->guid ?>'> Verify Admission</a>
            <a href="javascript:void(0);" class="button red small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</a>

            <a href="javascript:void(0);" class="button grey small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</a>

        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if(Yii::$app->user->hasTocManagerRole()):?> 
    <div class="action-btn" data-url="modules/toc-manager">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_VERIFIED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Admission Verified</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Provisional Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <a href="javascript:void(0);" class="button red small pull-right has-margin-right-10">Admission Rejected</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PENDING): ?>
        <a href="javascript:void(0);" class="button blue small pull-right has-margin-right-10">Admission Pending</a>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php if (Yii::$app->user->hasAdminRole() ||  Yii::$app->user->hasSubAdminRole()): ?>
    <div class="action-btn" data-url="student">
        <?php if ($model->application_status == Student::APPLICATION_STATUS_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Provisional Admission Confirmed</a>
        <?php elseif ($model->application_status == Student::APPLICATION_STATUS_REJECTED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right unrejectAdmission" data-guid='<?= $model->guid ?>'>Un Reject Admission</a>
            <a href="javascript:void(0);" class="button blue small pull-right confirmAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Re Confirm Admission</a>
            <a href="javascript:void(0);" class="button red small pull-right has-margin-right-10">Admission Rejected</a>
        <?php else: ?>
            <?php if(in_array($model->stream_code, $streamCodes)):?>
                <!--<a href="javascript:void(0);" class="button black small pull-right provisionalConfirmAdmission" data-status='<?php //echo Student::APPLICATION_STATUS_PROVISIONAL_APPROVED ?>' data-guid='<?php //echo $model->guid ?>'> Provisional Confirm Admission</a>-->
            <?php endif;?>
            <a href="javascript:void(0);" class="button blue small pull-right confirmAdmission has-margin-right-10" data-status='<?= Student::APPLICATION_STATUS_APPROVED ?>' data-guid='<?= $model->guid ?>'> Confirm Admission</a>
            <a href="javascript:void(0);" class="button red small pull-right rejectAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Admission</a>

            <a href="javascript:void(0);" class="button grey small pull-right docRequiredAdmission has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</a>

        <?php endif; ?>
    </div>
<?php endif; ?>



