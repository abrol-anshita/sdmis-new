<?php

use yii\helpers\Url;

$params = [
    'inModule' =>[
         common\models\StudentFee::MODULE_SHORT_FEE,
         common\models\StudentFee::MODULE_E_SERVICES,
         common\models\StudentFee::MODULE_RE_APPEAR
    ],
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentFeeModel = \common\models\StudentFee::findByStudentId($model->id, $params);
// echo "<pre>"; print_r($studentFeeModel); die;
// $this->registerJs('CommonStudentController.deleteShortFee();');

?>

<div class="clearfix"></div>
<div class="u-generic__box design2 cmt-5">
  <div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
      <div class="adm-c-sectionHeader__container">
        <div class="adm-c-sectionHeader__label">
          <div class="adm-c-sectionHeader__label__title fs16__medium">Other Fee Detailss</div>
        </div>
      </div>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
      <div class="adm-c-tableGrid__wrapper">
        <div class="adm-c-tableGrid__container">
          <div class="adm-c-tableGrid__box table-responsive withScroll">
            <table class="table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Component</th>
                  <th>Payment Status</th>
                  <th class="text-center">Amount</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if (!empty($studentFeeModel)):
                    $i = 1;
                    foreach ($studentFeeModel as $studentFee):
                        ?>
                <tr>
                  <td><?= $i ?></td>
                  <td><?= common\models\StudentFee::otherFeeComponentName($studentFee['module']) ?></td>
                  <td><?= ($studentFee['status'] == common\models\StudentFee::STATUS_PAID) ? '<span class="badge badge-success">Paid</span>' :   '<span class="badge badge-danger">Pending</span>';?></td>
                  <td class="text-center"><?= common\models\Student::currencySign($model->admission_type).$studentFee['total_fee'] ?></td>
                  <td><div class="action-bars"> <a href="<?= Url::toRoute(['delete-short-fee' ,'guid' => $model->guid , 'feeId' => Yii::$app->security->hashData($studentFee['id'], Yii::$app->params['hashKey'])]); ?>" class="delete action-bars__link"><i class="far fa-trash-alt"></i></a> </div></td>
                </tr>
                <?php
                        $i++;
                    endforeach;
                    ?>
              </tbody>
              <?php else: ?>
              <tr>
                <td colspan="5">No Other Fee details Found.</td>
              </tr>
              <?php endif; ?>
            </table>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
