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
<div class="is__review-section--title has-margin-top-10"><span class="text">Admission / Registration Fee Details</span></div> 
<div class="table__structure">
    <div class="table-responsive">

        <?php if ($studentFeeModel !== NULL) : ?>
            <?php foreach ($studentFeeModel as $studentFee): ?>
                <?php $studentFeeDetails = common\models\StudentFeeDetail::findByKeys($studentFee['id'], $params); ?>
                <?php if ($studentFeeDetails !== NULL): ?>
                <?php krsort($studentFeeDetails) ?>
                    <table class="table">
                        <tr>
                            <th>#</th>
                            <th>Component</th>
                            <th>&nbsp;</th>
                            <th class="text-right">Amount</th>
                        </tr>
                        <tbody>
                        <?php
                        $i = 1;
                        foreach ($studentFeeDetails as $key => $studentFeeDetail):
                            ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td><?= $feeLabels[$key] ?> </td>
                                 <td>&nbsp;</td>
                                 <td class="text-right"><?= common\models\Student::currencySign($model->admission_type).$studentFeeDetail ?> </td>
                            </tr>
                            <?php
                            $i++;
                        endforeach;
                        ?> 
                        </tbody>
                        <tfoot>
                            <tr class="bg__grey">
                                <td>Total</td>
                                <td><?= ucfirst(strtolower($studentFee['module'])) ?></td>
                                <td>  <?= ($studentFee['status'] == common\models\StudentFee::STATUS_PAID) ? '<span class="badge badge-success">Paid</span>' :   '<span class="badge badge-danger">Pending</span>';?>
                                </td>
                                <td class="text-right"><?= common\models\Student::currencySign($model->admission_type).$studentFee['total_fee'] ?></td>
                            </tr>
                        </tfoot>
                    </table>   
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?> 
            <tr><td colspan="3">No Fee details Found.</td></tr>
        <?php endif; ?>
    </div>
</div>