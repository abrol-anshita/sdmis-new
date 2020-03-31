<?php
/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;

$this->title = 'Examination Notice';
?>
<!-- Begin Error section -->
<div class="error__theme">
    <figure>
        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/error.svg" alt="icon">
    </figure>
    <div class="error__theme__content">
        <h2></h2>
        <p><?= nl2br(Html::encode('Wait for the revised date sheet for Public Exam '. Yii::$app->params['public.exam.label'])) ?></p>
        
    </div>
    <div class="error__theme__action">
        <a href="<?=\Yii::$app->params['staticHttpPath'] ?>/dist/images/Notification_Exam-2.jpg" target="_blank"><i class="fa fa-home"></i>Click to view Official Notice</a>
    </div>
</div>
