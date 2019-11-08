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
                'url' => 'modules/admission-verifier',
                'actionUrl' => 'modules/admission-approver/view-details',
                'searchUrl' => 'modules/admission-approver/approved',
                'exportUrl' => 'modules/admission-approver/download',
            ]);
            ?>
        </div>
    </section>
</div>