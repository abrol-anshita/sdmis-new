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
                    'subject_expert_document.*', 'media.cdn_path', 'media.filename'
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


<!--Body content section start-->
<div class="container">
    <div class="row">
        <div class="col-12">
            <?= $this->render('_tabs.php', ['model' => $model, 'doc' => 1]) ?>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-file-o"></i></span>
                                    <span class="is__accordion__header--title">Document Upload</span>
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
                                                <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[SubjectExpertDocument::TYPE_PHOTO]['url']) ? $documents[SubjectExpertDocument::TYPE_PHOTO]['url'] : "javascript:;" ?>" target="_blank" rel="noopener noreferrer"><?= !empty($documents[SubjectExpertDocument::TYPE_PHOTO]['name']) ? $documents[SubjectExpertDocument::TYPE_PHOTO]['name'] : "" ?></a>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label>Aadhaar Photo</label>
                                                <?= $form->field($model, 'aadhaar_media')->fileInput()->label(false) ?>
                                                <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[SubjectExpertDocument::TYPE_AADHAAR]['url']) ? $documents[SubjectExpertDocument::TYPE_AADHAAR]['url'] : "javascript:;" ?>" target="_blank" rel="noopener noreferrer"><?= !empty($documents[SubjectExpertDocument::TYPE_AADHAAR]['name']) ? $documents[SubjectExpertDocument::TYPE_AADHAAR]['name'] : "" ?></a>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label>Highest Qualification Document</label>
                                                <?= $form->field($model, 'document_media')->fileInput()->label(false) ?>
                                                <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[SubjectExpertDocument::TYPE_DOCUMENT]['url']) ? $documents[SubjectExpertDocument::TYPE_DOCUMENT]['url'] : "javascript:;" ?>" target="_blank" rel="noopener noreferrer"><?= !empty($documents[SubjectExpertDocument::TYPE_DOCUMENT]['name']) ? $documents[SubjectExpertDocument::TYPE_DOCUMENT]['name'] : "" ?></a>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label>Employment Certificate / Experience Certificate</label>
                                                <?= $form->field($model, 'employment_media')->fileInput()->label(false) ?>
                                                <a style="font-size:12px;color:#56bdea;" href="<?= !empty($documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['url']) ? $documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['url'] : "javascript:;" ?>" target="_blank" rel="noopener noreferrer"><?= !empty($documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['name']) ? $documents[SubjectExpertDocument::TYPE_EMPLOYMENT]['name'] : "" ?></a>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
                <div class="is__accordion__paging white--bg">
                <?= Html::a('Previous', ['other-details'], ['class' => 'is__accordion__paging--prev', 'name' => 'button']) ?>
                    <?= Html::submitButton('Next', ['class' => 'is__accordion__paging--next active', 'id' => 'doc-submit']) ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>