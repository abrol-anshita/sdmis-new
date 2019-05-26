<?php
use yii\bootstrap\ActiveForm;

$this->title = 'Result';
$resultSetting = app\models\ResultSetting::getSettings(\app\models\SearchModel::TYPE_PUBLIC_EXAM);
$this->registerJs('ResultController.createUpdate();')
?>
<div class="exam-wrapper">
    <div class="container">
        <div class="row result__form">
            <div class="col-md-6 col-xs-10 col-centered">
                <div class="exam-wrapper__container">
                    <div class="exam-wrapper--heading">
                        <span class="logo">
                            <img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/logo.png" alt="NIOS logo" class="img-responsive" />
                        </span>
                        <?= $resultSetting->search_result_heading. ' (For RW Cases Only)' ?>
                    </div>
                    <div class="exam-wrapper__view">
                        <div class="messages"></div>
                        <?php
                        $form = ActiveForm::begin([
                                    'id' => 'resultSearchForm',
                                    'enableAjaxValidation'=>false,
                                    'enableClientValidation'=>true,
                        ]);
                        ?>
                        <?=
                                $form->field($model, 'roll_number')
                                ->textInput(['maxlength' => TRUE,'autofocus' => FALSE, 'autocomplete' => 'off'])
                                ->label('Enrollment Number')
                        ?>
                        <p style="margin-bottom:10px;">Enter your 12 digit enrollment number to view the result</p>
                        <div class="hide">
                            <?=
                                    $form->field($model, 'type')
                                    ->hiddenInput(['value' => \app\models\SearchModel::TYPE_PUBLIC_EXAM])->label('');
                            ?>
                        </div>
                                
                        <div class="button-set">
                            <button id="submitButton" type="submit" class="button small blue">Submit</button>
                            <button onclick="location.reload();" type="reset" class="button small grey">Reset</button>
                        </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="row hide result__view"></div>
    </div>
</div>