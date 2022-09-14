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
<div class="clearfix"></div>
<div class="u-generic__box design2">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Study Center Seat</div>   
        </div>
      </div>
    </div>
            <div class="adm-c-readOnly__screen__container">
              <ul class="adm-c-readOnly__screen__container__grid col2">
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Study Center Name</div>
                  <div class="field-value"><?= isset($model->study_center_id) ? $model->studyCenter->name : '';?></div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Stream</div>
                  <div class="field-value"><?=
                                isset($model->stream_code) ? $model->streamCode->name : '';
                            ?> </div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Block</div>
                  <div class="field-value"><?=
                                isset($model->block_code) ? $model->blockCode->name : '-';
                            ?> </div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Academic Year</div>
                  <div class="field-value"><?=
                                isset($model->academic_year_code) ? $model->academicYearCode->name : '-';
                            ?> </div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Seats Consumed</div>
                  <div class="field-value"><?=
                                isset($model->seats_consumed) ? $model->seats_consumed : '-';
                            ?> </div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Preference 1</div>
                  <div class="field-value"><?=
                                isset($model->preference1) ? $model->preference1 : '-';
                            ?> </div>
                </li>
                <li class="adm-c-readOnly__screen__container__list">
                  <div class="field-label">Seats Available</div>
                  <div class="field-value"><?=
                                $form->field($model, 'seats_available')->textInput([
                                    'autofocus' => false,
                                    'maxlength' => true,
                                    'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                    'placeholder' => 'Code'
                                ])->label(false);
                            ?> </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="adm-u-flexed adm-u-justify-start cmt-20">
            <?= Html::submitButton((!isset($model->id) || $model->id <= 0) ? 'Create' : 'Update', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
            <a href="<?= Url::toRoute(['study-center-seat/index', 'studyCenterId' => $studyCenterId]) ?>" class="btn adm-u-pad10_30 ml-3 mb-3 btn-secondary">Cancel</a>            
        </div>    
<?php ActiveForm::end(); ?>