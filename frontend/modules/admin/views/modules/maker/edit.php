<?php
$this->title = 'View Student Details';

$subjectParams = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentSubjects = \common\models\StudentSubject::findByStudentId($model->id, $subjectParams);

$prevSubjectParams = [
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentPrevSubjects = \common\models\StudentPreviousSubject::findByStudentId($model->id, $prevSubjectParams);


$docParams = [
    'selectCols' => ['student_document.*', 'media.cdn_path'],
    'joinMedia' => TRUE,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentDocuments = \common\models\StudentDocument::findByStudentId($model->id, $docParams);

$this->registerJs('VerifierController.summary()');
?>
<?= $this->render('/layouts/partials/_breadcrumb.php', ['backUrl' => \yii\helpers\Url::toRoute(['modules/verifier/index'])]) ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <div class="is__review-container">
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">DOCUMENTS</span></div>
                            <?php if (!empty($studentDocuments)): ?>
                                <ul class="is__review-section__img-wrap">
                                    <?php foreach ($studentDocuments as $doc): ?>
                                       <li>
                                            <figure  data-fancybox="gallery" href="<?= $doc['cdn_path'] ?>">
                                                <img src="<?= $doc['cdn_path'] ?>" alt="image">
                                            </figure>
                                            <div class="content-section">
                                                <div class="content-section--title"><?= \common\models\StudentDocument::getTypeName($doc['type']) ?></div>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <a href="javascript:void(0);" class="button blue small pull-right">Confirm Admission</a>
                            <div class="clearfix"></div>
                            <div class="is__review-section--title has-margin-top-10"><span class="text">Basic Details </span></div> 
                            <ul class="is__review-section__list">
                                <li>
                                    <span class="is__review-section__list--field">Reference No</span>
                                    <span class="is__review-section__list--detail">*****</span>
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
                            </ul>
                            <div class="is__review-section--title"><span class="text">Subjects</span></div> 
                            <ul class="is__review-section__list">
                                <?php if (!empty($studentSubjects)): ?>
                                    <?php foreach ($studentSubjects as $subject): ?>
                                        <li class="fourth vertical">
                                            <span class="is__review-section__list--field"><?= $subject->subjectCode->name ?>-<?= $subject->subject_code ?></span>
                                        </li>
                                    <?php  endforeach;?>
                                <?php else: ?> 
                                    <li class="fourth vertical">
                                        <span class="is__review-section__list--field">No subject(s) Found.</span>
                                    </li>
                                <?php endif; ?>
                            </ul>
                            <?= $this->render('partials/_previous-subjects.php', ['studentPrevSubjects' => $studentPrevSubjects]) ?>
                            <?= $this->render('partials/_exam-center-details', ['model' => $model]) ?>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>