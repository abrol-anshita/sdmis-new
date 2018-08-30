<?php
$this->title = 'Calendar - Exam Center';


$this->registerJs('AdminExamCenterController.summary()');
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content exam--center-block" data-guid="<?= $examCenterModel['guid']?>">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <div class="clearfix"></div>
                    <!-- Begin calendar view -->
                    <div class="pull-right has-margin-bottom-20">
                        <a href="<?= \yii\helpers\Url::toRoute(['exam-center/create-calendar', 'guid' => $examCenterModel['guid']]) ?>" class="button blue small">Create Calendar</a>
                    </div>
                </div>
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="exam_center__dashboard ">
                        <?= $this->render('partials/_calendar.php', ['dates' => $dates, 'calendarDates' => $calendarDates, 'code' => $code]) ?>
                    </div>
                    <!-- End calendar view -->
                    <div class="examCenterSubjects">
                        <?= $this->render('partials/_subject-list.php', ['exams' => $todayExams, 'examCenterModel' => $examCenterModel]) ?>
                    </div>
                </div> 
            </div>
        </div>
    </section>
</div>