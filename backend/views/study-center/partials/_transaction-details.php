<?php

use yii\helpers\Html;
use common\models\OtherTransaction;
use common\models\Regional;
use common\models\location\Country;
use common\models\Student;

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
                        <th>Mode</th>
                        <th>Status</th>
                        <th>Is Consumed</th>
                        <th>Transaction Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($studentTransaction)): ?>
                        <?php foreach ($studentTransaction as $key => $value): ?>
                            <tr class="<?= $value['status'] == common\models\Transaction::TYPE_STATUS_PAID ? 'bg-success' : '' ?>">
                                <td><?= ++$key; ?></td>
                                <td><?= $value['transaction_id']; ?></td>
                                <td><?= $value['gateway_id']; ?></td>
                                <td><?= ($value['module'] == \common\models\StudentFee::MODULE_RECHECK_FEE) ? 'RECHECK/RE-EVALUATION' : $value['module']; ?> <?= !empty($value['eservice_id']) ? ' (' . common\models\Eservice::getName($value['eservice_id']) . ')' : '' ?></td>
                                <td><?= $value['type'] ?></td>
                                <td><?= Student::currencySign($type) . $value['amount'] ?></td>
                                <td><?= $value['payment_mode'] ?></td>
                                <td><?= $value['status'] ?></td>
                                <td><?= !empty(OtherTransaction::getIsconsumedStatus()[$value['is_consumed']]) ? OtherTransaction::getIsconsumedStatus()[$value['is_consumed']] : ''; ?></td>
                                <td><?= !empty($value['modified_on']) ? date('d-m-Y H:i:s', $value['modified_on']) : '' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>   
</div>

