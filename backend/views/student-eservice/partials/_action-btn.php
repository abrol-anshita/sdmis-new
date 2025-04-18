<?php

use common\models\StudentEservice;
use common\models\Student;
use common\models\Eservice;

$params['selectCols'] = array('id', 'guid');
$studentModel = \common\models\Student::findById($model->student_id, $params);
$studentId = $studentModel['id'];
?>
<?php if (
    Yii::$app->user->hasAdminRole()
    || Yii::$app->user->hasSubAdminRole()
    || Yii::$app->user->hasOnDemandMakerRole()
    || Yii::$app->user->hasMakerRole()
    || Yii::$app->user->hasVerifierRole()
    || Yii::$app->user->hasOnDemandCheckerRole()
    || Yii::$app->user->hasStudentEserviceMakerRole()
    || Yii::$app->user->hasStudentEserviceVerifierRole()
    || Yii::$app->user->hasStudentEserviceApproverRole()
    || Yii::$app->user->hasAsstSSSRole()
    || Yii::$app->user->hasSoSSSRole()
    || Yii::$app->user->hasJDSSSRole()
) : ?>
    <div class="dropdown pull-right">
        <a class="btn btn-flat mb-3 btn-warning mb-3 text-light adm-u-pad19_14 small pull-right has-margin-right-10 small dropdown-toggle" href="javascript:;" data-toggle="dropdown">Action </a>
        <ul class="dropdown-menu" data-guid='<?= $model->guid ?>'>


            <?php if (
                !Yii::$app->user->hasAsstSSSRole()
                && !Yii::$app->user->hasSoSSSRole()
                && !Yii::$app->user->hasJDSSSRole()
                && $model->status == StudentEservice::IS_NOT_PROCESS
            ) :
            ?>

                <li>
                    <a class="dropdown-item verifyEservice" href="javascript:;">
                        <i class="fa fa-thumbs-up"></i>&nbsp;&nbsp;Verify Request
                    </a>
                </li>
            <?php endif; ?>
            <?php if ((Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAsstSSSRole())
                && ($model->status == StudentEservice::IS_NOT_PROCESS || $model->status == StudentEservice::STATUS_VERIFIED)
            ) :
            ?>
                <li>
                    <a class="dropdown-item reverifyEservice" href="javascript:;">
                        <i class="fa fa-share-square"></i>&nbsp;&nbsp;Re-Verify Request
                    </a>
                </li>
            <?php endif; ?>

            <?php if ((Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSOSSSRole())
                && ($model->status == StudentEservice::IS_NOT_PROCESS
                    || $model->status == StudentEservice::STATUS_VERIFIED
                    || $model->status == StudentEservice::STATUS_REVERIFIED)
            ) :
            ?>
                <li>
                    <a class="dropdown-item finalVerifyEservice" href="javascript:;">
                        <i class="fa fa-share-square"></i>&nbsp;&nbsp;Final Verify Request
                    </a>
                </li>
            <?php endif; ?>

            <?php if ((Yii::$app->user->hasAdminRole() || Yii::$app->user->hasJDSSSRole())
                && $model->status != StudentEservice::STATUS_APPROVED
                && $model->status != StudentEservice::STATUS_REJECTED
                && $model->status != StudentEservice::STATUS_FORWARDED
                && $model->status != StudentEservice::STATUS_HIGHLIGHTED
                && $model->status != StudentEservice::STATUS_FORWARD_TO_COMPUTER_UNIT
            ) :
            ?>
                <li>
                    <a class="dropdown-item forwardEservice" href="javascript:;">
                        <i class="fa fa-share"></i>&nbsp;&nbsp;Forward to DIR
                    </a>
                </li>
            <?php endif; ?>

            
            <?php if (in_array($model->eservice_id,[Eservice::NAME_CORRECTION, 
            Eservice::FATHER_NAME_CORRECTION, 
            Eservice::MOTHER_NAME_CORRECTION, 
            Eservice::DOB_CORRECTION,
            Eservice::NAME_CHANGE,
            Eservice::FATHER_NAME_CHANGE,
            Eservice::MOTHER_NAME_CHANGE,
            Eservice::DOB_CHANGE])&& 
            ($model->status != StudentEservice::STATUS_FORWARD_TO_COMPUTER_UNIT
                && $model->status != StudentEservice::STATUS_APPROVED)
            ) :
            ?>
                <li>
                    <a class="dropdown-item forwardToComputerUnit" href="javascript:;">
                        <i class="fa fa-share"></i>&nbsp;&nbsp;Forward to Computer Unit
                    </a>
                </li>
            <?php endif; ?>   
            <?php
            if (
                Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()
                || Yii::$app->user->hasOnDemandMakerRole()
                ||  Yii::$app->user->hasStudentEserviceApproverRole()
            ) :
                if ($model->status != StudentEservice::STATUS_APPROVED && $model->status != StudentEservice::STATUS_REJECTED && !$existMastername) :
            ?>
                <?php
                    if(((Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasOnDemandMakerRole() ||  Yii::$app->user->hasStudentEserviceApproverRole()) && $model->status != StudentEservice::IS_NOT_PROCESS) || Yii::$app->user->hasAdminRole()) :
                ?>
                    <li>
                        <a class="dropdown-item confirmEservice" href="javascript:;">
                            <i class="fa fa-check"></i>&nbsp;&nbsp;Confirm Request
                        </a>
                    </li>
                <?php endif; ?>
            <?php endif;
            endif; ?>



            <?php if ($model->status != common\models\StudentEservice::IS_NOT_PROCESS) : ?>
                <li>
                    <a class="dropdown-item" href="<?= \yii\helpers\Url::toRoute(['comment', 'guid' => $model->guid]) ?>" target="_blank">
                        <i class="fa fa-comment"></i>&nbsp;&nbsp;Comments
                    </a>
                </li>
            <?php endif; ?>


            <?php if (
                ((Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()
                    || Yii::$app->user->hasSoSSSRole() || Yii::$app->user->hasStudentEserviceApproverRole()) && $model->status != StudentEservice::STATUS_APPROVED && $model->status != StudentEservice::STATUS_REJECTED)
                || (Yii::$app->user->hasJDSSSRole() && $model->status != StudentEservice::STATUS_APPROVED && $model->status != StudentEservice::STATUS_REJECTED && $model->status != StudentEservice::STATUS_FORWARDED  && $model->status != StudentEservice::STATUS_FORWARD_TO_COMPUTER_UNIT)
                || (Yii::$app->user->hasSoSSSRole() && $model->status != StudentEservice::STATUS_APPROVED && $model->status != StudentEservice::STATUS_REJECTED && $model->status != StudentEservice::STATUS_FORWARDED && $model->status != StudentEservice::STATUS_FINALVERIFIED  && $model->status != StudentEservice::STATUS_FORWARD_TO_COMPUTER_UNIT)
                || (Yii::$app->user->hasAsstSSSRole() && $model->status != StudentEservice::STATUS_APPROVED
                    && $model->status != StudentEservice::STATUS_REJECTED
                    && $model->status != StudentEservice::STATUS_FORWARDED
                    && $model->status != StudentEservice::STATUS_FINALVERIFIED && $model->status != StudentEservice::STATUS_REVERIFIED  && $model->status != StudentEservice::STATUS_FORWARD_TO_COMPUTER_UNIT)
                ||  (Yii::$app->user->hasOnDemandMakerRole()
                    || Yii::$app->user->hasMakerRole()
                    || Yii::$app->user->hasVerifierRole()
                    || Yii::$app->user->hasOnDemandCheckerRole()
                    || Yii::$app->user->hasStudentEserviceMakerRole()
                    || Yii::$app->user->hasStudentEserviceVerifierRole())
                &&  $model->status == StudentEservice::IS_NOT_PROCESS
            ) : ?>
                <li class="red">
                    <a class="dropdown-item rejectEservice" href="javascript:;">
                        <i class="fa fa-times"></i>&nbsp;&nbsp;Reject Request
                    </a>
                </li>

            <?php endif; ?>
            <?php if ((Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole())
                && in_array($model->status, [StudentEservice::STATUS_REJECTED, StudentEservice::STATUS_SUSPENDED])
            ) :
            ?>
                <li>
                    <a class="dropdown-item toPending" href="javascript:;">
                        <i class="fa fa-share"></i>&nbsp;&nbsp;Move to Pending
                    </a>
                </li>
            <?php endif; ?>
            <?php if ($existMastername && $model->status != StudentEservice::STATUS_HIGHLIGHTED) :
            ?>
                <li>
                    <a class="dropdown-item markMastername" href="javascript:;" data-name="<?= $existMastername ?>">
                        <i class="fa fa-check"></i>&nbsp;&nbsp;Mark Master Name Exist
                    </a>
                </li>
            <?php endif; ?>
            <?php
            if ($model->status != StudentEservice::STATUS_APPROVED && $model->status != StudentEservice::STATUS_REJECTED) :
            ?>
                <li>
                    <a class="dropdown-item checkEserviceSuspension" href="javascript:;" data-name="<?= $existMastername ?>" data-id="<?= $studentId ?>">
                        <i class="fa fa-check"></i>&nbsp;&nbsp;Check Eservice Suspension
                    </a>
                </li>
            <?php endif; ?>
            <?php if ($existMastername) : ?>
                <li>
                    <a class="dropdown-item" href="<?= \yii\helpers\Url::toRoute(['/student/view-details', 'guid' => $existStudentModel['guid']]) ?>" target="_blank">
                        <i class="fa fa-check"></i>&nbsp;&nbsp;View Existing Master Name Student
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
<?php endif; ?>
<?php if (!Yii::$app->user->hasStudentEserviceViewerRole()) : ?>
    <a href="<?php echo isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $studentModel['guid']]) : 'javascript:void(0);'; ?>" class="btn btn-flat mb-3 btn-primary mb-3 text-light adm-u-pad19_14  small pull-right has-margin-right-10" data-guid='<?= $studentModel['guid'] ?>'> View Student</a>
<?php endif; ?>
<a href="<?php echo isset($historyUrl) ? yii\helpers\Url::toRoute([$historyUrl, 'guid' => $studentModel['guid']]) : 'javascript:void(0);'; ?>" class="btn btn-flat mb-3 btn-warning mb-3 text-light adm-u-pad19_14 small pull-right has-margin-right-10" data-guid='<?= $studentModel['guid'] ?>'> View Student Eservices</a>
<?php if ($existMastername) : ?>
    <?php if ((Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudentEserviceApproverRole()) && $existStudentModel['pay_status'] !== Student::PAY_STATUS_UNPAID && $existStudentModel['application_status'] !== Student::APPLICATION_STATUS_APPROVED && empty($existStudentModel['enrollment_no']) && empty($existStudentModel['reference_no'])): ?>
        <a href="<?= yii\helpers\Url::toRoute(['student/delete', 'guid' => $existStudentModel['guid']]); ?>" class="btn btn-flat mb-3 btn-primary mb-3 text-light adm-u-pad19_14  small pull-right has-margin-right-10 deleteConfirmation" data-guid='<?= $existStudentModel['guid'] ?>' target="_blank"> Delete Existing Student with Master Name</a>
    <?php endif; ?>
    <a href="<?= yii\helpers\Url::toRoute([$actionUrl, 'guid' => $existStudentModel['guid']]); ?>" class="btn btn-flat mb-3 btn-primary mb-3 text-light adm-u-pad19_14  small pull-right has-margin-right-10" data-guid='<?= $existStudentModel['guid'] ?>' target="_blank"> View Existing Student with Master Name</a>    
<?php endif; ?>