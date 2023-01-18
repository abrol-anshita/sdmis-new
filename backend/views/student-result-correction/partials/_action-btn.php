<?php
use common\models\StudentResultCorrection;
$params['selectCols'] = array('id', 'guid');
$studentModel = \common\models\Student::findById($model->student_id, $params);
 
?>
<div class="dropdown pull-right">
        <a class="btn btn-flat mb-3 btn-warning mb-3 text-light adm-u-pad19_14 small pull-right has-margin-right-10 small dropdown-toggle" href="javascript:;" data-toggle="dropdown">Action </a>
        <ul class="dropdown-menu" data-guid='<?= $model->guid; ?>'>
          
        <?php if ((Yii::$app->user->hasResultCorrectionVeRole()
                ||  Yii::$app->user->hasAdminRole() 
                && !Yii::$app->user->hasDdEvaluationRole()
                && !Yii::$app->user->hasRCellStaffRole()
                )
                && $model->status == StudentResultCorrection::IS_NOT_PROCESS) :?>  
            
            <li>
            <a class="dropdown-item" href="<?= \yii\helpers\Url::toRoute(['student-result-correction/verify-student-result-correction']) ?>?guid=<?= $model->guid ?>">
                <i class="fa fa-thumbs-up"></i>&nbsp;&nbsp;Verify Request
            </a>
            </li>
        
        <?php endif; ?>
            
        <?php if ((Yii::$app->user->hasDdEvaluationRole()
                ||  Yii::$app->user->hasAdminRole())
                && $model->status == StudentResultCorrection::STATUS_VERIFIED) : ?>
            <li>
            <a class="dropdown-item assignToUser" href="javascript:;">
                <i class="fa fa-share-square"></i>&nbsp;&nbsp;Assign To User
            </a>
            </li>
           <?php endif; ?> 
            <li>
                <a  class="dropdown-item" href="<?= yii\helpers\Url::toRoute(['print-form']) ?>?guid=<?= $model->guid ?>" target ="_blank" >
                    <i class="icon fa fa-print"></i> 
                    Print</a>
            </li>
            <?php if(Yii::$app->user->hasRCellStaffRole() ||  Yii::$app->user->hasAdminRole()):?>
                  <li class="red">
                        <a class="dropdown-item finalComment" href="javascript:;" data-guid='<?= $model->guid ?>'>
                            <i class="fa fa-comment"></i>&nbsp;&nbsp;Give Final Comments
                        </a>
                    </li>
                    <li class="red">
                        <a class="dropdown-item docRequired" href="javascript:;" data-guid='<?= $model->guid ?>'>
                            <i class="fa fa-share"></i>&nbsp;&nbsp;Document Required
                        </a>
                    </li>
             <?php endif; ?>
            <?php if(Yii::$app->user->hasResultCorrectionVeRole()
                || Yii::$app->user->hasDdEvaluationRole()
                || Yii::$app->user->hasRCellStaffRole()
                ||  Yii::$app->user->hasAdminRole()        
                ):?>
                <li class="red">
                    <a class="dropdown-item rejectRequest" href="javascript:;">
                        <i class="fa fa-times"></i>&nbsp;&nbsp;Reject Request
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
    <?php if(Yii::$app->user->hasRCellStaffRole()
        ||  Yii::$app->user->hasAdminRole()        
                ):?>
<button href="javascript:void(0);" class="btn btn-secondary small pull-right docRequired has-margin-right-10" data-guid='<?= $model->guid ?>'>Document Required</button>
<?php endif; ?>
<a href="<?php echo isset($historyUrl) ? yii\helpers\Url::toRoute([$historyUrl, 'guid' => $studentModel['guid']]) : 'javascript:void(0);'; ?>" class="btn btn-flat mb-3 btn-warning mb-3 text-light adm-u-pad19_14 small pull-right has-margin-right-10" data-guid='<?= $studentModel['guid'] ?>'> View Student Result Correction</a>
