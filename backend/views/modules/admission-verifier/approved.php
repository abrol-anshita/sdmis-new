<?php
$this->title = 'Approved Student Manager';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <?=
            $this->render('/common/student/new-index.php', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'title' => $this->title,
                'url' => 'modules/admission-verifier',
                'actionUrl' => 'modules/admission-verifier/view-details',
                'searchUrl' => 'modules/admission-verifier/approved',
                'exportUrl' => 'modules/admission-verifier/download',
            ]);
            ?>
        </div>
    </section>
</div>