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
                'url' => 'modules/verifier',
                'actionUrl' => 'modules/verifier/view-details',
                'searchUrl' => 'modules/verifier/approved',
                'exportUrl' => 'modules/verifier/download',
            ]);
            ?>
        </div>
    </section>
</div>