<?php

use common\models\StudentEservice;

$params['selectCols'] = array('id', 'guid','is_result');
$studentModel = \common\models\Student::findById($model->student_id, $params);
?>
<?php if (Yii::$app->user->hasAdminRole() 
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
        || Yii::$app->user->hasEvalApproverRole()
        || Yii::$app->user->hasEvalVerifierRole()
        ): ?>
    <div class="dropdown pull-right"> 
        <a class="button blue small dropdown-toggle" href="javascript:;" data-toggle="dropdown">Action <i class="fa fa-angle-down" aria-hidden="true"></i></a>
        <ul class="dropdown-menu" data-guid='<?= $model->guid ?>'>
           
            
            <?php if (!Yii::$app->user->hasAsstSSSRole() 
                    && !Yii::$app->user->hasSoSSSRole()
                    && !Yii::$app->user->hasJDSSSRole()
                    && $model->status == StudentEservice::IS_NOT_PROCESS 
                    ):
                ?>
           
                <li>
                    <a href="javascript:;" class="verifyEservice">
                        <i class="icon fa fa-thumbs-o-up"></i>&nbsp;&nbsp;Verify Request
                    </a>
                </li>
            <?php endif; ?>
            <?php if ((Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAsstSSSRole())
                     && ($model->status == StudentEservice::IS_NOT_PROCESS || $model->status == StudentEservice::STATUS_VERIFIED)
                     ):
                ?>
                <li>
                    <a href="javascript:;" class="reverifyEservice">
                        <i class="icon fa fa-sign-in"></i>&nbsp;&nbsp;Re-Verify Request
                    </a>
                </li>
            <?php endif; ?>
                
            <?php if ((Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSOSSSRole()) 
                     && ($model->status == StudentEservice::IS_NOT_PROCESS
                        || $model->status == StudentEservice::STATUS_VERIFIED
                        || $model->status == StudentEservice::STATUS_REVERIFIED)):
                ?>
                <li>
                    <a href="javascript:;" class="finalVerifyEservice">
                        <i class="icon fa fa-sign-out"></i>&nbsp;&nbsp;Final Verify Request
                    </a>
                </li>
            <?php endif; ?>
                
            <?php if ((Yii::$app->user->hasAdminRole() || Yii::$app->user->hasJDSSSRole()) 
                     && $model->status != StudentEservice::STATUS_APPROVED
                    && $model->status != StudentEservice::STATUS_REJECTED
                    && $model->status != StudentEservice::STATUS_FORWARDED
                     && $model->status != StudentEservice::STATUS_FORWARDED_EVAL_VERIFIER
                    && $model->status != StudentEservice::STATUS_FORWARDED_EVAL_APPROVER 
                    ):
                ?>
                <li>
                    <a href="javascript:;" class="forwardEservice">
                        <i class="icon fa fa-mail-forward"></i>&nbsp;&nbsp;Forward to DIR
                    </a>
                </li>
            <?php endif; ?>
                
            <?php
            if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()  
                    || Yii::$app->user->hasOnDemandMakerRole() 
                    ||  Yii::$app->user->hasStudentEserviceApproverRole()): 
            if ($model->status != StudentEservice::STATUS_APPROVED 
                    && $model->status != StudentEservice::STATUS_REJECTED 
                    && $studentModel['is_result'] == \common\models\Student::IS_RESULT_BLOCKED_NO):
                ?>
                <li>
                    <a href="javascript:;" class="confirmEservice">
                        <i class="fa fa fa-diamond"></i>&nbsp;&nbsp;Confirm Request
                    </a>
                </li>
            <?php endif; endif; ?>
                
                <?php
            if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()  
                    || Yii::$app->user->hasOnDemandMakerRole() 
                    ||  Yii::$app->user->hasEvalApproverRole()): 
            if ($model->status == StudentEservice::STATUS_FORWARDED_EVAL_APPROVER
                    && $studentModel['is_result'] != \common\models\Student::IS_RESULT_BLOCKED_NO):
                ?>
                <li>
                    <a href="javascript:;" class="confirmEservice">
                        <i class="fa fa fa-diamond"></i>&nbsp;&nbsp;Confirm Request
                    </a>
                </li>
            <?php endif; endif; ?>
                
                <?php
            if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()  
                    || Yii::$app->user->hasOnDemandMakerRole() 
                    ||  Yii::$app->user->hasStudentEserviceApproverRole()): 
            if ($model->status != StudentEservice::STATUS_APPROVED 
                    && $model->status != StudentEservice::STATUS_REJECTED 
                    && $model->status != StudentEservice::STATUS_FORWARDED_EVAL_VERIFIER
                    && $model->status != StudentEservice::STATUS_FORWARDED_EVAL_APPROVER 
                    && $studentModel['is_result'] != \common\models\Student::IS_RESULT_BLOCKED_NO):
                ?>
                <li>
                    <a href="javascript:;" class="forwardEvalVerifier">
                        <i class="fa fa fa-diamond"></i>&nbsp;&nbsp;Forward to Eval Verifier 
                    </a>
                </li>
            <?php endif; endif; ?>
             
            <?php
            if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()  
                    || Yii::$app->user->hasEvalVerifierRole()
                    ): 
            if ($model->status != StudentEservice::STATUS_APPROVED
                    && $model->status != StudentEservice::STATUS_REJECTED
                    && $model->status != StudentEservice::STATUS_FORWARDED_EVAL_APPROVER
                    && $studentModel['is_result'] != \common\models\Student::IS_RESULT_BLOCKED_NO):
                ?>
                <li>
                    <a href="javascript:;" class="forwardEvalApprover">
                        <i class="fa fa fa-diamond"></i>&nbsp;&nbsp;Forward to Eval Approver 
                    </a>
                </li>
            <?php endif; endif; ?>
                
            <?php if ($model->status != common\models\StudentEservice::IS_NOT_PROCESS): ?>
                <li>
                    <a href="<?= \yii\helpers\Url::toRoute(['comment', 'guid' => $model->guid]) ?>" target="_blank">
                        <i class="fa fa-comments-o"></i>&nbsp;&nbsp;Comments
                    </a>
                </li>
            <?php endif; ?>
            <?php if (
                ((Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()
                        || Yii::$app->user->hasSoSSSRole()|| Yii::$app->user->hasStudentEserviceApproverRole()) && $model->status != StudentEservice::STATUS_APPROVED && $model->status != StudentEservice::STATUS_REJECTED)
                || (Yii::$app->user->hasJDSSSRole() && $model->status != StudentEservice::STATUS_APPROVED && $model->status != StudentEservice::STATUS_REJECTED && $model->status != StudentEservice::STATUS_FORWARDED)    
                || (Yii::$app->user->hasSoSSSRole() && $model->status != StudentEservice::STATUS_APPROVED && $model->status != StudentEservice::STATUS_REJECTED && $model->status != StudentEservice::STATUS_FORWARDED && $model->status != StudentEservice::STATUS_FINALVERIFIED)
                || (Yii::$app->user->hasAsstSSSRole() && $model->status != StudentEservice::STATUS_APPROVED 
                    && $model->status != StudentEservice::STATUS_REJECTED 
                        && $model->status != StudentEservice::STATUS_FORWARDED
                        && $model->status != StudentEservice::STATUS_FINALVERIFIED && $model->status != StudentEservice::STATUS_REVERIFIED)
                    
                || (Yii::$app->user->hasEvalVerifierRole()
                        && $model->status != StudentEservice::STATUS_APPROVED 
                        && $model->status != StudentEservice::STATUS_REJECTED
                        && $model->status != StudentEservice::STATUS_FORWARDED_EVAL_APPROVER 
                        )
                ||  (Yii::$app->user->hasOnDemandMakerRole()
                || Yii::$app->user->hasMakerRole()
                || Yii::$app->user->hasVerifierRole()
                || Yii::$app->user->hasOnDemandCheckerRole()
                || Yii::$app->user->hasStudentEserviceMakerRole()
                || Yii::$app->user->hasStudentEserviceVerifierRole())
                &&  $model->status == StudentEservice::IS_NOT_PROCESS
                    )
           :?>
                <li class="red">
                    <a href="javascript:;" class="rejectEservice">
                        <i class="fa fa fa-thumbs-o-down"></i>&nbsp;&nbsp;Reject Request
                    </a>
                </li>
           
            <?php endif; ?>
                
            
        </ul>
    </div>
<?php endif; ?>
<?php if (!Yii::$app->user->hasStudentEserviceViewerRole()) : ?>
<a href="<?php echo isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $studentModel['guid']]) : 'javascript:void(0);'; ?>" class="button blue small pull-right has-margin-right-10" data-guid='<?= $studentModel['guid']?>'> View Student</a>
<?php endif; ?>
<a href="<?php echo isset($historyUrl) ? yii\helpers\Url::toRoute([$historyUrl, 'guid' => $studentModel['guid']]) : 'javascript:void(0);'; ?>" class="button yellow small pull-right has-margin-right-10" data-guid='<?= $studentModel['guid']?>'> View Student Eservices</a>
