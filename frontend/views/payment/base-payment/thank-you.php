<?php
/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;
use common\models\Stream;
use common\models\Student;
?>
<!-- Begin Success section -->
<div class="msg__theme success">
    <figure>
        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/success.svg" alt="icon">
    </figure>
    <div class="msg__theme__content">
        <h2>Success</h2>
        <p>Your payment has been submitted successfully </p>
    </div>
    <div class="msg__theme__action">
        <a href="<?= Yii::$app->homeUrl; ?>">Back to Home</a>
    </div>
    <?php if (!empty($studentModel) 
            && $studentModel->stream_code >= Stream::STREAM_3CODE 
            && $studentModel->pay_status == Student::PAY_STATUS_PAID): ?>
        <?=
            $this->render('/partials/_not-confirmed-dates', [
                'studentId' => $studentModel->id
            ]);
        ?>
    <?php endif; ?>
</div>
<!-- End Success section -->