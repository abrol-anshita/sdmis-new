<?php
$params = [
    'inModule' => [
        common\models\StudentFee::MODULE_REGISTRATION,
    ],
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentFeeModel = \common\models\StudentFee::findByStudentId($model->id, $params);
$feeLabels = \common\models\FeeDetail::getFeeType();
?>

<div class="clearfix"></div>
<div class="u-generic__box design2 cmt-10">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Admission / Registration Fee Details</div>
        </div>
      </div>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
      <div class="adm-c-tableGrid__wrapper">
        <div class="adm-c-tableGrid__container">
          <div class="adm-c-tableGrid__box table-responsive withScroll">
            <?php if ($studentFeeModel !== NULL) : ?>
            <?php foreach ($studentFeeModel as $studentFee): ?>
            <?php $studentFeeDetails = common\models\StudentFeeDetail::findByKeys($studentFee['id'], $params); ?>
            <?php if ($studentFeeDetails !== NULL): ?>
            <?php krsort($studentFeeDetails) ?>
            <table class="table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Component</th>
                  <th>&nbsp;</th>
                  <th class="text-right">Amount</th>
                </tr>
              </thead>
              <tbody>
                <?php
                                        $i = 1;
                                        foreach ($studentFeeDetails as $key => $studentFeeDetail):
                                            ?>
                <tr>
                  <td><?= $i ?></td>
                  <td><?= $feeLabels[$key] ?></td>
                  <td>&nbsp;</td>
                  <td class="text-right"><?= common\models\Student::currencySign($model->admission_type).$studentFeeDetail ?></td>
                </tr>
                <?php
                                            $i++;
                                        endforeach;
                                        ?>
              </tbody>
              <tfoot>
                <tr class="bg__grey">
                  <td><strong>Total</strong></td>
                  <td><?= ucfirst(strtolower($studentFee['module'])) ?></td>
                  <td><?= ($studentFee['status'] == common\models\StudentFee::STATUS_PAID) ? '<span class="badge badge-success">Paid</span>' :   '<span class="badge badge-danger">Pending</span>';?></td>
                  <td class="text-right"><?= common\models\Student::currencySign($model->admission_type).$studentFee['total_fee'] ?></td>
                </tr>
              </tfoot>
              <?php endif; ?>
              <?php endforeach; ?>
              <?php else: ?>
              <tr>
                <td colspan="3">No Fee details Found.</td>
              </tr>
              <?php endif; ?>
            </table>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
