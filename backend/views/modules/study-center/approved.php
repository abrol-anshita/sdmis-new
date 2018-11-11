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
                'url' => 'modules/study-center',
                'actionUrl' => 'modules/study-center/view-details',
                'searchUrl' => 'modules/study-center/approved',
            ]);
            ?>
        </div>
    </section>
</div>