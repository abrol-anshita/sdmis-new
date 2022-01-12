<?php

use common\models\CentreRegistration;
$statusList = CentreRegistration::getApplicationStatus();

$this->registerJs('MemberController.createUpdate();');
$action = $this->context->action->id;
$this->title = strtoupper($action);

$disableClassP1 = !empty($model->application_status) ? ' disabled' : '';
$bannerUrl = Yii::$app->params['staticHttpPathNew'] . "/images/banner/default-banner.jpg";
?>
  <!--Inner banner section start-->
  <div class="g-elem_9 g-elem_9--witheBg orangeBg g-elem_9-xs" style="background-image:url(<?=$bannerUrl;?>)">
    <figure class="g-elem_9__imgwrap"> <img src="<?=$bannerUrl;?>" class="u-image"/> </figure>
    <div class="g-elem_9__contentwrap">
      <div class="container">
        <div class="row h-100">
          <div class="col-12">
            <div class="g-elem_9__content">
              <h2 class="g-elem_9__content-title">Assigned Centre List</h2>
              <div class="g-elem_9__content-breadcrumbwrap">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb c-breadcrumb c-breadcrumb--design1">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                     <li class="breadcrumb-item"><a href="#">Member</a></li>
                    <li class="breadcrumb-item active">Basic Details</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--Inner banner section end-->
  <div class="c-bodycontentwrap c-bodycontentwrap-xs">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="c-bodycontentwrap__centerwrap ">
                <?=$this->render('/layouts/partials/flash-message.php')?>
                <div class="table-responsive">
                    <table class="table table--customize table-bordered"> 
                        <thead>
                            <tr>
                                <th class="highlight">Sr. No</th>
                                <th class="highlight">Centre</th>
                                <th class="highlight">Status</th>
                                <th class="highlight">Action</th>
                            </tr>
                        </thead>
                        <tbody>                            
                            <?php if(!empty($assignedCentres)): ?>
                                <?php foreach($assignedCentres as $asi => $assignedCentre): ?>                                    
                                    <tr>
                                        <td><strong><?=($asi+1)?></strong></td>
                                        <td><strong><?= $assignedCentre['name']?></strong></td>
                                        <td>
                                          <?=$statusList[$assignedCentre['application_status']]?>
                                        </td>
                                        <td>
                                        <?php if (in_array($assignedCentre['application_status'], [CentreRegistration::STATUS_ASSIGNED, CentreRegistration::STATUS_REPORT_SUBMITTED, CentreRegistration::STATUS_REPORT_REJECTED])): ?>
                                        <a class="app-button app-button--contained-blue  u-uppercase" href="<?= yii\helpers\Url::toRoute(['submit-report', 'centreRegistrationGuid' => $assignedCentre['guid']]) ?>">Submit Report</a>
                                        <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
           </div>
        </div>
      </div>
    </div>
  </div>
  <div id="ShowModal" class="o-modal" id="ShowModal" data-email="" data-mobile="" data-time="<?=common\models\LogOtp::VALIDATION_TIME?>" ></div>