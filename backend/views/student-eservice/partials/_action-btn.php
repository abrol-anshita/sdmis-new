<?php

use common\models\StudentEservice;

$params['selectCols'] = array('id', 'guid');
$studentModel = \common\models\Student::findById($model->student_id, $params);
?>
<?php if (Yii::$app->user->hasAdminRole() 
        || Yii::$app->user->hasSubAdminRole()
        || Yii::$app->user->hasOnDemandMakerRole()
        || Yii::$app->user->hasMakerRole()
        || Yii::$app->user->hasVerifierRole()
        || Yii::$app->user->hasOnDemandCheckerRole()
        || Yii::$app->user->hasStudentEserviceMakerRole()
        || Yii::$app->user->hasStudentEserviceVerifierRole()): ?>
    <div class="dropdown pull-right"> 
        <a class="button blue small dropdown-toggle" href="javascript:;" data-toggle="dropdown">Action <i class="fa fa-angle-down" aria-hidden="true"></i></a>
        <ul class="dropdown-menu" data-guid='<?= $model->guid ?>'>
            <?php
            if ($model->status != StudentEservice::STATUS_VERIFIED && $model->status != StudentEservice::STATUS_APPROVED && $model->status != StudentEservice::STATUS_REJECTED):
                ?>
                <li>
                    <a href="javascript:;" class="verifyEservice">
                        <i class="icon fa fa-eye"></i>&nbsp;&nbsp;Verify Request
                    </a>
                </li>
            <?php endif; ?>
            <?php
            if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()  || Yii::$app->user->hasOnDemandMakerRole() ||  Yii::$app->user->hasStudentEserviceMakerRole()): 
            if ($model->status != StudentEservice::STATUS_APPROVED && $model->status != StudentEservice::STATUS_REJECTED):
                ?>
                <li>
                    <a href="javascript:;" class="confirmEservice">
                        <i class="fa fa fa-diamond"></i>&nbsp;&nbsp;Confirm Request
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
            <?php //if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): 
            if ($model->status != StudentEservice::STATUS_APPROVED && $model->status != StudentEservice::STATUS_VERIFIED && $model->status != StudentEservice::STATUS_REJECTED):?>
                <li class="red">
                    <a href="javascript:;" class="rejectEservice">
                        <i class="fa fa fa-rocket"></i>&nbsp;&nbsp;Reject Request
                    </a>
                </li>
            <?php endif; ?>
            <?php //endif; ?>
        </ul>
    </div>
<?php endif; ?>
 <?php if (Yii::$app->user->hasAdminRole() 
        || Yii::$app->user->hasSubAdminRole()
        || Yii::$app->user->hasOnDemandMakerRole()
        || Yii::$app->user->hasMakerRole()
        || Yii::$app->user->hasVerifierRole()
        || Yii::$app->user->hasOnDemandCheckerRole()
        
       ): ?>
<a href="<?php echo isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $studentModel['guid']]) : 'javascript:void(0);'; ?>" class="button blue small pull-right has-margin-right-10" data-guid='<?= $studentModel['guid']?>'> View Student</a>
<?php endif; ?>
<a href="<?php echo isset($historyUrl) ? yii\helpers\Url::toRoute([$historyUrl, 'guid' => $studentModel['guid']]) : 'javascript:void(0);'; ?>" class="button yellow small pull-right has-margin-right-10" data-guid='<?= $studentModel['guid']?>'> View Student Eservices</a>
