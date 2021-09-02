<?php

use common\models\ExamCentrePracticalSubject;
use common\models\Subject;

$this->title = 'View Exam Center';
$subjectsList = ExamCentrePracticalSubject::getSubjectList($model->code);
$subjectsDropdown = Subject::getSubjectDropdown(NULL, ['isPractical' => 1, 'onDemand' => 1]);
?>
<?= $this->render('/layouts/partials/_breadcrumb.php', ['backUrl' => \yii\helpers\Url::toRoute(['exam-center-practical/index'])]) ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <div class="is__review-container">
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Basic Details</span> <a class="icon" href="<?= \yii\helpers\Url::toRoute(['exam-center/edit', 'guid' => $model->guid]) ?>"><span class="fa fa-pencil"></span></a></div> 
                            <ul class="is__review-section__list">
                                <li>
                                    <span class="is__review-section__list--field">Exam Center Name</span>
                                    <span class="is__review-section__list--detail"><?= $model->name ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Exam Center Code</span>
                                    <span class="is__review-section__list--detail"><?= $model->code ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Regional Code</span>
                                    <span class="is__review-section__list--detail"><?= $model->regional_code ?></span>
                                </li>
                            </ul>
                            <div class="is__review-section--title"><span class="text">Address</span></div> 
                            <ul class="is__review-section__list">
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Steets/Landmark</span>
                                    <span class="is__review-section__list--detail"><?= $model->address ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">Country</span>
                                    <span class="is__review-section__list--detail"><?= $model->country_code ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">State</span>
                                    <span class="is__review-section__list--detail"><?= $model->state_code ?></span>
                                </li>
                                <li class="fourth vertical">
                                    <span class="is__review-section__list--field">District</span>
                                    <span class="is__review-section__list--detail"><?= $model->district_code ?></span>
                                </li>
                            </ul> 
                            <div class="is__review-section--title"><span class="text">Subjects</span></div>
                            <?php
                                if(!empty($subjectsList)) :
                            ?>
                                <ul class="is__review-section__list">
                                    <?php
                                        foreach($subjectsList as $subject): 
                                    ?>
                                        <li class="fourth vertical">
                                            <span class="is__review-section__list--detail"><?= $subjectsDropdown[$subject] ?></span>
                                        </li>
                                    <?php
                                        endforeach;
                                    ?>
                                </ul>  

                            <?php
                                endif;
                            ?>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>