<?php
$this->title = 'Calendar - Exam Center';

$calendarParams = Yii::$app->session->get('calendar');
$monthList = \components\Helper::getMonths($calendarParams['startMonth'], $calendarParams['endMonth']);



$this->registerJs('CalendarController.summary()');
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                     <div class="clearfix"></div>
                     <a href="javascript:;" class="button btn-small blue pull-right saveCalendar">Save</a>
                      <div class="clearfix"></div>
                <!-- Begin calendar view -->
                <div class="is__calendar">
                    <div class="row">
                        <?php foreach ($monthList as $month): ?>
                            <div class="col-12 col-lg-6">
                                <?= (new \components\Calendar)->build($month['month'], $month['year'], $calendarParams['days']) ?>
                            </div>     
                        <?php endforeach; ?>
                       
                    </div>
                </div>
                <!-- End calendar view -->
                </div> 
            </div>
        </div>
    </section>
</div>