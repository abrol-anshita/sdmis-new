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
<div class="adm-c-mainContainer">
    <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?>
        <div class="fullwidth"> 
            <a class="btn btn-info pull-right small text-white" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a> 
        </div>
    <?php endif; ?>
    <?= $this->render('partials/_action-btn.php',['model' => $model]) ?>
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
                        <span class="croppingImages" data-id="<?= $doc['mediaId'] ?>" data-studentguid="<?= $model->guid ?>" title="Resize or Crop Media" data-path="<?= Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']) ?>" style="height: 25px; width: 25px;background-color: #e73c51;border-radius: 50%;display: inline-block;cursor: pointer;position: absolute; right: 10px; top: 5px;"><i class="fa fa-crop" style="color: #fff;left: 5px;top: 3px;position: relative;"></i></span>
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
<div class="is__review-section has-margin-top-20">
    <div class="is__review-section--title">
        <?= $this->render('partials/_result-correction-details', ['model' => $model]) ?>
        <?= $this->render('partials/_student-details', ['model' => $model]) ?>
        <?php if(!empty($model->student_fee_id)): ?>
            <?= $this->render('partials/_fee-details', ['model' => $model]) ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->render('partials/_result-correction-modal', ['model' => $model]) ?>
