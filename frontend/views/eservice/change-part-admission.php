<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

$this->title = 'Online Admission-NIOS';
$this->registerJs('EserviceController.createUpdate();');

?>
<?php
//echo "<pre>";
//print_r($model);exit;
//print_r($eserviceModel);exit;
$form = ActiveForm::begin([
            'id' => 'ChangePartAdmission',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            
            <div class="is__section-head">Online Registration Form For Stream <?= Yii::$app->student->identity->stream_code ?> | 
            <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?></div>
            
            <div class="is__accordion">
                <div id="accordion">
                    <div class="card">
                        <div class="card-header is__accordion__header" id="headingZero">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseZero" aria-expanded="true" aria-controls="collapseZero">
                                    <span class="is__accordion__header--icon"><i class="fa fa-mobile"></i></span>
                                    <span class="is__accordion__header--title">Generate OTP</span>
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
                                                ->textInput(['autofocus' => true, 'placeholder' => 'Enter Mobile No', 'class' => 'form-control is__form__field entry-field', 'value' => \components\Helper::mask($mobile_no, 0, 7), 'readOnly' => true, 'maxlength' => true,])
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
                                    <?php if(Yii::$app->student->identity->part_admission == \common\models\Student::IS_PART_ADMISSION_NO){      
                                             if( $mainSubjectsCount<5){
                                        ?>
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
                                                <div class="is__form__sub-head">
                                                    <div class="is__form__sub-head--title">Previous Details </div>
                                                </div>
                                            </div>
                                        </div>
                                    
                                            <div class="col-12">
                                                <?=
                                                       $form->field($model, 'previous_part_admission', [
                                                           'template' => "{label}\n <div class='input-icon'>{input} </div> \n{hint}\n{error}",
                                                           'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                       ->textInput(['autofocus' => true, 'placeholder' => 'Previous Details', 'class' => 'form-control is__form__field','value' => $previous_details, 'readOnly'=>true, 'maxlength' => true,])
                                                       ->label('<label class="is__form__label">Previous Part Admission</label>');
                                               ?>
                                            </div>
                                            <?php if($previous_details == \common\models\Student::IS_PART_ADMISSION_NO){ ?>
                                            <div class="col-12">
                                             <?=
                                                    $form->field($model, 'new_part_admission', [
                                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                                        ])
                                                    ->dropDownList([1 => 'Yes'], ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Part Admission']
                                                    )->label('<label class="is__form__label">New Part Admission</label>');
                                              ?>
                                            </div>
                                            <?php } else { ?>
                                            <div class="col-12">
                                             <?=
                                                    $form->field($model, 'new_part_admission', [
                                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                                        ])
                                                    ->dropDownList([0 => 'No'], ['class' => 'chzn-select chznSearchSingle', 'prompt' => 'Select Part Admission']
                                                    )->label('<label class="is__form__label">New Part Admission</label>');
                                              ?>
                                            </div>
                                            
                                            <?php }?>
                                    
                                </div>
                            </div>
                        </div>
                        
                            <?= $this->render('partials/_payment-gateway'); ?>
                    <div class="is__accordion__paging white--bg">
                        <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm'=> 'Are you Sure']) ?>
                    <?php }}else{ 
                                                
                        echo "You are not allowed for this Eservice";
                        } ?> 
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