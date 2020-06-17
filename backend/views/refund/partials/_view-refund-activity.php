<?php

use yii\helpers\Html;
use yii\helpers\Url;
use common\models\Student;
use common\models\TransactionRefund;
use common\models\TransactionRefundActivity;

$this->title = "Refund Activity Details";
$transactionRefundActivityModel = TransactionRefundActivity::findByTransactionRefundId($transactionRefundModel->id, [
    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
]);
?>
<?php if (!empty($transactionRefundActivityModel)): ?>
    <div class="is__review-section">
        <div class="clearfix"></div>
        <div class="is__review-section--title has-margin-top-10">
            <span class="text"><?= $this->title; ?></span>
        </div>
        <div class="table__structure">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Status</th>
                            <th>Comments</th>
                            <th>User By</th>
                            <th>Device Type</th>
                            <th>IP Address</th>
                            <th>Created On</th>                
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($transactionRefundActivityModel)): ?>
                            <?php $i= 0; foreach($transactionRefundActivityModel as $value): ?>
                                <tr>
                                    <td><?= ++$i;?></td>
                                    <td><?= !empty(TransactionRefund::getStatus()[$value->status]) ? TransactionRefund::getStatus()[$value->status] : '';?></td>
                                    <td><?= $value->comments;?></td>
                                    <td><?= $value->userBy->username;?></td>
                                    <td><?= $value->device_type;?></td>
                                    <td><?= $value->ip_address;?></td>
                                    <td><?= date('d-m-Y',$value->created_on);?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif;?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php endif; ?>

