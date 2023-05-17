<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->registerJs("UserController.encrypt()");

$this->title = "Change Password";
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<?php
$form = ActiveForm::begin([
            'id' => 'userForm',
            'options' => [
                'class' => '',
                'autocomplete' => 'off'
            ],
        ]);

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
       <?= $this->render('/layouts/partials/flash-message.php') ?>
     </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <section class="adm-c-tableGrid__wrapper__head">
                    <div class="adm-basicBlock white adm-u-pad20_25">
                        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">

                                <?=
                                    $form->field($model, 'password', [
                                        'options' => ['class' => 'form-grider cop-form design1'],
                                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                        'errorOptions' => ['class' => ' cop-form--help-block'],
                                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                                    ])  ->passwordInput(['placeholder' => 'Password', 'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                                    ])->label('<label class="is__form__label">Password</label>');
                                ?>
                                <?=
                                    $form->field($model, 'verifypassword', [
                                        'options' => ['class' => 'form-grider cop-form design1'],
                                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                        'errorOptions' => ['class' => ' cop-form--help-block'],
                                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                                    ])  ->passwordInput(['placeholder' => 'Verify Password', 'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48'
                                    ])->label('<label class="is__form__label">Verify Password</label>');
                                ?>
                                <div class="adm-u-flexed adm-u-justify-start cmt-20">
                                    <?= Html::submitButton('Submit', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button ml-2 mb-3', 'name' => 'button']) ?>
                                     <a class="adm-u-pad10_30 ml-3 mb-3 btn-secondary" href="<?= Yii::$app->request->referrer; ?>">Cancel</a>              
                                </div>
                        </div>
                </section>
            </div>
        </div>
    </div>
</div>                                     
<?php ActiveForm::end(); ?>