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
        <p>You have successfully registered as Digital Library User</p>
    </div>
    
    
</div>
<!-- End Success section -->