<?php
/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;

$this->title = $name;
$payTmaLateFee = false;

?>
<!-- Begin Error section -->
<div class="error__theme">
    <figure>
        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/error.svg" alt="icon">
    </figure>
    <div class="error__theme__content">
        <h2><?= Html::encode($exception->statusCode) ?></h2>
        <p><?= nl2br(Html::encode($message)) ?></p>
        
    </div>
    <div class="error__theme__action">
        <a href="<?= \Yii::$app->request->referrer ?>"><i class="fa fa-home"></i> Home</a>
    </div>
    <?php if (Yii::$app->session->hasFlash('showPayButton')){ $payTmaLateFee = true; }?>
    <?php if ($payTmaLateFee): ?>
        <div class="error__theme__action">
        <?= Html::a('Pay Tma Late Fee', ['/registration/tma'], ['class' => 'button button--small button--radius blue']) ?>
        </div>
    <?php endif; ?>
</div>
