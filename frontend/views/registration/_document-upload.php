<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\StudentDocument;
use common\models\Student;
use common\models\MessageTemplate;
use common\models\BlockDate;
use common\models\Stream;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
$isEligible = BlockDate::isEligibleForDocumentUpload(Yii::$app->student->identity->id);
if(in_array(Yii::$app->student->identity->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE])){
    $isEligible = true;
}
$blockDateModel = BlockDate::findByStreamCode(Yii::$app->student->identity->stream_code, [
    'academicYearCode' => Yii::$app->student->identity->academic_year_code,
    'blockCode' => Yii::$app->student->identity->block_code
]);
$studentDocStatus = [
    StudentDocument::IS_APPROVED_NO,
    StudentDocument::IS_REJECTED_YES,
    StudentDocument::IS_RE_UPLOADED
];
$studentAppStatus = [
    Student::APPLICATION_STATUS_APPROVED,
    Student::APPLICATION_STATUS_VERIFIED,
    Student::APPLICATION_STATUS_REJECTED
];
?>
<?php
$form = ActiveForm::begin([
            'id' => 'DocumentUploadForm',
            'action' => components\Helper::buildUrl("registration/document-upload", ['token' => $token]),
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off',
                'enctype' => 'multipart/form-data',
                'data-avatar' => Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' 
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?=
            $this->render('partials/_tabs.php', [
                'doc' => 1
            ])
            ?>
            <div class="is__section-head">Online Registration Form For Stream <?= Yii::$app->student->identity->stream_code ?> | 
                <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?> | <?= !in_array(Yii::$app->student->identity->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE]) && !empty($blockDateModel) && !empty($blockDateModel['last_verification_date']) ? 'Last Document Upload Date: '.date('d-m-Y', strtotime($blockDateModel['last_verification_date'].' -1 day')) : '';?></div>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-file-o"></i></span>
                                    <span class="is__accordion__header--title">Document Upload</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseOne1" class=" show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12 document__withdata">
                                            <?php
                                            if ($isEligible && !in_array(Yii::$app->student->identity->application_status, $studentAppStatus) &&
                                                    in_array($docStatus[\common\models\StudentDocument::PHOTO], $studentDocStatus)) {
                                                $photoGuidlines = MessageTemplate::SERVICE_PHOTO_GUIDLINES;
                                                $guideLineTag = "<a data-service={$photoGuidlines} href='javascript:;' class='guidlines'>Guidelines</a>";
                                                ?>
                                                <?php $isRequired = $model->isRequired(StudentDocument::PHOTO) ? 'is__form__label__required' : ''; ?>
                                                <?=
                                                        $form->field($model, 'photo', [
                                                            'template' => "{label}\n <div class='custom-upload'><input id='photoUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> {$guideLineTag} \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__with-info '. $isRequired]]
                                                        )
                                                        ->fileInput(['class' => 'd-none upload',])
                                                        ->label('<span class="is__form__label--title">Photo</span><span class="is__form__label--info" data-toggle="tooltip" title="
                                                      1. Candidate should upload Passport size Photo only 
                                                      2. Photos should be in one of these formats: JPG/JPEG, PNG, BMP. 
                                                      3. If the image is scanned, upload it in portrait format (No landscape/rotated pictures) 
                                                      4. Photo should have either white or lightly coloured background. 
                                                      5. Eyes should be open and clearly visible. 
                                                      6. Candidate face should be distinctly visible, straight and at the centre. Shoulder tops should be also clear on the photo.
                                                      7. Nothing should be written over the photo.">
                                                    <i class="fa fa-question-circle-o"></i></span>')
                                                ?>
                                                <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">Photo</span><span class="is__form__label--info" data-toggle="tooltip" title="
                                                      1. Candidate should upload Passport size Photo only 
                                                      2. Photos should be in one of these formats: JPG/JPEG, PNG, BMP. 
                                                      3. If the image is scanned, upload it in portrait format (No landscape/rotated pictures) 
                                                      4. Photo should have either white or lightly coloured background. 
                                                      5. Eyes should be open and clearly visible. 
                                                      6. Candidate face should be distinctly visible, straight and at the centre. Shoulder tops should be also clear on the photo.
                                                      7. Nothing should be written over the photo.">
                                                    <i class="fa fa-question-circle-o"></i></span>';
                                            }
                                            ?>
                                            <?php if (!empty($studentDocuments[\common\models\StudentDocument::PHOTO])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PHOTO]) ?>">
                                                            <img id="photo-image" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PHOTO]) ?>" data-src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PHOTO]) ?>">
                                                        </figure>
                                                    </div>
                                                    <div class="document__data--content">
                                                        <h4>Comment</h4>
                                                        <?= !empty($documentComments[\common\models\StudentDocument::PHOTO]) && $docStatus[\common\models\StudentDocument::PHOTO] == 2 ? $documentComments[\common\models\StudentDocument::PHOTO] : '' ?>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img id="photo-image" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?= $form->field($model, 'isPhotoUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <div class="col-12 document__withdata">
                                            <?php
                                            if ($isEligible && !in_array(Yii::$app->student->identity->application_status, $studentAppStatus) &&
                                                    in_array($docStatus[\common\models\StudentDocument::SIGNATURE], $studentDocStatus)) {
                                                $signatureGuidlines = MessageTemplate::SERVICE_SIGNATURE_GUIDLINES;
                                                $guideLineTag = "<a data-service={$signatureGuidlines} href='javascript:;' class='guidlines'>Guidelines</a>";
                                                ?>
                                                <?php $isRequired = $model->isRequired(StudentDocument::SIGNATURE) ? 'is__form__label__required' : ''; ?>
                                                <?=
                                                        $form->field($model, 'signature', [
                                                            'template' => "{label}\n <div class='custom-upload'><input id='signatureUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> {$guideLineTag} \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__with-info '. $isRequired]]
                                                        )
                                                        ->fileInput(['class' => 'd-none upload',])
                                                        ->label('<span class="is__form__label--title">Scanned Signature</span>')
                                                ?>
                                                <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">Scanned Signature</span>';
                                            }
                                            ?>
                                            <?php if (!empty($studentDocuments[\common\models\StudentDocument::SIGNATURE])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::SIGNATURE]) ?>">
                                                            <img id="signature-image" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::SIGNATURE]) ?>" data-src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::SIGNATURE]) ?>">
                                                        </figure>
                                                    </div>
                                                    <div class="document__data--content">
                                                        <h4>Comment</h4>
                                                        <?=
                                                        !empty($documentComments[\common\models\StudentDocument::SIGNATURE]) && $docStatus[\common\models\StudentDocument::SIGNATURE] == 2 ?
                                                                $documentComments[\common\models\StudentDocument::SIGNATURE] : ''
                                                        ?>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img id="signature-image" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?= $form->field($model, 'isSignatureUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                               
                                        <div class="col-12 document__withdata">
                                            <?php
                                            if ($isEligible && !in_array(Yii::$app->student->identity->application_status, $studentAppStatus) &&
                                                    in_array($docStatus[\common\models\StudentDocument::IDENTITY_DOCUMENT], $studentDocStatus)) {
                                                $identityDocGuidlines = MessageTemplate::SERVICE_IDENTITY_DOCUMENT_GUIDLINES;
                                                $guideLineTag = "<a data-service={$identityDocGuidlines} href='javascript:;' class='guidlines'>Guidelines</a>";
                                                ?>
                                                <?php $isRequired = $model->isRequired(StudentDocument::IDENTITY_DOCUMENT) ? 'is__form__label__required' : ''; ?>
                                                <?=
                                                        $form->field($model, 'identity_document', [
                                                            'template' => "{label}\n <div class='custom-upload'><input id='identityUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> {$guideLineTag} \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__with-info '. $isRequired]]
                                                        )
                                                        ->fileInput(['class' => 'd-none upload',])
                                                        ->label('<span class="is__form__label--title">Identity Proof</span>')
                                                ?>
                                                <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">Identity Proof</span>';
                                            }
                                            ?>
                                            <?php if (!empty($studentDocuments[\common\models\StudentDocument::IDENTITY_DOCUMENT])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::IDENTITY_DOCUMENT]) ?>">
                                                            <img id="identity-document-image" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::IDENTITY_DOCUMENT]) ?>" data-src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::IDENTITY_DOCUMENT]) ?>">
                                                        </figure>
                                                    </div>
                                                    <div class="document__data--content">
                                                        <h4>Comment</h4>
                                                        <?= !empty($documentComments[\common\models\StudentDocument::IDENTITY_DOCUMENT]) && $docStatus[\common\models\StudentDocument::IDENTITY_DOCUMENT] == 2 ? $documentComments[\common\models\StudentDocument::IDENTITY_DOCUMENT] : '' ?>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img id="identity-document-image" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?= $form->field($model, 'isIdentityUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                      <?php if(!in_array(Yii::$app->student->identity->is_special_category,[Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE,Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY,Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY])): ?> 
                                        <div class="col-12 document__withdata">
                                            <?php
                                                if (Yii::$app->student->identity->course_code == \common\models\Course::SECONDARY) {
                                                    $label = 'Birth certificate';
                                                }
                                                else {
                                                    $label = 'Birth certificate';
                                                }
                                            ?>
                                            <?php
                                            if ($isEligible && !in_array(Yii::$app->student->identity->application_status, $studentAppStatus) &&
                                                    in_array($docStatus[\common\models\StudentDocument::BIRTH_CERTIFICATE], $studentDocStatus)) {
                                                $birthCertificateGuidlines = MessageTemplate::SERVICE_BIRTH_CERTIFICATE_GUIDLINES;
                                                $guideLineTag = "<a data-service={$birthCertificateGuidlines} href='javascript:;' class='guidlines'>Guidelines</a>";
                                                ?>
                                                <?php $isRequired = $model->isRequired(StudentDocument::BIRTH_CERTIFICATE) ? 'is__form__label__required' : ''; ?>
                                                <?=
                                                        $form->field($model, 'birth_certificate', [
                                                            'template' => "{label}\n <div class='custom-upload'><input id='birthUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> {$guideLineTag} \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__with-info '. $isRequired]]
                                                        )
                                                        ->fileInput(['class' => 'd-none upload',])
                                                        ->label('<span class="is__form__label--title">' . $label . '</span>')
                                                ?>
                                                <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">' . $label . '</span>';
                                            }
                                            ?>
                                            <?php if (!empty($studentDocuments[\common\models\StudentDocument::BIRTH_CERTIFICATE])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::BIRTH_CERTIFICATE]) ?>">
                                                            <img id="birth-certificate-image" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::BIRTH_CERTIFICATE]) ?>" data-src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PHOTO]) ?>">
                                                        </figure>
                                                    </div>
                                                    <div class="document__data--content">
                                                        <h4>Comment</h4>
                                                        <?=
                                                        !empty($documentComments[\common\models\StudentDocument::BIRTH_CERTIFICATE]) && $docStatus[\common\models\StudentDocument::BIRTH_CERTIFICATE] == 2 ?
                                                                $documentComments[\common\models\StudentDocument::BIRTH_CERTIFICATE] : ''
                                                        ?>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img id="birth-certificate-image" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?= $form->field($model, 'isBirthCertificateUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                       <?php endif; ?>
                                        <?php if (!in_array(Yii::$app->student->identity->is_special_category, [Student::SPECIAL_CATEGORY_ITI, Student::SPECIAL_CATEGORY_OOSC,Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE,Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY,Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY])): ?>
                                            <div class="col-12 document__withdata">
                                                <?php
                                                if ($isEligible && !in_array(Yii::$app->student->identity->application_status, $studentAppStatus) &&
                                                        in_array($docStatus[\common\models\StudentDocument::PREV_CERTIFICATE], $studentDocStatus)) {
                                                    $prevCertificateGuidlines = MessageTemplate::SERVICE_PREV_CERTIFICATE_GUIDLINES;
                                                    $guideLineTag = "<a data-service={$prevCertificateGuidlines} href='javascript:;' class='guidlines'>Guidelines</a>";
                                                    ?>
                                                    <?php $isRequired = $model->isRequired(StudentDocument::PREV_CERTIFICATE) ? 'is__form__label__required' : ''; ?>
                                                    <?=
                                                            $form->field($model, 'previous_marksheet', [
                                                                'template' => "{label}\n <div class='custom-upload'><input id='previous_marksheet' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> {$guideLineTag} \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info '. $isRequired]]
                                                            )
                                                            ->fileInput(['class' => 'd-none upload',])
                                                            ->label('<span class="is__form__label--title">Upload Failed Marksheet</span>')
                                                    ?>
                                                    <?php
                                                }
                                                else {
                                                    echo '<span class="is__form__label--title">Upload Failed Marksheet</span>';
                                                }
                                                ?>
                                                <?php if (!empty($studentDocuments[\common\models\StudentDocument::PREV_CERTIFICATE])) { ?>
                                                    <div class="document__data">
                                                        <div class="document__data--image">
                                                            <h4>Document</h4>
                                                            <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PREV_CERTIFICATE]) ?>">
                                                                <img id="previous-marksheet-image" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PREV_CERTIFICATE]) ?>" data-src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PREV_CERTIFICATE]) ?>">
                                                            </figure>
                                                        </div>
                                                        <div class="document__data--content">
                                                            <h4>Comment</h4>
                                                            <?=
                                                            !empty($documentComments[\common\models\StudentDocument::PREV_CERTIFICATE]) && $docStatus[\common\models\StudentDocument::PREV_CERTIFICATE] == 2 ?
                                                                    $documentComments[\common\models\StudentDocument::PREV_CERTIFICATE] : ''
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                else {
                                                    ?>
                                                    <div class="document__data">
                                                        <div class="document__data--image">
                                                            <h4>Preview</h4>
                                                            <figure>
                                                                <img id="previous-marksheet-image" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                                <?= $form->field($model, 'isPrevMarksheetUpload')->hiddenInput()->label(false); ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (Yii::$app->student->identity->is_special_category !== Student::SPECIAL_CATEGORY_OOSC): ?>
                                        <div class="col-12 document__withdata">
                                            <?php
                                            if ($isEligible && !in_array(Yii::$app->student->identity->application_status, $studentAppStatus) &&
                                                    in_array($docStatus[\common\models\StudentDocument::PREVIOUS_QUAL_CERTIFICATE], $studentDocStatus)) {
                                                $prevQualGuidlines = MessageTemplate::SERVICE_PREVIOUS_QUAL_CERTIFICATE_GUIDLINES;
                                                $guideLineTag = "<a data-service={$prevQualGuidlines} href='javascript:;' class='guidlines'>Guidelines</a>";
                                                ?>
                                                <?php $isRequired = $model->isRequired(StudentDocument::PREVIOUS_QUAL_CERTIFICATE) ? 'is__form__label__required' : ''; ?>
                                                <?=
                                                        $form->field($model, 'previous_qualification_certificate', [
                                                            'template' => "{label}\n <div class='custom-upload'><input id='previous_qualificationUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> {$guideLineTag} \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__with-info '. $isRequired]]
                                                        )
                                                        ->fileInput(['class' => 'd-none upload',])
                                                        ->label('<span class="is__form__label--title">Previous Qualification Certificate</span>')
                                                ?>
                                                <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">Previous Qualification Certificate</span>';
                                            }
                                            ?>
                                            <?php if (!empty($studentDocuments[\common\models\StudentDocument::PREVIOUS_QUAL_CERTIFICATE])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PREVIOUS_QUAL_CERTIFICATE]) ?>">
                                                            <img id="previous-qual-certificate" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PREVIOUS_QUAL_CERTIFICATE]) ?>" data-src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PREVIOUS_QUAL_CERTIFICATE]) ?>">
                                                        </figure>
                                                    </div>
                                                    <div class="document__data--content">
                                                        <h4>Comment</h4>
                                                        <?=
                                                        !empty($documentComments[\common\models\StudentDocument::PREVIOUS_QUAL_CERTIFICATE]) && $docStatus[\common\models\StudentDocument::PREVIOUS_QUAL_CERTIFICATE] == 2 ?
                                                                $documentComments[\common\models\StudentDocument::PREVIOUS_QUAL_CERTIFICATE] : ''
                                                        ?>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img id="previous-qual-certificate" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?= $form->field($model, 'isPreviousQualUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <?php endif; ?>
                                        <div class="col-12 document__withdata">
                                            <?php
                                            if ($isEligible && !in_array(Yii::$app->student->identity->application_status, $studentAppStatus) &&
                                                    in_array($docStatus[\common\models\StudentDocument::CORRESPONDENCE_CERTIFICATE], $studentDocStatus)) {
                                                $correspondenceGuidlines = MessageTemplate::SERVICE_CORRESPONDENCE_CERTIFICATE_GUIDLINES;
                                                $guideLineTag = "<a data-service={$correspondenceGuidlines} href='javascript:;' class='guidlines'>Guidelines</a>";
                                                ?>
                                                <?php $isRequired = $model->isRequired(StudentDocument::CORRESPONDENCE_CERTIFICATE) ? 'is__form__label__required' : ''; ?>
                                                <?=
                                                        $form->field($model, 'correspondence_certificate', [
                                                            'template' => "{label}\n <div class='custom-upload'><input id='correspondenceUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> {$guideLineTag} \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__with-info '. $isRequired]]
                                                        )
                                                        ->fileInput(['class' => 'd-none upload',])
                                                        ->label('<span class="is__form__label--title">Address Proof</span>')
                                                ?>
                                                <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">Correspondence Certificate</span>';
                                            }
                                            ?>
                                            <?php if (!empty($studentDocuments[\common\models\StudentDocument::CORRESPONDENCE_CERTIFICATE])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::CORRESPONDENCE_CERTIFICATE]) ?>">
                                                            <img id="correspondence-certificate-image" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::CORRESPONDENCE_CERTIFICATE]) ?>" data-src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::CORRESPONDENCE_CERTIFICATE]) ?>">
                                                        </figure>
                                                    </div>
                                                    <div class="document__data--content">
                                                        <h4>Comment</h4>
                                                        <?=
                                                        !empty($documentComments[\common\models\StudentDocument::CORRESPONDENCE_CERTIFICATE]) && $docStatus[\common\models\StudentDocument::CORRESPONDENCE_CERTIFICATE] == 2 ?
                                                                $documentComments[\common\models\StudentDocument::CORRESPONDENCE_CERTIFICATE] : ''
                                                        ?>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img id="correspondence-certificate-image" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?= $form->field($model, 'isCorrespondenceCertiUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <?php if(!in_array(Yii::$app->student->identity->is_special_category, [Student::SPECIAL_CATEGORY_ITI, Student::SPECIAL_CATEGORY_OOSC,Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE,Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY,Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY])):?>
                                        <div class="col-12 document__withdata">
                                            <?php
                                            if ($isEligible && !in_array(Yii::$app->student->identity->application_status, $studentAppStatus) &&
                                                    in_array($docStatus[\common\models\StudentDocument::CATEGORY_CERTIFICATE], $studentDocStatus)) {
                                                $categoryGuidlines = MessageTemplate::SERVICE_CATEGORY_CERTIFICATE_GUIDLINES;
                                                $guideLineTag = "<a data-service={$categoryGuidlines} href='javascript:;' class='guidlines'>Guidelines</a>";
                                                ?>
                                                <?php $isRequired = $model->isRequired(StudentDocument::CATEGORY_CERTIFICATE) ? 'is__form__label__required' : ''; ?>
                                                <?=
                                                        $form->field($model, 'category_certificate', [
                                                            'template' => "{label}\n <div class='custom-upload'><input id='categoryUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> {$guideLineTag} \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__with-info '. $isRequired]]
                                                        )
                                                        ->fileInput(['class' => 'd-none upload',])
                                                        ->label('<span class="is__form__label--title">Category/Caste Certificate</span>')
                                                ?>
                                                <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">Category/Caste Certificate</span>';
                                            }
                                            ?>

                                            <?php if (!empty($studentDocuments[\common\models\StudentDocument::CATEGORY_CERTIFICATE])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::CATEGORY_CERTIFICATE]) ?>">
                                                            <img id="category-certificate-image" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::CATEGORY_CERTIFICATE]) ?>" data-src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::CATEGORY_CERTIFICATE]) ?>">
                                                        </figure>
                                                    </div>
                                                    <div class="document__data--content">
                                                        <h4>Comment</h4>
                                                        <?= !empty($documentComments[\common\models\StudentDocument::CATEGORY_CERTIFICATE]) && $docStatus[\common\models\StudentDocument::CATEGORY_CERTIFICATE] == 2 ? $documentComments[\common\models\StudentDocument::CATEGORY_CERTIFICATE] : '' ?>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img id="category-certificate-image" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                          <?php } 
                                         
                                          ?>
                                            <?= $form->field($model, 'isCategoryUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        
                                        <div class="col-12 document__withdata">
                                            <?php
                                            if ($isEligible && !in_array(Yii::$app->student->identity->application_status, $studentAppStatus) &&
                                                    in_array($docStatus[\common\models\StudentDocument::DISABILITY_CERTIFICATE], $studentDocStatus)) {
                                                $disabilityGuidlines = MessageTemplate::SERVICE_DISABILITY_CERTIFICATE_GUIDLINES;
                                                $guideLineTag = "<a data-service={$disabilityGuidlines} href='javascript:;' class='guidlines'>Guidelines</a>";
                                                ?>
                                                <?php $isRequired = $model->isRequired(StudentDocument::DISABILITY_CERTIFICATE) ? 'is__form__label__required' : ''; ?>
                                                <?=
                                                        $form->field($model, 'disability_certificate', [
                                                            'template' => "{label}\n <div class='custom-upload'><input id='disabilityUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> {$guideLineTag} \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__with-info '. $isRequired]]
                                                        )
                                                        ->fileInput(['class' => 'd-none upload',])
                                                        ->label('<span class="is__form__label--title">Disability Certificate</span>')
                                                ?>
                                                <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">Disability Certificate</span>';
                                            }
                                            ?>
                                            <?php if (!empty($studentDocuments[\common\models\StudentDocument::DISABILITY_CERTIFICATE])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::DISABILITY_CERTIFICATE]) ?>">
                                                            <img id="disability-certificate-image"  src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::DISABILITY_CERTIFICATE]) ?>"  data-src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::DISABILITY_CERTIFICATE]) ?>">
                                                        </figure>
                                                    </div>
                                                    <div class="document__data--content">
                                                        <h4>Comment</h4>
                                                        <?= !empty($documentComments[\common\models\StudentDocument::DISABILITY_CERTIFICATE]) && $docStatus[\common\models\StudentDocument::DISABILITY_CERTIFICATE] == 2 ? $documentComments[\common\models\StudentDocument::DISABILITY_CERTIFICATE] : '' ?>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img id="disability-certificate-image" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?= $form->field($model, 'isDisabilityUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <?php endif; ?>
                                        <?php if (Yii::$app->student->identity->is_special_category !== Student::SPECIAL_CATEGORY_OOSC && (!in_array(Yii::$app->student->identity->is_special_category, [Student::SPECIAL_CATEGORY_ITI, Student::SPECIAL_CATEGORY_OOSC,Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE,Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY,Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY])) ): ?>
                                        <div class="col-12 document__withdata">
                                            <?php
                                            if ($isEligible && !in_array(Yii::$app->student->identity->application_status, $studentAppStatus) &&
                                                    in_array($docStatus[\common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE], $studentDocStatus)) {
                                                $exservicemanGuidlines = MessageTemplate::SERVICE_EX_SERVICEMAN_CERTIFICATE_GUIDLINES;
                                                $guideLineTag = "<a data-service={$exservicemanGuidlines} href='javascript:;' class='guidlines'>Guidelines</a>";
                                                ?>
                                                <?php $isRequired = $model->isRequired(StudentDocument::EX_SERVICEMAN_CERTIFICATE) ? 'is__form__label__required' : ''; ?>
                                                <?=
                                                        $form->field($model, 'ex_serviceman_certificate', [
                                                            'template' => "{label}\n <div class='custom-upload'><input id='ex_servicemanUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> {$guideLineTag} \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__with-info '. $isRequired]]
                                                        )
                                                        ->fileInput(['class' => 'd-none upload',])
                                                        ->label('<span class="is__form__label--title">Ex-serviceman Certificate</span>')
                                                ?>
                                                <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">Ex-serviceman Certificate</span>';
                                            }
                                            ?>
                                            <?php if (!empty($studentDocuments[\common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE]) ?>">
                                                            <img id="exserviceman-certificate-image" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE]) ?>" data-src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE]) ?>">
                                                        </figure>
                                                    </div>
                                                    <div class="document__data--content">
                                                        <h4>Comment</h4>
                                                        <?= !empty($documentComments[\common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE]) && $docStatus[\common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE] == 2 ? $documentComments[\common\models\StudentDocument::EX_SERVICEMAN_CERTIFICATE] : '' ?>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img id="exserviceman-certificate-image" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?= $form->field($model, 'isExServicemanUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <?php endif; ?>
                                        <div class="col-12 document__withdata">
                                            <?php
                                            if ($isEligible && !in_array(Yii::$app->student->identity->application_status, $studentAppStatus) &&
                                                    in_array($docStatus[\common\models\StudentDocument::OTHER_CERTIFICATE], $studentDocStatus)) {
                                                $otherCertificateGuidlines = MessageTemplate::SERVICE_OTHER_CERTIFICATE_GUIDLINES;
                                                $guideLineTag = "<a data-service={$otherCertificateGuidlines} href='javascript:;' class='guidlines'>Guidelines</a>";
                                                ?>
                                                <?php $isRequired = $model->isRequired(StudentDocument::OTHER_CERTIFICATE) ? 'is__form__label__required' : ''; ?>
                                                <?=
                                                        $form->field($model, 'other_certificate', [
                                                            'template' => "{label}\n <div class='custom-upload'><input id='otherUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> {$guideLineTag} \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__with-info '. $isRequired]]
                                                        )
                                                        ->fileInput(['class' => 'd-none upload',])
                                                        ->label('<span class="is__form__label--title">Any Other Certificate</span>')
                                                ?>
                                                <?php
                                            }
                                            else {
                                                echo '<span class="is__form__label--title">Any Other Certificate</span>';
                                            }
                                            ?>
                                            <?php if (!empty($studentDocuments[\common\models\StudentDocument::OTHER_CERTIFICATE])) { ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::OTHER_CERTIFICATE]) ?>">
                                                            <img id="other-certificate-image" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::OTHER_CERTIFICATE]) ?>" data-src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::OTHER_CERTIFICATE]) ?>">
                                                        </figure>
                                                    </div>
                                                    <div class="document__data--content">
                                                        <h4>Comment</h4>
                                                        <?=
                                                        !empty($documentComments[\common\models\StudentDocument::OTHER_CERTIFICATE]) && $docStatus[\common\models\StudentDocument::OTHER_CERTIFICATE] == 2 ?
                                                                $documentComments[\common\models\StudentDocument::OTHER_CERTIFICATE] : ''
                                                        ?>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                            else {
                                                ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img id="other-certificate-image" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?= $form->field($model, 'isOtherCertiUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <?php //if (Yii::$app->student->identity->course_code == \common\models\Course::SENIOR_SECONDARY) { ?>
                                            <div class="col-12 document__withdata">
                                                <?php
                                                if ($isEligible && !in_array(Yii::$app->student->identity->application_status, $studentAppStatus) &&
                                                        in_array($docStatus[\common\models\StudentDocument::X_CERTIFICATE], $studentDocStatus)) {
                                                    $xCertificateGuidlines = MessageTemplate::SERVICE_X_CERTIFICATE_GUIDLINES;
                                                    $guideLineTag = "<a data-service={$xCertificateGuidlines} href='javascript:;' class='guidlines'>Guidelines</a>";
                                                    ?>
                                                    <?php $isRequired = $model->isRequired(StudentDocument::X_CERTIFICATE) ? 'is__form__label__required' : ''; ?>
                                                    <?=
                                                            $form->field($model, 'x_certificate', [
                                                                'template' => "{label}\n <div class='custom-upload'><input id='xUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> {$guideLineTag} \n{hint}\n{error}",
                                                                'labelOptions' => ['class' => 'is__form__label is__form__label__with-info '. $isRequired]]
                                                            )
                                                            ->fileInput(['class' => 'd-none upload',])
                                                            ->label('<span class="is__form__label--title">10th Certificate</span>')
                                                    ?>
                                                    <?php
                                                }
                                                else {
                                                    echo '<span class="is__form__label--title">10th Certificate</span>';
                                                }
                                                ?>
                                                <?php if (!empty($studentDocuments[\common\models\StudentDocument::X_CERTIFICATE])) { ?>
                                                    <div class="document__data">
                                                        <div class="document__data--image">
                                                            <h4>Document</h4>
                                                            <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::X_CERTIFICATE]) ?>">
                                                                <img id="xcertificate-image" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::X_CERTIFICATE]) ?>" data-src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::X_CERTIFICATE]) ?>">
                                                            </figure>
                                                        </div>
                                                        <div class="document__data--content">
                                                            <h4>Comment</h4>
                                                            <?=
                                                            !empty($documentComments[\common\models\StudentDocument::X_CERTIFICATE]) && $docStatus[\common\models\StudentDocument::X_CERTIFICATE] == 2 ?
                                                                    $documentComments[\common\models\StudentDocument::X_CERTIFICATE] : ''
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <?php
                                                }
                                                else {
                                                    ?>
                                                    <div class="document__data">
                                                        <div class="document__data--image">
                                                            <h4>Preview</h4>
                                                            <figure>
                                                                <img id="xcertificate-image" src="<?= Yii::$app->params['staticHttpPath'] . '/dist/images/avatar.png' ?>">
                                                            </figure>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                                <?= $form->field($model, 'isXCertiUpload')->hiddenInput()->label(false); ?>
                                            </div>
                                        <?php //} ?>
                                         <?php if (in_array(Yii::$app->student->identity->is_special_category, [Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE, Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY, Student::SPECIAL_CATEGORY_AGNIVEER_ID_NAVY])): ?>
                                   
                                         <div class="col-12 document__withdata">
                                            <?php if(in_array($docStatus[\common\models\StudentDocument::APPROVAL_LETTER_FROM_FORCE], $studentDocStatus)){ 
                                                $forceDocGuidlines = MessageTemplate::SERVICE_APPROVAL_LETTER_FROM_FORCE_GUIDLINES;
                                                $guideLineTag = "<a data-service={$forceDocGuidlines} href='javascript:;' class='guidlines'>Guidelines</a>";
                                                ?>
                                                <?php $isRequired = $model->isRequired(StudentDocument::APPROVAL_LETTER_FROM_FORCE) ? 'is__form__label__required' : ''; ?>
                                            <?=
                                                    $form->field($model, 'approval_letter_from_force', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='approvalLetterFromForceUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> {$guideLineTag} \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label '.$isRequired.' is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Permission Certificate from Commanding Officer</span>')
                                            ?>
                                            <?php  }else{
                                                echo '<span class="is__form__label--title">Permission Certificate from Commanding Officer</span>';
                                            } ?>
                                            <?php if(!empty($studentDocuments[\common\models\StudentDocument::APPROVAL_LETTER_FROM_FORCE])){ ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Document</h4>
                                                        <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::APPROVAL_LETTER_FROM_FORCE]) ?>">
                                                            <img id="approval-letter-from-force-document-image" src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::APPROVAL_LETTER_FROM_FORCE]) ?>" data-src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::APPROVAL_LETTER_FROM_FORCE]) ?>">
                                                        </figure>
                                                    </div>
                                                    <div class="document__data--content">
                                                        <h4>Comment</h4>
                                                        <?= !empty($documentComments[\common\models\StudentDocument::APPROVAL_LETTER_FROM_FORCE]) && $docStatus[\common\models\StudentDocument::APPROVAL_LETTER_FROM_FORCE] == 13 ? $documentComments[\common\models\StudentDocument::APPROVAL_LETTER_FROM_FORCE] : '' ?>
                                                    </div>
                                                </div>
                                            <?php }else{ ?>
                                                <div class="document__data">
                                                    <div class="document__data--image">
                                                        <h4>Preview</h4>
                                                        <figure>
                                                            <img id="approval-letter-from-force-document-image" src="<?= Yii::$app->params['staticHttpPath'].'/dist/images/avatar.png'?>">
                                                        </figure>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <?= $form->field($model, 'isApprovalLetterFromForce')->hiddenInput()->label(false); ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="is__accordion__paging white--bg">
                    <?php if(Yii::$app->student->identity->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_AIRFORCE): ?>
                     <?= Html::a('Previous', ['subject'], ['class' => 'is__accordion__paging--prev active ', 'name' => 'button']) ?>
                    <?php else : ?>
                    <?= Html::a('Previous', ['resolve'], ['class' => 'is__accordion__paging--prev active ', 'name' => 'button']) ?>
                    <?php endif; ?>
                    <?= Html::submitButton('Next', ['class' => 'is__accordion__paging--next active', 'id' => 'doc-submit']) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php ActiveForm::end(); ?>

<div id="ShowGuidelinesModal"></div>