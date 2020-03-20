<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->registerJs('EserviceController.createUpdate();');
$this->title = 'Change Exam Centre Public Examination '. Yii::$app->params['public.exam.label'];
$centerList = [];
if(!empty($centerData) &&  !empty($centerData['listOfExamCenters'])){
    $centerList = yii\helpers\ArrayHelper::map($centerData['listOfExamCenters'], 'id', 'name');
}
asort($centerList);
unset($centerList[$model->current_exam_center_id]);
?>
<?php
$form = ActiveForm::begin([
            'id' => 'changeExamCenterForm',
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
            <div class="is__section-head"><?php echo $this->title ?></div>
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title">Current Exam Centre Details</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseOne12" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12 col-md-12">
                                            <p>Name: <?= !empty($centerData['name']) ? ucfirst($centerData['name']) : ''?></p>
                                            <p>Address: <?= !empty($centerData['address']) ? $centerData['address'].', ' : ''?><?= !empty($centerData['district']) ? $centerData['district']. ', ' : ''?><?= !empty($centerData['state']) ? $centerData['state']. ', ' : ''?><?= !empty($centerData['pincode']) ? $centerData['pincode'] : ''?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingTwo">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseOne">
                                    <span class="is__accordion__header--icon"><i class="fa fa-files-o"></i></span>
                                    <span class="is__accordion__header--title"> Available Centres</span>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseTwo12" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <div class="col-12">
                                            <p class="vocalBtnAdjust">Please validate your registered mobile no. and email by generating OTP to select exam center from a list of available centres.</p>
                                             <?= $form->field($model, 'mobile_verified')->hiddenInput(['class' => 'mobile-verified'])->label(false); ?>
                                        </div>
                                        <div class="row vocalBtnAdjust">
                                            <div class="col-12">
                                                <?= Html::button('Generate OTP', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'GenerateOTP']) ?>
                                                <div class="clearfix"></div> 
                                            </div>
                                        </div>  
                                    </div>
                                    <div class="row scLocation hide">
                                        <div class="col-12 col-md-12">
                                            <?=
                                                    $form->field($model, 'regional_center_code', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group'],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\Regional::getRegionalCenterDropdown(), ['class' => 'chzn-search chznSearchSingle js-regionalCenter', 'prompt' => 'Select Regional Center'])
                                                    ->label('<span class="is__form__label--title">Regional Centre</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <?=
                                                    $form->field($model, 'exam_center_id', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group'],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($centerList, ['class' => 'chzn-search chznSearchSingle js-examCenter', 'prompt' => 'Select Exam Center'])
                                                    ->label('<span class="is__form__label--title">Exam Centre</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <?=
                                                    $form->field($model, 'supporting_document', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument' type='text' class='form-control is__form__field inputUpload' placeholder='Reason for change of exam centre' required = true /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: PDF, Max Size : 1MB Reason for change of exam centre)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload'])
                                                    ->label("<span class='is__form__label--title'>Supporting Document</span>")
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="is__accordion__paging white--bg">
                            <?= Html::submitButton('Submit', ['class' => 'button button--right-res-full button--small button--radius blue duplicate-document-submit']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ShowModal" data-email="" data-mobile=""></div>
<?php ActiveForm::end(); ?>
