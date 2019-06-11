<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Short Fee';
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
                            $form->field($model, 'amount')->textInput([
                                'autofocus' => false,
                                'class' => 'c9n-ippt',
                                'placeholder' => 'Amount'
                            ]);
                            ?>
                        </div>

                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <?=
                                $form->field($model, 'account_head', [
                                    'template' => "{label}\n <div class='chsn-noSearch'>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->dropDownList(common\models\AccountHead::getAccountHeadDropdown(), [
                                    'class' => 'chzn-select chznSearchSingle',
                                    'prompt' => 'Select'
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