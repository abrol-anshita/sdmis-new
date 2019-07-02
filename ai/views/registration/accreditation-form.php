<?php

use yii\helpers\Url;

$this->title = 'Accreditation Form';

$this->registerJs('RegistrationController.createUpdate();');
?>
<div class="page-bodySection">
    <div class="container">
        <div class="row">
            <?= $this->render('/layouts/partials/flash-message.php') ?>
            <?= $this->render('partials/_registration-form.php', ['model' => $model, 'action' => '/registration/accreditation-form']) ?>
        </div>
    </div>
    <div id="ShowModal" data-email="" data-mobile="" data-time="<?= common\models\OtpLogs::VALIDATION_TIME ?>"></div>
</div>