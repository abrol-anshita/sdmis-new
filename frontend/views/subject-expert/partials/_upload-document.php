<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\SubjectExpertDocument;

$htmlParams = array();
$htmlParams = [
    'multiple' => 'multiple',
    'disabled' => 'disabled'
];
$disableClassEl = '';
$disableClass = '';
$bannerUrl = Yii::$app->params['staticHttpPath'] . "/images/banner/default-banner.jpg"; 

$documents = [];
if ($model->id > 0) {
    
    $DocModel = common\models\SubjectExpertDocument::findBySubjectExpertId($model->id, [
                'selectCols' => [
                    'member_document.*', 'media.cdn_path', 'media.filename'
                ],
                'joinMedia' => 'innerJoin',
                'resultCount' => common\models\caching\ModelCache::RETURN_ALL
    ]);
    if (!empty($DocModel)) {
        foreach ($DocModel as $doc) {
            $documents[$doc['type']]['url'] = Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']);
            $documents[$doc['type']]['name'] = $doc['filename'];
        }

    }
}
?>



<!--Body content section start-->
<div class="c-bodycontentwrap c-bodycontentwrap-xs">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="c-bodycontentwrap__centerwrap ">
                    <?php
                    $form = ActiveForm::begin([
                                'id' => 'SubjectExpertForm',
                                
                                'options' => [
                                    'class' => 'widget__wrapper-searchFilter c-form--registrationForm',
                                    'autocomplete' => 'off',
                                    'enctype' => 'multipart/form-data'
                                ],
                    ]);
                    ?>
                    <?= $this->render('_tabs.php', ['model' => $model, 'doc' => 1]) ?>  
                   

                    <div class="g-elem_28 g-elem_28-xs">
                        <div class="g-elem_28__formsection">
                            <div class="g-elem_11 g-elem_11--withIcon g-elem_11--withIcon-arrow g-elem_11--withShadow  g-elem_11--withBg g-elem_11--withBg-primary g-elem_11-xs mt-0 mb-0" id="accordion2">
                                <div class="card active">
                                    <div class="card-header" id="headingfour">
                                        <h5 class="mb-0">
                                            <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"> <i class="fa fa-file"></i>
                                                Document Upload
                                            </button>
                                        </h5>
                                    </div>
                                    <div id="collapseOne" class="collapse show" aria-labelledby="headingFour" data-parent="#accordion2" style="">
                                        <div class="card-body">
                                            <div class="c-form c-form-xs u-fieldRadius8 u-fieldShadow u-fieldBorderClr1 u-fieldHeight50 cmt-20Imp">
                                                
                                            <div class="document--section" data-center-registration-guid="<?= $model->guid ?>">
                                                
                                                <div class = "row">
                                                <div class="col-12 col-md-6">
                                                        <label>Profile Photo</label>
                                                        <?= $form->field($model, 'profile_media')->fileInput()->label(false) ?>
                                                        <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[SubjectExpertDocument::TYPE_PHOTO]['url']) ? $documents[SubjectExpertDocument::TYPE_PHOTO]['url'] : "javascript:;" ?>" target="_blank"><?= !empty($documents[SubjectExpertDocument::TYPE_PHOTO]['name']) ? $documents[SubjectExpertDocument::TYPE_PHOTO]['name'] : "" ?></a>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label>Aadhaar Photo</label>
                                                        <?= $form->field($model, 'aadhaar_media')->fileInput()->label(false) ?>
                                                        <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[SubjectExpertDocument::TYPE_AADHAAR]['url']) ? $documents[SubjectExpertDocument::TYPE_AADHAAR]['url'] : "javascript:;" ?>" target="_blank"><?= !empty($documents[SubjectExpertDocument::TYPE_AADHAAR]['name']) ? $documents[SubjectExpertDocument::TYPE_AADHAAR]['name'] : "" ?></a>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label>Highest Qualification Document</label>
                                                        <?= $form->field($model, 'document_media')->fileInput()->label(false) ?>
                                                        <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[SubjectExpertDocument::TYPE_DOCUMENT]['url']) ? $documents[SubjectExpertDocument::TYPE_DOCUMENT]['url'] : "javascript:;" ?>" target="_blank"><?= !empty($documents[SubjectExpertDocument::TYPE_DOCUMENT]['name']) ? $documents[SubjectExpertDocument::TYPE_DOCUMENT]['name'] : "" ?></a>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label>Employment Certificate / Experience Certificate</label>
                                                        <?= $form->field($model, 'employment_media')->fileInput()->label(false) ?>
                                                        <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['url']) ? $documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['url'] : "javascript:;" ?>" target="_blank"><?= !empty($documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['name']) ? $documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['name'] : "" ?></a>
                                                    </div>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="g-elem_28__buttonwrap">
                                <div class="g-elem_28__buttonwrap-btsection">
                                
                                    <?= Html::a('<i class="fa fa-chevron-left" aria-hidden="true"></i> Previous', yii\helpers\Url::toRoute(['member/other-details']), ['class' => 'link ' . $disableClass, 'name' => 'button', 'id' => 'state-reset']); ?>
                                    </a>
                                </div>
                                <div class="g-elem_28__buttonwrap-btsection next">
                                    <?= Html::submitButton('Next <i class="fa fa-chevron-right" aria-hidden="true"></i>', ['class' => 'link active' , 'id' => 'submitButton']) ?>
                                </div>
                            </div>

                        </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>