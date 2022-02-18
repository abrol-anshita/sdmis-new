<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->registerJs('TmaController.createUpdate()');

?>
<?php 
    if($model->tma_evaluation_status == \common\models\StudentSubject::IS_TMA_EVALUATED_YES){
        
?>
<div class="container">
    
    <div class="centre__content">
        <h1 class="title">Tma Marks Question Wise</h1>
        <div class="container" >
            <div class="row" style= 'border: 1px solid #000;margin-top: 16px;'>
                <div class="col-4" style ="border-right: 1px solid #000; padding: 14px;">
                    Question-1 : 
                <?= $model->tma_q1_mark ? $model->tma_q1_mark : '0'; ?>
                </div>
                <div class="col-4" style ="border-right: 1px solid #000; padding: 14px;">
                    Question-2 :
                <?= $model->tma_q2_mark ? $model->tma_q2_mark : '0'; ?>
                </div>
                <div class="col-4" style ="border-right: 1px solid #000; padding: 14px;">
                    Question-3 :
                <?= $model->tma_q3_mark ? $model->tma_q3_mark : '0'; ?> 
                </div>
            </div>
            <div class="row" style= 'border: 1px solid #000;'>
                <div class="col-4" style ="border-right: 1px solid #000; padding: 14px;">
                    Question-4 :
                    <?= $model->tma_q4_mark ? $model->tma_q4_mark : '0'; ?>
                </div>
                <div class="col-4" style ="border-right: 1px solid #000; padding: 14px;">
                    Question-5 :
                    <?= $model->tma_q5_mark ? $model->tma_q5_mark : '0'; ?>
                </div>
                <div class="col-4" style ="border-right: 1px solid #000; padding: 14px;">
                    Question-6 :
                    <?= $model->tma_q6_mark ? $model->tma_q6_mark : '0' ; ?>
                </div>
            </div>
        </div>
       
        
    </div>
                
    
</div>
<?php
    }
?>
