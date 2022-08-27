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
$this->title = 'Basic -Details';
$url =  Url::toRoute(['/subject-expert/basic-details']);


$this->params['breadcrumb'][] = ['label' => 'Dashboard / Subject Expert', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];

$this->registerJs("SubjectExpertController.createUpdate()");
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?> 
     </div>
     <div class="fullwidth">
              <a class=" btn theme-button adm-u-pad15_10 text-light mb-2 pull-right " href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
     </div>   
     <div class="clearfix"></div>
     <div class="has-margin-top-20">       
        <div class="adm-basicBlock white adm-u-pad20_25">
            <section class="adm-c-tableGrid__container">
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