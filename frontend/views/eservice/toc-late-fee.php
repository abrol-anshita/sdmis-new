<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;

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
            <div class="is__section-head">Pay TOC Late Fee For Stream <?= Yii::$app->student->identity->stream_code ?> | 
                <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?></div>
            <?= $this->render('/layouts/partials/flash-message.php') ?>
            <div class="is__accordion">
                <div id="accordion">
                     <div class="card">
                        <div class="card-header is__accordion__header" id="headingTwo">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                                    <span class="is__accordion__header--icon"><i class="fa fa-plus"></i></span>
                                    <span class="is__accordion__header--title">TOC Subjects</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="data--table">
                                        <table class="table table-bordered table-responsive"> 
                                            <tbody>
                                               <?php foreach ($tocSubjects as $subject): ?>
                                                    <tr>
                                                        <td><?= $subject; ?></td> 
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row">
                                        <?php $i = 1; ?>
                                        <?=
                                        yii\bootstrap\Html::hiddenInput("eserviceId", '1', [
                                            'autofocus' => false,
                                            'class' => 'c9n-ippt',]);
                                        ?>
                                     
                                    </div>	 
                                </div>
                            </div>
                        </div>
                         <div class="card-header is__accordion__header" id="headingThree">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                    <span class="is__accordion__header--icon"><i class="fa fa-plus"></i></span>
                                    <span class="is__accordion__header--title">Fee Details</span>
                                </button>
                            </h5>
                        </div>

                        <div id="collapseThree" class="collapse show" aria-labelledby="headingThree" data-parent="#accordion">
                            <div class="card-body">
                                <div class="is__form white--bg">
                                    <div class="col-12 ">
                                        <div class="is__form__sub-head">
                                            <div class="is__form__sub-head--title">
                                                <?php if(!empty($eserviceModel['description'])):?>
                                                    (Note: <?= ($eserviceModel['description']); ?>)
                                                <?php endif;?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="data--table">
                                        <table class="table table-bordered table-responsive"> 
                                            <tbody>
                                               <?php foreach ($eserviceFees as $key => $fee):
                                                  // print_r($eserviceFees);exit;
                                                   if($key == 'eservice_fee'): 
                                                   ?>
                                                    <tr>
                                                        <td>No of Subjects</td>
                                                        <td><?= $fee['noOfUnits']?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Fee Per Subject</td>
                                                        <td><?= $fee['unitRate']?></td>
                                                    </tr>
                                                     <?php endif; ?>
                                                    <?php if($key == 'totalFees'):?> 
                                                     <tr>
                                                        <td>Total Fee</td>
                                                        <td><?= $fee ;?></td>
                                                    </tr>
                                                <?php endif;endforeach; ?>
                                            </tbody>
                                        </table>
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
                                            <?php 
                                                $shuffledPGArr = [
                                                    \common\models\StudentFee::PAYMENT_MODE_UBI,
                                                    \common\models\StudentFee::PAYMENT_MODE_IDBI,
                                                    \common\models\StudentFee::PAYMENT_MODE_HDFC, 
                                                    // \common\models\StudentFee::PAYMENT_MODE_ICICI
                                                ];
                                                shuffle($shuffledPGArr);
                                            ?>
                                            <?php foreach($shuffledPGArr as $sk=>$shuffledPG): ?>
                                            <li class="is__form is__form__check-inc">
                                                <div class="radio pull-left">
                                                    <label>
                                                        <input name="paymentMethod" id="exampleRadios<?=$sk?>" value="<?=$shuffledPG?>" type="radio">
                                                        <span for="exampleRadios<?=$sk?>"><?=$shuffledPG?></span>
                                                    </label>
                                                </div>
                                            </li>
                                            <?php endforeach; ?>
<!--                                            <li class="is__form is__form__check-inc">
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
                                                        <input name="paymentMethod" id="exampleRadios4" value="<?='' // \common\models\StudentFee::PAYMENT_MODE_ICICI ?>" type="radio">
                                                        <span for="exampleRadios2">ICICI</span>
                                                    </label>
                                                </div>
                                            </li>-->
                                        <?php endif;?>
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