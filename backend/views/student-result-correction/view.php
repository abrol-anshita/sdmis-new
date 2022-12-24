<?php
use common\models\StudentResultCorrection;
use \yii\helpers\Url;
use common\models\ResultCorrection;

$docParams = [
    'selectCols' => ['student_result_correction.media_id', 'media.cdn_path'],
    'joinMedia' => TRUE,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$requestDocuments = '';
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
         ?>
        <div class="is__review-section has-margin-top-20">
                       
            <div class="clearfix"></div>
            
            <?= $this->render('partials/_result-correction-details', ['model' => $model]) ?>
            <?= $this->render('partials/_student-details', ['model' => $model]) ?>
            <?php if(!empty($model->student_fee_id)): ?>
                <?= $this->render('partials/_fee-details', ['model' => $model]) ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->render('partials/_result-correction-modal', ['model' => $model]) ?>
