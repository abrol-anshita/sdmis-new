<?php
$this->title = 'Examiner - Dashboard';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <div class="clearfix"></div>
                    <!-- Begin calendar view -->
                    <div class="is__calendar">
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <?= (new \components\Calendar)->build(date('m', strtotime($date)),   date('Y', strtotime($date)), 'examinerDashboard',$subjects) ?>
                            </div> 
                        </div>
                    </div>
                    <!-- End calendar view -->
                </div> 
            </div>
        </div>
    </section>
</div>