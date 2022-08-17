<?php

use common\models\Student;
use common\models\StudentResult;

$isVerifier = Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasAdmissionVerifierRole() || Yii::$app->user->hasOnDemandCheckerRole() || Yii::$app->user->hasNepiaCheckerRole();
$isMaker = Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdmissionApproverRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole();

$url = '';
if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
    $url = 'student';
}
elseif (Yii::$app->user->hasVerifierRole()) {
    $url = 'modules/verifier';
}
elseif (Yii::$app->user->hasAdmissionVerifierRole()) {
    $url = 'modules/admission-verifier';
}
elseif (Yii::$app->user->hasMakerRole()) {
    $url = 'modules/maker';
}
elseif (Yii::$app->user->hasAdmissionApproverRole()) {
    $url = 'modules/admission-approver';
}
elseif (Yii::$app->user->hasOnDemandMakerRole()) {
    $url = 'ondemand/maker';
}
elseif (Yii::$app->user->hasOnDemandCheckerRole()) {
    $url = 'ondemand/checker';
}
elseif (Yii::$app->user->hasNepiaMakerRole()) {
    $url = 'nepia/maker';
}
elseif (Yii::$app->user->hasNepiaCheckerRole()) {
    $url = 'nepia/checker';
}

?>

        <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
            <div class="fullwidth">
                <a class="btn btn-info pull-right small text-white" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div> 
        <?php endif; ?>
        <div class="clearfix"></div>

        <div class="is__review-section has-margin-top-20">
        <div class="u-generic__box design2 cmt-15">
           <div class="adm-c-readOnly__screen design1">
                <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">Admission Details</div>
                        </div>
                    </div>
                </div>
         
            <div class="clearfix"></div>
            <div class="adm-c-readOnly__screen__container">
                <ul class="adm-c-readOnly__screen__container__grid col2">
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Reference No</div>
                            <div class="field-value">
                            <?= $model->reference_no ?>
                            </div>
                    </li>

            
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Enrollment No</div>
                            <div class="field-value">
                            <?= $model->enrollment_no ?>
                            </div>
                    </li>
              
         
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Course</div>
                            <div class="field-value">
                            <?= $model->courseCode->name ?>
                            </div>
                    </li>
              
         
                    <li class="adm-c-readOnly__screen__container__list">
                        <div class="field-label">Stream</div>
                            <div class="field-value">
                                <?= $model->streamCode->name . ' - ' . $model->blockCode->name ?>
                                <?php
                                if ($model->pay_status == Student::PAY_STATUS_UNPAID && $model->stream_code == \common\models\Stream::STREAM_1CODE && $model->block_code == \common\models\Block::BLOCK_1CODE && (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole())):
                                    ?>
                                    <button data-guid="<?= $model->guid; ?>" class="changeBlock btn btn-primary">Change Block <span class="fa fa-exchange"></span></button>
                                <?php endif; ?>
                            </div>
                    </li>
                        <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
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
                        <?php else: ?>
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
                        <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
                            <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Mobile</div>
                                <div class="field-value">
                                <?= $model->mobile_no ?>
                                </div>
                        </li>
                        <?php else: ?>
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
                    
                </ul>
             </div>
           
     
           
                    <li>
                        <span class="is__review-section__list--field">Mobile</span>
                        <span class="is__review-section__list--detail">
                            <?php
                            if (!empty($model->email)) {
                                $emailArr = explode('@', $model->email);
                                $maskData = \components\Helper::mask($emailArr[0], 0, (strlen($emailArr[0]) - 3));
                                echo $maskData . '@' . $emailArr[1];
                            }
                            ?>
                        </span>
                    </li>
                <?php endif; ?>
                <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
                    <li>
                        <span class="is__review-section__list--field">Mobile</span>
                        <span class="is__review-section__list--detail"><?= $model->mobile_no ?></span>
                    </li>
                <?php else: ?>
                    <li>
                        <span class="is__review-section__list--field">Mobile</span>
                        <span class="is__review-section__list--detail"><?= \components\Helper::mask($model->mobile_no, 0, 7) ?></span>
                    </li>
                <?php endif; ?>
                <li>
                    <span class="is__review-section__list--field">Name Of Candidate</span>
                    <span class="is__review-section__list--detail"><?= strtoupper($model->name) ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Father's Name</span>
                    <span class="is__review-section__list--detail"><?= strtoupper($model->father_name); ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Mother's Name</span>
                    <span class="is__review-section__list--detail"><?= strtoupper($model->mother_name); ?></span>
                </li>
                <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasVerifierRole() 
                        || Yii::$app->user->hasMakerRole()|| Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole() 
                        || Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasNepiaCheckerRole()
                        || Yii::$app->user->hasAdmissionVerifierRole() || Yii::$app->user->hasAdmissionApproverRole()): ?>
                    <li>
                        <span class="is__review-section__list--field">Date of Birth</span>
                        <span class="is__review-section__list--detail"><?= date('d-m-Y', strtotime($model->date_of_birth)) ?></span>
                    </li>
                <?php else: ?>
                    <li>
                        <span class="is__review-section__list--field">Date of Birth</span>
                        <span class="is__review-section__list--detail"><?= \components\Helper::mask(date('d-m-Y', strtotime($model->date_of_birth))) ?></span>
                    </li>
                <?php endif; ?>
                <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
                    <li>
                        <span class="is__review-section__list--field">Aadhar No</span>
                        <span class="is__review-section__list--detail"><?= $model->aadhaar_number; ?></span>
                    </li>
                <?php else: ?>
                    <li>
                        <span class="is__review-section__list--field">Aadhar No</span>
                        <span class="is__review-section__list--detail"><?= \components\Helper::mask($model->aadhaar_number) ?></span>
                    </li>
                <?php endif; ?>
                <li>
                    <span class="is__review-section__list--field">Gender</span>
                    <span class="is__review-section__list--detail"><?= ucfirst($model->gender) ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Guardian's/Institution's Name</span>
                    <span class="is__review-section__list--detail"><?= $model->guardian_name ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Medium of Study</span>
                    <span class="is__review-section__list--detail"><?= \common\models\Medium::getName($model->medium_code); ?></span>
                </li>
                
                
            </ul>

            <?= $this->render('partials/_result-subjects.php', ['model' => $model]) ?>
           
        </div>

<?=
$this->render('partials/_previous-subjects-modal.php', [
    'model' => $model
]);
?>
