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
                'type' => $type,
                'role' => $role,
                'title' => $this->title,
                'actionUrl' => 'ondemand/checker/view-details',
                'searchUrl' => 'ondemand/checker/index',
                'exportUrl' => 'ondemand/checker/download',
            ]);
            ?>
        </div>
    </section>
</div>