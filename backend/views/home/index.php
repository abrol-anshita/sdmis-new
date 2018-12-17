
<?php
$this->title = "Dashboard";

$this->registerJs("HomeController.secondaryDashboard(".$secondary['graph']['xLabels'].", ".$secondary['graph']['graphData'].");");
$this->registerJs("HomeController.srSecondaryDashboard(".$srSecondary['graph']['xLabels'].", ".$srSecondary['graph']['graphData'].");");
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="counters__wrapper">
                    <div class="row">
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
                                <?php endif ; ?>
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
                                <div id="secondaryGraph" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="chart__wrapper-main">
                            <div class="chart__wrapper-main--chart">
                                <div id="srSecondaryGraph" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <div class="row">
                    <div class="col-12">
                        <div class="dropdown__wrapper whiteBase mt-5 ml-5">
                            <a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>
                            <ul class="dropdown-menu dropdown-withArrow dropdown-menu-left">
                                <li class="green">
                                    <a href="/student/view-details?guid=74a648e8-f1e1-439b-9ea0-b062f01bdc39">
                                        <i class="icon fa fa-eye"></i> View Details
                                    </a>
                                </li>
                                <li>
                                    <a href="/student/hall-ticket?guid=74a648e8-f1e1-439b-9ea0-b062f01bdc39" target="_blank">
                                        <i class="icon fa fa-ticket"></i> Hall Ticket
                                    </a>
                                </li>
                                <li>
                                    <a href="/student/print-form?guid=74a648e8-f1e1-439b-9ea0-b062f01bdc39" target="_blank">
                                        <i class="icon fa fa-print"></i> Print
                                    </a>
                                </li>
                                <li class="yellow">
                                    <a href="/student/auto-login?guid=74a648e8-f1e1-439b-9ea0-b062f01bdc39" target="_blank">
                                        <i class="icon fa fa-key"></i> Auto Login
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:;" class="queueTransaction" data-guid="74a648e8-f1e1-439b-9ea0-b062f01bdc39">
                                        <i class="icon fa fa-rocket"></i>Update Payment
                                    </a>
                                </li>
                                <li class="red">
                                    <a href="/student/delete?guid=74a648e8-f1e1-439b-9ea0-b062f01bdc39" class="deleteRecord">
                                        <i class="icon fa fa-trash"></i> Delete
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
