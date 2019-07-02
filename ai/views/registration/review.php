<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Review';

$this->registerJs('RegistrationController.createUpdate();');
?>
<div class="page-bodySection">
    <div class="container">
        <div class="row">
            <?= $this->render('/layouts/partials/flash-message.php') ?>
            <?= $this->render('partials/_registration-form.php', ['model' => $model]) ?>
        </div>
    </div>
</div>