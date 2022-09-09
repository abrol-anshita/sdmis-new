<?php
$params = [
    'inModule' => [
        common\models\OtherFee::MODULE_REGISTRATION,
    ],
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$otherFeeModel = \common\models\OtherFee::findByReferenceId($model->id, $params);
$feeLabels = \common\models\OtherFeeDetail::getOtherFeeType();
?>
<div class="clearfix"></div>

<div class="adm-c-readOnly__screen design1">
    <div class="adm-c-sectionHeader design4">
        <div class="adm-c-sectionHeader__container">
            <div class="adm-c-sectionHeader__label">
                <div class="adm-c-sectionHeader__label__title fs16__medium">Registration Fee Details</div>

            </div>

        </div>
    </div>
<div class="table__structure">
    <div class="table-responsive">

        <?php if ($otherFeeModel !== NULL) : ?>
            <?php foreach ($otherFeeModel as $otherFee): ?>
                <?php $otherFeeDetails = common\models\OtherFeeDetail::findByKeys($otherFee['id'], $params); ?>
                <?php if ($otherFeeDetails !== NULL): ?>
                <?php krsort($otherFeeDetails) ?>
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
                        foreach ($otherFeeDetails as $key => $otherFeeDetail):
                            ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td><?= $feeLabels[$key] ?> </td>
                                 <td>&nbsp;</td>
                                <td class="text-right"><?= $otherFeeDetail ?> </td>
                            </tr>
                            <?php
                            $i++;
                        endforeach;
                        ?> 
                        </tbody>
                        <tfoot>
                            <tr class="bg__grey">
                                <td>Total</td>
                                <td><?= ucfirst(strtolower($otherFee['module'])) ?></td>
                                <td>  <?= ($otherFee['status'] == common\models\OtherFee::STATUS_PAID) ? '<span class="badge badge-success">Paid</span>' :   '<span class="badge badge-danger">Pending</span>';?>
                                </td>
                                <td class="text-right"><?= $otherFee['total_fee'] ?></td>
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
</div>