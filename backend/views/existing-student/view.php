<?php
$this->title = 'Student Details';
?>
<?php

if($student['COURSE'] == 2) {
    $url = Yii::$app->params['existing_learner.s3.uri'].Yii::$app->params['existing_learner.s3.sr_sec_photo'].'/'.$student['ENROL_N'].'.jpg';
}
else {
    $url = Yii::$app->params['existing_learner.s3.uri'].Yii::$app->params['existing_learner.s3.sec_photo'].'/'.$student['ENROL_N'].'.jpg';
}

?>
<section class="widget__wrapper">
    <div class="is__review-container">
        <div class="is__review-section">
            <?php if(@getimagesize($url)):?>
                <div class="is__review-section--title"><span class="text">Student Photo</span></div>
                <ul class="is__review-section__img-wrap">
                    <li>
                        <figure>
                            <img src="<?= $url ?>" style="object-fit:none;" alt="image">
                        </figure>
                    </li>
                </ul>
            <?php endif;?>
            <div class="clearfix"></div>
            <div class="is__review-section--title has-margin-top-10"><span class="text">Basic Details </span></div> 
            <ul class="is__review-section__list">
                <li>
                    <span class="is__review-section__list--field">Enrollment No</span>
                    <span class="is__review-section__list--detail"><?= $student['ENROL_N'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">AI Code</span>
                    <span class="is__review-section__list--detail"><?= $student['AINO_N'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">REGION</span>
                    <span class="is__review-section__list--detail"><?= $student['REGION'] ?></span>
                </li>
                 <li>
                    <span class="is__review-section__list--field">Name</span>
                    <span class="is__review-section__list--detail"><?= $student['NAME'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Father Name</span>
                    <span class="is__review-section__list--detail"><?= $student['FNAME'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Mother Name</span>
                    <span class="is__review-section__list--detail"><?= $student['MNAME'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Date of Birth</span>
                    <span class="is__review-section__list--detail"><?= date('d-M-Y', strtotime($student['BDATE'])) ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Course</span>
                    <span class="is__review-section__list--detail"><?= ($student['COURSE'] == 2) ?  'Senior Secondary' : 'Secondary'  ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Address</span>
                    <span class="is__review-section__list--detail"><?= $student['ADD1'].' '.$student['ADD2'].' '.$student['ADD3'].' '.$student['ADD4']  ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">District</span>
                    <span class="is__review-section__list--detail"><?= $student['DISTT'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">State</span>
                    <span class="is__review-section__list--detail"><?= $student['STATE'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">PINCODE</span>
                    <span class="is__review-section__list--detail"><?= $student['PIN'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Subjects</span>
                    <span class="is__review-section__list--detail"><?= $student['SUBJECT1'].','.$student['SUBJECT2'].','.$student['SUBJECT3'].','.$student['SUBJECT4'].','.$student['SUBJECT5'].','.$student['ADDSUB1'].','.$student['ADDSUB2'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Exam Valid Upto</span>
                    <span class="is__review-section__list--detail"><?= $student['ExamValidUpto'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">ODES Valid Upto</span>
                    <span class="is__review-section__list--detail"><?= $student['ODESValidUpto'] ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Reference No</span>
                    <span class="is__review-section__list--detail"><?= $student['ENROL'] ?></span>
                </li>
            </ul>
        </div>
        <?= $this->render('partials/_subjects.php', ['student' => $student]) ?>
    </div>
</section>