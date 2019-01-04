<?php $studentFee = common\models\StudentFee::findById($model->student_fees_id); 
 ?>
<div class="clearfix"></div>
<div class="is__review-section--title has-margin-top-10"><span class="text">Fee Details</span></div> 
<div class="table__structure">
    <div class="table-responsive">
        <table class="table">
            <tr>
                <th>Component</th>
                <th>Payment Status</th>
                <th class="text-right">Amount</th>
            </tr>
            <tbody>
                <?php
                if (!empty($studentFee)):?>
                        <tr>
                            <td><?= common\models\StudentFee::otherFeeComponentName($studentFee['module']) ?></td>
                            <td>
                              <?= ($studentFee['status'] == common\models\StudentFee::STATUS_PAID) ? '<span class="badge badge-success">Paid</span>' :   '<span class="badge badge-danger">Pending</span>';?>
                            </td>
                            <td class="text-right"><?= $studentFee['total_fee'] ?></td>
                        </tr>
                       
                  
                </tbody>
            <?php else: ?> 
                <tr><td colspan="3">No Fee details Found.</td></tr>
            <?php endif; ?>
        </table>   
    </div>
</div>