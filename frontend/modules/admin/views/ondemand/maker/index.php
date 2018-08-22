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
                'actionUrl' => 'ondemand/maker/view-details',
                'searchUrl' => 'ondemand/maker/index',
                'exportUrl' => 'ondemand/maker/download',
            ]);
            ?>
        </div>
    </section>
</div>