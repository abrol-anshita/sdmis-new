<?php

use yii\helpers\Html;
use common\models\Transaction;

$this->registerJs('CommonStudentController.createUpdate();');
$studentTransaction = Transaction::getAllSuccessfulTransaction($model->id,[
  'createdTransactions' => true 
]);
?>

<div class="u-generic__box design2">
<div class="adm-c-readOnly__screen design1">
<div class="adm-c-sectionHeader design4">
  <div class="adm-c-sectionHeader__container">
    <div class="adm-c-sectionHeader__label">
      <div class="adm-c-sectionHeader__label__title fs16__medium">Transactions</div>
    </div>
  </div>
</div>
<section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
<div class="adm-c-tableGrid__wrapper">
  <div class="adm-c-tableGrid__container">
    <div class="adm-c-tableGrid__box table-responsive">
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
            <th>Is Chargeback</th>
            <th>Chargeback Remark</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($studentTransaction)): ?>
          <?php foreach ($studentTransaction as $key => $value): 
             ?>
          <tr class="<?= $value['status'] == common\models\Transaction::TYPE_STATUS_PAID ? 'bg-success' : '' ?>">
            <td><?= ++$key; ?></td>
            <td><?= $value['transaction_id']; ?></td>
            <td><?= $value['gateway_id']; ?></td>
            <td><?= ($value['module'] == \common\models\StudentFee::MODULE_RECHECK_FEE) ? 'RECHECK/RE-EVALUATION' : $value['module']; ?>
              <?= !empty($value['eservice_id']) ? ' (' . common\models\Eservice::getName($value['eservice_id']) . ')' : '' ?>
              <?= $value['module'] == \common\models\StudentFee::MODULE_EXAM_FEE && !empty($value['isFaExam']) && $value['isFaExam'] == 1 ? ' ( FA )' : '' ?></td>
            <td><?= $value['type'] ?></td>
            <td><?= common\models\Student::currencySign($model->admission_type) . $value['amount'] ?></td>
            <td><?= $value['status'] ?></td>
            <td><?= !empty(Transaction::getIsconsumedStatus()[$value['is_consumed']]) ? Transaction::getIsconsumedStatus()[$value['is_consumed']] : ''; ?></td>
            <td><?= !empty($value['created_on']) ? date('d-m-Y H:i:s', $value['created_on']) : '' ?></td>
            <td><?= !empty($value['modified_on']) ? date('d-m-Y H:i:s', $value['modified_on']) : '' ?></td>
            <td><?= ($value['is_chargeback'] == 1)?'Yes':'No'; ?></td>
            <td><?= $value['chargeback_remark']; ?></td>
            <td><?=
                                    $value['status'] == Transaction::TYPE_STATUS_FAILED || $value['status'] == Transaction::TYPE_STATUS_PENDING || $value['status'] == Transaction::TYPE_STATUS_FOR_CREATED  ?
                                            Html::a('<i class="fa fa-reply"></i>', ['student/schedule', 
                                                'transactionId' => $value['transaction_id']], [
                                                'title' => Yii::t('yii', 'Update Transaction'),
                                                'class' => 'update',
                                            ]) : '';
                                    ?></td>                     
            
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
      <div> </div>
    </div>
    </section>
  </div>
</div>
