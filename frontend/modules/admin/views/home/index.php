
<?php
$this->title = "Dashboard";

$this->registerJs("HomeController.secondaryDashboard(".$secondary['graph']['xLabels'].", ".$secondary['graph']['graphData'].");");
$this->registerJs("HomeController.srSecondaryDashboard(".$srSecondary['graph']['xLabels'].", ".$srSecondary['graph']['graphData'].");");
?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <div class="clearfix"></div>
                <div class="counter__wrapper"> 
                    <div class="row">
                        <div class="col-12"> 
                            <div class="counter__wrapper__main">
                                <div class="counter__wrapper__main--tile clr1">
                                    <div class="counter__wrapper__main--tile--icon">
                                        <span class="fa fa-address-card"></span>
                                    </div>
                                    <div class="counter__wrapper__main--tile__count">
                                        <?= $totalStudents ?>
                                    </div>
                                    <div class="counter__wrapper__main--tile--title">
                                        Total Registrations
                                    </div> 
                                </div> 
                                <div class="counter__wrapper__main--tile clr2">
                                    <div class="counter__wrapper__main--tile--icon">
                                        <span class="fa fa-dot-circle-o"></span>
                                    </div>
                                    <div class="counter__wrapper__main--tile__count">
                                        <?= $totalUnpaidStudents ?>
                                    </div>
                                    <div class="counter__wrapper__main--tile--title">
                                        Unpaid Students
                                    </div>
                                </div> 
                                <div class="counter__wrapper__main--tile clr3"> 
                                    <div class="counter__wrapper__main--tile--icon">
                                        <span class="fa fa-inr"></span>
                                    </div>
                                    <div class="counter__wrapper__main--tile__count counter__wrapper__main--tile__action--approved">
                                        <?= $totalPaidStudents ?>
                                    </div>
                                    <div class="counter__wrapper__main--tile--title">
                                        Paid Students
                                    </div>
                                </div> 
                            </div>
                        </div> 
                    </div> 
                </div>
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
            </div>
        </div>
    </div>
</div>
