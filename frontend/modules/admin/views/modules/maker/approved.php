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
                'type' => $type,
                'role' => $role,
                'title' => $this->title,
                'actionUrl' => 'modules/maker/view-details',
                'searchUrl' => 'modules/maker/index'
            ]);
            ?>
        </div>
    </section>
</div>