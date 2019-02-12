<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->registerJs('PcpController.manageStudent();');
?>
<div class="modal-dialog" role="document">

    <div class="modal-content">
        <?php
        $form = ActiveForm::begin([
                    'id' => 'createPcpBatchStudentForm',
                    'action' => (isset($url)) ? $url : '',
                    'enableAjaxValidation' => false,
                    'enableClientValidation' => true,
                    'options' => [
                        'class' => 'horizontal-form',
                        'autocomplete' => 'off'
                    ],
        ]);
        ?>
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title"><i class="fa fa-book"> </i> Manage Students</h4>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    
                    <div class="row style-select">
                        <div class="col-md-12 col-xs-12">
                            <div class="subject-info-box-1">
                                <?=
                                    $form->field($model, 'available_student', [
                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                    ])
                                    ->dropDownList(
                                            $pendingStudents, ['class' => 'form-control', 'id' => 'lstBox1', 'multiple' => 'multiple']
                                    )->label('Available Students');
                                ?>
                            </div>

                            <div class="subject-info-arrows text-center">
                                <br /><br />
                                <input type='button' id='btnAllRight' value='>>' class="btn btn-default" /><br />
                                <input type='button' id='btnRight' value='>' class="btn btn-default" /><br />
                                <input type='button' id='btnLeft' value='<' class="btn btn-default" /><br />
                                <input type='button' id='btnAllLeft' value='<<' class="btn btn-default" />
                            </div>

                            <div class="subject-info-box-2">
                                <?=
                                    $form->field($model, 'selected_student', [
                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                    ])
                                    ->dropDownList(
                                            $selectedStudents, ['class' => 'form-control', 'id' => 'lstBox2', 'multiple' => 'multiple']
                                    )->label('Selected Students');
                                ?>
                            </div>

                            <div class="clearfix"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="modal-footer">
            <?= Html::submitButton('Save', ['class' => 'button blue small classSubmitBtn', 'name' => 'class-button']) ?>
            <button type="button" class="button grey small has-margin-left-10" data-dismiss="modal" aria-label="Close">
                Close
            </button>
        </div>
        <?php ActiveForm::end(); ?>
        <!-- /.modal-content -->

    </div>
</div>
<!-- /.modal-dialog -->