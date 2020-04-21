<?php
$params = [
    'inModule' =>[
         common\models\StudentFee::MODULE_SHORT_FEE,
         common\models\StudentFee::MODULE_E_SERVICES,
         common\models\StudentFee::MODULE_RE_APPEAR
    ],
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentFeeModel = \common\models\StudentFee::findByStudentId($model->id, $params);
?>
<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Other Fee Details</span></div> 
<div class="table__structure">
    <div class="table-responsive">
        <table class="table">
            <tr>
                <th>#</th>
                <th>Component</th>
                <th>Payment Status</th>
                <th class="text-right">Amount</th>
            </tr>
            <tbody>
                <?php
                if (!empty($studentFeeModel)):
                    $i = 1;
                    foreach ($studentFeeModel as $studentFee):
                        ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= common\models\StudentFee::otherFeeComponentName($studentFee['module']) ?></td>
                            <td>
                              <?= ($studentFee['status'] == common\models\StudentFee::STATUS_PAID) ? '<span class="badge badge-success">Paid</span>' :   '<span class="badge badge-danger">Pending</span>';?>
                            </td>
                            <td class="text-right"><?= common\models\Student::currencySign($model->admission_type).$studentFee['total_fee'] ?></td>
                        </tr>
                        <?php
                        $i++;
                    endforeach;
                    ?> 
                </tbody>
            <?php else: ?> 
                <tr><td colspan="3">No Other Fee details Found.</td></tr>
            <?php endif; ?>
        </table>   
    </div>
</div>