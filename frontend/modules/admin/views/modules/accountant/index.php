<?php
$this->title = 'Student Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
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
                'actionUrl' => 'modules/accountant/view-details',
                'searchUrl' => 'modules/accountant/index',
                'exportUrl' => 'modules/accountant/download',
            ]);
            ?>
        </div>
    </section>
</div>