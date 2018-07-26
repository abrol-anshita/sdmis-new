<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
?>
<?php
$form = ActiveForm::begin([
        'id' => 'DocumentUploadForm',
        'options' => [
            'class' => 'widget__wrapper-searchFilter',
            'autocomplete' => 'off',
            'enctype' => 'multipart/form-data'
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
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'category_certificate', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='categoryUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Category/Caste Certificate</span>')
                                            ?>
                                            <?= $form->field($model, 'isCategoryUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'disability_certificate', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='disabilityUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Disability Certificate</span>')
                                            ?>
                                            <?= $form->field($model, 'isDisabilityUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'ex_serviceman_certificate', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='ex_servicemanUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Ex-serviceman Certificate</span>')
                                            ?>
                                            <?= $form->field($model, 'isExServicemanUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                $form->field($model, 'photo', [
                                                'template' => "{label}\n <div class='custom-upload'><input id='photoUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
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
                                            <?= $form->field($model, 'isPhotoUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'identity_document', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='identityUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Identity Document</span>')
                                            ?>
                                            <?= $form->field($model, 'isIdentityUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'signature', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='signatureUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Signature Document</span>')
                                            ?>
                                            <?= $form->field($model, 'isSignatureUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'birth_certificate', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='birthUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Birth Certificate</span>')
                                            ?>
                                            <?= $form->field($model, 'isBirthCertificateUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'previous_qualification_certificate', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='previous_qualificationUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Previous Qualification Certificate</span>')
                                            ?>
                                            <?= $form->field($model, 'isPreviousQualUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'correspondence_certificate', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='correspondenceUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Correspondence Certificate</span>')
                                            ?>
                                            <?= $form->field($model, 'isCorrespondenceCertiUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'other_certificate', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='otherUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Any Other Certificate</span>')
                                            ?>
                                            <?= $form->field($model, 'isOtherCertiUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                        <?php if (Yii::$app->student->identity->course_code == 2) { ?>
                                            <div class="col-12 col-md-6">
                                                <?=
                                                        $form->field($model, 'x_certificate', [
                                                        'template' => "{label}\n <div class='custom-upload'><input id='xUpload' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                        )
                                                        ->fileInput(['class' => 'd-none upload',])
                                                        ->label('<span class="is__form__label--title">10th Certificate</span>')
                                                ?>
                                                <?= $form->field($model, 'isXCertiUpload')->hiddenInput()->label(false); ?>
                                            </div>
                                        <?php } ?>
                                        <div class="col-12 col-md-6">
                                            <?=
                                                    $form->field($model, 'previous_marksheet', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='previous_marksheet' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Upload Failed Marksheet</span>')
                                            ?>
                                            <?= $form->field($model, 'isPrevMarksheetUpload')->hiddenInput()->label(false); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="is__accordion__paging white--bg">
                    <?= Html::a('Previous', ['resolve'], ['class' => 'is__accordion__paging--prev active ', 'name' => 'button']) ?>
                    <?= Html::submitButton('Next', ['class' => 'is__accordion__paging--next active', 'id' => 'doc-submit']) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php ActiveForm::end(); ?>
