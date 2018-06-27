<?php
/* @var $this yii\web\View */
/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

use yii\helpers\Html;

$this->title = $name;
?>
<!-- Begin Error section -->
<div class="error__theme">
    <figure>
        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/error.svg" alt="icon">
    </figure>
    <div class="error__theme__content">
        <h2>404</h2>
        <p>Page not found.</p>
    </div>
</div>
<!-- End Error section -->

<!--<div class="site-error">

    <h1><?php //echo Html::encode($this->title) ?></h1>

    <div class="alert alert-danger">
        <?php //echo nl2br(Html::encode($message)) ?>
    </div>

    <p>
        The above error occurred while the Web server was processing your request.
    </p>
    <p>
        Please contact us if you think this is a server error. Thank you.
    </p>

</div>-->
