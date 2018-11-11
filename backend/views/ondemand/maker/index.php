<?php
$this->title = 'Student Manager';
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
                'actionUrl' => 'ondemand/maker/view-details',
                'searchUrl' => 'ondemand/maker/index',
                'exportUrl' => 'ondemand/maker/download',
            ]);
            ?>
        </div>
    </section>
</div>