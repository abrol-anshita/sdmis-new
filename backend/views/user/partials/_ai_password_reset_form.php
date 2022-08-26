<?php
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
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <!-- Begin tabbing section -->
                <div class="tabbable__custom">
                    <ul class="nav nav-tabs">
                        <li class="active"><a  href="#transactionTab">Reset AI Password</a></li>
                    </ul>
                    <div class="tab-content">
                        <div id="transactionTab" class="tab-pane fade active in show">
                            <div class="row">
                                <div class="col-md-4 col-sm-12 col-xs-12">
                                    <?=
                                            $form->field($model, 'study_center_id', [
                                                'template' => "{label}\n{input}\n{hint}\n{error}",
                                            ])
                                            ->dropDownList($studyCenters, ['class' => 'chzn-select', 'prompt' => 'Select Study Center']
                                            )->label('Study Center');
                                    ?>
                                </div>
                                <div class="col-md-4 col-sm-12 col-xs-12">
                                    <?=
                                    $form->field($model, 'new_password')->passwordInput([
                                        'autofocus' => true,
                                        'class' => 'c9n-ippt',
                                        'placeholder' => 'New Password'
                                    ])
                                    ?>
                                </div>
                                <div class="col-md-4 col-sm-12 col-xs-12">
                                    <?=
                                    $form->field($model, 'confirm_new_password')->passwordInput([
                                        'autofocus' => true,
                                        'class' => 'c9n-ippt',
                                        'placeholder' => 'Confirm New Password'
                                    ])
                                    ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-xs-12">
                                    <div class="form-group">
                                        <div class="grouping equal-button grouping__leftAligned">
                                            <?= \yii\helpers\Html::submitButton('Submit', ['class' => 'button blue small pull-right', 'name' => 'button']) ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End tabbing section -->
            </div>
        </div>
    </div>
</div>
<?php \yii\bootstrap\ActiveForm::end(); ?>