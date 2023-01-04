<?php
use common\models\StudentResultCorrectionDocument;
use \yii\helpers\Url;

$this->registerJs('StudentResultCorrectionController.assignToUser();');
Yii::$app->session->set('backUrl', Url::current([], TRUE));

$docParams = [
    'selectCols' => ['student_result_correction_document.*', 'media.cdn_path', 'media.id AS mediaId', 'media.created_on','media.modified_on'],
    'joinMedia' => TRUE,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentDocuments = StudentResultCorrectionDocument::findByStudentResultCorrectionId($model->id, $docParams);
?>

<section class="widget__wrapper">
    <div class="is__review-container">
         <div class="fullwidth">
    <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?>        
            <a class="btn btn-info pull-right small text-white" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>        
    <?php endif; ?>
            <?= $this->render('partials/_action-btn.php',['model' => $model,'historyUrl' => $historyUrl]) ?>
             </div>
    
<div class="clearfix"></div>
    <div class="has-margin-top-20">
        <div class="u-generic__box design2 cmt-15">
            <div class="adm-c-readOnly__screen design1">
                <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">Documents</div>
                        </div> 
                        </div>
                </div>
            </div>
        </div>
        <ul class="is__review-section__img-wrap">
             <?php foreach ($studentDocuments as $doc): ?>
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
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>                
    </div>                        
        <?= $this->render('partials/_result-correction-details', ['model' => $model]) ?>
        <?= $this->render('partials/_student-details', ['model' => $model]) ?>
        <?php if(!empty($model->student_fee_id)): ?>
            <?= $this->render('partials/_fee-details', ['model' => $model]) ?>
        <?php endif; ?>
</div>
</section>

<?= $this->render('partials/_result-correction-modal', ['model' => $model]) ?>