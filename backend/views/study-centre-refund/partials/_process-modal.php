<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
use common\models\OtherTransactionRefund;
?>
<div id="processTransactionModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Are you sure you want to process this refund?</h4>
            </div>
            <div class="modal-body">
                <?php
                    $form = ActiveForm::begin([
                        'id' => 'processRefund',
                        'action' => Url::toRoute(['/study-centre-refund/process']),
                        'method' => 'post'
                    ]);
                ?>
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="row">
                            <div class="col-md-12 col-sm-12">
                                <?=
                                        $form->field($model, 'refund_status', [
                                            'template' => "{label}\n{input}\n{hint}\n{error}",
                                        ])
                                        ->dropDownList(
                                                [OtherTransactionRefund::STATUS_APPROVED => 'Approved', OtherTransactionRefund::STATUS_REJECTED => 'Rejected'], ['class' => 'chzn-select', 'prompt' => 'select status' ]
                                        )->label('Status');
                                ?>
                            </div>
                            <div class="col-md-12 col-sm-12">
                                <?=
                                    $form->field($model, 'comment', [
                                        'template' => "{label}\n{input}\n{hint}\n{error}",
                                    ], [['autofocus' => TRUE]])->textarea()->label('Reason for refund');
                                ?>
                            </div>
                        </div>
                        <div class="hide">
                            <?= $form->field($model, 'transaction_refund_id')->hiddenInput(['class' => 'transaction__refund']); ?>
                        </div>
                    </div>
                </div>
                <div class="row has-margin-top-20">
                    <div class="col-md-12 col-xs-12">
                        <div class="form-group">
                            <div class="grouping equal-button grouping__leftAligned">
                                <?= yii\bootstrap\Html::submitButton("Submit", ['class' => 'button blue small', 'name' => 'button']) ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php \yii\bootstrap\ActiveForm::end(); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>