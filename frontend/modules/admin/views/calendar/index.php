<?php
$this->title = 'Calendar - Exam Center';

$lastYear = date("Y", strtotime("-1 year"));
$currentYear = date("Y");
$nextYear = date("Y", strtotime("+1 year"));
$yearList = [
    $lastYear, $currentYear, $nextYear
];

//current Month
$year = (isset($selectedYear) && !empty($selectedYear)) ? $selectedYear : $currentYear;
$month = (isset($selectedMonth) && !empty($selectedMonth)) ? $selectedMonth : date('m');
$calendarList = \components\Helper::getMonths(date('Y-m', strtotime("01-$month-$year")), date('Y-m', strtotime("01-$month-$year")));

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
                    <!-- Begin calendar view -->
                    <div class="is__calendar examcenter" data-guid="<?= $guid ?>">
                        <div class="row has-margin-bottom-20">
                            <form action="<?= \yii\helpers\Url::toRoute(['calendar/index']) ?>">
                                <div class="col-md-4 col-sm-6 ">
                                    <input type="hidden" name="guid" value="<?= $guid ?>"/>
                                    <select class="chzn-select" name="year">
                                        <?php foreach ($yearList as $year): ?>
                                            <option value="<?= $year ?>" <?= ($currentYear == $year) ? "selected='selected'" : '' ?>><?= $year ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4 col-sm-6 ">
                                    <select class="chzn-select" name="month">
                                        <?php
                                        for ($i = 0; $i < 12; $i++) {
                                            $time = strtotime(sprintf('%d months', $i));
                                            $label = date('F', $time);
                                            $value = date('n', $time);
                                            echo "<option value='$value'>$label</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4 col-sm-6 ">
                                    <button type="submit" class="button blue small">Search</button>
                                </div>
                            </form>
                        </div>
                        <div class="row">
                            <?php foreach ($calendarList as $cal): ?>
                                <div class="col-md-12 col-lg-12">
                                    <?= (new \components\Calendar)->build($cal['month'], $cal['year']) ?>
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