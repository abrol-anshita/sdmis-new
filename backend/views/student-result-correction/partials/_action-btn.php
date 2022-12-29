<?php
use common\models\StudentResultCorrection;
use common\models\Student;

$params['selectCols'] = array('id', 'guid');
$studentResultCorrectionModel = \common\models\StudentResultCorrection::findById($model->id, $params);
?>
 <div class="dropdown pull-right">
        <a class="btn btn-flat mb-3 btn-warning mb-3 text-light adm-u-pad19_14 small pull-right has-margin-right-10 small dropdown-toggle" href="javascript:;" data-toggle="dropdown">Action </a>
        <ul class="dropdown-menu" data-guid='<?= $model->guid ?>'>
           
        <?php if ($model->status == StudentResultCorrection::IS_NOT_PROCESS) :
          
            ?>       
        <li>
        <a class="dropdown-item" href="<?= \yii\helpers\Url::toRoute(['student-result-correction/verify-student-result-correction']) ?>?guid=<?= $model->guid ?>">
            <i class="fa fa-thumbs-up"></i>&nbsp;&nbsp;Verify Request
        </a>
        </li>
        <?php endif; ?>
</ul>
    </div>
