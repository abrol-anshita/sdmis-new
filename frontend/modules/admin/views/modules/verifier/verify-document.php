<?php
$this->title = 'View Exam Center';

$subjectParams = [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentSubjects = \common\models\StudentSubject::findByStudentId($model->id, $subjectParams);

$prevSubjectParams = [
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentPrevSubjects = \common\models\StudentPreviousSubject::findByStudentId($model->id, $prevSubjectParams);
?>
<?= $this->render('/layouts/partials/_breadcrumb.php', ['backUrl' => \yii\helpers\Url::toRoute(['exam-center/index'])]) ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <div class="is__review-container">
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">DOCUMENTS</span></div>
                        <ul class="is__review-section__img-wrap">
                            <li>
                                <a href="javascript:;">
                                    <figure>
                                        <img src="https://elevenews.com/wp-content/uploads/2018/03/jbareham_170504_1691_0020.0.0.jpg" alt="image">
                                        <figcaption>Photo</figcaption>
                                    </figure>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;">
                                    <figure>
                                        <img src="https://privacy.google.com/images/og-image-v1.png" alt="image">
                                        <figcaption>Identity Document</figcaption>
                                    </figure>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;">
                                    <figure>
                                        <img src="https://elevenews.com/wp-content/uploads/2018/03/jbareham_170504_1691_0020.0.0.jpg" alt="image">
                                        <figcaption>Photo</figcaption>
                                    </figure>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;">
                                    <figure>
                                        <img src="https://privacy.google.com/images/og-image-v1.png" alt="image">
                                        <figcaption>Identity Document</figcaption>
                                    </figure>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;">
                                    <figure>
                                        <img src="https://elevenews.com/wp-content/uploads/2018/03/jbareham_170504_1691_0020.0.0.jpg" alt="image">
                                        <figcaption>Photo</figcaption>
                                    </figure>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;">
                                    <figure>
                                        <img src="https://privacy.google.com/images/og-image-v1.png" alt="image">
                                        <figcaption>Identity Document</figcaption>
                                    </figure>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;">
                                    <figure>
                                        <img src="https://elevenews.com/wp-content/uploads/2018/03/jbareham_170504_1691_0020.0.0.jpg" alt="image">
                                        <figcaption>Photo</figcaption>
                                    </figure>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;">
                                    <figure>
                                        <img src="https://privacy.google.com/images/og-image-v1.png" alt="image">
                                        <figcaption>Identity Document</figcaption>
                                    </figure>
                                </a>
                            </li>
                        </ul>
                            <div class="is__review-section--title"><span class="text">Basic Details</span></div> 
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
                                        <span class="is__review-section__list--field">No Subject(s) Found.</span>
                                    </li>
                                <?php endif; ?>
                            </ul>
                            <div class="is__review-section--title"><span class="text">Previous Subjects</span></div> 
                            <ul class="is__review-section__list">
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Subject</span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Toc</span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Thory Marks</span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Practical Marks</span>
                                </li>
                                <?php if (!empty($studentPrevSubjects)): ?>
                                    <?php foreach ($studentPrevSubjects as $subject): ?>
                                        <li class="fourth vertical">
                                            <span class="is__review-section__list--field"><?= $subject->subjectCode->name ?>-<?= $subject->subject_code ?></span>
                                        </li>
                                        <li class="fourth vertical">
                                            <span class="is__review-section__list--field"><?= $subject->is_transfer_of_credit ? 'YES' : 'NO' ?></span>
                                        </li>
                                        <li class="fourth vertical">
                                            <span class="is__review-section__list--field"><?= $subject->transfer_of_credit_thory_mark  ?></span>
                                        </li>
                                         <li class="fourth vertical">
                                            <span class="is__review-section__list--field"><?= $subject->transfer_of_credit_practical_mark ?></span>
                                        </li>
                                    <?php  endforeach;?>
                                <?php else: ?> 
                                    <li class="fourth vertical">
                                        <span class="is__review-section__list--field">No Subject(s) Found.</span>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>