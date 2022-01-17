<?php

$this->title = "Thank You";

?>
<div class="msg__theme success">
    <figure>
        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/success.svg" alt="icon">
    </figure>
    <div class="msg__theme__content">
        <h2>Success</h2>
        <p>Your Subject Expert form has been submitted successfully. </p>
    </div>
    <div class="msg__theme__action">
        <a href="<?= Yii::$app->homeUrl; ?>">Back to Home</a>
    </div>
</div>
<!-- End 