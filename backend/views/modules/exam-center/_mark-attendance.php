<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\ExamOnDemand;
use common\models\StudentExamAttendance;

$this->title = 'Student Attendance';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$hasExam = common\models\ExamOnDemand::checkTodayExam($examCenterCode, ['existOnly' => TRUE]);
$hasFreezed = false; //common\models\PublicExamDatesheetDetail::checkFreezedAttendance($examCenterCode);

$messageSentBtn = ''; $freezBtn = '';
$message = 'Window closed. No exam scheduled on today.';
if ($hasExam && !$hasFreezed) {
    $messageSentBtn = <<<HTML
<button class="button blue small right  submitAttendance">Save & Continue</button>
HTML;

    $publicExamFormat = Yii::$app->params['public.exam'];
    $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i', Yii::$app->timeZone, 'UTC');
    $message = "Window Running. System will allow to you mark student(s) attendance between " . $publicExamFormat['startTime']['12Format'] . " - " . $publicExamFormat['endTime']['12Format'];
    if ($networkCurrentTime < $publicExamFormat['startTime']['24Format']) {
        $message = "Window will opening soon. System will allow to you mark student(s) attendance between " . $publicExamFormat['startTime']['12Format'] . " - " . $publicExamFormat['endTime']['12Format'];
    }
    if ($networkCurrentTime > $publicExamFormat['endTime']['24Format']) {
        $message = "Window closed. System will allow to you mark student(s) attendance between " . $publicExamFormat['startTime']['12Format'] . " - " . $publicExamFormat['endTime']['12Format'];
    }
    
if(($dataProvider->getCount() ===  $dataProvider->totalCount) || ($dataProvider->pagination->pageSize * ($dataProvider->pagination->page + 1)) >=  $dataProvider->totalCount){
    $freezBtn = <<<HTML
<a class="button red small right  finalSaveAttendance">Freeze Attendance</a>
HTML;
        $messageSentBtn = <<<HTML
<button class="button blue small right  submitAttendance">Save</button>
HTML;
}
}

$this->registerJs('ExamCenterController.summary()');
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title?> <span style="color:red;margin-left: 100px; font-size: 14px;"><?= $message ?></span></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex: none; display: block">Filter <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                    <?php //echo $this->render('_search-form.php', ['model' => $searchModel, 'publicExamCenterCode' => $publicExamCenterCode]) ?>
                           
                             </div>
                            <?php
                            print Html::beginForm([yii\helpers\Url::toRoute(['/modules/exam-center/marked'])], 'POST', ['id' => 'attendanceForm']);
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='badges pull-right'><span class='bg__green badge_color__element'>Present</span><span class='bg__red badge_color__element'>Absent</span><span class='bg__orange badge_color__element'>Unfair</span></div><div class='table-responsive scrolling noFix $noDataClass'>{items}</div>\n<div class='table__bottom-section'>{summary}\n<div class='table__bottom-section--pagination'>{pager}\n</div></div><div class='clearfix'></div><div class='pull-right has-margin-right-20'>$messageSentBtn $freezBtn</div>",
                                        'dataProvider' => $dataProvider,
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'options' => ['class' =>  'pagination  cmr-10'],
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                            'linkOptions' => ['class' => 'page-link'],
                                            'linkContainerOptions' => ['class' => 'page-item']
                                        ],
                                        'rowOptions' => function ($model) {
                                            if (empty($model->attendance)) {
                                                return ['class' => ''];
                                            }
                                            elseif ($model->attendance == StudentExamAttendance::ATTENDNACE_TYPE_PRESENT) {
                                                return ['class' => 'bg__green'];
                                            }
                                            elseif ($model->attendance == StudentExamAttendance::ATTENDNACE_TYPE_ABSENT) {
                                                return ['class' => 'bg__red'];
                                            }
                                            elseif ($model->attendance == StudentExamAttendance::ATTENDNACE_TYPE_UNFAIR) {
                                                return ['class' => 'bg__orange'];
                                            }
                                        },
                                        'columns' => [
                                            [
                                                'class' => 'yii\grid\SerialColumn',
                                   
                                            ],
                                            [
                                                'attribute' => 'student_id',
                                                'header' => 'Enrollment',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return $model->student->enrollment_no;
                                                }
                                            ],
                                            [
                                                'attribute' => 'student_id',
                                                'header' => 'Student Name',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return $model->student->name;
                                                }
                                            ],
                                            [
                                                'header' => 'Present',
                                                'format' => 'raw',
                                                'contentOptions' => ['class' => 'attendace-detail'],
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return ' <label class="custom-radio pull-left">
                                                        <input class="present" id="attendancePresent'.$model->id.'" name="attendance[' . $model->id . ']" value="'.\common\models\StudentExamAttendance::ATTENDNACE_TYPE_PRESENT.'" type="radio" ' . (( $model->attendance == StudentExamAttendance::ATTENDNACE_TYPE_PRESENT || empty($model->attendance)) ? 'checked ="checked"' : '') . '>
                                                        <span for="attendancePresent'.$model->id.'"></span>
                                                    </label>';
                                                }
                                            ],
                                            [
                                                'header' => 'Absent',
                                                'format' => 'raw',
                                                'contentOptions' => ['class' => 'attendace-detail'],
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return ' <label class="custom-radio pull-left absent">
                                                        <input class="absent" id="attendanceAbsent'.$model->id.'" name="attendance[' . $model->id . ']" value="'.\common\models\StudentExamAttendance::ATTENDNACE_TYPE_ABSENT.'" type="radio" ' . (($model->attendance == StudentExamAttendance::ATTENDNACE_TYPE_ABSENT) ? 'checked ="checked"' : '') . '>
                                                        <span for="attendanceAbsent'.$model->id.'"></span>
                                                    </label>';
                                                }
                                            ],
                                            [
                                                'header' => 'Unfair',
                                                'format' => 'raw',
                                                'contentOptions' => ['class' => 'attendace-detail'],
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return ' <label class="custom-radio pull-left leave">
                                                        <input class="unfair" id="attendanceUnfair'.$model->id.'" name="attendance[' . $model->id . ']" value="'.StudentExamAttendance::ATTENDNACE_TYPE_UNFAIR.'" type="radio" ' . (($model->attendance == StudentExamAttendance::ATTENDNACE_TYPE_UNFAIR) ? 'checked ="checked"' : '') . '>
                                                        <span for="attendanceUnfair'.$model->id.'"></span>
                                                    </label>';
                                                }
                                            ],
                                        ],
                            ]);

                            $gridView->end();
                            ?>
                            <?php
                            echo Html::endForm();
                            ?>

                        </div>
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>