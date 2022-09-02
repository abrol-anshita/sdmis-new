<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Calendar';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Exam Centre', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

$this->registerJs('AdminExamCenterController.summary()');
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer exam--center-block" data-guid="<?= $examCenterModel['guid']?>">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="col-md-12 col-xs-12">
                <div class="form-group">
                    <div class="grouping equal-button grouping__leftAligned">
                        <a href="<?= \yii\helpers\Url::toRoute(['exam-center/create-calendar', 'guid' => $examCenterModel['guid']]) ?>" class="btn theme-button adm-u-pad15_22 text-light">Create Calendar</a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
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