<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

?>
<div class="modal-dialog" role="document">
    <?php
    $form = ActiveForm::begin([
                'id' => 'editStudentForm',
                'action' => (isset($url)) ? $url : '',
                'enableAjaxValidation' => false,
                'enableClientValidation' => true,
                'options' => [
                    'class' => 'horizontal-form',
                    'autocomplete' => 'off'
                ],
    ]);
    ?>
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title"><i class="fa fa-book"> </i> BOOKS STATUS</h4>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <?=
                            $form->field($model, 'dispatch_date')->textInput([
                                'autofocus' => false,
                                'class' => 'form-control datepicker',
                                'placeholder' => 'Dispatch Date',
                                'value' => date('d-m-Y')
                            ])->label(false)
                            ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <?=
                            $form->field($model, 'post_office')->textInput([
                                'autofocus' => false,
                                'class' => 'form-control',
                                'placeholder' => 'Post Office',
                                'maxlength' => true,
                                'value' => ucfirst(\Yii::$app->user->identity->firstname)
                            ])->label(false)
                            ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <?=
                            $form->field($model, 'book_status')->textInput([
                                'autofocus' => false,
                                'class' => 'form-control',
                                'placeholder' => 'Status',
                                'value' => 'BY HAND',
                                'maxlength' => true,
                            ])->label(false)
                            ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <?=
                            $form->field($model, 'tracking_no')->textInput([
                                'autofocus' => false,
                                'class' => 'form-control',
                                'placeholder' => 'Tracking Number',
                                'value' => 'BY HAND',
                                'maxlength' => true,
                            ])->label(false)
                            ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <?=
                                $form->field($model, 'is_books_sent')->checkbox();
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <?= Html::submitButton('Update', ['class' => 'button blue classSubmitBtn', 'name' => 'class-button']) ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
    <!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->