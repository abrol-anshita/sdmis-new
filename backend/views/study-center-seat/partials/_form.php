<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap\ActiveForm;

?>
<?php
$form = ActiveForm::begin([
            'id' => 'studyCenterSeat',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="row">
        <div class="is__review-container">
            <div class="is__review-section">
                <div class="is__review-section--title"><span class="text">Study Center Seat</span></div> 
                <ul class="is__review-section__list">
                    <li>
                        <span class="is__review-section__list--field">Study Center Name</span>
                        <span class="is__review-section__list--detail">
                            <?=
                                isset($model->study_center_id) ? $model->studyCenter->name : '';
                            ?>
                        </span>
                    </li>
                    <li>
                        <span class="is__review-section__list--field">Stream</span>
                        <span class="is__review-section__list--detail">
                            <?=
                                isset($model->stream_code) ? $model->streamCode->name : '';
                            ?>
                        </span>
                    </li>
                    <li>
                        <span class="is__review-section__list--field">Block</span>
                        <span class="is__review-section__list--detail">
                            <?=
                                isset($model->block_code) ? $model->blockCode->name : '-';
                            ?>
                        </span>
                    </li>
                    <li>
                        <span class="is__review-section__list--field">Academic Year</span>
                        <span class="is__review-section__list--detail">
                            <?=
                                isset($model->academic_year_code) ? $model->academicYearCode->name : '-';
                            ?>
                        </span>
                    </li>
                    <li>
                        <span class="is__review-section__list--field">Seats Consumed</span>
                        <span class="is__review-section__list--detail">
                            <?=
                                isset($model->seats_consumed) ? $model->seats_consumed : '-';
                            ?>
                        </span>
                    </li>
                    <li>
                        <span class="is__review-section__list--field">Preference 1</span>
                        <span class="is__review-section__list--detail">
                            <?=
                                isset($model->preference1) ? $model->preference1 : '-';
                            ?>
                        </span>
                    </li>
                    <li>
                        <span class="is__review-section__list--field">Seats Available</span>
                        <span class="is__review-section__list--detail">
                            <?=
                                $form->field($model, 'seats_available')->textInput([
                                    'autofocus' => false,
                                    'maxlength' => true,
                                    'class' => 'c9n-ippt',
                                    'placeholder' => 'Code'
                                ])->label(false);
                            ?>
                        </span>
                    </li>
                </ul>
            </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 col-xs-12">
        <div class="form-group">
            <div class="grouping equal-button grouping__leftAligned">
                <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'button blue small', 'name' => 'button']) ?>
                <a href="<?= Url::toRoute(['study-center-seat/index', 'studyCenterId' => $studyCenterId]) ?>" class="button grey small">Cancel</a>            
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>