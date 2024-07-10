<?php
use yii\helpers\ArrayHelper;
use common\models\Student;
use common\models\BlockDate;

$currentMonth = date("n", strtotime(Date('Y-m-d')));
$currentDatePlusDays = '';
// NOTE::  CurrentDatePlusSixDays logic is commented as dates will be mapped to subjects 
// if(!empty($studentModel)){
//     if($studentModel->existing_learner === Student::IS_EXISTING_LEARNER_YES){
//         $currentDatePlusDays = date('Y-m-d', strtotime(Yii::$app->params['existing.learner.exam.date']));
//     }else{
//         $currentDatePlusDays = date('Y-m-d', strtotime(Yii::$app->params['nonexisting.learner.exam.date']));
//     }
// }
?>
<div class="row">
    <div class="col-12 text-center">
        <span>
            <strong class="text-warning">Important:</strong>
            <a class="js-exam-center-instructions text-primary" href="javascript:;">Click Here for Examination Instructions</a>
        </span>
    </div>
</div>
<div class="is__calendar-view p-0">
    <div class="is__calendar-view__header">
        <div class="is__calendar-view__header--ls"><?= date('F', mktime(0, 0, 0, (int)$month, 1, $year)); ?>, <?= $year ?></div>
        <div class="is__calendar-view__header--rs">
            <div class="is__calendar-view__header--rs--arrows">
                <?php if($prevMonth >= BlockDate::ON_DEMAND_CALENDAR_START_MONTH){ ?>
                    <span class="arrow-prev prev__month" data-id="<?= $prevMonth; ?>"><i class="fa fa-angle-left"></i></span>
                <?php } ?>
                <?php if($nextMonth <= \common\models\BlockDate::ON_DEMAND_END_MONTH){ ?>
                    <span class="arrow-next next__month" data-id="<?= $nextMonth; ?>"><i class="fa fa-angle-right"></i></span>
                <?php } ?>
                
            </div>
        </div>
    </div>
    <div class="is__calendar-view__scrollable">
        <div class="is__calendar-view__list">
            <div class="is__calendar-view__list--days">
                <ul>
                    <?php
                    $headings = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                    foreach ($headings as $heading) {
                        echo "<li>" . $heading . "</li>";
                    }
                    ?>
                </ul>
            </div>
            <?php
            $running_day = date('w', mktime(0, 0, 0, (int)$month, 1, $year));
            $days_in_month = date('t', mktime(0, 0, 0, (int)$month, 1, $year));
            $days_in_this_week = 1;
            ?>
            <div class="is__calendar-view__list--days-count">
                <ul>
                    <?php
                    /* print "blank" days until the first of the current week */
                    for ($x = 0; $x < $running_day; $x++):
                        echo '<li class="disabled"><a href="javascript:;"></a></li>';
                        $days_in_this_week++;
                    endfor;
                    ?>
                    <?php
                    $day_counter = 0;
                    for ($list_day = 1; $list_day <= $days_in_month; $list_day++) {

                        $date = date('Y-m-d', mktime(0, 0, 0, (int)$month, $list_day, $year));
                        $weekday = date('l', strtotime($date));
                        //echo $weekday; die;
                        $class = ''; $span = '';
                        if (ArrayHelper::keyExists($date, $studentExamDates)) {
                            $span = '<span class="badge-area" data-date='. $date .' data-code= '.$studentExamDates[$date][0].'>' . $studentExamDates[$date][1] . ' </span>';
                            $class = "purpose";
                        }elseif (ArrayHelper::keyExists($date, $examCenterDates)) {
                            if(!empty($currentDatePlusDays) && $date < $currentDatePlusDays){
                                $span = '';
                            }else{
                                if($examCenterDates[$date] <= 0){
                                    $class = "booked";
                                }else{
                                    $class = "available show__subject";
                                }
                                $seats = $examCenterDates[$date] <= 0 ? 0 : $examCenterDates[$date];
                                $span = '<span class="badge-area">' . $seats . ' seats</span>';
                            }
                            
                            
                        }
                        echo '<li  class="allocation ' . $class . '" data-date="' . date('d-m-Y', mktime(0, 0, 0, (int)$month, $list_day, $year)) . '">'
                                . '<a href="javascript:;">' . $list_day . $span . '</a></li>';


                        if ($running_day == 6) {
                            $running_day = -1;
                            $days_in_this_week = 0;
                        }
                        $days_in_this_week++;
                        $running_day++;
                        $day_counter++;
                    }
                    ?>
                    <?php
                    /* finish the rest of the days in the week */
                    if ($days_in_this_week > 1 && $days_in_this_week < 8):
                        for ($x = 1; $x <= (8 - $days_in_this_week); $x++):
                            echo'<li class="disabled"><a href="javascript:;"></a></li>';
                        endfor;
                    endif;
                    ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<?= $this->render('_exam-center-instructions-modal.php'); ?>
<?php if(Yii::$app->session->get('exam_center_on_demand_calendar_notification')):?>
    <input type="hidden" id='instruction-pop'/>
    <?php Yii::$app->session->remove('exam_center_on_demand_calendar_notification'); ?>
<?php endif;?>