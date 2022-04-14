
<?php
$this->title = "Dashboard";
//echo '<pre>'; print_r($counters);die;
?>
<div class="adm-c-pageHeader design1 cmt-15">
      <div class="adm-c-pageHeader__item">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb adm-c-pageHeader__breadcrumb">
             <li class="breadcrumb-item "><a href="javascript:void()"><?= $this->title ?></a></li>
      </ol>
      </nav>
    </div>
</div>
<?php

use common\models\Stream;
use common\models\OtherFee;
use yii\helpers\Url;

$this->title = "Dashboard";
if (!Yii::$app->user->hasStudyCenterRole()) {
    $this->registerJs("HomeController.secondaryDashboard(" . $secondary['graph']['xLabels'] . ", " . $secondary['graph']['graphData'] . ", " . $secondary['graph']['graphPaidData'] . ");");
    $this->registerJs("HomeController.srSecondaryDashboard(" . $srSecondary['graph']['xLabels'] . ", " . $srSecondary['graph']['graphData'] . ", ". $srSecondary['graph']['graphPaidData'] . ");");
    $this->registerJs("HomeController.eserviceDashboard(" . $eservice['graph']['xLabels'] . ", " . $eservice['graph']['graphData'] . ", ". $eservice['graph']['graphApprovedData'] . ");");
    $this->registerJs("HomeController.obeDashboard(" . $obe['graph']['xLabels'] . ", " .  $obe['graph']['graphData'] . ", ". $obe['graph']['graphPaidData']  . ");");
    
}
else {
    $hasShortFee = false;
    $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
    if(!empty($userConnectionModel['study_center_id'])){
        $hasShortFee = OtherFee::findByReferenceId($userConnectionModel['study_center_id'], [
                    'payStatus' => OtherFee::STATUS_UNPAID,
                    'module' => OtherFee::MODULE_SHORT_FEE,
                    'existOnly' => true
        ]);
    }
    $studyCenterModel = \common\models\StudyCenter::findById($userConnectionModel['study_center_id']);
}
?>
<div class="adm-c-pageHeader design1 cmt-15">
      <div class="adm-c-pageHeader__item">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb adm-c-pageHeader__breadcrumb">
             <li class="breadcrumb-item "><a href="javascript:void()">Dashboard</a></li>
      </ol>
      </nav>
    </div>
</div>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="counters__wrapper">
                    <div class="row">
                        <?= $this->render('/layouts/partials/flash-message.php') ?>
                        <div class="col-xs-12">
                            <?php if (Yii::$app->user->hasStudyCenterRole()): ?>
<!--                                <p class="text-center">
                                    Practical Award Entry
                                    <a onclick="return confirm('Dear User, you will be redirected to the Exam Portal for further processing of Practical Awards. Kindly re-login on the exam portal.?');" class="text__cyan" href="https://examsadmin.nios.ac.in/auth/login" target="_blank">Click Here</a> 
                                </p>-->
                                <?php if (Yii::$app->user->isForeignStudyCenter() || Yii::$app->user->hasOoscManagerRole()): ?>
                                    <p class="text-center">
                                        Register Student For Stream 1
                                        <a class="text__cyan" href="<?= Yii::$app->params['domain'] . '/auth/impersonate?guid=' . Yii::$app->user->identity->guid . '&studentguid=&streamCode=' . Stream::STREAM_1CODE ?>" target="_blank">Click Here</a> 
                                    </p>
                                    <p class="text-center">
                                        Register Student For Stream 2
                                        <a class="text__cyan" href="<?= Yii::$app->params['domain'] . '/auth/impersonate?guid=' . Yii::$app->user->identity->guid . '&studentguid=&streamCode=' . Stream::STREAM_2CODE ?>" target="_blank">Click Here</a> 
                                    </p>
                                    <?php if (Yii::$app->user->hasOoscManagerRole()): ?>
                                        <p class="text-center">
                                            Register Student For Stream 5
                                            <a class="text__cyan" href="<?= Yii::$app->params['domain'] . '/auth/impersonate?guid=' . Yii::$app->user->identity->guid . '&studentguid=&streamCode=' . Stream::STREAM_5CODE ?>" target="_blank">Click Here</a> 
                                        </p>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if($hasShortFee): ?>
                                    <p class="text-center">
                                        <a class="text__cyan" href="<?= Url::toRoute(['modules/study-center/short-fee']) ?>" target="_blank">Pay Short Fee</a>
                                    </p>
                                <?php endif;?>    
                            <?php endif; ?>
                        </div>

                        <div class="col-12 col-sm-6 col-md-4">
                        <a href="javascript:;" class="adm-u-cursor-pointer adm-c-counter__wrapper-item u-skyBlue adm-u-radius20">
                        <div class="adm-c-counter__wrapper-item__top">
                            <div class="adm-c-counter__wrapper-item__title"> Total Students</div>
                            <!-- <div class="adm-c-counter__wrapper-item__updates">Last updated on 14 Mar 2022</div> -->
                        </div>
                        <div class="adm-c-counter__wrapper-item__bottom">
                            <aside class="adm-c-counter__wrapper-item__bottom-ls">
                            <!-- <div class="adm-c-counter__wrapper-item__cat-txt">Referesh to update</div> -->
                            <div class="adm-c-counter__wrapper-item__count"><?= $totalStudents ?></div>
                            </aside>
                        </div>
                        </a>
                     </div>

                     <div class="col-12 col-sm-6 col-md-4">
                        <a href="javascript:;" class="adm-u-cursor-pointer adm-c-counter__wrapper-item u-skyBlue adm-u-radius20">
                        <div class="adm-c-counter__wrapper-item__top">
                            <div class="adm-c-counter__wrapper-item__title">Unpaid Students</div>
                            <!-- <div class="adm-c-counter__wrapper-item__updates">Last updated on 14 Mar 2022</div> -->
                        </div>
                        <div class="adm-c-counter__wrapper-item__bottom">
                            <aside class="adm-c-counter__wrapper-item__bottom-ls">
                            <!-- <div class="adm-c-counter__wrapper-item__cat-txt">Referesh to update</div> -->
                            <div class="adm-c-counter__wrapper-item__count"><?= $totalUnpaidStudents ?></div>
                            </aside>
                        </div>
                        </a>
                     </div>

                     <div class="col-12 col-sm-6 col-md-4">
                        <a href="javascript:;" class="adm-u-cursor-pointer adm-c-counter__wrapper-item u-skyBlue adm-u-radius20">
                        <div class="adm-c-counter__wrapper-item__top">
                            <div class="adm-c-counter__wrapper-item__title"> Paid students</div>
                            <!-- <div class="adm-c-counter__wrapper-item__updates">Last updated on 14 Mar 2022</div> -->
                        </div>
                        <div class="adm-c-counter__wrapper-item__bottom">
                            <aside class="adm-c-counter__wrapper-item__bottom-ls">
                            <!-- <div class="adm-c-counter__wrapper-item__cat-txt">Referesh to update</div> -->
                            <div class="adm-c-counter__wrapper-item__count"><?= $totalPaidStudents ?></div>
                            </aside>
                        </div>
                        </a>
                     </div>



                     
                    </div> 
                </div>
            </div>
      </div>



                <?php if (!Yii::$app->user->hasStudyCenterRole()): ?>
                    <div class="row">
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="chart__wrapper-main mb-5">
                                <div class="chart__wrapper-main--chart">
                                    <div id="srSecondaryGraph" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="chart__wrapper-main">
                                <div class="chart__wrapper-main--chart">
                                    <div id="secondaryGraph" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="chart__wrapper-main">
                                <div class="chart__wrapper-main--chart">
                                    <div id="obeGraph" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="chart__wrapper-main">
                                <div class="chart__wrapper-main--chart">
                                    <div id="eserviceGraph" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>