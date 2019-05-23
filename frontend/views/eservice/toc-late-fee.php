<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
$this->registerJs('EserviceController.createUpdate();');
$this->title = 'Eservice - Add TOC Late Fee';
?>
<?php
$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'StudentSubjectForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);

$tocStatusList = common\models\StudentPreviousSubject::getTocStatusDropdown();
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__section-head">Add TOC Late Fee Form For Stream <?= Yii::$app->student->identity->stream_code ?> | 
                <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?></div>
            <?= $this->render('/layouts/partials/flash-message.php') ?>
            <div class="is__accordion">
                <div id="accordion">
                     <div class="card">
                        <div class="card-header is__accordion__header" id="headingThree">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                    <span class="is__accordion__header--icon"><i class="fa fa-plus"></i></span>
                                    <span class="is__accordion__header--title">Choose Subjects to Pay TOC Fee</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseThree" class="collapse show" aria-labelledby="headingThree" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="row">
                                        <?php $i = 1; ?>
                                        <?=
                                        yii\bootstrap\Html::hiddenInput("eserviceId", '1', [
                                            'autofocus' => false,
                                            'class' => 'c9n-ippt',]);
                                        ?>
                                     
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <div class="chsn-noSearch">
                                                    <?=
                                                      $form->field($model, 'previous_subject', [
                                                        'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                                    ->dropDownList($tocSubjects, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select TOC Subject'])
                                                    ->label('<span class="is__form__label--title">TOC Subject</span>');
                                                    ?>
                                                </div>
                                            </div>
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
                                    </ul>

                                </div>
                                <!--                <div class="is__accordion__paging white--bg">
                                <?= \yii\helpers\Html::submitButton('Add Subject', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>
                                                </div>-->
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
             <div class="row" style='margin:10px'>
                    <div class="col-12">
                        <div class="is__form white--bg">
                            <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow', 'confirm'=> 'Are you Sure']) ?>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>
<div id="ShowModal" data-email="" data-mobile=""></div>
<?php \yii\bootstrap\ActiveForm::end(); ?>