<?php
$this->title = 'Examiner - Dashboard';

$this->registerJs('ExaminerController.pagination();');
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <div class="clearfix"></div>
                    <div class="examinerDashboard">
                        <?= $this->render('partials/_calendar', ['dateList' => $dateList, 'subjects' => $subjects, 'courseSubjects' => $courseSubjects]) ?>
                    </div> 
                </div>
            </div>
    </section>
</div>