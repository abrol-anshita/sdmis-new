<?php

use yii\helpers\Url;
use \ai\models\form\RegistrationForm;

$this->registerJs('RegistrationController.createUpdate();');
$action = $this->context->action->id;
$this->title = strtoupper($action);

$disableClass = $disableClassP1 = '';
$disableClass = !empty($model->email_verified) && !empty($model->mobile_verified) ? ' disabled' : '';
$disableClassP1 = !empty($model->pay_status) ? ' disabled' : '';
?>
<div class="page-bodySection">
    <div class="container">

        <!--Form steps-->
        <?= $this->render('partials/_form-steps.php', ['model' => $model]) ?>
        <div class="row">
            <div class="col-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <?php
                if ($action == RegistrationForm::SCENARIO_BASIC_DETAILS) {
                    echo $this->render('partials/_basic-details.php', ['model' => $model, 'disableClass' => $disableClass, 'disableClassP1' => $disableClassP1, 'action' => '/registration/basic-details']);
                }
                else if ($action == RegistrationForm::SCENARIO_OTHER_DETAILS) {
                    echo $this->render('partials/_other-details.php', ['model' => $model, 'disableClass' => $disableClass, 'disableClassP1' => $disableClassP1, 'action' => '/registration/other-details']);
                }
                else if ($action == RegistrationForm::SCENARIO_SOCIETY_DETAILS) {
                    echo $this->render('partials/_society-details.php', ['model' => $model, 'disableClass' => $disableClass, 'disableClassP1' => $disableClassP1, 'action' => '/registration/society-details']);
                }
                else if ($action == RegistrationForm::SCENARIO_BANK_DETAILS) {
                    echo $this->render('partials/_bank-details.php', ['model' => $model, 'disableClass' => $disableClass, 'disableClassP1' => $disableClassP1, 'action' => '/registration/bank-details']);
                }
                else if ($action == RegistrationForm::SCENARIO_UPLOAD_DOCUMENT) {
                    echo $this->render('partials/_upload-document.php', ['model' => $model, 'disableClass' => $disableClass, 'disableClassP1' => $disableClassP1, 'action' => '/registration/upload-document']);
                }
                else if ($action == RegistrationForm::SCENARIO_REVIEW) {
                    echo $this->render('partials/_review.php', ['model' => $model, 'disableClass' => $disableClass, 'disableClassP1' => $disableClassP1, 'action' => '/registration/review']);
                }
                ?>
            </div>
        </div>
    </div>
    <div id="ShowModal" data-email="" data-mobile="" data-time="<?= common\models\OtpLogs::VALIDATION_TIME ?>"></div>
</div>