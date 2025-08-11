<?php

use common\models\Student;
use common\models\AuthItem;

$docParams = [
    'selectCols' => ['student_document.*', 'media.cdn_path', 'media.id AS mediaId', 'media.created_on'],
    'joinMedia' => TRUE,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentDocuments = \common\models\StudentDocument::findByStudentId($model->id, $docParams);
$isVerifier = Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasAdmissionVerifierRole() || Yii::$app->user->hasOnDemandCheckerRole() || Yii::$app->user->hasNepiaCheckerRole();
$isMaker = Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdmissionApproverRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole();
$url = '';
if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()) {
    $url = 'student';
} elseif (Yii::$app->user->hasVerifierRole()) {
    $url = 'modules/verifier';
} elseif (Yii::$app->user->hasAdmissionVerifierRole()) {
    $url = 'modules/admission-verifier';
} elseif (Yii::$app->user->hasMakerRole()) {
    $url = 'modules/maker';
} elseif (Yii::$app->user->hasAdmissionApproverRole()) {
    $url = 'modules/admission-approver';
} elseif (Yii::$app->user->hasOnDemandMakerRole()) {
    $url = 'ondemand/maker';
} elseif (Yii::$app->user->hasOnDemandCheckerRole()) {
    $url = 'ondemand/checker';
} elseif (Yii::$app->user->hasNepiaMakerRole()) {
    $url = 'nepia/maker';
} elseif (Yii::$app->user->hasNepiaCheckerRole()) {
    $url = 'nepia/checker';
}
$allowApproveDocument = TRUE;
if ($model->application_status == \common\models\Student::APPLICATION_STATUS_APPROVED || $model->application_status == \common\models\Student::APPLICATION_STATUS_REJECTED || $model->application_status == \common\models\Student::APPLICATION_PERMANENTLY_REJECTED || $model->application_status == \common\models\Student::APPLICATION_STATUS_VERIFIED) {
    $allowApproveDocument = FALSE;
}

$this->registerJs('CommonStudentController.docRequiredAdmission();');
$this->registerJs('CommonStudentController.rejectAdmission();');
$this->registerJs('CommonStudentController.UnRejectAdmission();');
$this->registerJs('CommonStudentController.createUpdate();');
$this->registerJs('CommonStudentController.markToc();');
$this->registerJs('CommonStudentController.marksheetTOC();');
$this->registerJs('CommonStudentController.markTocFee();');
$this->registerJs('CropController.crop();');
?>

<div class="adm-c-mainContainer">
    <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?>
        <div class="fullwidth">
            <a class="btn btn-info pull-right small text-white" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
        </div>
    <?php endif; ?>
    <div class="clearfix"></div>
    <div class="has-margin-top-20">
        <?php if (!Yii::$app->user->hasStudyCenterRole()): ?>
            <div class="u-generic__box design2 cmt-15">
                <div class="adm-c-readOnly__screen design1">
                    <div class="adm-c-sectionHeader design4">
                        <div class="adm-c-sectionHeader__container">
                            <div class="adm-c-sectionHeader__label">
                                <div class="adm-c-sectionHeader__label__title fs16__medium">Documents</div>
                            </div>
                            <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasRegionalCenterRole() || \Yii::$app->user->hasOnDemandMakerRole() || \Yii::$app->user->hasOnDemandCheckerRole() || Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasNepiaCheckerRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminViewRole()): ?>
                                <a class="icon text-success" href="<?= \yii\helpers\Url::toRoute(['document-archive', 'guid' => $model->guid]) ?>"> <span class="fa fa-archive"></span> Document Archive </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php if (!Yii::$app->user->hasStudyCenterRole() && !Yii::$app->user->hasNodalCenterRole() && !Yii::$app->user->hasMPDDRole() && !Yii::$app->user->hasAccountantRole()): ?>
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
                                <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']) ?>"> <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']) ?>" alt="image">
                                    <?php if (\Yii::$app->user->hasAdminRole()): ?>
                                        <span class="croppingImages" data-id="<?= $doc['mediaId'] ?>" data-studentguid="<?= $model->guid ?>" title="Resize or Crop Media" data-path="<?= Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']) ?>" style="height: 25px; width: 25px;background-color: #e73c51;border-radius: 50%;display: inline-block;cursor: pointer;position: absolute; right: 10px; top: 5px;"><i class="fa fa-crop" style="color: #fff;left: 5px;top: 3px;position: relative;"></i></span>
                                    <?php endif; ?>
                                </figure>
                                <div class="content-section">
                                    <?php // $date = !empty($doc['modified_date']) ? $doc['modified_date'] : $doc['created_on'] 
                                    ?>
                                    <div class="content-section--title">
                                        <?= \common\models\StudentDocument::getTypeName($doc['type']) ?>
                                        <br />
                                        <small> Doc Upload/Re-upload On:
                                            <?= (!empty($doc['created_on']) && $doc['created_on'] <= time()) ? '(' . date('d-F-Y h:i A', $doc['created_on']) . ')' : '' ?>
                                        </small>
                                        <br />
                                        <small>
                                            <?= (!empty($doc['modified_date']) && $doc['modified_date'] <= time()) ? 'Doc commented On (' . date('d-F-Y h:i A', $doc['modified_date']) . ')' : '' ?>
                                        </small>
                                    </div>
                                    <?php if ($allowApproveDocument): ?>
                                        <?php if ($isVerifier || $isMaker): ?>
                                            <div class="content-section--action action--block" data-url="<?= $url ?>" <?php if (!$update): ?> data-guid="<?= $model->guid ?>" data-mid="<?= $doc['media_id'] ?>" <?php endif ?>>
                                                <?php if ($doc['is_approved'] && $doc['is_approved'] == \common\models\StudentDocument::IS_APPROVED_YES): ?>
                                                    <a class="approve " href="javascript:;"><i class="fa fa-check"></i>Approved</a>
                                                <?php elseif ($doc['is_approved'] == \common\models\StudentDocument::IS_REJECTED_YES): ?>
                                                    <?php
                                                    if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole()) :
                                                    ?>
                                                        <a class="approve reApproveDoc" href="javascript:;"><i class="fa fa-check"></i>Re Approve</a>
                                                    <?php endif; ?>
                                                    <a class="reject" href="javascript:;"><i class="fa fa-close"></i>Rejected</a>
                                                <?php else: ?>
                                                    <a class="approve approveDoc" href="javascript:;"><i class="fa fa-check"></i>Approve</a>
                                                    <a class="reject rejectDoc" href="javascript:;"><i class="fa fa-close"></i>Reject</a>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            <?php else: ?>
                <?php if ($model->existing_learner == Student::IS_EXISTING_LEARNER_YES): ?>
                    <?php
                    $photo = \common\models\StudentDocument::getStudentPhotoForAttendance($model->id, [
                        'type' => \common\models\StudentDocument::PHOTO
                    ]);
                    if (components\Helper::isUrlExist($photo)):
                    ?>
                        <ul class="is__review-section__img-wrap">
                            <li class="danger">
                                <figure data-fancybox="gallery" href="<?= $photo; ?>">
                                    <img src="<?= $photo; ?>" alt="image">
                                </figure>
                            </li>
                        </ul>
                    <?php else: ?>
                        <p class="text-center no-data  top-padding" style="padding: 20px;">No Document(s) found.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-center no-data  top-padding" style="padding: 20px;">No Document(s) found.</p>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>
        <?php if ($model->application_status !== common\models\Student::APPLICATION_STATUS_APPROVED && $model->application_status !== \common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED): ?>
            <?= $this->render('partials/_action-btn.php', ['model' => $model]) ?>
        <?php endif; ?>
        <?php
        if ((Yii::$app->user->hasTocManagerRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandMakerRole()) && $model->is_toc == 1):
        ?>
            <div class="action-btn" data-url="modules/toc-manager">
                <a href="javascript:void(0);" class="button red small pull-right has-margin-right-10 markTOC" data-guid='<?= $model->guid ?>'> Mark TOC</a>
            </div>
        <?php endif; ?>
        <?php
        if ((Yii::$app->user->hasTocManagerRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandMakerRole()) && $model->is_toc == 1 && $model->is_toc_fee_due == 0):
        ?>
            <div class="action-btn" data-url="modules/toc-manager">
                <a href="javascript:void(0);" class="button green small pull-right has-margin-right-10 markTocFee" data-guid='<?= $model->guid ?>'> Mark TOC Late Fee</a>
            </div>
        <?php endif; ?>
        <?php
        if ((Yii::$app->user->hasTocManagerRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandMakerRole()) && $model->is_toc == 1):
            if ($model->marksheet_received == Student::MARSHEET_RECEIVED_NO):
        ?>
                <div class="action-btn" data-url="student">
                    <a href="javascript:void(0);" class="button blue small pull-right has-margin-right-10 marksheetTOC" data-guid='<?= $model->guid ?>'> Marksheet Status</a>
                </div>
        <?php endif;
        endif; ?>
        <?php if (!\Yii::$app->user->hasStudyCenterRole() && !\Yii::$app->user->hasTocManagerRole() && !\Yii::$app->user->hasNodalCenterRole() && !\Yii::$app->user->hasStudentEserviceApproverRole()): ?>
            <div class="adm-c-button">
                <div class="drop-buttons">
                    <div class="btn-group mb-2 cmr-10">
                        <button type="button" class="btn btn-primary">Action</button>
                        <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-expanded="false">
                            <span class="sr-only">Toggle Dropdown</span>
                        </button>
                        <div class="dropdown-menu" x-placement="bottom-start" role="menu" data-guid="<?= $model->guid ?>">
                            <a class="dropdown-item" href="javascript:;" class="rejectApprovedAdmission">Permanently Reject Admission</a>
                            <a class="dropdown-item" href="<?= \yii\helpers\Url::toRoute(['comment', 'guid' => $model->guid]) ?>" target="_blank">User Activity</a>

                            <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole() || Yii::$app->user->hasAdminViewRole()): ?>
                                <a class="dropdown-item" href="<?= \yii\helpers\Url::toRoute(['student-eservice/history', 'guid' => $model->guid]) ?>">Student Eservices</a>
                            <?php endif; ?>
                            <?php if ($model->x_board == \common\models\Board::CBSE_BOARD_CODE || $model->previous_board == \common\models\Board::CBSE_BOARD_CODE): ?>
                                <a class="dropdown-item" href="javascript:void(0);" onclick="$('#studentDigiLockerModal').modal('show')">Verify Student From CBSE Digilocker</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <?php if ((Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()) && $model->stream_code == common\models\Stream::STREAM_5CODE): ?>
            <div class="action-btn">
                <a class="button blue small pull-right" href="<?= yii\helpers\Url::toRoute(['result-entry', 'guid' => $model->guid]) ?>"> Result Entry</a>
            </div>
        <?php endif; ?>


        <?= $this->render('partials/_admission-details', ['model' => $model]) ?>
        <div class="clearfix"></div>
        <div class="u-generic__box design2">
            <div class="adm-c-readOnly__screen design1">
                <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">Basic Details</div>
                        </div>
                        <div class="icon">
                            <?php if (Yii::$app->user->can(AuthItem::UN_MASK_DETAILS)): ?>
                                <button class="icon text-primary " id="unMaskDataModal" data-toggle="modal" data-studentguid=<?= $model->guid ?> data-action=<?= Yii::$app->controller->id . '/' . Yii::$app->controller->action->id ?>>Un-Mask Details</button>
                            <?php endif; ?>
                            <?php if ($model->pay_status == \common\models\Student::PAY_STATUS_UNPAID && \Yii::$app->user->hasProjectManagerRole()): ?>
                                <a class="icon text-primary " href="javascript:void(0)" onclick="$('#updateBasicDetailsModal').modal('show')"><i class="far fa-edit"></i></a>
                            <?php endif; ?>
                            <?php if ($model->pay_status == \common\models\Student::PAY_STATUS_PAID && $model->existing_learner !== 1): ?>
                                <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasOnDemandMakerRole() || \Yii::$app->user->hasNodalCenterRole() || \Yii::$app->user->hasProjectManagerRole()): ?>
                                    <a class="icon text-primary " href="<?= \yii\helpers\Url::toRoute(['update', 'guid' => $model->guid]) ?>"><i class="far fa-edit"></i></a>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
                                    <a class="icon text-primary " href="<?= \yii\helpers\Url::toRoute(['update', 'guid' => $model->guid]) ?>"><i class="far fa-edit"></i></a>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if (\Yii::$app->user->hasRegionalCenterRole()): ?>
                                    <a class="icon text-primary " href="<?= \yii\helpers\Url::toRoute(['update-qualification', 'guid' => $model->guid]) ?>"><i class="far fa-edit"></i></a>
                            <?php endif; ?>
                            <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
                                <a class="icon text-success" href="<?= \yii\helpers\Url::toRoute(['change-password', 'guid' => $model->guid]) ?>"><span class="fa fa-key"></span></a>
                            <?php endif; ?>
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
                            <div class="field-label">Regional Centre</div>

                            <div class="field-value"><?= !empty($model->regional_code) ? $model->regional_code . ' - ' . $model->regionalCode->name : '' ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Reference No</div>

                            <div class="field-value"><?= $model->reference_no ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Enrollment No</div>
                            <div class="field-value"><?= $model->enrollment_no ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Allocated Study Centre</div>
                            <div class="field-value"><?= !empty($model->study_center_id) ?  $model->studyCenter->code . '-' . $model->studyCenter->name : '' ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Course</div>
                            <div class="field-value"><?= $model->courseCode->name ?></div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Stream</div>
                            <div class="field-value">
                                <?= $model->streamCode->name . ' - ' . $model->blockCode->name ?>
                                <?= '- ' . $model->academic_year_code; ?>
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
                                    <?= \components\Helper::emailMasking($model->email); ?>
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
                        <?php endif; ?>
                        <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
                            <li class="adm-c-readOnly__screen__container__list">
                                <div class="field-label">Mobile</div>
                                <div class="field-value">
                                    <?= \components\Helper::mask($model->mobile_no, 0, 7) ?>
                                </div>
                            </li>
                        <?php else: ?>
                            <li class="adm-c-readOnly__screen__container__list">
                                <div class="field-label">Mobile</div>
                                <div class="field-value">
                                    <?= \components\Helper::mask($model->mobile_no, 0, 7) ?>
                                </div>
                            </li>
                        <?php endif; ?>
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
                        <?php if (
                            Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasVerifierRole()
                            || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()
                            || Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasNepiaCheckerRole()
                            || Yii::$app->user->hasAdmissionVerifierRole() || Yii::$app->user->hasAdmissionApproverRole()
                        ): ?>
                            <li class="adm-c-readOnly__screen__container__list">
                                <div class="field-label">Date of Birth</div>
                                <div class="field-value">
                                    <?= date('d-m-Y', strtotime($model->date_of_birth)) ?>
                                </div>
                            </li>
                        <?php else: ?>
                            <li class="adm-c-readOnly__screen__container__list">
                                <div class="field-label">Date of Birth</div>
                                <div class="field-value">
                                    <?= \components\Helper::mask(date('d-m-Y', strtotime($model->date_of_birth))) ?>
                                </div>
                            </li>
                        <?php endif; ?>
                        <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
                            <li class="adm-c-readOnly__screen__container__list">
                                <div class="field-label">Aadhar No</div>
                                <div class="field-value">
                                    <?= $model->aadhaar_number; ?>
                                </div>
                            </li>
                        <?php else: ?>
                            <li class="adm-c-readOnly__screen__container__list">
                                <div class="field-label">Aadhar No</div>
                                <div class="field-value">
                                    <?= \components\Helper::mask($model->aadhaar_number) ?>
                                </div>
                            </li>
                        <?php endif; ?>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Gender</div>
                            <div class="field-value">
                                <?= ucfirst($model->gender) ?>
                            </div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Guardian's/Institution's <br />
                                Name</div>
                            <div class="field-value">
                                <?= $model->guardian_name ?>
                            </div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Medium of Study</div>
                            <div class="field-value">
                                <?= \common\models\Medium::getName($model->medium_code); ?>
                            </div>
                        </li>
                        <?php 
                        if($model->is_special_category != Student::SPECIAL_CATEGORY_OBE){
                        ?>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Part Admission <br />
                                or Dual Enrollment</div>
                            <div class="field-value">
                                <?= $model->part_admission == Student::IS_PART_ADMISSION_YES ? 'Yes' : 'No'; ?>
                            </div>
                        </li>
                        <?php } ?>
                        <?php if ($model->course_code == \common\models\Course::SENIOR_SECONDARY): ?>
                            <li class="adm-c-readOnly__screen__container__list">
                                <div class="field-label">Pursuing Pilot License</div>
                                <div class="field-value">
                                    <?= !empty($model->persuing_pilot_licence) ? 'Yes' : 'No'; ?>
                                </div>
                            </li>
                        <?php endif; ?>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Admission Category</div>
                            <div class="field-value">
                                <?= isset($model->is_special_category) ? Student::getSpecialCategoryDropDown()[$model->is_special_category] : '-'; ?>
                            </div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Identity ID</div>
                            <div class="field-value">
                                <?= isset($model->identity_no) ? $model->identity_no : '-'; ?>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <?php if ($model->course_code == \common\models\Course::SENIOR_SECONDARY) { ?>
        <div class="u-generic__box design2">
            <div class="adm-c-readOnly__screen design1">
                <div class="adm-c-sectionHeader design4">
                    <div class="adm-c-sectionHeader__container">
                        <div class="adm-c-sectionHeader__label">
                            <div class="adm-c-sectionHeader__label__title fs16__medium">Xth Board Exam Details</div>

                        </div>
                        <?php if ($model->x_board == \common\models\Board::CBSE_BOARD_CODE): ?>
                            <a class="icon text-success" href="javascript:void(0)" onclick="$('#studentDigiLockerModal').modal('show')"><span class="fa fa-check"></span> Verify</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="adm-c-readOnly__screen__container">
                    <ul class="adm-c-readOnly__screen__container__grid col2">
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Year of Passing</div>
                            <div class="field-value">
                                <?= $model->x_passing_year; ?>
                            </div>
                        </li>
                        <?php if (!empty($model->x_passing_month)): ?>
                            <li class="adm-c-readOnly__screen__container__list">
                                <div class="field-label">Month of Passing</div>
                                <div class="field-value">
                                    <?= $model->x_passing_month == \common\models\Block::STREAM_1BLOCK_1_CODE ? 'April' : 'October'; ?>
                                </div>
                            </li>
                        <?php endif; ?>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Roll Number</div>
                            <div class="field-value">
                                <?= $model->x_roll_number; ?>
                            </div>
                        </li>
                        <li class="adm-c-readOnly__screen__container__list">
                            <div class="field-label">Board</div>
                            <div class="field-value">
                                <?= \common\models\Board::getName($model->x_board); ?>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole() || \Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasAdminViewRole()):
    ?>
        <?= $this->render('partials/_optional-details', ['model' => $model]) ?>
        <?php if (!\Yii::$app->user->hasStudyCenterRole() && !\Yii::$app->user->hasTocManagerRole()): ?>
            <?= $this->render('partials/_parmanent_address.php', ['model' => $model]) ?>
            <?= $this->render('partials/_cross_address.php', ['model' => $model]) ?>
        <?php endif; ?>
    <?php endif; ?>


    <?php if (yii\helpers\ArrayHelper::isIn($model->stream_code, [common\models\Stream::STREAM_1CODE, common\models\Stream::STREAM_2CODE, common\models\Stream::STREAM_5CODE]) && !\Yii::$app->user->hasStudyCenterRole() && !\Yii::$app->user->hasTocManagerRole()):
    ?>
        <?= $this->render('partials/_study_center_details.php', ['model' => $model]) ?>
    <?php endif; ?>
    <?= $this->render('partials/_previous_qualification.php', ['model' => $model]) ?>
    <?= $this->render('partials/_previous-subjects.php', ['model' => $model]) ?>
    <?= $this->render('partials/_subjects.php', ['model' => $model]) ?>
    <?php if (!empty($formativeSubjectData) && $model->stream_code == common\models\Stream::STREAM_1CODE): ?>
        <?= $this->render('partials/_formative-subjects.php', ['formativeSubjectData' => $formativeSubjectData]) ?>
    <?php endif; ?>
    <?php if (!empty($summativeSubjectData)): ?>
        <?= $this->render('partials/_summative-subjects.php', ['summativeSubjectData' => $summativeSubjectData]) ?>
    <?php endif; ?>
    <?php if (Student::isOndemandEligible($model->id)): ?>
        <?= $this->render('partials/_exam-center-details', ['model' => $model]) ?>
    <?php endif; ?>

    <?php if (!\Yii::$app->user->hasStudyCenterRole()): ?>
        <?= $this->render('partials/_fee-details', ['model' => $model]) ?>
        <?= $this->render('partials/_short-fee-details', ['model' => $model]) ?>
        <?= $this->render('partials/_exam-fee-details', ['model' => $model]) ?>
        <?= $this->render('partials/_recheck-fee-details', ['model' => $model]) ?>
        <?= $this->render('partials/_transaction-details', ['model' => $model]) ?>
    <?php endif; ?>
    <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasNepiaCheckerRole()): ?>
        <a href="<?= yii\helpers\Url::toRoute(['add-short-fee', 'guid' => $model->guid]) ?>" class="btn btn-info pull-right small text-white">Add Short Fee</a>
    <?php endif; ?>
</div>
<?=
$this->render('partials/_previous-subjects-modal.php', [
    'model' => $model
]);
?>
<?=
$this->render('partials/_toc-marksheet-received-modal.php', [
    'model' => $model
]);
?>
<?=
$this->render('partials/_student-digiloker-modal.php', [
    'model' => $model
]);
?>
<?php if ($model->pay_status == \common\models\Student::PAY_STATUS_UNPAID && Yii::$app->user->hasProjectManagerRole()): ?>
    <?=
    $this->render('partials/_update-basic-details.php', [
        'studentModel' => $model
    ]);
    ?>
<?php endif; ?>
<?= $this->render('@common/views/mask/_student-unmask-modal.php') ?>