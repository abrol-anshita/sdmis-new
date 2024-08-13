<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;
use common\models\Eservice;

$this->registerJs('EserviceController.createUpdate();');
$this->title = 'Duplicate Document';
?>
<?php
$form = ActiveForm::begin([
            'id' => 'DuplicateDocumentForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__section-head">Duplicate Document Issue Screen for Stream <?= Yii::$app->student->identity->stream_code ?> | 
                <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?></div>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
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
                                        <?php if(\Yii::$app->student->identity->regional_code != 107 && in_array($eserviceid,[
                                            Eservice::REVISED_MARK_SHEET,
                                            Eservice::REVISED_PASSING_CERTIFICATE,
                                            Eservice::REVISED_MIGRATION_CERTIFICATE,
                                            Eservice::ORIGINAL_IMPROVEMENT_MARKSHEET
                                        ])):?>
                                        <div class="col-12 ">
                                            <div class="is__form__sub-head">
                                                <div class="is__form__sub-head--title">
                                                    
                                                    (Note: Revised Documents will be sent to their address only after 45 days from the submission of old NIOS result documents at their Regional Centre.)
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif;?>
                                        <?php if(\Yii::$app->student->identity->regional_code != 107 && in_array($eserviceid,[
                                            Eservice::PASS_CERTIFICATE,
                                            Eservice::PROVISIONAL_CERTIFICATE,
                                            Eservice::MIGRATION_CERTIFICATE,
                                            Eservice::MARK_SHEET,
                                            Eservice::IDENTITY_CARD
                                            
                                        ])):?>
                                        <div class="col-12 ">
                                            <div class="is__form__sub-head">
                                                <div class="is__form__sub-head--title">
                                                    
                                                    (Note: Duplicate documents will be sent to their address only as mentioned during applying e-service.)
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif;?>
                                        
                                        <div class="col-12 ">
                                            <!-- </?php 
                                                if($eserviceid ==  \common\models\Eservice::REVISED_MARK_SHEET){
                                                    echo " (Note: The original marksheet (previous) is to be submitted to RC/NIOS HQ before getting the revised marksheet.)";
                                                }
                                            ?> -->
                                            <!-- </?php 
                                                if($eserviceid ==  \common\models\Eservice::MARK_SHEET){
                                                    echo " (Note: Please upload the affidavit of Rs 10                                                    .)";
                                                }
                                            ?> -->
                                            
                                            <?=
                                                    $form->field($model, 'document_type', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\Eservice::getDocumentList($guid), ['class' => 'chzn-search chznSearchSingle'])
                                                    ->label('<span class="is__form__label--title">Document Type</span> ');
                                            ?>
                                        </div> 
                                        <?php 
                                            if(\Yii::$app->student->identity->regional_code == 107 && in_array($eserviceid,[
                                                Eservice::REVISED_MARK_SHEET,
                                                Eservice::REVISED_PASSING_CERTIFICATE,
                                                Eservice::REVISED_MIGRATION_CERTIFICATE,
                                                Eservice::PASS_CERTIFICATE,
                                                Eservice::PROVISIONAL_CERTIFICATE,
                                                Eservice::MIGRATION_CERTIFICATE,
                                                Eservice::MARK_SHEET,
                                                Eservice::IDENTITY_CARD,
                                                Eservice::ORIGINAL_IMPROVEMENT_MARKSHEET
                                            ])){
                                        ?>
                                        <div class="col-12 ">
                                        <?=

                                            $form->field($model, 'delivery_type', [
                                                'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                            ->dropDownList(\common\models\Eservice::getDeliveryByPost(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Delivery Type'])
                                            ->label('<span class="is__form__label--title">Delivery Type</span>');
                                            
                                        
                                        ?>
                                        </div> 
                                        <?php } else { ?>
                                        <div class="col-12">
                                            <?=
                                                    $form->field($model, 'delivery_type', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\Eservice::getDeliveryByPost(), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Delivery Type'])
                                                    ->label('<span class="is__form__label--title">Delivery Type</span>');
                                            ?>
                                        </div>
                                        <?php } ?>
                                        <div class="col-12">                 
                                            <?=
                                                    $form->field($model, 'enrollment_no', [
                                                        'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['autofocus' => true, 'placeholder' => 'Enrollment No', 'class' => 'form-control is__form__field','value' => Yii::$app->student->identity->enrollment_no,  'readOnly'=>true, 'maxlength' => true,])
                                                    ->label('<label class="is__form__label">Enrollment No</label>');
                                            ?>
                                        </div>
                                        <div class="col-12"> 
                                        <?= $form->field($model, 'address')->textarea(['rows' => '6']) ?>
                                            </div>
                                        <?php 
                                        if(in_array($eserviceid,[
                                                Eservice::ORIGINAL_IMPROVEMENT_MARKSHEET,
                                                Eservice::MARK_SHEET,                                       
                                            ])){                                       
                                        ?>
                                        <div class="col-12">
                                            <?=
                                                    $form->field($model, 'supporting_document', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label("<span class='is__form__label--title'>Supporting Document</span>")
                                            ?>
                                        </div>
                                        <?php } ?>
                                        <?=
                                            $form->field($model, 'postal_address') 
                                            ->hiddenInput(['class' => 'form-control is__form__field corres_address','value' => '', 'readOnly'=>true])
                                            ->label(false)
                                            ;
                                        ?>
                                        <div class="col-12 postal-address" style ='display:none'>
                                            <label class="is__form__label is__form__label__required" for="duplicatedocumentform-enrollment_no">
                                                <label class="is__form__label">Postal Address</label></label>
                                            <h2 id = 'correspondence_address'></h2>
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                        <?= $this->render('partials/_payment-gateway', ['eserviceFees' => isset($eserviceFees) ? $eserviceFees : []]); ?>
                    </div>

                    <div class="is__accordion__paging white--bg">
                        <div>
                            <?= Html::submitButton('Pay Now', ['class' => 'button button--small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm'=> 'Are you Sure']) ?>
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
<?php ActiveForm::end(); ?>
