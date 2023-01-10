<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->registerJs('ResultCorrectionController.createUpdate();');
$this->title = 'Result Correction';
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
            <div class="is__section-head"> Result Correction Screen for Stream <?= Yii::$app->student->identity->stream_code ?> | 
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
                                         <?php if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_DOMESTIC): ?>
                                        <div class="col-12">
                                            <?=
                                                $form->field($model, 'mobile_no', [
                                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required',]])
                                                ->textInput(['autofocus' => true, 'placeholder' => 'Enter Mobile No', 'class' => 'form-control is__form__field entry-field', 'value' => $mobile_no, 'readOnly' => true])
                                                ->label('<label class="is__form__label">Registered Mobile No</label>');
                                            ?>
                                             <?= $form->field($model, 'otp_verified')->hiddenInput(['class' => 'otp-verified'])->label(false); ?>
                                        </div>
                                         <?php else: ?>
                                         <div class="col-12">
                                            <?=
                                                $form->field($model, 'email', [
                                                    'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required',]])
                                                ->textInput(['autofocus' => true, 'placeholder' => 'Enter Email', 'class' => 'form-control is__form__field entry-field', 'value' => $email, 'readOnly' => true])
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
                        <div class ="scLocation hide">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title"> Details</span>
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
                                        <div class="col-12">
                                            <?=
                                                    $form->field($model, 'subject', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                            
                                                    ->dropDownList(\common\models\StudentSubject::getStudentSubject(Yii::$app->student->identity->id,['isAppear'=>TRUE]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => "Choose Subject"])
                                                    ->label('<span class="is__form__label--title">Select Subject</span>');
                                            ?>
                                        </div>
                                       <div class="col-12">
                                            <?=
                                                    $form->field($model, 'result_correction', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\ResultCorrection::getList(), ['class' => 'chzn-search chznSearchSingle','prompt' => "Choose Correction Type"])
                                                    ->label('<span class="is__form__label--title">Select Correction Type</span>');
                                            ?>
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                            <?= $this->render('partials/_payment-gateway'); ?>
                    <div class="is__accordion__paging white--bg ">
                        <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm'=> 'Are you Sure']) ?>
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
