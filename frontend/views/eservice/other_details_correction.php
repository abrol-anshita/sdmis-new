<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->registerJs('EserviceController.createUpdate();');
$this->title = $title;
$previousQualStatus = frontend\models\RegistrationForm::getPreviousQualificationStatus(); 
if(Yii::$app->student->identity->is_special_category == \common\models\Student::SPECIAL_CATEGORY_ITI){
   $previousQualStatus = RegistrationForm::getPreviousQualificationStatusITI(); 
}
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
                                        <div class="col-12">
                                            <?php 
                                                if($type == common\models\Eservice::STUDY_MEDIUM_CHANGE){
                                                    $list = \common\models\CourseMedium::getMediumDropdown(Yii::$app->student->identity->course_code);
                                                }elseif($type == common\models\Eservice::GENDER_CHANGE){
                                                    $list = \frontend\models\RegistrationForm::getGender(); 
                                                }elseif($type == common\models\Eservice::X_PASSING_YEAR_CHANGE){
                                                    $list = \frontend\models\RegistrationForm::getYear(); 
                                                }
                                                else{
                                                    $list = \common\models\ListType::getListTypeDropdown($type);
                                                }
                                            ?>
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
                                                    $form->field($model, 'previous_details', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->dropDownList($list, ['class' => 'chzn-search chznSearchSingle',  'prompt' => 'Please Select', 'value' => $previous_detail, 'disabled'=>true])
                                                    ->label('<span class="is__form__label--title">Previous Details</span>');
                                            ?>
                                            <?=
                                                $form->field($model, 'previous_details') 
                                                ->hiddenInput(['class' => 'form-control is__form__field','value' => $previous_detail, 'readOnly'=>true])
                                                ->label(false)
                                                ;
                                            ?>
                                        </div>
                                        <div class="col-12">                 
                                            <?=
                                                    $form->field($model, 'new_details', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($list, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Please Select'])
                                                    ->label('<span class="is__form__label--title">New Details</span>');
                                            ?>
                                        </div>
                                        <?php if($type ==  \common\models\ListType::PREVIOUS_QUAL): ?>
                                        <div class="col-12">
                                            <?=
                                                    $form->field($model, 'previous_qualification_status', [
                                                        'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($previousQualStatus, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Previous Qualification Status', 'value' => $prev_qual_status ])
                                                    ->label('<span class="is__form__label--title">Your Previous Qualification Status</span>');
                                            ?>
                                        </div>
                                        <?php endif; ?>
                                           
                                        <div class="col-12">
                                            <?=
                                                    $form->field($model, 'supporting_document', [
                                                    'template' => "{label}\n <div class='custom-upload'><input id='supportDocument' type='text' class='form-control is__form__field inputUpload' placeholder='Upload your file' /><label><span class='custom-upload--button'><i class='fa fa-upload'></i> Browse…{input}</span></label></div> <span class='upload-info'>(Type: JPG/JPEG/PNG/GIF, Max Size : 1MB)</span> \n{hint}\n{error}",
                                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']]
                                                    )
                                                    ->fileInput(['class' => 'd-none upload',])
                                                    ->label('<span class="is__form__label--title">Supporting Document</span>')
                                            ?>
                                        </div>
                                        <div class="col-12 change-fee" style ='display:none'>
                                            <label class="is__form__label is__form__label__required" for="duplicatedocumentform-enrollment_no">
                                                <label class="is__form__label">Additional Change Fees:  Rs <span id = 'fee_amount'></span></label></label>
                                            
                                        </div>
                                    </div>  
                                </div>
                            </div>
                        </div>
                         <div class="card-header is__accordion__header" id="headingFour">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                                    <span class="is__accordion__header--icon"><i class="fa fa-map-marker"></i></span>
                                    <span class="is__accordion__header--title">Payment Mode</span>
                                </button>
                            </h5>
                        </div>
                         <div id="collapseFour" class="collapse show" aria-labelledby="headingFour" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <ul class="is__review-section__payment-mode">
                                        <?php if(Yii::$app->student->identity->admission_type == Student::ADMISSION_TYPE_FOREIGN ): ?>
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_IHDFC ?>" type="radio" checked>
                                                        <span for="exampleRadios2">HDFC</span>
                                                    </label>
                                                </div>
                                            </li>
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_SYNDICATE ?>" type="radio">
                                                        <span for="exampleRadios4">SYNDICATE</span>
                                                    </label>
                                                </div>
                                            </li>
                                        <?php else: ?>
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios1" value="<?= \common\models\StudentFee::PAYMENT_MODE_UBI ?>" type="radio" checked>
                                                        <span for="exampleRadios1">UBI</span>
                                                    </label>
                                                </div>
                                            </li>
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios2" value="<?= \common\models\StudentFee::PAYMENT_MODE_IDBI ?>" type="radio">
                                                        <span for="exampleRadios2">IDBI</span>
                                                    </label>
                                                </div>
                                            </li>
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_HDFC ?>" type="radio">
                                                        <span for="exampleRadios2">HDFC</span>
                                                    </label>
                                                </div>
                                            </li>
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_ICICI ?>" type="radio">
                                                        <span for="exampleRadios2">ICICI</span>
                                                    </label>
                                                </div>
                                            </li>
                                        <?php endif;?>
                                    </ul>
                                </div>
                            </div>
                        </div>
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
