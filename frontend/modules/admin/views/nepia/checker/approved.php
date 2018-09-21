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
                'actionUrl' => 'nepia/checker/view-details',
                'searchUrl' => 'nepia/checker/approved',
                'exportUrl' => 'nepia/checker/download',
            ]);
            ?>
        </div>
    </section>
</div>