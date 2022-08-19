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
<section class="adm-c-mainContainer">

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


 

            <div class="u-generic__box design2">
               <div class="adm-c-readOnly__screen design1">
                 <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                       <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">Basic Details</div>
                               
                            </div>
                         </div>
                         <div class="adm-c-readOnly__screen__container">
                            <ul class="adm-c-readOnly__screen__container__grid col2">
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Enrollment No</div>
                                    <div class="field-value">
                                    <?= $student['ENROL_N'] ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">AI Code</div>
                                    <div class="field-value">
                                    <?= $student['AINO_N'] ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">REGION</div>
                                    <div class="field-value">
                                    <?= $student['REGION'] ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Name</div>
                                    <div class="field-value">
                                    <?= $student['NAME'] ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Father Name</div>
                                    <div class="field-value">
                                    <?= $student['FNAME'] ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Mother Name</div>
                                    <div class="field-value">
                                    <?= $student['MNAME'] ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Date of Birth</div>
                                    <div class="field-value">
                                    <?= date('d-M-Y', strtotime($student['BDATE'])) ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Course</div>
                                    <div class="field-value">
                                    <?= ($student['COURSE'] == 2) ?  'Senior Secondary' : 'Secondary'  ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Address</div>
                                    <div class="field-value">
                                    <?= $student['ADD1'].' '.$student['ADD2'].' '.$student['ADD3'].' '.$student['ADD4']  ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">District</div>
                                    <div class="field-value">
                                    <?= $student['DISTT'] ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">State</div>
                                    <div class="field-value">
                                    <?= $student['STATE'] ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">PINCODE</div>
                                    <div class="field-value">
                                    <?= $student['PIN'] ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Subjects</div>
                                    <div class="field-value">
                                    <?= $student['SUBJECT1'].','.$student['SUBJECT2'].','.$student['SUBJECT3'].','.$student['SUBJECT4'].','.$student['SUBJECT5'].','.$student['ADDSUB1'].','.$student['ADDSUB2'] ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Exam Valid Upto</div>
                                    <div class="field-value">
                                    <?= $student['ExamValidUpto'] ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">ODES Valid Upto</div>
                                    <div class="field-value">
                                    <?= $student['ODESValidUpto'] ?>
                                    </div>
                                </li>
                                <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Reference No</div>
                                    <div class="field-value">
                                    <?= $student['ENROL'] ?>
                                    </div>
                                </li>
                            </ul>
                         </div>
                    </div>
                 </div>
                </div>
            </div>
        
    
               
        <?= $this->render('partials/_subjects.php', ['student' => $student]) ?>

</section>