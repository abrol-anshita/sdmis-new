<?php
use yii\helpers\Url;

$this->title = 'Reset AI Password';
$this->params['breadcrumb'][] = ['label' => 'Dashboard ', 'url' => Url::toRoute(['user/reset-study-center-password'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];


$form = \yii\bootstrap\ActiveForm::begin([
            'id' => 'TransactionSearchForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);

$userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
$studyCenters = \common\models\StudyCenter::getStudyCenterDropdown([
            'regionalCenterCode' => $userConnectionModel['regional_code']
        ]);
$this->registerJs("UserController.summary();");
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-alert__customized">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>    
                <!-- Begin tabbing section -->
                <div class="tabbable__custom">
                    <ul class="nav nav-tabs">
                        <li class="active"><a  href="#transactionTab">Reset AI Password</a></li>
                    </ul>
                    <div class="tab-content">
                        <div id="transactionTab" class="tab-pane fade active in show">
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
                                    <?=
                                            $form->field($model, 'study_center_id', [
                                                'options' => ['class' => 'form-grider cop-form design1'],
                                                'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                                'errorOptions' => ['class' => ' cop-form--help-block'],
                                                'template' => "<div class='head-wrapper'><div class='head-wrapper__title label-required'>{label}</div></div><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>{input}</div></div>{hint}\n{error}"

                                            ])
                                            ->dropDownList($studyCenters, ['class' => 'chzn-select', 'prompt' => 'Select Study Center']
                                            )->label('Study Center');
                                    ?>
                                
                               
                                    <?=
                                    $form->field($model, 'new_password', [
                                            'options' => ['class' => 'form-grider cop-form design1'],
                                            'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                            'errorOptions' => ['class' => ' cop-form--help-block'],
                                            'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                                    ])->passwordInput([
                                        'autofocus' => true,
                                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                        'placeholder' => 'New Password'
                                    ])
                                    ?>
                                
                                
                                    <?=
                                    $form->field($model, 'confirm_new_password', [
                                        'options' => ['class' => 'form-grider cop-form design1'],
                                        'labelOptions' => ['class' => 'head-wrapper__title-label fs14__medium'],
                                        'errorOptions' => ['class' => ' cop-form--help-block'],
                                        'template' => "<div class='head-wrapper'><div class='head-wrapper__title'>{label}</div></div><div class='cop-form--container'>{input}</div>{hint}\n{error}"
                                    ])->passwordInput([
                                        'autofocus' => true,
                                        'class' => 'cop-form--container-field fs14__regular adm-u-fieldHeight48',
                                        'placeholder' => 'Confirm New Password'
                                    ])
                                    ?>
                                
                            </div> 
                            <div class="adm-u-flexed adm-u-justify-start cmt-20">
                         
                                    <?= \yii\helpers\Html::submitButton('Submit', ['class' => 'btn theme-button adm-u-pad15_22 text-light mb-1', 'name' => 'button']) ?>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <!-- End tabbing section -->
            </div>
<?php \yii\bootstrap\ActiveForm::end(); ?>