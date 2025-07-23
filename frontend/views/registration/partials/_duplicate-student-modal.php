<?php
use common\models\Student;
$this->registerJs('RegistrationController.createUpdate();');
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
?>
<section class="widget__wrapper" style="background: white;">
    <div class="is__review-container">
        <?php if (isset($showBackBtn) && $showBackBtn): ?>
        <div class="fullwidth">
            <a href="javascript:;" data-url='/home/delete-unpaid-student' data-id="<?= $studentModel['id'] ?>" class="button grey pull-right small js-deleteStudent" style="margin-left: 10px;">Delete Your Record</a>
            <a class="button blue pull-right small" href="<?= \yii\helpers\Url::toRoute(['home/dashboard']) ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
        </div> 
        <?php endif; ?>
        <div class="is__review-section has-margin-top-20"> 
            <div class="is__review-section--title mt-4">
                <span class="text">Student Unique check failed. There is already a student exists with below details:</span>
            </div>
            <ul class="is__review-section__list">
                <li style="flex: 0 0 100%;">
                    <span class="is__review-section__list--field">Name</span>
                    <span class="is__review-section__list--detail"><?=$studentModel['name']?></span>
                </li>
                <li style="flex: 0 0 100%;">
                    <span class="is__review-section__list--field">Father Name</span>
                    <span class="is__review-section__list--detail"><?=$studentModel['father_name']?></span>
                </li>
                <li style="flex: 0 0 100%;">
                    <span class="is__review-section__list--field">Mother Name</span>
                    <span class="is__review-section__list--detail"><?=$studentModel['mother_name']?></span>
                </li>
                <li style="flex: 0 0 100%;">
                    <span class="is__review-section__list--field">DOB</span>
                    <span class="is__review-section__list--detail"><?=$studentModel['date_of_birth']?></span>
                </li>
                <li style="flex: 0 0 100%;">
                    <span class="is__review-section__list--field">Gender</span>
                    <span class="is__review-section__list--detail"><?=$studentModel['gender']?></span>
                </li>
                <li style="flex: 0 0 100%;">
                    <span class="is__review-section__list--field">Academic Year</span>
                    <span class="is__review-section__list--detail"><?= $studentModel['academic_year_code'] ?></span>
                </li>
                <li style="flex: 0 0 100%;">
                    <span class="is__review-section__list--field">Course</span>
                    <span class="is__review-section__list--detail"><?= \common\models\Course::getNameByCode($studentModel['course_code']) ?></span>
                </li>
                <li style="flex: 0 0 100%;">
                    <span class="is__review-section__list--field">Stream</span>
                    <span class="is__review-section__list--detail">
                        <?= \common\models\Stream::getStreamName($studentModel['stream_code']) . ' - ' . \common\models\Block::getNameByCode($studentModel['block_code']); ?>
                    </span>
                </li>
                <?php if(!empty($studentModel['reference_no'])) { ?>
                    <li style="flex: 0 0 100%;">
                        <span class="is__review-section__list--field">Reference No</span>
                        <span class="is__review-section__list--detail"><?= $studentModel['reference_no'] ?></span>
                    </li>
                <?php } elseif(!empty($studentModel['enrollment_no'])) { ?>
                <li style="flex: 0 0 100%;">
                    <span class="is__review-section__list--field">Enrollment No</span>
                    <span class="is__review-section__list--detail"><?= $studentModel['enrollment_no'] ?></span>
                </li>
                <?php } ?>
                <li style="flex: 0 0 100%;">
                    <span class="is__review-section__list--field">Payment Status</span>
                    <span class="is__review-section__list--detail"><?=Student::getPaymentStatus($studentModel['pay_status'])?></span>
                </li>
                <li style="flex: 0 0 100%;">
                    <span class="is__review-section__list--field">Email</span>
                    <span class="is__review-section__list--detail">
                        <?= $studentModel['email'];?>
                    </span>
                </li>
                <li style="flex: 0 0 100%;">
                    <span class="is__review-section__list--field">Mobile</span>
                    <span class="is__review-section__list--detail"><?=$studentModel['mobile_no']; ?></span>
                </li>
            </ul>
        </div>
    </div>
</section>