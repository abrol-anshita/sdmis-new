<?php
$this->title = "View Details";

$this->registerJs("TransactionController.summary();");
?>
<section class="widget__wrapper" style="margin:20px">
    <div class="is__review-container">
        <div class="clearfix"></div>
        <!--Page content start-->
        <div class="is__review-section has-margin-top-20">
            <div class="o-pagecontent__head">
                <div class="o-pagecontent__head-title"></div>
                <div class="o-pagecontent__head-actionwrap">
                    <a href="<?= \yii\helpers\Url::toRoute(['bulk-transaction/index']) ?>" class="c-button c-button-uppertext c-button-withshadow c-button-white">
                        <i class="fa fa-arrow-left icon" aria-hidden="true"></i>
                        Back
                    </a>
                </div>
            </div>
            <div class="o-pagecontent__body o-pagecontent__body--whitebg">
                <div class="c-review-section">
                    <div class="col-md-12">
                        <div class="clearfix"></div>                    
                        <table class="table">
                            <thead>
                                <tr>
                                    <th colspan="3"><h3><span class="text">Bulk Transaction</span></h3></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Transaction ID</td>
                                    <td>: </td>
                                    <td><?=$model->transaction_id?></td>
                                </tr>
                                <tr>
                                    <td>Gateway/Response ID</td>
                                    <td>: </td>
                                    <td><?=$model->gateway_id?></td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>: </td>
                                    <td><?=$model->status?></td>
                                </tr>
                                <tr>
                                    <td>Amount</td>
                                    <td>: </td>
                                    <td><?=$model->amount?></td>
                                </tr>
                                <tr>
                                    <td>Type</td>
                                    <td>: </td>
                                    <td><?=$model->type?></td>
                                </tr>
                                <tr>
                                    <td>Bank Type</td>
                                    <td>: </td>
                                    <td><?=$model->bank_type?></td>
                                </tr>                            
                                <tr>
                                    <td>Process in Sqs</td>
                                    <td>: </td>
                                    <td><?=$model->is_processed?></td>
                                </tr>
                                <tr>
                                    <td>Error</td>
                                    <td>: </td>
                                    <td><?=$model->failed_msg?></td>
                                </tr>
                                <tr>
                                    <td>Transaction Date</td>
                                    <td>: </td>
                                    <td><?=date('d-M-Y h:i:s A',$model->created_on)?></td>
                                </tr>
                                <tr>
                                    <td>Created By</td>
                                    <td>: </td>
                                    <td><?=($model->createdBy ? $model->createdBy->firstname.' '.$model->createdBy->lastname: '')?></td>
                                </tr>
                                <tr>
                                    <td>Modified By</td>
                                    <td>: </td>
                                    <td><?=($model->modifiedBy ? $model->modifiedBy->firstname.' '.$model->modifiedBy->lastname: '')?></td>
                                </tr>
                                <tr>
                                    <td colspan="3">                                    
                                        <?php foreach($model->bulkTransactionDetails as $bulkTransactionDetail): ?>
                                            <table class="table">
                                                <tr>
                                                    <td colspan="3">Student Details</td>
                                                </tr>
                                                <tr>
                                                    <td>Student</td>
                                                    <td>:</td>
                                                    <td><?=$bulkTransactionDetail->student->name?></td>
                                                </tr>
                                                <tr>
                                                    <td>Account Head</td>
                                                    <td>:</td>
                                                    <td><?=$bulkTransactionDetail->studentFee->accountHead->title?></td>
                                                </tr>
                                                <tr>
                                                    <td>Module</td>
                                                    <td>:</td>
                                                    <td><?=$bulkTransactionDetail->studentFee->module?></td>
                                                </tr>
                                                <tr>
                                                    <td>Fee</td>
                                                    <td>:</td>
                                                    <td><?=$bulkTransactionDetail->studentFee->total_fee?></td>
                                                </tr>
                                            </table>
                                        <?php endforeach; ?>                                    
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>