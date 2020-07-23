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
            'id' => 'ChangeAddressForm',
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
                                        <div class="col-12 col-md-12">
                                            <?=
                                                    $form->field($model, 'house_no', [
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'House/Door/Flat No'])
                                                    ->label('<span class="is__form__label--title">House/Door/Flat No</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <?=
                                                    $form->field($model, 'street', [
                                                        'labelOptions' => ['class' => 'is__form__label']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Street'])
                                                    ->label('<span class="is__form__label--title">Street/Locality/Area Name</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <?=
                                                    $form->field($model, 'village', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->textInput(['maxlength' => true, 'class' => 'form-control is__form__field', 'placeholder' => 'Village/Ward No/Landmark'])
                                                    ->label('<span class="is__form__label--title">Village/Ward No/Landmark</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title=""><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <?=
                                                    $form->field($model, 'state', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'options' => ['class' => 'form-group'],
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\location\State::getStateDropdown([
                                                                'isPermanent' => 1
                                                            ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select State/UT'])
                                                    ->label('<span class="is__form__label--title">State/UT</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <?php $params['stateCode'] = $model->state;?>
                                            <?= 
                                                    $form->field($model, 'district', [
                                                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList(\common\models\location\District::getDistrictDropdown($params), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select District'])
                                                    ->label('<span class="is__form__label--title">District</span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <?=
                                                    $form->field($model, 'pincode', [
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required is__form__label__with-info']])
                                                    ->textInput(['maxlength' => 6, 'class' => 'form-control is__form__field', 'placeholder' => 'Pincode'])
                                                    ->label('<span class="is__form__label--title">Pincode</span>
                                                        <span class="is__form__label--info" data-toggle="tooltip" title="Enter a valid pincode of 6 digits as per State"><i class="fa fa-question-circle-o"></i></span>');
                                            ?>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <div class="form-group">
                                                <label class="is__form__label">
                                                    <span class="is__form__label--title">Telephone</span> 
                                                </label>
                                                <div class="row">
                                                    <div class="col-3 col-md-3">
                                                        <?=
                                                                $form->field($model, 'std_code')
                                                                ->textInput(['maxlength' => TRUE, 'class' => 'form-control is__form__field', 'placeholder' => 'Std Code'])
                                                                ->label(FALSE);
                                                        ?>
                                                    </div>
                                                    <div class="col-9 col-md-9">
                                                        <?=
                                                                $form->field($model, 'telephone')
                                                                ->textInput(['maxlength' => TRUE, 'class' => 'form-control is__form__field', 'placeholder' => 'Telephone Number'])
                                                                ->label(FALSE);
                                                        ?>
                                                    </div>
                                                </div> 
                                            </div>
                                        </div>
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
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-header is__accordion__header" id="headingFour">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                                    <span class="is__accordion__header--icon"><i class="fa fa-money"></i></span>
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
<?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue duplicate-document-submit', 'id' => 'payNow', 'confirm' => 'Are you Sure']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
