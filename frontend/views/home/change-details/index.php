<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Eservice;
use common\models\Stream;

$this->title = 'View Change Details';
$this->registerJs("RegistrationController.changeDetails()");
?>
<?php
$form = ActiveForm::begin([
            'id' => 'changeDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="is__form white--bg">
                <div class="is__section-head d2"><span class="fa fa-list"></span>Select The details You want to change</div>
                <div class="is__review-container">
                    <div class="col-12 col-md-6">
                        <?=
                                $form->field($model, 'change_attribute', [
                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->dropDownList($changeList, ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Attribute'])
                                ->label('<span class="is__form__label--title">Select One Detail</span>');
                        ?>
                    </div>
                    <div id="streamDetail" class="col-12 col-md-6">
                        <?=
                                $form->field($model, 'stream_code', [
                                    'template' => "{label}\n <div class=''>{input} </div> \n{hint}\n{error}",
                                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                                ->dropDownList(Stream::getActiveStreams([
                                    'streamCode' => $streamCode,
                                    'courseCode' => $courseCode
                                ]), ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select Stream'])
                                ->label('<span class="is__form__label--title">Select Stream</span>');
                        ?>
                    </div>
                    <div class="col-12 col-md-12">
                        <?= Html::submitButton('Submit', ['class' => 'button button--left-res-full button--small button--radius blue', 'id' => 'stateButton']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>