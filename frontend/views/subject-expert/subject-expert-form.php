<?php

use yii\helpers\Url;
use frontend\models\SubjectExpertForm;
use common\models\SubjectExpert;

$this->registerJs('SubjectExpertController.createUpdate();');
$action = $this->context->action->id;
$this->title = strtoupper($action);
// echo "<pre>"; print_r($model); die;
$disableClass = $disableClassP1 = '';
$disableClass = !empty($model->email_verified) && !empty($model->mobile_verified) ? ' disabled' : '';
$disableClassP1 = !empty($model->application_status) ? ' disabled' : '';
$bannerUrl = Yii::$app->params['staticHttpPath'] . "/images/banner/default-banner.jpg"; 
?>  
<?php
    if ($action == SubjectExpertForm::SCENARIO_BASIC_DETAILS) {
        echo $this->render('partials/_basic-details.php', ['model' => $model, 'disableClass' => $disableClass, 'action' => '/member/basic-details']);
    }
    else if ($action == SubjectExpertForm::SCENARIO_OTHER_DETAILS) {
      echo $this->render('partials/_other-details.php', ['model' => $model, 'disableClass' => $disableClass, 'action' => '/member/other-details']);
    } else if ($action ==  SubjectExpertForm::SCENARIO_UPLOAD_DOCUMENT) {
      echo $this->render('partials/_upload-document.php', ['model' => $model, 'disableClass' => $disableClass, 'action' => '/member/upload-document']);
    } else if ($action ==  SubjectExpertForm::SCENARIO_REVIEW) {
      echo $this->render('partials/_review.php', ['model' => $model, 'disableClassP1' => $disableClassP1,'disableClass' => $disableClass, 'action' => '/member/review']);
    }
?>
  <div id="ShowModal" class="o-modal" id="ShowModal" data-email="" data-mobile="" data-time="<?= common\models\OtpLogs::VALIDATION_TIME ?>" ></div>