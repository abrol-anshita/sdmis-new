<?php

use common\models\Stream;
use common\models\OtherFee;
use yii\helpers\Url;

$this->title = "Dashboard";
if (Yii::$app->user->hasStudyCenterRole()) {
    $this->registerJs("HomeController.geoBlockCode();");
//Dashboard Popup shown to all AI start
    if( Yii::$app->session->has('ai_logged_in_dashboard_notification') && (Yii::$app->session['ai_logged_in_dashboard_notification'])){
        $js =<<<JS
            $(document).ready(function(){
                $('#dashboardImageModalForAllAI').modal('show');
        });
        JS;
        $this->registerJs($js, $this::POS_END);
        Yii::$app->session->remove('ai_logged_in_dashboard_notification');
    }
    if( Yii::$app->session->has('ai_logged_in_renewal_notification') && (Yii::$app->session['ai_logged_in_renewal_notification'])){
        $js =<<<JS
            $(document).ready(function(){
                $('#AIRenewalModal').modal('show');
        });
        JS;
        $this->registerJs($js, $this::POS_END);
        Yii::$app->session->remove('ai_logged_in_renewal_notification');
    }
    // popup for entering geo block for AI if geo block empty
    $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
    $studyCenterModel = \common\models\StudyCenter::findById($userConnectionModel['study_center_id']);
    
    // if(empty($studyCenterModel['geo_block_code']) && Yii::$app->session->has('ai_geo_block_enter') && (Yii::$app->session['ai_geo_block_enter'])){
    //     $js =<<<JS
    //         $(document).ready(function(){
    //             $('#geoBlockEnterForAllAI').modal('show');
    //     });
    //     JS;
    //     $this->registerJs($js, $this::POS_END);
    //     Yii::$app->session->remove('ai_geo_block_enter');
    // }
}
//Dashboard Popup shown to all AI end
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
                                <!-- </?php if($hasShortFee): ?>
                                    <p class="text-center">
                                        <a class="text__cyan" href="</?= Url::toRoute(['modules/study-center/short-fee']) ?>" target="_blank">Pay Short Fee</a>
                                    </p>
                                </?php endif;?>     -->
                            <?php endif; ?>
                        </div>
                        <div class="col-12">
                            <div class="row mt-4">
                                <div class="col-12 col-sm-6 col-md-4">
                                    <div class="adm-c-counter__wrapper-item u-purple adm-u-radius30">
                                        <div class="adm-c-counter__wrapper-item__top">
                                            <div class="adm-c-counter__wrapper-item__image">
                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/icon.svg" alt="image">
                                            </div>
                                            <div class="adm-c-counter__wrapper-item__title">Total Students</div>
                                        </div>
                                        <div class="adm-c-counter__wrapper-item__bottom">
                                            <aside class="adm-c-counter__wrapper-item__bottom-ls">
                                                <div class="adm-c-counter__wrapper-item__count"><?= $totalStudents ?></div>
                                            </aside>
                                        </div>  
                                    </div>
                                </div>
                                <?php if (!Yii::$app->user->hasStudyCenterRole()): ?>
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="adm-c-counter__wrapper-item u-yellow adm-u-radius30">
                                            <div class="adm-c-counter__wrapper-item__top">
                                                <div class="adm-c-counter__wrapper-item__image">
                                                    <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/icon.svg" alt="image">
                                                </div>
                                                <div class="adm-c-counter__wrapper-item__title">Unpaid Students</div>
                                            </div>
                                            <div class="adm-c-counter__wrapper-item__bottom">
                                                <aside class="adm-c-counter__wrapper-item__bottom-ls">
                                                    <div class="adm-c-counter__wrapper-item__count"><?= $totalUnpaidStudents ?></div>
                                                </aside>
                                            </div>  
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="col-12 col-sm-6 col-md-4">
                                    <div class="adm-c-counter__wrapper-item u-green adm-u-radius30">
                                        <div class="adm-c-counter__wrapper-item__top">
                                            <div class="adm-c-counter__wrapper-item__image">
                                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/icon.svg" alt="image">
                                            </div>
                                            <div class="adm-c-counter__wrapper-item__title">Paid Students</div>
                                            
                                        </div>
                                        <div class="adm-c-counter__wrapper-item__bottom">
                                            <aside class="adm-c-counter__wrapper-item__bottom-ls">
                                                <div class="adm-c-counter__wrapper-item__count"><?= $totalPaidStudents ?></div>
                                            </aside>
                                        </div>  
                                    </div>
                                </div>

                                <?php if (Yii::$app->user->hasStudyCenterRole()): ?>
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="adm-c-counter__wrapper-item u-pink adm-u-radius30">
                                            <div class="adm-c-counter__wrapper-item__top">
                                                <div class="adm-c-counter__wrapper-item__image">
                                                    <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/icon.svg" alt="image">
                                                </div>
                                                <div class="adm-c-counter__wrapper-item__title">Eservices</div>
                                            </div>
                                            <div class="adm-c-counter__wrapper-item__bottom">
                                                <aside class="adm-c-counter__wrapper-item__bottom-ls">
                                                    <a href="<?='/study-center/other-login?guid=' . $studyCenterModel['guid'].'&link=1'?>" class="adm-c-counter__wrapper-item__cat-txt" style="font-size: 16px; color: #2dad83">Apply</a>
                                                </aside>
                                            </div>  
                                            <div class="adm-c-counter__wrapper-item__bottom">
                                                <aside class="adm-c-counter__wrapper-item__bottom-ls">
                                                    <a href="<?='/study-center/other-login?guid=' . $studyCenterModel['guid'].'&link=2'?>" class="adm-c-counter__wrapper-item__cat-txt" style="font-size: 16px; color: #2dad83">Eservice History</a>
                                                </aside>
                                            </div> 
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4">
                                        <div class="adm-c-counter__wrapper-item u-green adm-u-radius30">
                                            <div class="adm-c-counter__wrapper-item__top">
                                                <div class="adm-c-counter__wrapper-item__image">
                                                    <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/icons/icon.svg" alt="image">
                                                </div>
                                                <div class="adm-c-counter__wrapper-item__title">Accreditation Details</div>
                                                
                                            </div>
                                            <div class="adm-c-counter__wrapper-item__bottom">
                                                <aside class="adm-c-counter__wrapper-item__bottom-ls">
                                                    <div class="adm-c-counter__wrapper-item__count" style="font-size:16px">Accreditation Date: <?=date('d-M-Y',strtotime($studyCenterModel['accreditation_date']))?></div>
                                                </aside>
                                            </div>
                                            <div class="adm-c-counter__wrapper-item__bottom">
                                                <aside class="adm-c-counter__wrapper-item__bottom-ls">
                                                <div class="adm-c-counter__wrapper-item__count" style="font-size:16px">Accreditation Expiry Date: <?=date('d-M-Y',strtotime($studyCenterModel['accreditation_expiry_date']))?></div>
                                                </aside>
                                            </div>
                                            <?php if ($studyCenterModel['is_active']==1 && $studyCenterModel['is_fee_required'] == 1 && date('Y-m-d', strtotime('+90 days')) > $studyCenterModel['accreditation_expiry_date']): ?>
                                            <div class="adm-c-counter__wrapper-item__bottom">
                                                <aside class="adm-c-counter__wrapper-item__bottom-ls">
                                                    <a href="<?='/study-center/other-login?guid=' . $studyCenterModel['guid'].'&link=1'?>" class="adm-c-counter__wrapper-item__cat-txt" style="font-size: 16px; color: #2dad83">Click Here to Renew</a>
                                                </aside>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasStudyCenterRole()): ?>
                                    <div class="counters__wrapper__main--tile clr1">
                                        <div class="box">
                                            <div class="counters__wrapper__main--tile--icon"><span class="fa fa-bell"></span></div>
                                            <div class="counters__wrapper__main--tile--content">
                                                <span class="counter"> Notifications</span>
                                                <div class="title__wrap">
                                                    <span class="title"><a href="<?=  'dashboard-notification/index'?>" >Click Here</a></span>
                                                    <a href="javascript:;" class="link hide">View all</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if (Yii::$app->user->hasStudyCenterRole()): ?>
                                <div class="counters__wrapper__main--tile clr3">
                                    <div class="box">
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-bell"></span></div>
                                        <div class="counters__wrapper__main--tile--content">
                                            <span class="counter"> Important</span>
                                            <div class="title__wrap">
                                            
                                            <?php if($hasShortFee): ?>
                                                <span class="title"><a href="<?= Url::toRoute(['modules/study-center/short-fee']) ?>" target="_blank">Pay Short Fee</a></span>
                                            <?php endif;?>  
                                            <?php if (empty($studyCenterModel['geo_block_code'])): ?>
                                                <span class="title"><a href="javascript:;" class="js-GeoBlockCode">Update Block / Mandal / Taluk</a></span>
                                            <?php endif;?> 
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif;?> 
                            </div>
                        </div>
                    </div> 
                </div>
                <?php if (!Yii::$app->user->hasStudyCenterRole()): ?>
                    <div class="row">
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="chart__wrapper-main">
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
<?= $this->render('partials/image_modal.php') ?>
<?php if (Yii::$app->user->hasStudyCenterRole()): ?>
    <?= $this->render('partials/geo_block_modal.php',[
        'guid' => $studyCenterModel['guid'],
        'districtCode' => $studyCenterModel['district_code'],
    ]) ?>
<?php endif; ?>