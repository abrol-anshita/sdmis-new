<?php

use common\models\Student;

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
<section class="widget__wrapper">
    <div class="is__review-container">
        <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
        
            <div class="fullwidth">
                <a class="button blue pull-right small" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div> 
        <?php endif; ?>
       
        <div class="is__review-section has-margin-top-20">
            <?php if (!Yii::$app->user->hasStudyCenterRole()): ?>
                <div class="is__review-section--title"><span class="text">DOCUMENTS</span>
                    <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasMakerRole()): ?>
                        <a class="icon" href="<?= \yii\helpers\Url::toRoute(['document-archive', 'guid' => $model->guid]) ?>">Document Archive <span class="fa fa-archive"></span></a>
                    <?php endif; ?>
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
                                <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']) ?>">
                                        <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']) ?>" alt="image">
                                        <?php if (\Yii::$app->user->hasAdminRole() ): ?>
                                            <span class="croppingImages" data-id="<?= $doc['mediaId'] ?>" data-studentguid="<?= $model->guid ?>" title="Resize or Crop Media" data-path="<?= Yii::$app->amazons3->getPrivateMediaUrl($doc['cdn_path']) ?>" style="height: 25px; width: 25px;background-color: #e73c51;border-radius: 50%;display: inline-block;cursor: pointer;position: absolute; right: 10px; top: 5px;"><i class="fa fa-crop" style="color: #fff;left: 5px;top: 3px;position: relative;"></i></span>
                                        <?php endif; ?>
                                        
                                    </figure>
                                    <div class="content-section">
                                        <?php // $date = !empty($doc['modified_date']) ? $doc['modified_date'] : $doc['created_on'] ?>
                                        <div class="content-section--title">
                                            <?= \common\models\StudentDocument::getTypeName($doc['type']) ?>
                                            <br/>
                                            <small>
                                                Doc Upload/Re-upload On:<?= (!empty($doc['created_on']) && $doc['created_on'] <= time()) ? '(' . date('d-F-Y h:i A', $doc['created_on']) . ')' : '' ?>
                                            </small>
                                            <br/>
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
                                    </div>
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
                if($model->marksheet_received == Student::MARSHEET_RECEIVED_NO):
            ?>

                <div class="action-btn" data-url="student">
                    <a href="javascript:void(0);" class="button blue small pull-right has-margin-right-10 marksheetTOC" data-guid='<?= $model->guid ?>'> Marksheet Status</a>
                </div>
            <?php endif; endif; ?>            
            <?php if (!\Yii::$app->user->hasStudyCenterRole() && !\Yii::$app->user->hasTocManagerRole() && !\Yii::$app->user->hasNodalCenterRole() && !\Yii::$app->user->hasStudentEserviceApproverRole()): ?>
                <div class="btn-group">
                    <button type="button" class="btn btn-primary">Action</button>
                    <button type="button" class="btn btn-primary blue dropdown-toggle" data-toggle="dropdown">
                        <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu" role="menu" data-guid="<?= $model->guid ?>">
                        <li><a href="javascript:;"  class="rejectApprovedAdmission">Permanently  Reject Admission</a></li>
                        <li><a href="<?= \yii\helpers\Url::toRoute(['comment', 'guid' => $model->guid]) ?>"  target="_blank">User Activity</a></li>
                        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole()): ?>
                            <li><a href="<?= \yii\helpers\Url::toRoute(['student-eservice/history', 'guid' => $model->guid]) ?>">Student Eservices</a></li>
                            
                        <?php endif; ?> 
                        <?php if($model->x_board == \common\models\Board::CBSE_BOARD_CODE || $model->previous_board == \common\models\Board::CBSE_BOARD_CODE): ?>
                                <li><a href="javascript:void(0);" onclick="$('#studentDigiLockerModal').modal('show')">Verify Student From CBSE Digilocker</a></li>
                        <?php endif; ?>    
                    </ul>
                </div>

            <?php endif; ?> 
                         <?php if ((Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasAdminRole()) && $model->stream_code == common\models\Stream::STREAM_5CODE): ?>
            <div class="action-btn">
                <a  class="button blue small pull-right" href="<?= yii\helpers\Url::toRoute(['result-entry', 'guid' => $model->guid] )?>"> Result Entry</a>
            </div>
        <?php endif; ?>
             <?= $this->render('partials/_admission-details', ['model' => $model]) ?>
            <div class="clearfix"></div>
            <div class="is__review-section--title has-margin-top-10"><span class="text">Basic Details </span>
                <?php if ($model->pay_status == \common\models\Student::PAY_STATUS_UNPAID && \Yii::$app->user->hasProjectManagerRole()): ?>
                        <a class="icon" href="javascript:void(0)" onclick="$('#updateBasicDetailsModal').modal('show')"><span class="fa fa-pencil"></span></a>
                <?php endif; ?>
                <?php if ($model->pay_status == \common\models\Student::PAY_STATUS_PAID && $model->existing_learner !== 1): ?>
                    <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasMakerRole() || \Yii::$app->user->hasNodalCenterRole() || \Yii::$app->user->hasProjectManagerRole()): ?>
                        <a class="icon" href="<?= \yii\helpers\Url::toRoute(['update', 'guid' => $model->guid]) ?>"><span class="fa fa-pencil"></span></a>
                    <?php endif; ?>
                    <?php else: ?>
                        <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
                        <a class="icon" href="<?= \yii\helpers\Url::toRoute(['update', 'guid' => $model->guid]) ?>"><span class="fa fa-pencil"></span></a>
                        <?php endif; ?>
                <?php endif; ?>
                <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
                    <a class="icon has-margin-right-20" href="<?= \yii\helpers\Url::toRoute(['change-password', 'guid' => $model->guid]) ?>"><span class="fa fa-key"></span></a>
                <?php endif; ?>
            </div> 
            
            <ul class="is__review-section__list">
                <li>
                    <span class="is__review-section__list--field">Admission Type</span>
                   
                    <span class="is__review-section__list--detail">
                       <?php $admissionType =  Student::getAdmissionType(); 
                       echo $admissionType[$model->admission_type];
                       ?>
                </span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Regional Centre</span>
                   
                    <span class="is__review-section__list--detail"><?= $model->regional_code. ' - '. $model->regionalCode->name ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Reference No</span>
                   
                    <span class="is__review-section__list--detail"><?= $model->reference_no ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Enrollment No</span>
                    <span class="is__review-section__list--detail"><?= $model->enrollment_no ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Allocated Study Centre</span>
                    <span class="is__review-section__list--detail"><?= !empty($model->study_center_id) ?  $model->studyCenter->code. '-'.$model->studyCenter->name : ''?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Course</span>
                    <span class="is__review-section__list--detail"><?= $model->courseCode->name ?></span>
                </li>
                <li>
                    <span class="is__review-section__list--field">Stream</span>
                    <span class="is__review-section__list--detail">
                        <?= $model->streamCode->name . ' - ' . $model->blockCode->name ?>
                        <?= '- ' . $model->academic_year_code; ?>
                        <?php
                        if ($model->pay_status == Student::PAY_STATUS_UNPAID && $model->stream_code == \common\models\Stream::STREAM_1CODE && $model->block_code == \common\models\Block::BLOCK_1CODE && (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole())):
                            ?>
                            <button data-guid="<?= $model->guid; ?>" class="changeBlock btn btn-primary">Change Block <span class="fa fa-exchange"></span></button>
                        <?php endif; ?>
                    </span>
                </li>
                <?php if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): ?>
                    <li>
                        <span class="is__review-section__list--field">Email</span>
                        <span class="is__review-section__list--detail">
                            <?= \components\Helper::emailMasking($model->email); ?>
                        </span>
                    </li>
                <?php else: ?>
                    <li>
                        <span class="is__review-section__list--field">Email</span>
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
                <li>
                    <span class="is__review-section__list--field">Part Admission or Dual Enrollment</span>
                    <span class="is__review-section__list--detail"><?= $model->part_admission == Student::IS_PART_ADMISSION_YES ? 'Yes' : 'No';; ?></span>
                </li>
                <?php if ($model->course_code == \common\models\Course::SENIOR_SECONDARY): ?>
                    <li>
                        <span class="is__review-section__list--field">Pursuing Pilot License</span>
                        <span class="is__review-section__list--detail"><?= !empty($model->persuing_pilot_licence) ? 'Yes' : 'No';; ?></span>
                    </li>
                <?php endif; ?>
                
            </ul>
            <?php if ($model->course_code == \common\models\Course::SENIOR_SECONDARY) { ?>
                <div class="is__review-section">
                    <div class="is__review-section--title">
                        <span class="text">Xth Board Exam Details</span>
                        <?php if ($model->x_board == \common\models\Board::CBSE_BOARD_CODE): ?>
                            <a class="icon" href="javascript:void(0)" onclick="$('#studentDigiLockerModal').modal('show')"><span class="fa fa-check"></span> Verify</a>
                        <?php endif; ?>
                    </div>
                    <ul class="is__review-section__list">
                        <li>
                            <span class="is__review-section__list--field">Year of Passing</span>
                            <span class="is__review-section__list--detail"><?= $model->x_passing_year; ?></span>
                        </li>
                        <?php if(!empty($model->x_passing_month)): ?>
                            <li>
                                <span class="is__review-section__list--field">Month of Passing</span>
                                <span class="is__review-section__list--detail"><?= $model->x_passing_month == \common\models\Block::STREAM_1BLOCK_1_CODE ? 'April' : 'October'; ?></span>
                            </li>
                        <?php endif;?>
                        <li>
                            <span class="is__review-section__list--field">Roll Number</span>
                            <span class="is__review-section__list--detail"><?= $model->x_roll_number; ?></span>
                        </li> 
                        <li>
                            <span class="is__review-section__list--field">Board</span>
                            <span class="is__review-section__list--detail"><?= \common\models\Board::getName($model->x_board); ?></span>
                        </li>

                    </ul>    
                </div>
            <?php } ?>
            <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole() || \Yii::$app->user->hasStudyCenterRole()):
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
                <a href="<?= yii\helpers\Url::toRoute(['add-short-fee', 'guid' => $model->guid]) ?>" class="button blue pull-right has-margin-top-20">Add Short Fee</a>
            <?php endif; ?>
        </div>
    </div>
</section>
<?=
$this->render('partials/_previous-subjects-modal.php', [
    'model' => $model
]);?>
<?=$this->render('partials/_toc-marksheet-received-modal.php', [
    'model' => $model
]);            
?>
<?=$this->render('partials/_student-digiloker-modal.php', [
    'model' => $model
]);            
?>
<?php if($model->pay_status == \common\models\Student::PAY_STATUS_UNPAID && Yii::$app->user->hasProjectManagerRole()):?>
<?=$this->render('partials/_update-basic-details.php', [
    'studentModel' => $model
]);            
?>
<?php endif; ?>