<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\CentreRegistration;
use common\models\CentreRegistrationDocument;

$this->title = 'Centre Inspection';
// $this->registerJs('CentreInspectionController.createUpdate();');
$disableClassEl = '';
$disableClass = '';
$disableClassAddr = '';



$docParams = [
    'selectCols' => ['centre_registration_document.*', 'media.cdn_path', 'media.id AS mediaId', 'media.created_on', 'media.media_type'],
    'joinMedia' => 'innerJoin',
    'category' => CentreRegistrationDocument::CATEGORY_INSPECTION,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$centerDocuments = CentreRegistrationDocument::findByCentreRegistrationId($centreModel->id, $docParams);

$allowApproveDocument = TRUE;
// if ($model->application_status == CentreRegistration::STATUS_APPROVED || $model->application_status == CentreRegistration::STATUS_REJECTED) {
//     $allowApproveDocument = TRUE;
// }

?>

<div class="c-bodycontentwrap c-bodycontentwrap-xs">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="c-bodycontentwrap__centerwrap ">
                    <div class="g-elem_28 g-elem_28-xs">
                        <div class="g-elem_28__formsection">
                        <?php
                        $form = ActiveForm::begin([
                                    'id' => 'InspectionForm',
                                    'options' => [
                                        'class' => 'widget__wrapper-searchFilter',
                                        'autocomplete' => 'off',
                                        'enctype' => 'multipart/form-data'
                                    ],
                                ]);
                        ?>
                            <div class="g-elem_11 g-elem_11--withIcon g-elem_11--withIcon-arrow g-elem_11--withShadow  g-elem_11--withBg g-elem_11--withBg-primary g-elem_11-xs mt-0 mb-0" id="accordion2">
                                <div class="card active">
                                    <div class="card-header" id="headingfour">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"> <i class="fa fa-file"></i>
                                                Document Upload
                                            </button>
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="c-form c-form-xs u-fieldRadius8 u-fieldShadow u-fieldBorderClr1 u-fieldHeight50 cmt-20Imp">                                                
                                        <div class="document--section" data-center-registration-guid="<?= $centreRegistrationGuid ?>">                                                
                                            <div class = "row">
                                                <div class="col-12 col-md-6">
                                                    <label>Centre Inspection Report Document</label>
                                                    <?= $form->field($model, 'inspection_report')->fileInput()->label(false) ?>
                                                    <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[CentreRegistrationDocument::TYPE_INSPECTION_REPORT]['url']) ? $documents[CentreRegistrationDocument::TYPE_INSPECTION_REPORT]['url'] : "javascript:;" ?>" target="_blank" rel="noopener noreferrer"><?= !empty($documents[CentreRegistrationDocument::TYPE_INSPECTION_REPORT]['name']) ? $documents[CentreRegistrationDocument::TYPE_INSPECTION_REPORT]['name'] : "" ?></a>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <label>Inspection Report Additional Document</label>
                                                    <?= $form->field($model, 'additional_document')->fileInput()->label(false) ?>
                                                    <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[CentreRegistrationDocument::TYPE_INSPECTION_ADDITIONAL_DOCUMENT]['url']) ? $documents[CentreRegistrationDocument::TYPE_INSPECTION_ADDITIONAL_DOCUMENT]['url'] : "javascript:;" ?>" target="_blank" rel="noopener noreferrer"><?= !empty($documents[CentreRegistrationDocument::TYPE_INSPECTION_ADDITIONAL_DOCUMENT]['name']) ? $documents[CentreRegistrationDocument::TYPE_INSPECTION_ADDITIONAL_DOCUMENT]['name'] : "" ?></a>
                                                </div>
                                                <div class="col-12 col-md-6">
                                                    <?=
                                                        $form->field($model, 'comments')->textArea([
                                                            'id' => 'comments',
                                                            'class' => 'form-control',
                                                            'rows' => 10,
                                                            'style' => 'height:auto !important;',
                                                            'placeholder' => 'Report Submitted',
                                                            'value' => 'Report Submitted'
                                                        ])->label('<span class="is__form__label--title">Comments (If any)</span>');
                                                    ?>
                                                <div class="g-elem_28__buttonwrap-btsection next">
                                                    <?= Html::submitButton('Submit <i class="fa fa-chevron-right" aria-hidden="true"></i>', ['class' => 'link active' , 'id' => 'submitButton']) ?>
                                                </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php ActiveForm::end(); ?>
                            <?php if (!empty($centerDocuments)): ?>
                                <div class="g-elem_11 g-elem_11--withIcon g-elem_11--withIcon-arrow g-elem_11--withShadow  g-elem_11--withBg g-elem_11--withBg-primary g-elem_11-xs mt-0 mb-0" id="accordion2">
                                    <div class="card active">
                                        <div class="card-header" id="headingfour">
                                            <h5 class="mb-0">
                                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"> <i class="fa fa-file"></i>
                                                    Document Uploaded
                                                </button>
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <table class="table table--customize table-bordered"> 
                                                <thead>
                                                    <tr>
                                                        <th class="highlight">Document</th>                                                                                   
                                                        <th class="highlight">Status</th>
                                                        <th class="highlight">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>                            
                                                    <?php foreach ($centerDocuments as $doc): ?>
                                                        <tr>
                                                            <td><strong><?= CentreRegistrationDocument::getTypeName($doc['type'], $doc['category']) ?></strong></td>                                                
                                                            <td>
                                                                <?= CentreRegistrationDocument::getStatusTypeName($doc['is_approved']) ?>
                                                            </td>
                                                            <td>
                                                            <a href="<?= Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']) ?>" target="_blank" rel="noopener noreferrer">View</a>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


