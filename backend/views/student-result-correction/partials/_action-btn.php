<?php
use common\models\StudentResultCorrection;
$params['selectCols'] = array('id', 'guid');
$studentModel = \common\models\Student::findById($model->student_id, $params);
$resultCorrectionModel = \common\models\ResultCorrection::findById($model->result_correction_id);
?>
<div class="dropdown pull-right">
        <a class="btn btn-flat mb-3 btn-warning mb-3 text-light adm-u-pad19_14 small pull-right has-margin-right-10 small dropdown-toggle" href="javascript:;" data-toggle="dropdown">Action </a>
        <ul class="dropdown-menu" data-guid='<?= $model->guid; ?>'>
          
        <?php if ((Yii::$app->user->hasResultCorrectionVeRole()
                ||  Yii::$app->user->hasAdminRole() 
                || Yii::$app->user->hasSpotEvaluationCentreRole()
                && !Yii::$app->user->hasDdEvaluationRole()
                && !Yii::$app->user->hasRCellStaffRole()
                )
                && ($model->status == StudentResultCorrection::IS_NOT_PROCESS
                || $model->status == StudentResultCorrection::IS_FORWARD)
                
                ) :?>  
            
            <li>
            <a class="dropdown-item" href="<?= \yii\helpers\Url::toRoute(['student-result-correction/verify-student-result-correction']) ?>?guid=<?= $model->guid ?>">
                <i class="fa fa-thumbs-up"></i>&nbsp;&nbsp;Verify Request
            </a>
            </li>
        
        <?php endif; ?>
            
        <?php if ((Yii::$app->user->hasDdEvaluationRole()|| (Yii::$app->user->hasAdminRole())
                && ($model->status == StudentResultCorrection::STATUS_VERIFIED_BY_SE
                    || $model->status == StudentResultCorrection::STATUS_VERIFIED)
                    )
                
                ) : ?>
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
            <?php if((Yii::$app->user->hasRCellStaffRole()  
                    ||  Yii::$app->user->hasAdminRole()) 
                    && $model->status = StudentResultCorrection::STATUS_ASSIGNED )
                :?>
                  <li class="red">
                        <a class="dropdown-item finalComment" href="javascript:;" data-guid='<?= $model->guid ?>'>
                            <i class="fa fa-comment"></i>&nbsp;&nbsp;Give Final Comments
                        </a>
                  </li>
                  <li class="red">
                        <a class="dropdown-item" href="<?= \yii\helpers\Url::toRoute(['student-result-correction/give-final-comments']) ?>?guid=<?= $model->guid ?>">
                            <i class="fa fa-comment"></i>&nbsp;&nbsp;Give Final Comments
                        </a>
                  </li>
                    
             <?php endif; ?>
            <?php if(Yii::$app->user->hasResultCorrectionVeRole() && $resultCorrectionModel['is_forward'] ==\common\models\ResultCorrection::IS_FORWARD_YES): ?>
             <li class="red">
                <a class="dropdown-item spotEvaluation" href="javascript:;" data-guid='<?= $model->guid ?>' >
                    <i class="fa fa-share"></i>&nbsp;&nbsp;Forward To Spot Evaluation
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
 
<a href="<?php echo isset($historyUrl) ? yii\helpers\Url::toRoute([$historyUrl, 'guid' => $studentModel['guid']]) : 'javascript:void(0);'; ?>" class="btn btn-flat mb-3 btn-warning mb-3 text-light adm-u-pad19_14 small pull-right has-margin-right-10" data-guid='<?= $studentModel['guid'] ?>'> View Student Result Correction</a>
<div class="action-btn adm-u-pad19_14  pull-right has-margin-right-10"">
        <?php if ($model->status == StudentResultCorrection::IS_NOT_PROCESS): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Pending</button>
        <?php elseif ($model->status == StudentResultCorrection::STATUS_VERIFIED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Verified</button>
        <?php elseif ($model->status == StudentResultCorrection::STATUS_VERIFIED_BY_SE): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Verified by SE</button>
         <?php elseif ($model->status == StudentResultCorrection::IS_FORWARD): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Forward To SE</button>
        <?php elseif ($model->status == StudentResultCorrection::STATUS_ASSIGNED): ?>            
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Assigned</button>
        <?php elseif ($model->status == StudentResultCorrection::STATUS_CLOSED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Approved</button>
        <?php elseif ($model->status == StudentResultCorrection::DOC_REQUIRED): ?>
            <button href="javascript:void(0);" class="btn btn-info small pull-right">Document Required</button>
        <?php elseif ($model->status == StudentResultCorrection::STATUS_REJECTED): ?>
            <button href="javascript:void(0);" class="btn btn-danger small pull-right has-margin-right-10">Rejected</button>
        <?php endif; ?>
</div>   