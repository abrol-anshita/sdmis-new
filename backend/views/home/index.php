<?php
use common\models\Stream;

$this->title = "Dashboard";
if (!Yii::$app->user->hasStudyCenterRole()) {
    $this->registerJs("HomeController.secondaryDashboard(" . $secondary['graph']['xLabels'] . ", " . $secondary['graph']['graphData'] . ");");
    $this->registerJs("HomeController.srSecondaryDashboard(" . $srSecondary['graph']['xLabels'] . ", " . $srSecondary['graph']['graphData'] . ");");
}
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="counters__wrapper">
                    <div class="row">
                        <div class="col-xs-12">
                            <?php if (Yii::$app->user->hasStudyCenterRole()): ?>
                            <p class="text-center">
                                Practical Award Entry
                                <a onclick="return confirm('Dear User, you will be redirected to the Exam Portal for further processing of Practical Awards. Kindly re-login on the exam portal.?');" class="text__cyan" href="https://examsadmin.nios.ac.in/auth/login" target="_blank">Click Here</a> 
                            </p>
                            <?php if(Yii::$app->user->isForeignStudyCenter()): ?>
                                <p class="text-center">
                                    Register Student For Stream 1
                                    <a class="text__cyan" href="<?= Yii::$app->params['domain'].'/auth/impersonate?guid='.Yii::$app->user->identity->guid . '&studentguid=&streamCode='. Stream::STREAM_1CODE ?>" target="_blank">Click Here</a> 
                                </p>
                                <p class="text-center">
                                    Register Student For Stream 2
                                    <a class="text__cyan" href="<?= Yii::$app->params['domain'].'/auth/impersonate?guid='.Yii::$app->user->identity->guid . '&studentguid=&streamCode='. Stream::STREAM_2CODE ?>" target="_blank">Click Here</a> 
                                </p>
                            <?php endif;?>
                            <?php endif; ?>
                        </div>
                        <div class="col-xs-12">
                            <div class="counters__wrapper__main">
                                <div class="counters__wrapper__main--tile clr4">
                                    <div class="box">
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-users"></span></div>
                                        <div class="counters__wrapper__main--tile--content">
                                            <span class="counter"><?= $totalStudents ?></span>
                                            <div class="title__wrap">
                                                <span class="title">Total Students</span>
                                                <a href="javascript:;" class="link hide">View all</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php if (!Yii::$app->user->hasStudyCenterRole()): ?>
                                    <div class="counters__wrapper__main--tile clr1">
                                        <div class="box">
                                            <div class="counters__wrapper__main--tile--icon"><span class="fa fa-television"></span></div>
                                            <div class="counters__wrapper__main--tile--content">
                                                <span class="counter"> <?= $totalUnpaidStudents ?></span>
                                                <div class="title__wrap">
                                                    <span class="title">Unpaid Students</span>
                                                    <a href="javascript:;" class="link hide">View all</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="counters__wrapper__main--tile clr2">
                                    <div class="box">
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-street-view"></span></div>
                                        <div class="counters__wrapper__main--tile--content">
                                            <span class="counter"><?= $totalPaidStudents ?></span>
                                            <div class="title__wrap">
                                                <span class="title">Paid Students</span>
                                                <a href="javascript:;" class="link hide">View all</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>