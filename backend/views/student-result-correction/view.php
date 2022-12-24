<?php
use common\models\StudentEservice;
use \yii\helpers\Url;
use common\models\Eservice;

$docParams = [
    'selectCols' => ['student_eservice.media_id', 'media.cdn_path'],
    'joinMedia' => TRUE,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$requestDocuments = '';

//$this->registerJs('StudentEserviceController.reverifyEservice();');
//$this->registerJs('StudentEserviceController.finalVerifyEservice();');
//$this->registerJs('StudentEserviceController.verifyEservice();');
//$this->registerJs('StudentEserviceController.rejectEservice();');
//$this->registerJs('StudentEserviceController.confirmEservice();');
//$this->registerJs('StudentEserviceController.forwardEservice();');
//$this->registerJs('StudentEserviceController.toPendingEservice();');
//$this->registerJs('StudentEserviceController.markMastername();');
//$this->registerJs('StudentEserviceController.checkEserviceSuspension();');
//$this->registerJs('StudentEserviceController.forwardEvalVerifier();');
//$this->registerJs('StudentEserviceController.forwardEvalApprover();');

Yii::$app->session->set('backUrl', Url::current([], TRUE));
?>

<section class="widget__wrapper">
    <div class="is__review-container">
        <div class="fullwidth">
            <?php if (!empty(\Yii::$app->session->has('summaryUrl'))): ?> 
                <a class="btn btn-info pull-right small text-white" href="<?= \Yii::$app->session->get('summaryUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            <?php endif; ?>
            <?php //$this->render('partials/_action-btn.php', ['model' => $model, 'actionUrl' => $actionUrl, 'historyUrl' => $historyUrl, 'existMastername' => $existMastername,'existStudentModel' => $existStudentModel]) ?>
        </div>  
        <?php $metaData = json_decode($model->comments); 
        //print_r($metaData);exit;
         ?>
        <div class="is__review-section has-margin-top-20">
                       
            <div class="clearfix"></div>
            
            <?= $this->render('partials/_eservice-details', ['model' => $model]) ?>
            <?= $this->render('partials/_student-details', ['model' => $model]) ?>
            <?php if(!empty($model->student_fee_id)): ?>
                <?= $this->render('partials/_fee-details', ['model' => $model]) ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->render('partials/_eservice-modal', ['model' => $model]) ?>
