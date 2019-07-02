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
                'url' => 'modules/toc-manager',
                'actionUrl' => 'modules/toc-manager/view-details',
                'searchUrl' => 'modules/toc-manager/index',
                'exportUrl' => 'modules/toc-manager/download',
            ]);
            ?>
        </div>
    </section>
</div>