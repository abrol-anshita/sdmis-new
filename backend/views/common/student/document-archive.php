<?php
use yii\helpers\Url;

$docParams = [
    'selectCols' => ['student_document_archive.*', 'media.cdn_path', 'media.created_on'],
    'joinMedia' => TRUE,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentDocuments = \common\models\StudentDocumentArchive::findByStudentId($model->id, $docParams);
?>
<?php

use common\models\Student;

$docParams = [
    'selectCols' => ['student_document.*', 'media.cdn_path', 'media.created_on'],
    'joinMedia' => TRUE,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$this->registerJs('CommonStudentController.docRequiredAdmission();');
$this->registerJs('CommonStudentController.rejectAdmission();');
$this->registerJs('CommonStudentController.createUpdate();');
?>
<section class="adm-c-mainContainer">
    <div class="">
        <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
            <div class="adm-u-flexed adm-u-justify-end">
                <a class="btn theme-button adm-u-pad15_22 text-light mb-3 " href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div> 
        <?php endif; ?>
        <div class="is__review-section has-margin-top-20">
            <?php if (!Yii::$app->user->hasStudyCenterRole()): ?>
                <div class="is__review-section--title"><span class="text">DOCUMENTS</span></div>
                <?php if (!empty($studentDocuments)): ?>
                    <ul class="is__review-section__img-wrap">
                        <?php foreach ($studentDocuments as $doc): ?>
                            <?php
                            $update = 1;
                            if ($doc['is_approved'] !== \common\models\StudentDocument::IS_APPROVED_YES || $doc['is_approved'] !== \common\models\StudentDocument::IS_REJECTED_YES) {
                                $update = 0;
                            }
                            ?>
                            <li class="danger">
                                <figure  data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']) ?>">
                                    <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']) ?>" alt="image">
                                </figure>
                                <div class="content-section">
                                    <?php $date = !empty($doc['modified_date']) ? $doc['modified_date'] : $doc['created_on'] ?>
                                    <div class="content-section--title">
                                        <?= \common\models\StudentDocument::getTypeName($doc['type']) ?>
                                        <small>
                                            <?= !empty($date) ? '(' . date('d-F-Y h:i:s', $date) . ')' : '' ?>
                                        </small>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-center no-data  top-padding" style="padding: 20px;">No Document(s) found.</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
