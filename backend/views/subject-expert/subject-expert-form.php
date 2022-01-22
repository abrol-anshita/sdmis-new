<?php

use yii\helpers\Url;
use frontend\models\SubjectExpertForm;
use common\models\SubjectExpert;


$action = $this->context->action->id;
$this->title = strtoupper($action);
// echo "<pre>"; print_r($model); die;
$disableClass = $disableClassP1 = '';
$disableClass = !empty($model->email_verified) && !empty($model->mobile_verified) ? ' disabled' : '';
$disableClassP1 = !empty($model->application_status) ? ' disabled' : '';
$bannerUrl = Yii::$app->params['staticHttpPath'] . "/images/banner/default-banner.jpg"; 

$this->registerJs("SubjectExpertController.createUpdate()");
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?> 
                    <div class="fullwidth">
                    <a class="button blue pull-right small" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
                    </div>               
                    <section class="widget__wrapper">
                    <?php
                        if ($action == SubjectExpertForm::SCENARIO_BASIC_DETAILS) {
                            echo $this->render('partials/_basic-details.php', ['model' => $model, 'disableClass' => $disableClass, 'action' => '/subject-expert/basic-details']);
                        } else if ($action == SubjectExpertForm::SCENARIO_OTHER_DETAILS) {
                            echo $this->render('partials/_other-details.php', ['model' => $model, 'disableClass' => $disableClass, 'action' => '/subject-expert/other-details']);
                        } else if ($action ==  SubjectExpertForm::SCENARIO_UPLOAD_DOCUMENT) {
                            echo $this->render('partials/_upload-document.php', ['model' => $model, 'disableClass' => $disableClass, 'action' => '/subject-expert/upload-document']);
                        }
                    ?>
                    </section>  
                <!-- End tabbing section -->
            </div>
        </div>
    </div>
</div>