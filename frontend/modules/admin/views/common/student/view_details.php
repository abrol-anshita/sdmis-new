<?php
$docParams = [
    'selectCols' => ['student_document.*', 'media.cdn_path'],
    'joinMedia' => TRUE,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentDocuments = \common\models\StudentDocument::findByStudentId($model->id, $docParams);
$isVerifier = Yii::$app->user->hasVerifierUser();

?>
<section class="widget__wrapper">
    <div class="is__review-container">
        <div class="is__review-section">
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
                        <li>
                            <figure  data-fancybox="gallery" href="<?= $doc['cdn_path'] ?>">
                                <img src="<?= $doc['cdn_path'] ?>" alt="image">
                            </figure>
                            <div class="content-section">
                                <div class="content-section--title"><?= \common\models\StudentDocument::getTypeName($doc['type']) ?></div>
                                <?php if($isVerifier):?>
                                    <div class="content-section--action action--block" <?php if (!$update): ?> data-guid="<?= $model->guid ?>" data-mid="<?= $doc['media_id'] ?>" <?php endif ?>>
                                        <?php if ($doc['is_approved'] && $doc['is_approved'] == \common\models\StudentDocument::IS_APPROVED_YES): ?>
                                            <a class="approve " href="javascript:;"><i class="fa fa-check"></i>Approved</a>
                                        <?php elseif ($doc['is_approved'] == \common\models\StudentDocument::IS_REJECTED_YES): ?>
                                            <a class="reject" href="javascript:;"><i class="fa fa-close"></i>Rejected</a>
                                        <?php else: ?>
                                            <a class="approve approveDoc" href="javascript:;"><i class="fa fa-check"></i>Approve</a>
                                            <a class="reject rejectDoc" href="javascript:;"><i class="fa fa-close"></i>Reject</a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif;?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
           
            <?php if($isVerifier):?>
                <a href="javascript:void(0);" class="button blue small pull-right verifyAdmission" data-guid='<?= $model->guid ?>'>Verify Admission</a>
            <?php endif;?>
            <div class="clearfix"></div>
            <div class="is__review-section--title has-margin-top-10"><span class="text">Basic Details </span></div> 
            <ul class="is__review-section__list">
                <li>
                    <span class="is__review-section__list--field">Reference No</span>
                    <span class="is__review-section__list--detail"><?= $model->reference_no ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Course</span>
                    <span class="is__review-section__list--detail"><?= $model->courseCode->name ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Email</span>
                    <span class="is__review-section__list--detail"><?= $model->email ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Mobile</span>
                    <span class="is__review-section__list--detail"><?= $model->mobile_no ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Name Of Candidate</span>
                    <span class="is__review-section__list--detail"><?= $model->name ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Father's Name</span>
                    <span class="is__review-section__list--detail"><?= $model->father_name ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Mother's Name</span>
                    <span class="is__review-section__list--detail"><?= $model->mother_name ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Date of Birth</span>
                    <span class="is__review-section__list--detail"><?= $model->date_of_birth ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Gender</span>
                    <span class="is__review-section__list--detail"><?= ucfirst($model->gender) ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Guardian's/Institution's Name</span>
                    <span class="is__review-section__list--detail"><?= $model->guardian_name ?></span>
                </li>
            </ul>
            <?= $this->render('partials/_parmanent_address.php', ['model' => $model]) ?>
            <?= $this->render('partials/_cross_address.php', ['model' => $model]) ?>
            <?= $this->render('partials/_study_center_details.php', ['model' => $model]) ?>
            <?= $this->render('partials/_previous_qualification.php', ['model' => $model]) ?>
            <?= $this->render('partials/_subjects.php', ['model' => $model]) ?>
           
            <?= $this->render('partials/_previous-subjects.php', ['model' => $model]) ?>
            <?= $this->render('partials/_exam-center-details', ['model' => $model]) ?>
        </div>
    </div>
</section>