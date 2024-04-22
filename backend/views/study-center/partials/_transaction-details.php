<?php

use yii\helpers\Html;
use common\models\OtherTransaction;
use common\models\Regional;
use common\models\location\Country;
use common\models\Student;
use common\models\OtherFee;

$this->registerJs('CommonStudentController.createUpdate();');
$studentTransaction = OtherTransaction::getAllTransaction($model['id']);
$type = Student::ADMISSION_TYPE_DOMESTIC;
if ($model['regional_center_code'] == Regional::REGION_CODE_FOREIGN && $model['country_code'] != Country::INDIA_COUNTRY) {
    $type = Student::ADMISSION_TYPE_FOREIGN;
}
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
                        <th>Gateway ID</th>
                        <th>Module</th>
                        <th>Bank</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Is Consumed</th>
                        <th>Transaction Date</th>
                        <th>Transaction Updated Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($studentTransaction)): ?>
                        <?php foreach ($studentTransaction as $key => $value): ?>
                            <tr class="<?= $value['status'] == OtherTransaction::TYPE_STATUS_PAID ? 'bg-success' : '' ?>">
                                <td><?= ++$key; ?></td>
                                <td><?= $value['transaction_id']; ?></td>
                                <td><?= $value['gateway_id']; ?></td>
                                <td><?= $value['module']; ?></td>
                                <td><?= $value['type'] ?></td>
                                <td><?= Student::currencySign($type) . $value['amount'] ?></td>
                                <td><?= $value['status'] ?></td>
                                <td><?= !empty(OtherTransaction::getIsconsumedStatus()[$value['is_consumed']]) ? OtherTransaction::getIsconsumedStatus()[$value['is_consumed']] : ''; ?></td>
                                <td><?= !empty($value['created_on']) ? date('d-m-Y H:i:s', $value['created_on']) : '' ?></td>
                                <td><?= !empty($value['modified_on']) ? date('d-m-Y H:i:s', $value['modified_on']) : '' ?></td>
                                <td><?= $value['status'] !=  OtherTransaction::TYPE_STATUS_PAID ? 
                                        Html::a('<i class="fa fa-random"></i>', ['update-transaction', 'transactionId' => $value['id']], ['class' => 'update', 'title' => 'Update Transaction']) : 
                                        Html::a('<i class="fa fa-print"></i>', ['print-receipt', 'transactionId' => $value['id']], ['class' => 'update', 'title' => 'Print Receipt', 'target' => '_blank'])?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>   
</div>

