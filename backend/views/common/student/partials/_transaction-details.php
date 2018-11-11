<?php
$studentTransaction = \common\models\Transaction::getAllSuccessfulTransaction($model->id);
?>

    <div class="is__review-section">
        <div class="is__review-section--title"><span class="text">Transaction Details</span></div>
        <div class="table__structure">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Transaction ID</th>
                            <th>Bank</th>
                            <th>Amount</th>
                            <th>Mode</th>
                            <th>Status</th>
                            <th>Consumed</th>
                            <th>Transaction Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($studentTransaction)): ?>
                        <?php foreach($studentTransaction as $key => $value): ?>
                            <tr>
                                <td><?= ++$key; ?></td>
                                <td><?= $value['transaction_id']; ?></td>
                                <td><?= $value['type'] ?></td>
                                <td><?= $value['amount'] ?></td>
                                <td><?= $value['payment_mode'] ?></td>
                                <td><?= $value['status'] ?></td>
                                <td><?= $value['is_consumed'] == 1 ? 'Yes' : 'No' ?></td>
                                <td><?= !empty($value['modified_on']) ? date('d-m-Y H:i:s', $value['modified_on']) : '' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>   
</div>

