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
                            <div class="col-xs-12 col-md-12 col-lg-6">
                                <?= (new \components\Calendar)->build(date('m', strtotime($date)),   date('Y', strtotime($date)), 'examinerDashboard',$subjects) ?>
                            </div>
                            <div class="col-xs-12 col-md-12 col-lg-6">
                                <?= (new \components\Calendar)->build(date('m', strtotime($date)),   date('Y', strtotime($date)), 'examinerDashboard',$subjects) ?>
                            </div>
                        </div>
                    </div>
                    <!-- End calendar view -->
                    
                    <!-- Begin list of courses view -->
                    <div class="white__bg">
                        <div class="row">
                            <div class="col-xs-12 col-md-6 col-lg-6">
                                <div class="is__review-container">
                                    <div class="is__review-section">
                                        <div class="is__review-section--title"><span class="text">List of courses for Secondary</span></div>
                                        <ul class="is__review-section__list--d2">
                                            <li>
                                                <span>English</span>
                                                <span>26 June 2018</span>
                                            </li>
                                            <li>
                                                <span>English</span>
                                                <span>26 June 2018</span>
                                            </li>
                                            <li>
                                                <span>English</span>
                                                <span>26 June 2018</span>
                                            </li>
                                            <li>
                                                <span>English</span>
                                                <span>26 June 2018</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-6 col-lg-6">
                                <div class="is__review-container">
                                    <div class="is__review-section">
                                        <div class="is__review-section--title"><span class="text">List of courses for Senior Secondary</span></div>
                                        <ul class="is__review-section__list--d2">
                                            <li>
                                                <span>English</span>
                                                <span>26 June 2018</span>
                                            </li>
                                            <li>
                                                <span>English</span>
                                                <span>26 June 2018</span>
                                            </li>
                                            <li>
                                                <span>English</span>
                                                <span>26 June 2018</span>
                                            </li>
                                            <li>
                                                <span>English</span>
                                                <span>26 June 2018</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End list of courses view -->
                </div> 
            </div>
        </div>
    </section>
</div>