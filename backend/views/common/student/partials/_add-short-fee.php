<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use \common\models\AccountHead;

$this->title = 'Short Fee';
$this->registerJs('CommonStudentController.shortFee();');
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <?php
                    $form = ActiveForm::begin([
                                'id' => 'ShortFee',
                                'options' => [
                                    'class' => 'widget__wrapper-searchFilter',
                                    'autocomplete' => 'off'
                                ],
                    ]);
                    ?>

                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <?=
                            $form->field($model, 'account_head',[
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])->dropDownList(AccountHead::getParentCodes(),[
                                'class' => 'chzn-select account-head',
                                'prompt' => 'Select Account Head'
                            ]);
                            ?>
                        </div>
                        <div class="col-md-4 col-sm-12 col-xs-4 short-fee-type hide">
                            <?=
                            $form->field($model, 'short_fee_type',[
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])->dropDownList([AccountHead::DOMESTIC_SHORT_FEE => 'Domestic',AccountHead::FOREIGN_SHORT_FEE => 'Foreign'] ,[
                                'class' => 'chzn-select',
                                'prompt' => 'Select Short Fee Type'
                            ]);
                            ?>
                        </div>
                        <div class="col-md-4 col-sm-12 col-xs-4 public-exam-month hide">
                            <?=
                            $form->field($model, 'public_exam_month',[
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])->dropDownList([AccountHead::OCTOBER_PUBLIC_EXAM => 'October',AccountHead::APRIL_PUBLIC_EXAM => 'April'] ,[
                                'class' => 'chzn-select',
                                'prompt' => 'Select Public Exam Month'
                            ]);
                            ?>
                        </div>
                        <div class="col-md-4 col-sm-12 col-xs-4 e-service hide">
                            <?=
                            $form->field($model, 'e_service',[
                                'template' => "{label}\n{input}\n{hint}\n{error}",
                            ])->dropDownList(\common\models\Eservice::getEserviceDropdown() ,[
                                'class' => 'chzn-select',
                                'prompt' => 'Select E-Services'
                            ]);
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <?=
                            $form->field($model, 'amount')->textInput([
                                'autofocus' => false,
                                'class' => 'c9n-ippt',
                                'placeholder' => 'Amount'
                            ]);
                            ?>
                        </div>

                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <?=
                            $form->field($model, 'comment')->textarea([
                                'autofocus' => false,
                                'class' => 'c9n-ippt',
                                'placeholder' => 'Comment'
                            ]);
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <div class="form-group">
                                <div class="grouping equal-button grouping__leftAligned">
                                    <?= Html::submitButton('Submit', ['class' => 'button blue small', 'name' => 'button']) ?>
                                    <a href="<?= yii\helpers\Url::toRoute([$backUrl]) ?>" class="button small grey">Back</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php ActiveForm::end(); ?>
                </section>
            </div>
        </div>
    </div>
</div>