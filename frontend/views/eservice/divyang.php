<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->registerJs('EserviceController.createUpdate();');
$this->title = $title;
?>
<?php
$form = ActiveForm::begin([
            'id' => 'DivyangForm',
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
             <?= $this->render('/layouts/partials/flash-message.php') ?>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title"> Writer Details</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12 ">
                                            <div class="is__form__sub-head">
                                                <div class="is__form__sub-head--title">
                                                    <?php if(!empty($eserviceModel['description'])):?>
                                                        (Note: <?= ($eserviceModel['description']); ?>)
                                                    <?php endif;?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <?=
                                                    $form->field($model, 'name', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Name'])
                                                    ->label('<span class="is__form__label--title">Name</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <?=
                                                    $form->field($model, 'father_name', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Father Name'])
                                                    ->label('<span class="is__form__label--title">Father Name</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <?=
                                                    $form->field($model, 'mother_name', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Mother Name'])
                                                    ->label('<span class="is__form__label--title">Mother Name</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-12">
                                           <?=
                                                    $form->field($model, 'date_of_birth', [
                                                        'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['autofocus' => true, 'placeholder' => 'dd-mm-yyyy', 'class' => 'date_of_birth form-control is__form__field', 'maxlength' => true,])
                                                    ->label('<label class="is__form__label">Date of Birth</label>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-12">
                                           <?=
                                                    $form->field($model, 'gender', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\frontend\models\eservices\DivyangForm::getGender(), ['class' => 'chzn-search chznSearchSingle',  'prompt' => 'Please Select'])
                                                    ->label('<span class="is__form__label--title">Gender</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <?=
                                                    $form->field($model, 'academic_qualification', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(frontend\models\eservices\DivyangForm::getWriterQualification(Yii::$app->student->identity->course_code), ['class' => 'chzn-search chznSearchSingle',  'prompt' => 'Please Select'])
                                                    ->label('<span class="is__form__label--title">Academic Qulaification</span>');
                                            ?>
                                        </div>
                                       
                                        <div class="col-12">
                                            <?=
                                                $form->field($model, 'photo', [
                                                'template' => "{label}\n <div class='custom-upload'><input id='supportDocument' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                )
                                                ->fileInput(['class' => 'd-none upload',])
                                                ->label('<span class="is__form__label--title">Photo of the Writer</span>')
                                            ?>
                                        </div>
                                        
                                        <div class="col-12">
                                            <?=
                                                $form->field($model, 'aadhar', [
                                                'template' => "{label}\n <div class='custom-upload'><input id='supportDocument' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                )
                                                ->fileInput(['class' => 'd-none upload',])
                                                ->label('<span class="is__form__label--title">Aadhar of the Writer</span>')
                                            ?>
                                        </div>
                                        
                                        <div class="col-12">
                                            <?=
                                                    $form->field($model, 'supporting_document', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label("<span class='is__form__label--title'>Medical Cerificate of Student</span>")
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="is__accordion__paging white--bg">
<?= Html::submitButton('Submit', ['class' => 'button button--right-res-full button--small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm' => 'Are you Sure']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
