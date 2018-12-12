<?php
use common\models\StudentEservice;
//$actionUrl = "/student/view-details"; 
$params['selectCols'] = array('id','guid');
$studentModel = \common\models\Student::findById($model->student_id, $params);
?>
<?php //if (Yii::$app->user->hasAdminRole() ||  Yii::$app->user->hasSubAdminRole()): ?>
    <div class="action-btn">
        <?php if ($model->status == StudentEservice::STATUS_APPROVED): ?>
            <a href="javascript:void(0);" class="button blue small pull-right">Student E-Service Approved</a>
        <?php elseif ($model->status == StudentEservice::STATUS_REJECTED): ?>
            <a href="javascript:void(0);" class="button red small pull-right">Student E-Service Rejected</a>
        <?php elseif ($model->status == StudentEservice::STATUS_VERIFIED): ?>
        <a href="javascript:void(0);" class="button yellow small pull-right">Student E-Service Verified</a>
         <?php if (Yii::$app->user->hasAdminRole() ||  Yii::$app->user->hasSubAdminRole()): ?>
        <a href="javascript:void(0);" class="button green small pull-right confirmEservice has-margin-right-10" data-guid='<?= $model->guid ?>'> Confirm Request</a>
         <?php endif; ?>
        <?php else: ?>
            <?php if (Yii::$app->user->hasAdminRole() ||  Yii::$app->user->hasSubAdminRole()): ?>
            <a href="javascript:void(0);" class="button blue small pull-right confirmEservice has-margin-right-10" data-guid='<?= $model->guid ?>'> Confirm Request</a>
            <?php endif; ?>
            <a href="javascript:void(0);" class="button yellow small pull-right verifyEservice has-margin-right-10" data-guid='<?= $model->guid ?>'> Verify Request</a>
            <a href="javascript:void(0);" class="button red small pull-right rejectEservice has-margin-right-10" data-guid='<?= $model->guid ?>'>Reject Request</a>
<!--            <a href="javascript:void(0);" class="button grey small pull-right docRequiredEservice has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</a>-->
        <?php endif; ?>
        <a href="<?php echo isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $studentModel['guid']]): 'javascript:void(0);' ; ?>" class="button blue small pull-right has-margin-right-10" data-guid='<?= $model->guid ?>'> View Student</a>
        <?php if (Yii::$app->user->hasAdminRole() ||  Yii::$app->user->hasSubAdminRole()): ?>
        <a href="https://results.nios.ac.in/" class="button green small pull-right has-margin-right-10" target = "_blank"> View Result</a>
        <?php endif; ?>
    </div>
<?php //endif; ?>