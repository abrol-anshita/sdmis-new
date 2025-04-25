<?php
use common\models\StudentEservice;
use \yii\helpers\Url;
use common\models\Eservice;
use common\models\AccountHead;

$docParams = [
    'selectCols' => ['student_eservice.media_id', 'media.cdn_path'],
    'joinMedia' => TRUE,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$requestDocuments = '';
$deliveryTypeArr = \common\models\Eservice::getDeliveryType();
$this->registerJs('StudentEserviceController.reverifyEservice();');
$this->registerJs('StudentEserviceController.finalVerifyEservice();');
$this->registerJs('StudentEserviceController.verifyEservice();');
$this->registerJs('StudentEserviceController.rejectEservice();');
$this->registerJs('StudentEserviceController.confirmEservice();');
$this->registerJs('StudentEserviceController.forwardEservice();');
$this->registerJs('StudentEserviceController.toPendingEservice();');
$this->registerJs('StudentEserviceController.markMastername();');
$this->registerJs('StudentEserviceController.checkEserviceSuspension();');
$this->registerJs('CommonStudentController.getUnMaskData();');
//$this->registerJs('StudentEserviceController.forwardEvalVerifier();');
//$this->registerJs('StudentEserviceController.forwardEvalApprover();');
$this->registerJs('StudentEserviceController.forwardToComputerUnitEservice();');
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$params['selectCols'] = array('id', 'guid');
$studentModel = \common\models\Student::findById($model->student_id, $params);
?>

<section class="widget__wrapper">
    <div class="is__review-container">
        <div class="fullwidth">
            <?php if (!empty(\Yii::$app->session->has('summaryUrl'))): ?> 
                <a class="btn btn-info pull-right small text-white" href="<?= \Yii::$app->session->get('summaryUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            <?php endif; ?>
            <?= $this->render('partials/_action-btn.php', ['model' => $model, 'actionUrl' => $actionUrl, 'historyUrl' => $historyUrl, 'existMastername' => $existMastername,'existStudentModel' => $existStudentModel, 'studentModel' => $studentModel]) ?>
            <?php if (Yii::$app->user->hasStudentEserviceVerifierRole()): ?>
                <a href="<?= yii\helpers\Url::toRoute(['/student/add-short-fee', 'guid' => $studentModel['guid'], 'type' => [AccountHead::TYPE_E_SERVICES]]) ?>" class="btn btn-info pull-right small text-white">Add Short Fee</a>
            <?php endif; ?>
        </div>  
        <?php $metaData = json_decode($model->comments); 
        //print_r($metaData);exit;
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
            
        ?>
        <?php 
        $label1 = 'First Supporting Document';
        $label2 = 'Second Supporting Document';
        $label3 = 'Third Supporting Document';
        if($model->eservice_id == Eservice::NAME_CHANGE){
            $label1 = 'First Newspaper Detail';
            $label2 = 'Second Newspaper Detail';
            $label3 = 'Gazette Notification';
        }
        
        if(in_array($model->eservice_id,[Eservice::NAME_CORRECTION, Eservice::FATHER_NAME_CORRECTION, Eservice::MOTHER_NAME_CORRECTION] )){
            $label1 = 'Valid Document issued by Authority';
            $label2 = 'Affidavit';
        }
        
        if(in_array($model->eservice_id,[Eservice::DOB_CORRECTION] )){
            $label1 = 'Birth Cerificate from the concerned Authority';
            $label2 = 'Affidavit';
        }
        ?>
        <div class="is__review-section has-margin-top-20">
            <?php if($model->eservice_id != common\models\Eservice::RE_UPLOAD_TMA): ?>
                <?php if(isset($model->media->cdn_path) && !empty($model->media->cdn_path)): ?>
                    <div class="is__review-section--title">
                        <span class="text">DOCUMENTS
                            <?php if ($model->status == StudentEservice::STATUS_APPROVED) {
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
            <?php endif; ?>

            <?php if($model->eservice_id == common\models\Eservice::RE_UPLOAD_TMA): ?>
                <?php if(isset($model->media->cdn_path) && !empty($model->media->cdn_path)): ?>
                    <div class="is__review-section--title">
                        <span class="text">DOCUMENTS
                            <?php if ($model->status == StudentEservice::STATUS_APPROVED) {
                            echo '<span class="green">(Approved)</span>'; 
                            }?>
                        </span>

                    </div>
                    <ul class="is__review-section__img-wrap">
                        <li class="danger">
                            
                                
                            <iframe src="<?=  Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path) ?>#toolbar=0" title=""  style="width: 350px;height: 300px;" ></iframe>
                            <figcaption>New TMA</figcaption>
                            
                        </li>
                        <?php if(isset($model->previousMedia->cdn_path) && !empty($model->previousMedia->cdn_path)): ?>
                            <li class="danger">
                                
                                <iframe src="<?=  Yii::$app->amazons3->getPrivateMediaUrl($model->previousMedia->cdn_path) ?>#toolbar=0" title=""  style="width: 350px;height: 300px;" ></iframe>
                                
                                <figcaption>Previous TMA</figcaption>
                                
                            </li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            <?php endif; ?>   
            <div class="clearfix"></div>
            <?= $this->render('partials/_eservice-additional-details', ['model' => $model]) ?>
            <?php if($model->eservice_id == common\models\Eservice::STUDY_CENTER_CHANGE): ?>
             <?= $this->render('partials/_study-center-details', ['model' => $model]) ?>
            <?php endif; ?>
            <?= $this->render('partials/_eservice-details', ['model' => $model]) ?>
            <?= $this->render('partials/_student-details', ['model' => $model]) ?>
            <?= $this->render('partials/_toc-details', ['model' => $model]) ?>
            <?= $this->render('partials/_writer-details', ['model' => $model]) ?>
            <?php if(!empty($model->student_fees_id)): ?>
                <?= $this->render('partials/_fee-details', ['model' => $model]) ?>
            <?php endif; ?>
        </div>
        <div class="clearfix"></div>
        <div class="is__review-section has-margin-top-20">
            <?php if(!empty($studentDocuments[\common\models\StudentDocument::PHOTO]) && in_array($model->eservice_id, array(\common\models\Eservice::PHOTOGRAPH_CHANGE, \common\models\Eservice::IDENTITY_CARD ))): ?>
            <div class="is__review-section--title"><span class="text">Student Photograph</span></div>
                <ul class="is__review-section__img-wrap">
                     <li>
                        <a href="javascript:;">
                            <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PHOTO]) ?>">
                                <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PHOTO]) ?>" alt="image" />
                            </figure>
                        </a>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->render('partials/_eservice-modal', ['model' => $model]) ?>
