<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = "Change Subject Expert Password";
$url =  Url::toRoute(['/subject-expert/basic-details']);
$this->registerJs("UserController.encryptReset()");

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Subject Expert', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];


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
    <div class="adm-c-alert__customized">  <?= $this->render('/layouts/partials/flash-message.php') ?> </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-basicBlock white adm-u-pad20_25">
                    <?= Html::activeHiddenInput($model, 'user_id') ?>

                    <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
                    <?=
                        $form->field($model, 'new_password', [
                            'options' => ['class' => 'form-grider cop-form design1'],
                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                            'errorOptions' => ['class' => ' cop-form--help-block'],
                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                        ])->passwordInput([
                            'autofocus' => true,
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'autocomplete' => 'off',
                            'placeholder' => 'New Password'
                        ])->label('New Password');
                    ?>   
                     <?=
                        $form->field($model, 'confirm_new_password', [
                            'options' => ['class' => 'form-grider cop-form design1'],
                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                            'errorOptions' => ['class' => ' cop-form--help-block'],
                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                        ])->passwordInput([
                            'autofocus' => true,
                            'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                            'autocomplete' => 'off',
                            'placeholder' => 'Confirm New Password'
                        ])->label('Confirm New Password');
                    ?>   
                    
                    <div class="adm-u-flexed adm-u-justify-start cmt-20">
                    <?= Html::submitButton('Submit', ['class' => 'btn btn-primary adm-u-pad10_30 theme-button mb-3', 'name' => 'button']) ?>
                    <a href="<?= Yii::$app->request->referrer; ?>" class="btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary">Cancel</a>
                  </div>
                    
                </div>
             </div>
        </div>
    </div>

<?php ActiveForm::end(); ?>