<?php
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\Student;
use common\models\Transaction;

$this->title = "Transaction Refund Details";
?>

<section class="widget__wrapper">
    <div class="is__review-container">
        <div class="fullwidth">
            <a class="btn btn-info pull-right small text-white" href="<?= Yii::$app->request->referrer; ?>"> <i class="fa fa-arrow-left"></i> Back </a>
        </div>
        <?php if(!empty($transactionRefundModel)): ?>
            <?= $this->render('partials/_view-refund.php', ['transactionRefundModel' => $transactionRefundModel])?>
            <?= $this->render('partials/_view-refund-activity.php', ['transactionRefundModel' => $transactionRefundModel])?>
        <?php endif;?>
        
    </div>
</section>

