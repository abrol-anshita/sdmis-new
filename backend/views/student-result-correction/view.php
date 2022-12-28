<?php
use common\models\StudentResultCorrection;
use \yii\helpers\Url;
use common\models\ResultCorrection;


$this->registerJs('StudentResultCorrectionController.verifyResultCorrection();');
Yii::$app->session->set('backUrl', Url::current([], TRUE));
?>

<section class="widget__wrapper">
     <div class="adm-c-alert__customized" >
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="is__review-container">
        <div class="fullwidth">
            <?php if (!empty(\Yii::$app->session->has('summaryUrl'))): ?> 
                <a class="btn btn-info pull-right small text-white" href="<?= \Yii::$app->session->get('summaryUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            <?php endif; ?>            
            <?= $this->render('partials/_action-btn.php', ['model' => $model]) ?>
        </div>  
        <?php $metaData = json_decode($model->comments); 
        if(isset($metaData->photo)){
                $writerPhoto = common\models\Media::findById($metaData->photo);
            }
            if(isset($metaData->aadhar)){
                $writerAadhar = common\models\Media::findById($metaData->aadhar);
            }
            if(isset($metaData->address_proof)){
                $addressProof = common\models\Media::findById($metaData->address_proof);
            }
            if(isset($metaData->supporting_document_2)){
                $document2 = common\models\Media::findById($metaData->supporting_document_2);
            } 
            if(isset($metaData->supporting_document_3)){
                $document3 = common\models\Media::findById($metaData->supporting_document_3);
            }            
            
            $label1 = 'First Supporting Document';
            $label2 = 'Second Supporting Document';
            $label3 = 'Third Supporting Document';
         ?>
        <div class="is__review-section has-margin-top-20">
            
           <?php 
           //echo "<pre>";
           //print_r($model->media->cdn_path);exit;
           if(isset($model->media->cdn_path) && !empty($model->media->cdn_path)): ?>
                    <div class="is__review-section--title">
                        <span class="text">DOCUMENTS
                            <?php if ($model->status == StudentResultCorrection::STATUS_VERIFIED) {
                            echo '<span class="green">(Approved)</span>'; 
                            }?>
                        </span>

                    </div>
                    <ul class="is__review-section__img-wrap">
                        <li class="danger">
                            <figure  data-fancybox="gallery" href="<?= !empty($model->media->cdn_path) ? Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path) : '' ?>">
                                <img src="<?= !empty($model->media->cdn_path) ? Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path) : ''?>" alt="image">
                                <figcaption><?= $label1; ?></figcaption>
                            </figure>
                        </li>
                        <?php if(isset($model->previousMedia->cdn_path) && !empty($model->previousMedia->cdn_path)): ?>
                            <li class="danger">
                                <figure  data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($model->previousMedia->cdn_path) ?>">
                                    <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($model->previousMedia->cdn_path) ?>" alt="image">
                                    <figcaption>Document</figcaption>
                                </figure>
                            </li>
                        <?php endif; ?>
                        <?php if(isset($metaData->photo) && !empty($metaData->photo)): ?>
                            <li class="danger">
                                <figure  data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($writerPhoto['cdn_path']) ?>">
                                    <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($writerPhoto['cdn_path']) ?>" alt="image">
                                    <figcaption>Writer Photo</figcaption>
                                </figure>
                            </li>
                        <?php endif; ?>
                        <?php if(isset($metaData->aadhar) && !empty($metaData->aadhar)): ?>
                            <li class="danger">
                                <figure  data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($writerAadhar['cdn_path']) ?>">
                                    <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($writerAadhar['cdn_path']) ?>" alt="image">
                                    <figcaption>Writer Aadhar</figcaption>
                                </figure>
                            </li>
                        <?php endif; ?>
                        <?php if(isset($metaData->address_proof) && !empty($metaData->address_proof)): ?>
                            <li class="danger">
                                <figure  data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($addressProof['cdn_path']) ?>">
                                    <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($addressProof['cdn_path']) ?>" alt="image">
                                    <figcaption>Address Proof</figcaption>
                                </figure>
                            </li>
                        <?php endif; ?>
                        <?php if(isset($metaData->supporting_document_2) && !empty($metaData->supporting_document_2)): ?>
                            <li class="danger">
                                <figure  data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($document2['cdn_path']) ?>">
                                    <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($document2['cdn_path']) ?>" alt="image">
                                    <figcaption><?= $label2; ?></figcaption>
                                </figure>
                            </li>
                        <?php endif; ?>
                        <?php if(isset($metaData->supporting_document_3) && !empty($metaData->supporting_document_3)): ?>
                            <li class="danger">
                                <figure  data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($document3['cdn_path']) ?>">
                                    <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($document3['cdn_path']) ?>" alt="image">
                                    <figcaption><?= $label3; ?></figcaption>
                                </figure>
                            </li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>            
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
