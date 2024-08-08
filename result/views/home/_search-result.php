<?php

use yii\bootstrap\ActiveForm;

$this->title = 'Result';
?>
<div class="exam-wrapper">
    <div class="container">
        <div class="row result__form">
            <div class="col-md-6 col-xs-10 col-centered">
                <div class="exam-wrapper__container">
                    <div class="exam-wrapper--heading">
                        <span class="logo">
                            <img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/logo-2024.png" alt="NIOS logo" class="img-responsive" />
                        </span>
                        ACADEMIC EXAMINATION RESULT
                    </div>
                    <div class="exam-wrapper__view">
                        <div class="messages"></div>
                        <?php
                        $form = ActiveForm::begin([
                                    'action' => '/home/search',
                                    'id' => 'resultSearchForm',
                                    'options' => ['autocomplete' => 'off']
                        ]);
                        ?>
                        <?=
                                $form->field($model, 'roll_number')
                                ->textInput(['maxlength' => TRUE, 'autofocus' => TRUE, 'autocomplete' => 'off'])
                                ->label('Enrollment Number')
                        ?>
                        <?php
                        // $form->field($model, 'captcha', [
                        //     'labelOptions' => ['class' => 'is__form__label fullwidth']
                        // ])->widget(yii\captcha\Captcha::className(), [
                        //     'captchaAction' => yii\helpers\Url::toRoute(['home/captcha']),
                        //     'template' => '{image}{input}<button type="button" id="refresh-captcha" class="refresh-captcha"><i class="fa fa-refresh"></i></button>',
                        //     'options' => [
                        //         'class' => 'form-control is__form__field',
                        //         'autofocus' => true
                        //     ],
                        //     'imageOptions' => [
                        //         'id' => 'captcha-image'
                        //     ]
                        // ])->label(FALSE)
                        ?>
                        <p style="margin-bottom:10px;">Enter your enrollment number and captcha to view the result</p>
                        <div class="hide">
                            <?=
                                    $form->field($model, 'type')
                                    ->hiddenInput(['value' => \result\models\SearchModel::TYPE_ONDEMAND])->label('');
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
<?php $this->registerJs("
    $('#searchmodel-captcha').val('');
    $('#captcha-image').yiiCaptcha('refresh');
    $('#refresh-captcha').on('click', function(e){
        e.preventDefault();
        $('#captcha-image').yiiCaptcha('refresh');
    })
"); ?>
