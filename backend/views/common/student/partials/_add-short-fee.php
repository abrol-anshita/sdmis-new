<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use \common\models\AccountHead;
use common\models\Stream;

$this->title = 'Short Fee';
$this->registerJs('CommonStudentController.shortFee();');
$accountHeadArr = AccountHead::getParentCodes();
if (in_array($model->stream_code, [Stream::STREAM_5CODE])) {
    unset($accountHeadArr[AccountHead::TYPE_ON_DEMAND]);
}elseif (in_array($model->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE])) {
    unset($accountHeadArr[AccountHead::TYPE_REGISTRATION]);
}

?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            
            <section class="adm-c-tableGrid__wrapper__head">
                <div class="adm-basicBlock white adm-u-pad20_25">
                    <?php
                    $form = ActiveForm::begin([
                                'id' => 'ShortFee',
                                'options' => [
                                    'class' => '',
                                    'autocomplete' => 'off'
                                ],
                    ]);
                    ?>

                    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
                        <?=
                            $form->field($model, 'account_head', [
                                'options' => ['class' => 'form-grider cop-form design1'],
                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                'errorOptions' => ['class' => ' cop-form--help-block'],
                                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                            ])
                            ->dropDownList($accountHeadArr, ['class' => 'chzn-select chznSearchSingle account-head'])
                            ->label('Account_head');
                        ?>
                        
                        <?=
                            $form->field($model, 'short_fee_type', [
                                'options' => ['class' => 'form-grider cop-form design1 short-fee-type hide'],
                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                'errorOptions' => ['class' => ' cop-form--help-block'],
                                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                            ])
                            ->dropDownList([AccountHead::DOMESTIC_SHORT_FEE => 'Domestic',AccountHead::FOREIGN_SHORT_FEE => 'Foreign'], [
                                'class' => 'chzn-select chznSearchSingle',
                                'prompt' => 'Select Short Fee Type'
                            ])
                            ->label('Short Fee Type');
                        ?>
                        <?=
                            $form->field($model, 'public_exam_month', [
                                'options' => ['class' => 'form-grider cop-form design1 public-exam-month hide'],
                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                'errorOptions' => ['class' => ' cop-form--help-block'],
                                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                            ])
                            ->dropDownList([AccountHead::OCTOBER_PUBLIC_EXAM => 'October',AccountHead::APRIL_PUBLIC_EXAM => 'April'], [
                                'class' => 'chzn-select chznSearchSingle',
                                'prompt' => 'Select Public Exam Month'
                            ])
                            ->label('Public Exam Month');
                        ?>
                    
                    
                        <?=
                            $form->field($model, 'e_service', [
                                'options' => ['class' => 'form-grider cop-form design1 e-service hide'],
                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                'errorOptions' => ['class' => ' cop-form--help-block'],
                                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                            ])
                            ->dropDownList(\common\models\Eservice::getEserviceDropdown(), [
                                'class' => 'chzn-select chznSearchSingle',
                                'prompt' => 'Select E-Services'
                            ])
                            ->label('E-Services');
                        ?>
                    
                    
                        <?=
                            $form->field($model, 'result_account_sub_head', [
                                'options' => ['class' => 'form-grider cop-form design1 result hide'],
                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                'errorOptions' => ['class' => ' cop-form--help-block'],
                                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"
                            ])
                            ->dropDownList(AccountHead::getResultSubAccountHead(), [
                                'class' => 'chzn-select chznSearchSingle',
                                'prompt' => 'Select Result Account SubHead'
                            ])
                            ->label('Result Account SubHead');
                        ?>
                        
                    </div>
                    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
                        <?=
                            $form->field($model, 'amount', [
                                'options' => ['class' => 'form-grider cop-form design1'],
                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                'errorOptions' => ['class' => ' cop-form--help-block'],
                                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                            ])->textInput([
                                'autofocus' => false,
                                'class' => 'date_of_birth cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                'autocomplete' => 'off',
                                'placeholder' =>  'Amount',
                                'maxlength' => true,
                            ])  ->label('Amount');
                        ?>
                        <?=
                            $form->field($model, 'comment', [
                                'options' => ['class' => 'form-grider cop-form design1'],
                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                'errorOptions' => ['class' => ' cop-form--help-block'],
                                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                            ])->textarea([
                                'autofocus' => false,
                                'class' => 'date_of_birth cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                'autocomplete' => 'off',
                                'placeholder' =>  'Comment'
                            ])  ->label('Comment');
                        ?>
                    </div>
                        
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <div class="form-group">
                                <div class="grouping equal-button grouping__leftAligned">
                                    <?= Html::submitButton('Submit', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mt-3 mb-3', 'name' => 'button']) ?>
                                    <a href="<?= yii\helpers\Url::toRoute([$backUrl]) ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 mt-3 btn-secondary ">Back</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </section>
        </div>
    </div>
</div>