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
                'url' => 'modules/maker',
                'actionUrl' => 'modules/maker/view-details',
                'searchUrl' => 'modules/maker/approved',
                'exportUrl' => 'modules/maker/download',
            ]);
            ?>
        </div>
    </section>
</div>