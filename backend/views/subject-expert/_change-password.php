<?php
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = "Change Subject Expert Password";
?>

<?php
$form = ActiveForm::begin([
            'id' => 'userForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <?= Html::activeHiddenInput($model, 'user_id') ?>
                    <div class="col-md-12">
                        <div class="col-md-6 col-sm-6 col-xs-6">
                            <?=
                            $form->field($model, 'new_password')->passwordInput([
                                'autofocus' => true,
                                'class' => 'c9n-ippt',
                                'placeholder' => 'New Password'
                            ])->label('New Password');
                            ?>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-6">
                            <?=
                            $form->field($model, 'confirm_new_password')->passwordInput([
                                'autofocus' => true,
                                'class' => 'c9n-ippt',
                                'placeholder' => 'Confirm New Password'
                            ])->label('Confirm New Password');
                            ?>
                        </div>
                        <div class="col-md-12 col-xs-12">
                            <div class="form-group">
                                <div class="grouping equal-button grouping__leftAligned">
                                    <?= Html::submitButton('Submit', ['class' => 'button blue small', 'name' => 'button']) ?>
                                    <a href="<?= Yii::$app->request->referrer; ?>" class="button grey small">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>