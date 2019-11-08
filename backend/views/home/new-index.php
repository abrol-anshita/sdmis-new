<?php
$this->title = "Dashboard";
if (!Yii::$app->user->hasStudyCenterRole()) 
{
    $this->registerJs("HomeController.secondaryDashboard(".$secondary['graph']['xLabels'].", ".$secondary['graph']['graphData'].");");
    $this->registerJs("HomeController.srSecondaryDashboard(".$srSecondary['graph']['xLabels'].", ".$srSecondary['graph']['graphData'].");");
}
?>
<div class="c-page">
    <div class="clearfix"></div>
    <div class="c-page-container c-page-container-md">
        <div class="clearfix"></div>
        <!--Page content start-->
        <div class="o-pagecontent">
            <div class="o-dashboard">
                <!-- Counter Design Begin-->
                <div class="o-counter">
                    <div class="o-counter__main layout--one o-counter--col o-counter--col-3 c-cold c-cold--col-3 c-cold-xs">
                        <div class="o-counter__main-item layout--rounded layout--color1 item">
                            <div class="o-counter__main-icon">
                                <span class="fa fa-users"></span>
                            </div>
                            <div class="o-counter__main-value">
                                <span class="count"><?= $totalStudents ?></span>
                                <div class="title">
                                    <div class="title--label">
                                        Total Student
                                    </div>
                                    <div class="title--link">
                                        <a href="javascript:;"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php if (!Yii::$app->user->hasStudyCenterRole()): ?>
                            <div class="o-counter__main-item layout--rounded layout--color2 item">
                                <div class="o-counter__main-icon">
                                    <span class="fa fa-television"></span>
                                </div>
                                <div class="o-counter__main-value">
                                    <span class="count"><?= $totalUnpaidStudents ?></span>
                                    <div class="title">
                                        <div class="title--label">
                                            Unpaid Students
                                        </div>
                                        <div class="title--link">
                                            <a href="javascript:;"></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif ; ?>
                        <div class="o-counter__main-item layout--rounded layout--color3 item">
                            <div class="o-counter__main-icon">
                                <span class="fa fa-street-view"></span>
                            </div>
                            <div class="o-counter__main-value">
                                <span class="count"><?= $totalPaidStudents ?></span>
                                <div class="title">
                                    <div class="title--label">
                                        Paid Students
                                    </div>
                                    <div class="title--link">
                                        <a href="javascript:;"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Counter Design End-->
                    <div class="chart__wrapper">
                        <div class="row">
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <div class="chart__wrapper-main">
                                    <div class="chart__wrapper-main--chart p-3" id="srSecondaryGraph"></div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <div class="chart__wrapper-main">
                                    <div class="chart__wrapper-main--chart p-3" id="secondaryGraph"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


