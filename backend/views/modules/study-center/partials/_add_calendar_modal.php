<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

?>
<div class="modal-dialog" role="document">

    <div class="modal-content">
        <?php
        $form = ActiveForm::begin([
                    'id' => 'createCalendarForm',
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
            <h4 class="modal-title"><i class="fa fa-book"> </i><?= empty($model->id) ? 'Add' : 'Update' ?> Calendar</h4>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <?php if(empty($model->id)): ?>
                        <div class="row">
                            <div class="col-md-12 col-xs-12">
                                <?=
                                $form->field($model, 'from_date')->textInput([
                                    'autofocus' => false,
                                    'class' => 'form-control datePicker',
                                    'placeholder' => 'From Date'
                                ])->label(false)
                                ?>
                            </div>

                            <!--<div class="col-md-6 col-xs-12">
                                <?=
                                $form->field($model, 'to_date')->textInput([
                                    'autofocus' => false,
                                    'class' => 'form-control to__date',
                                    'placeholder' => 'To Date'
                                ])->label(false)
                                ?>
                            </div>-->
                        </div>
                    <?php else: ?>
                        <div class="row">
                            
                            <div class="col-md-12 col-xs-12">
                                <?=
                                $form->field($model, 'date')->textInput([
                                    'autofocus' => false,
                                    'class' => 'form-control datePicker',
                                    'placeholder' => 'Date'
                                ])->label(false)
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6 col-xs-12">
                            <?=
                            $form->field($model, 'start_time')->textInput([
                                'autofocus' => false,
                                'class' => 'form-control timePicker',
                                'placeholder' => 'Start Time'
                            ])->label(false)
                            ?>
                        </div>
                        
                        <div class="col-md-6 col-xs-12">
                            <?=
                            $form->field($model, 'end_time')->textInput([
                                'autofocus' => false,
                                'class' => 'form-control timePicker',
                                'placeholder' => 'End Time'
                            ])->label(false)
                            ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <?=
                            $form->field($model, 'tutor_name')->textInput([
                                'autofocus' => false,
                                'class' => 'form-control',
                                'placeholder' => 'Tutor Name',
                                'maxlength' => true,
                            ])->label(false)
                            ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="modal-footer">
            <?= Html::submitButton(empty($model->id) ? 'Add' : 'Update', ['class' => 'button blue small classSubmitBtn', 'name' => 'class-button']) ?>
            <?= Html::resetButton('Reset', ['class' => 'button grey small', 'name' => 'class-button']) ?>
            <button type="button" class="button grey small has-margin-left-10" data-dismiss="modal" aria-label="Close">
                Close
            </button>
        </div>
        <?php ActiveForm::end(); ?>
        <!-- /.modal-content -->

    </div>
</div>
<!-- /.modal-dialog -->
<?php 

$this->registerJs('
$(".timePicker").datetimepicker({
    format: "LT"
});
    
');
if(empty($model->id)) {
   $this->registerJs('$(".datePicker").datepicker({
        multidate: true,
        format: "dd-mm-yyyy",
        startDate: "01-01-2019"
    });');
}
else {
    $this->registerJs(' 
    $(".datePicker").datepicker({
        format: "dd-mm-yyyy",
        autoclose: true,
        startDate: "01-10-2018"
    });');
}
?>