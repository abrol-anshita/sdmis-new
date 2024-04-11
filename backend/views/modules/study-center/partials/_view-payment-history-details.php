<?php

use yii\helpers\Html;
use common\models\OtherTransaction;

?>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="is__review-section">
        <div class="is__review-section--title"><span class="text">Transaction Details</span></div>
            <div class="table__structure">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Gateway ID</th>
                                <th>Bank</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Is Consumed</th>
                                <th>Transaction Date</th>
                                <th>Transaction Updated Date </th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($model)): ?>
                                
                                        <tr class="<?= $model['status'] == OtherTransaction::TYPE_STATUS_PAID ? 'bg-success' : '' ?>">
                                            
                                            <td><?= $model['transaction_id']; ?></td>
                                            <td><?= $model['gateway_id']; ?></td>
                                            <td><?= $model['type'] ?></td>
                                            <td><?= $model['amount'] ?></td>
                                            <td><?= $model['status'] ?></td>
                                            <td><?= !empty(OtherTransaction::getIsconsumedStatus()[$model['is_consumed']]) ? OtherTransaction::getIsconsumedStatus()[$model['is_consumed']] : ''; ?></td>
                                            <td><?= !empty($model['created_on']) ? date('d-m-Y H:i:s', $model['created_on']) : '' ?></td>
                                            <td><?= !empty($model['modified_on']) ? date('d-m-Y H:i:s', $model['modified_on']) : '' ?></td>
                                            <td><?= $model['status'] !=  OtherTransaction::TYPE_STATUS_PAID ?
                                                    Html::a('<i class="fa fa-random"></i>', ['update-transaction', 'transactionId' => $model['id']], ['class' => 'update', 'title' => 'Update Transaction']) :
                                                    Html::a('<i class="fa fa-print"></i>', ['payment-receipt', 'transactionId' => $model['id']], ['class' => 'update', 'title' => 'Print Receipt', 'target' => '_blank'])?>
                                            </td>
                                        </tr>
                                
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>   
        </div>
    </div>
</div>