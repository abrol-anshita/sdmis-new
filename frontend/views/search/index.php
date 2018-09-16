<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Hall Ticket';
?>

<div class="page-bodySection">   
    <?= $this->render('/layouts/partials/flash-message.php') ?>
    <?php
    $form = ActiveForm::begin([
                'id' => 'hallticket-form',
                'options' => [
                    'autocomplete' => 'off'
    ]]);
    ?>

    <div class="check__element is__form"> 
        <img align="center" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/pdf/images/nios-logo-hall-ticket.png" alt="Intimation / Hall Ticket For October 2018 - Secondary & Sr. Secondary Examination" class="img-fluid" />
        <h2 style="margin-bottom: 20px;">Hall Ticket generation for Sept - Oct 2018 Examination (Theory & Practical)</h2>
        <?=
                $form->field($model, 'roll_number', [
                    'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->textInput([
                    'autofocus' => false,
                    'placeholder' => 'Enrollment Number',
                    'class' => 'form-control is__form__field'])
                ->label('<span class="is__form__label--title">Enrollment Number</span>');
        ?> 
        <?=
                $form->field($model, 'type', [
                    'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                    'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                ->dropDownList([
                    frontend\models\HallTicketForm::TYPE_THEORY => 'Hall Ticket for Theory Examination',
                    frontend\models\HallTicketForm::TYPE_PRACTICAL => 'Hall Ticket for Practical Examination',
                        ], ['class' => 'chzn-search chznSearchSingle', 'prompt' => 'Select']
                )->label('<span class="is__form__label--title">Hall Ticket Type</span>');
        ?>

        <?= Html::submitButton('Search', ['class' => 'button blue button--small button--block button--radius', 'name' => 'search-button']) ?>

    </div>
    <?php ActiveForm::end(); ?>
</div>
