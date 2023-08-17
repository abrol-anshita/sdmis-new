<?php

use common\models\Stream;
use common\models\Block;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Hall Ticket';

$activeExamBlock = \common\models\BlockDate::getActiveExamBlock(Stream::STREAM_1CODE);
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
    <div class="check__element">
        <div class="check__element-content is__form"> 
            <figure>
                <img align="center" src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/pdf/images/nios-hall-ticket-logo.png" alt="Intimation / Hall Ticket For <?= \Yii::$app->params['public.exam.label'] ?> - Secondary & Sr. Secondary Examination" class="img-fluid" />
            </figure> 
            <h2 class="title">Hall Ticket for Secondary and Senior Secondary courses for  <?= $activeExamBlock['blockCode'] == 12 ? 'Oct/Nov' : 'April/May' ; ?> <?= $activeExamBlock['academicYearCode']; ?> Public Exams
</h2>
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
                            ], ['class' => 'chzn-search chznSearchSingle']
                    )->label('<span class="is__form__label--title">Hall Ticket Type</span>');
            ?>

            <?=
                    $form->field($model, 'academic_year_code', [
                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                    ->dropDownList(\common\models\AcademicYear::getAcademicYearDropdown([
                        'disallowStatus' => true,
                        'isAllowFilter' => 1]), ['class' => 'chzn-search chznSearchSingle']
                    )->label('<span class="is__form__label--title">Academic Year</span>');
            ?>

            <?=
                    $form->field($model, 'block_code', [
                        'template' => "{label}\n <div>{input} </div> \n{hint}\n{error}",
                        'labelOptions' => ['class' => 'is__form__label is__form__label__required']])
                    ->dropDownList([
                        Block::BLOCK_1CODE => 'Block 1',
                        Block::BLOCK_2CODE => 'Block 2',
                    ], ['class' => 'chzn-search chznSearchSingle']
                    )->label('<span class="is__form__label--title">Block</span>');
            ?>

            <?= Html::submitButton('Submit', ['class' => 'button blue button--small button--block button--radius', 'name' => 'search-button']) ?>
            <p class="mt-2"><a href="<?=Yii::$app->params['staticHttpPath']?>/dist/Instructions_for exam_in_Covid-19_Pandemic_New.pdf" class="text-warning"><i class="fa fa-download"></i>Download Instructions for Practical and Theory Exams during Covid-19</a></p>
            <div class="check__element-content-note">
                <p>Enter the 12 digit roll number and select hall ticket type then click submit to get the hall ticket.</p> 
            </div>
            <div class="check__element-content-note">
                <p>Note: Dear learner, your hall ticket will be downloaded only if you have paid exam fee for <?= \Yii::$app->params['public.exam.label'] ?> public examination and if your photograph is available with NIOS. In case your hall ticket is not generated due to missing photo, kindly contact your Regional Centre immediately.</p> 
            </div>
        </div>
        <p class="note--msg"><strong class="d-block">Note:</strong> National Institute of Open Schooling is not responsible for any inadvertent error that may have crept in the information being published on NET. The
            information published on net are for immediate information to the examinees. These cannot be treated as original documents. Original documents have been
            issued by the NIOS separately.</p>
    </div>
    <?php ActiveForm::end(); ?>
</div>
