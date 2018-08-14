<?php
$params = [
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
];
$studentFeeModel = \common\models\StudentFee::findByStudentId($model->id, $params);
?>
<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Fees Details</span></div> 
<div class="table__structure">
    <div class="table-responsive">

        <?php if ($studentFeeModel !== NULL) : ?>
            <?php foreach ($studentFeeModel as $studentFee): ?>
                <?php $studentFeeDetails = common\models\StudentFeeDetail::findByStudentFeesId($studentFee['id'], $params); ?>
                <?php if ($studentFeeDetails !== NULL): ?>
                    <table class="table">
                        <tr>
                            <th>#</th>
                            <th>Component</th>
                            <th>Amount</th>
                        </tr>
                        <tbody>
                        <?php
                        $i = 1;
                        foreach ($studentFeeDetails as $studentFeeDetail):
                            ?>
                            <tr>
                                <td><?= $i ?></td>
                                <td><?= ucwords(str_replace("_", " ", $studentFeeDetail['component_type'])) ?> </td>
                                <td><?= $studentFeeDetail['component_amount'] ?> </td>
                            </tr>
                            <?php
                            $i++;
                        endforeach;
                        ?> 
                        </tbody>
                        <tfoot>
                            <tr>
                                <td>Total</td>
                                <td><?= ucfirst(strtolower($studentFee['module'])) ?></td>
                                <td><?= $studentFee['total_fee'] ?></td>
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