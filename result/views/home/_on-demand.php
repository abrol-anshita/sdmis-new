<?php
use yii\bootstrap\ActiveForm;

$this->title = 'Result';
$resultSetting = app\models\ResultSetting::getSettings(\app\models\SearchModel::TYPE_ONDEMAND);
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
                        <?php if($type == 2): ?>
                            ACADEMIC EXAMINATION RESULT
                        <?php else: ?>
                            <?= $resultSetting->search_result_heading ?>
                        <?php endif; ?>
                        
                    </div>
                    <div class="exam-wrapper__view">
                        <div class="messages"></div>
                        <?php
                        $form = ActiveForm::begin([
                                    'id' => 'resultSearchForm',

									'enableAjaxValidation' => true,
									'validationUrl' => yii\helpers\Url::toRoute(['home/validate']),
                        ]);
                        ?>
                        <?=
                                $form->field($model, 'roll_number')
                                ->textInput(['maxlength' => TRUE,'autofocus' => FALSE, 'autocomplete' => 'off'])
                                ->label('Enrollment Number')
                        ?>
                        <p style="margin-bottom:10px;">Enter your 12 digit enrollment number to view the result</p>
						 <?=
							$form->field($model, 'captcha', [
								'labelOptions' => [ 'class' => 'is__form__label fullwidth']
							])->widget(yii\captcha\Captcha::className(), [
								'captchaAction' => yii\helpers\Url::toRoute(['home/captcha']),
								'template' => '{image}{input}<button type="button" id="refresh-captcha" class="refresh-captcha"><i class="fa fa-refresh"></i></button>',
								'options' => [
									'class' => 'form-control is__form__field'
								],
							   
								'imageOptions' => [
									'id' => 'captcha-image'
								]
							])->label(FALSE)
							?>
                        <div class="hide">
                            <?=
                                    $form->field($model, 'type')
                                    ->hiddenInput(['value' => \app\models\SearchModel::TYPE_ONDEMAND])->label('');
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
