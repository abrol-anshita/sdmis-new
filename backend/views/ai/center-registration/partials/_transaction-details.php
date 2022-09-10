<?php

use yii\helpers\Html;
use common\models\OtherTransaction;

$centerTransaction = OtherTransaction::getAllTransaction($model->id);
?>
<div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
        <div class="adm-c-sectionHeader__container">
            <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Transaction Details</div>

            </div>

        </div>
    </div>
    <div class="table__structure">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Transaction ID</th>
                        <th>PayU ID</th>
                        <th>Module</th>
                        <th>Bank</th>
                        <th>Amount</th>
                        <th>Mode</th>
                        <th>Status</th>
                        <th>Consumed</th>
                        <th>Transaction Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($centerTransaction)): ?>
                    <?php foreach ($centerTransaction as $key => $value): ?>
                            <tr class="<?= $value['status'] == OtherTransaction::TYPE_STATUS_PAID ? 'bg-success' : '' ?>">
                                <td><?= ++$key; ?></td>
                                <td><?= $value['transaction_id']; ?></td>
                                <td><?= $value['gateway_id']; ?></td>
                                <td><?= $value['module'] ?></td>
                                <td><?= $value['type'] ?></td>
                                <td><?= $value['amount'] ?></td>
                                <td><?= $value['payment_mode'] ?></td>
                                <td><?= $value['status'] ?></td>
                                <td><?= Html::dropDownList('is_consumed', $value['is_consumed'], [OtherTransaction::IS_CONSUMED_YES => 'YES', OtherTransaction::IS_CONSUMED_NO => 'NO'], ['class' => 'isConsumed', 'data-transaction_id' => $value['id']]); ?></td>
                                <td><?= !empty($value['modified_on']) ? date('d-m-Y H:i:s', $value['modified_on']) : '' ?></td>
                            </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>   
</div>

