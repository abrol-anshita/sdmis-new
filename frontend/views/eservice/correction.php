<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;
use common\models\Eservice;

$this->registerJs('EserviceController.createUpdate();');
$this->title = $title;
?>
<?php
$form = ActiveForm::begin([
    'id' => 'CorrectionForm',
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
            <div class="is__section-head"><?php echo $title ?> Screen for Stream <?= Yii::$app->student->identity->stream_code ?> |
                <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?></div>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingZero">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseZero" aria-expanded="true" aria-controls="collapseZero">
                                    <span class="is__accordion__header--icon"><i class="fa fa-mobile"></i></span>
                                    <span class="is__accordion__header--title"> Generate OTP</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseZero" class="collapse show" aria-labelledby="headingZero" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">

                                    <div class="row">
                                        <?php if (Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_DOMESTIC) : ?>
                                            <div class="col-12">
                                                <?=
                                                $form->field($model, 'mobile_no', [
                                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required',]
                                                ])
                                                    ->textInput(['autofocus' => true, 'placeholder' => 'Enter Mobile No', 'class' => 'form-control is__form__field entry-field', 'value' => \components\Helper::mask($mobile_no, 0, 7), 'readOnly' => true, 'maxlength' => true,])
                                                    ->label('<label class="is__form__label">Registered Mobile No</label>');
                                                ?>
                                                <?= $form->field($model, 'otp_verified')->hiddenInput(['class' => 'otp-verified'])->label(false); ?>
                                            </div>
                                        <?php else : ?>
                                            <div class="col-12">
                                                <?=
                                                $form->field($model, 'email', [
                                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required',]
                                                ])
                                                    ->textInput(['autofocus' => true, 'placeholder' => 'Enter Email', 'class' => 'form-control is__form__field entry-field', 'value' => $email, 'readOnly' => true, 'maxlength' => true,])
                                                    ->label('<label class="is__form__label">Registered Email</label>');
                                                ?>
                                                <?= $form->field($model, 'otp_verified')->hiddenInput(['class' => 'otp-verified'])->label(false); ?>
                                            </div>
                                        <?php endif ?>
                                        <div class="row vocalBtnAdjust">
                                            <div class="col-12">
                                                <?= Html::button('Generate OTP', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'GenerateOTP']) ?>
                                                <div class="clearfix"></div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="scLocation hide">
                            <div class="card-header is__accordion__header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                        <span class="is__accordion__header--title"> Details</span>
                                    </button>
                                </h5>
                            </div>

                            <div id="collapseOne" aria-labelledby="headingOne" data-parent="#accordion">
                                <div class="card-body">
                                    <div class="is__form white--bg">
                                        <div class="row">
                                            <div class="col-12 ">
                                                <div class="is__form__sub-head">
                                                    <div class="is__form__sub-head--title">
                                                        <?php if (!empty($eserviceModel['description'])) : ?>
                                                            (Note: <?= ($eserviceModel['description']); ?>)
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <?=
                                                $form->field($model, 'correction_type', [
                                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']
                                                ])
                                                    ->dropDownList(\common\models\Eservice::getCorrectionType($guid), ['class' => 'chzn-search chznSearchSingle'])
                                                    ->label('<span class="is__form__label--title">E-Service Type</span>');
                                                ?>
                                            </div>
                                            <div class="col-12">
                                                <?=
                                                $form->field($model, 'previous_details', [
                                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']
                                                ])
                                                    ->textInput(['autofocus' => true, 'placeholder' => 'Previous Name', 'class' => 'form-control is__form__field', 'value' => $previous_name, 'readOnly' => true, 'maxlength' => true,])
                                                    ->label('<label class="is__form__label">Previous Name</label>');
                                                ?>
                                            </div>
                                            <div class="col-12">
                                                <?=
                                                $form->field($model, 'new_details', [
                                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']
                                                ])
                                                    ->textInput(['autofocus' => true, 'placeholder' => 'New Name', 'class' => 'form-control is__form__field', 'required' => true, 'maxlength' => true,])
                                                    ->label('<label class="is__form__label">New Name</label>');
                                                ?>
                                            </div>
                                            <div class="col-12">
                                                <?=
                                                $form->field(
                                                    $model,
                                                    'supporting_document',
                                                    [
                                                        'template' => "{label}\n <div class='custom-upload'><input id='supportDocument' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' required = true /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']
                                                    ]
                                                )
                                                    ->fileInput(['class' => 'd-none upload'])
                                                    ->label("<span class='is__form__label--title'>$documentLabel</span>")
                                                ?>
                                            </div>
                                            <?php if ($type == \common\models\Eservice::NAME_CHANGE) : ?>
                                                <div class="col-12">
                                                    <?=
                                                    $form->field(
                                                        $model,
                                                        'supporting_document_2',
                                                        [
                                                            'template' => "{label}\n <div class='custom-upload'><input id='supportDocument2' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']
                                                        ]
                                                    )
                                                        ->fileInput(['class' => 'd-none newspaper-upload',])
                                                        ->label('<span class="is__form__label--title">Second Newspaper Detail</span>')
                                                    ?>
                                                </div>
                                                <div class="col-12">
                                                    <?=
                                                    $form->field(
                                                        $model,
                                                        'supporting_document_3',
                                                        [
                                                            'template' => "{label}\n <div class='custom-upload'><input id='supportDocument3' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']
                                                        ]
                                                    )
                                                        ->fileInput(['class' => 'd-none photo-identity-upload',])
                                                        ->label('<span class="is__form__label--title">Gazette Notification</span>')
                                                    ?>
                                                </div>
                                            <?php endif; ?>
                                            <?php if (in_array($type, [Eservice::NAME_CORRECTION, Eservice::FATHER_NAME_CORRECTION, Eservice::MOTHER_NAME_CORRECTION])) : ?>
                                                <div class="col-12">
                                                    <?=
                                                    $form->field(
                                                        $model,
                                                        'supporting_document_2',
                                                        [
                                                            'template' => "{label}\n <div class='custom-upload'><input id='supportDocument2' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                            'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']
                                                        ]
                                                    )
                                                        ->fileInput(['class' => 'd-none newspaper-upload',])
                                                        ->label('<span class="is__form__label--title">Sworn Affidavit on a Non Judicial Stamp Paper</span>')
                                                    ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?= $this->render('partials/_payment-gateway', ['eserviceFees' => isset($eserviceFees) ? $eserviceFees : []]); ?>
                            <div class="is__accordion__paging white--bg">
                                <div>
                                    <?= Html::submitButton('Pay Now', ['class' => 'button button--small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm' => 'Are you Sure']) ?>
                                    <?php if (Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN) : ?>
                                        <a href="javascript:;" class="button button--right-res-full button--small button--radius blue ml-1" data-toggle="modal" data-target="#inrPaymentModal">
                                            Pay in INR
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ShowModal" data-email="" data-mobile=""></div>
<?php ActiveForm::end(); ?>