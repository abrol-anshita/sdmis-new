<?php

use common\models\Student;
?>

<div class="adm-c-mainContainer">
    <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?>
        <div class="fullwidth"> 
            <a class="btn btn-info pull-right small text-white" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a> 
        </div>
    <?php endif; ?>
<div class="clearfix"></div>
<div class="has-margin-top-20">
    <div class="u-generic__box design2">
        <div class="adm-c-readOnly__screen design1">
            <div class="adm-c-sectionHeader design4">
                <div class="adm-c-sectionHeader__container">
                    <div class="adm-c-sectionHeader__label">
                        <div class="adm-c-sectionHeader__label__title fs16__medium">Basic Details</div>
                    </div>
                </div>
            </div>
            <div class="adm-c-readOnly__screen__container">
                <ul class="adm-c-readOnly__screen__container__grid col2">
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Admission Type</div>
                    
                        <div class="field-value">
                        <?php $admissionType =  Student::getAdmissionType(); 
                        echo $admissionType[$model->admission_type];
                        ?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Reference No</div>
                    
                        <div class="field-value"><?= $model->reference_no ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Enrollment No</div>
                        <div  class="field-value"><?= $model->enrollment_no ?></div>
                    </li>
                    
                    <li class="adm-c-readOnly__screen__container__list">
                        <div  class="field-label">Course</div>
                        <div class="field-value"><?= $model->courseCode->name ?></div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div  class="field-label">Stream</div>
                        <div  class="field-value">
                            <?= $model->streamCode->name . ' - ' . $model->blockCode->name ?>
                            <?= '- ' . $model->academic_year_code; ?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Email</div>
                        <div class="field-value">
                        <?php
                            if (!empty($model->email)) {
                                $emailArr = explode('@', $model->email);
                                $maskData = \components\Helper::mask($emailArr[0], 0, (strlen($emailArr[0]) - 3));
                                echo $maskData . '@' . $emailArr[1];
                            }
                            ?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Mobile</div>
                        <div class="field-value">
                        <?= \components\Helper::mask($model->mobile_no, 0, 7) ?>
                        </div>
                    </li>
            
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Name Of Candidate</div>
                        <div class="field-value">
                        <?= strtoupper($model->name) ?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Father's Name</div>
                        <div class="field-value">
                        <?= strtoupper($model->father_name); ?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Mother's Name</div>
                        <div class="field-value">
                        <?= strtoupper($model->mother_name); ?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Date of Birth</div>
                        <div class="field-value">
                        <?= \components\Helper::mask(date('d-m-Y', strtotime($model->date_of_birth))) ?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Gender</div>
                        <div class="field-value">
                        <?= ucfirst($model->gender) ?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Theory Marks</div>
                        <div class="field-value">
                        <?= isset($modelStudentSubject->theory_marks) ? $modelStudentSubject->theory_marks : '' ?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Practical Marks</div>
                        <div class="field-value">
                        <?= isset($modelStudentSubject->practical_marks) ? $modelStudentSubject->practical_marks : '' ?>
                        </div>
                    </li>
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">TMA Marks</div>
                        <div class="field-value">
                        <?= isset($modelStudentSubject->tma_marks) ? $modelStudentSubject->tma_marks : '' ?>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        </div>
    </div>
</div>