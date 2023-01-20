<?php
use \common\models\StudentResultCorrection;
use common\models\StudentResultCorrectionDocument;
use \yii\helpers\Url;

$this->registerJs('StudentResultCorrectionController.assignToUser();');
$this->registerJs('StudentResultCorrectionController.rejectRequest();');
$this->registerJs('StudentResultCorrectionController.spotEvaluation();');
$this->registerJs('StudentResultCorrectionController.giveFinalComments();');
$this->registerJs('StudentResultCorrectionController.approveDocument();');
$this->registerJs('StudentResultCorrectionController.disApproveDocument();');
$this->registerJs('StudentResultCorrectionController.reApproveDocument();');
Yii::$app->session->set('backUrl', Url::current([], TRUE));

$docParams = [
    'selectCols' => ['student_result_correction_document.*', 'media.cdn_path', 'media.id AS mediaId', 'media.created_on','media.modified_on'],
    'joinMedia' => TRUE,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentDocuments = StudentResultCorrectionDocument::findByStudentResultCorrectionId($model->id, $docParams);

$allowApproveDocument = TRUE;
//if ($model->status == StudentResultCorrection::STATUS_APPROVED || $model->status == StudentResultCorrection::STATUS_REJECTED  || $model->status == StudentResultCorrection::STATUS_VERIFIED) {
//    $allowApproveDocument = FALSE;
//}
$url = '';
if (Yii::$app->user->hasAdminRole() ) {
    $url = 'student-result-correction';
}
$logs = common\models\LogStudentResultCorrection::findByStudentResultCorrectionId($model->id);
?>

<section class="widget__wrapper">
    <div class="is__review-container">
         <div class="fullwidth">
    <?php if (!empty(\Yii::$app->session->has('summaryUrl'))): ?>        
            <a class="btn btn-info pull-right small text-white" href="<?= \Yii::$app->session->get('summaryUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>        
    <?php endif; ?>
            <?= $this->render('partials/_action-btn.php',['model' => $model,'historyUrl' => $historyUrl]) ?>
             </div>
    
<div class="is__review-section has-margin-top-20">
    <div class="is__review-section--title">
        <span class="text">DOCUMENTS</span>
        </div>
        <ul class="is__review-section__img-wrap">
             <?php foreach ($studentDocuments as $doc): 
                 //echo "<pre>";print_r($doc);exit;
                 ?>
                
                <li class="danger">
                    <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']) ?>"> <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']) ?>" alt="image">
                    </figure>
                    <div class="content-section">
                        <div class="content-section--title">
                            <small> Doc Upload:
                               Created On:<?= date('d-F h:i A', $doc['created_on']); ?>
                               
                                </small>
                            <br/>
                            <small>
                              Modified On:<?= date('d-F h:i A', $doc['modified_on']); ?> 
                           
                            </small> 
                        </div>
                        <?php if ($allowApproveDocument): ?>
                         <div class="content-section--action action--block" data-url="<?= $url ?>"  data-guid="<?= $model->guid ?>" data-mid="<?= $doc['media_id'] ?>">
                           <?php if(!empty($logs) && $logs['application_status'] == StudentResultCorrection::STATUS_APPROVED):
                                //if ($doc['is_approved'] && $doc['is_approved'] == StudentResultCorrection::STATUS_APPROVED): ?>
                            <a class="approve " href="javascript:;"><i class="fa fa-check"></i>Approved</a>
                             <?php elseif (!empty($logs) && $logs['application_status'] == StudentResultCorrection::STATUS_REJECTED):
                               //elseif ($doc['is_approved'] == StudentResultCorrectionDocument::IS_REJECTED_YES): ?>
                            <?php if (Yii::$app->user->hasAdminRole()) :?>
                               <a class="approve reApproveDoc" href="javascript:;"><i class="fa fa-check"></i>Re Approve</a>
                           <?php endif; ?>
                           <a class="reject" href="javascript:;"><i class="fa fa-close"></i>Rejected</a>
                           <?php elseif(Yii::$app->user->hasRCellStaffRole() || Yii::$app->user->hasAdminRole() || StudentResultCorrection::STATUS_VERIFIED ): ?>
                           <a class="approve approveDoc" href="javascript:;"><i class="fa fa-check"></i>Approve</a>
                           <a class="reject rejectDoc" href="javascript:;"><i class="fa fa-close"></i>Reject</a>
                            <?php endif; ?>
                                 </div>  
                            </div>
                </li>
                <?php endif; ?>
                <?php endforeach; ?>
            </ul>                
                            
        <?= $this->render('partials/_result-correction-details', ['model' => $model]) ?>
        <?= $this->render('partials/_student-details', ['model' => $model]) ?>
        <?php if(!empty($model->student_fee_id)): ?>
            <?= $this->render('partials/_fee-details', ['model' => $model]) ?>
        <?php endif; ?>
    </div>
</div>
</section>
<?= $this->render('partials/_notification-modal', ['model' => $model]) ?>
<?= $this->render('partials/_result-correction-modal', ['model' => $model]) ?>
<?= $this->render('partials/_reject-model', ['model' => $model]) ?>