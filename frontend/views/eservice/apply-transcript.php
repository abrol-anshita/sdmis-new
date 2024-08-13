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
                                                    $form->field($model, 'correction_type', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\Eservice::getCorrectionType($guid), ['class' => 'chzn-search chznSearchSingle'])
                                                    ->label('<span class="is__form__label--title">E-Service Type</span>');
                                            ?>
                                        </div>
                                         <div class="col-12">                 
                                            <?=
                                                    $form->field($model, 'country_name', [
                                                        'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['autofocus' => true, 'placeholder' => 'Country Name', 'class' => 'form-control is__form__field', 'required' =>true, 'maxlength' => true,])
                                                    ->label('<label class="is__form__label">Country Name</label>');
                                            ?>
                                        </div>
                                         <div class="col-12">
                                            <?=
                                                    $form->field($model, 'delivery_type', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\Eservice::getDeliveryType(), ['class' => 'chzn-search chznSearchSingle delivery_type', 'prompt' => 'Select Delivery Type'])
                                                    ->label('<span class="is__form__label--title">Delivery Type</span>');
                                            ?>
                                        </div>
                                       
                                        <div class="col-12 postal-address" style ='display:none'>                 
                                            <?=
                                                    $form->field($model, 'postal_address', [
                                                        'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['autofocus' => true, 'placeholder' => 'Correspondence Address', 'class' => 'form-control is__form__field','value' => $address, 'readOnly'=>true, 'maxlength' => true,])
                                                    ->label('<label class="is__form__label">Correspondence Address</label>');
                                            ?>
                                        </div>
                                        
                                        <div class="col-12 changed-address" style ='display:none'>                 
                                            <?=
                                                    $form->field($model, 'changed_address', [
                                                        'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->textInput([ 'placeholder' => 'Address, If not as per above', 'class' => 'form-control is__form__field', 'maxlength' => true,])
                                                    ->label('<label class="is__form__label">Updated Address</label>');
                                            ?>
                                        </div>
                                        
                                       <div class="col-12" >
                                            <?=
                                                    $form->field($model, 'address_proof', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='addressProof' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none address-proof',])
                                                    ->label('<span class="is__form__label--title">Address Proof</span>')
                                            ?>
                                        </div>
                                        <div class="col-12">
                                            <?=
                                                    $form->field($model, 'supporting_document', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Passing Cerificate</span>')
                                            ?>
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                         <?= $this->render('partials/_payment-gateway'); ?>
                    </div>

                    <div class="is__accordion__paging white--bg">
                        <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm'=> 'Are you Sure']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
