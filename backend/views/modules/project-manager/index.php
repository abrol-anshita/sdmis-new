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
                'url' => 'modules/project-manager',
                'actionUrl' => 'modules/project-manager/view-details',
                'searchUrl' => 'modules/project-manager/index',
                'exportUrl' => 'modules/project-manager/download',
            ]);
            ?>
        </div>
    </section>
</div>