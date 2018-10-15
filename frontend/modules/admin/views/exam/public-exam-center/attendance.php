<?php
$this->title = 'Student Attendance';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <?=
            $this->render('/common/student/attendance.php', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'title' => $this->title,
                'url' => 'modules/maker',
                'actionUrl' => 'maker/view-details'
            ]);
            ?>
        </div>
    </section>
</div>