<?php
$this->title = 'Approved Student Manager';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <?=
            $this->render('/common/student/index.php', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'title' => $this->title,
                'url' => 'ondemand/maker',
                'actionUrl' => 'ondemand/checker/view-details',
                'searchUrl' => 'ondemand/checker/approved',
                'exportUrl' => 'ondemand/checker/download',
            ]);
            ?>
        </div>
    </section>
</div>