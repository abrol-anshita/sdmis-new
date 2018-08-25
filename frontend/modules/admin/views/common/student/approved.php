<?php
$this->title = 'Approved Student Manager';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <?=
            $this->render('index.php', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'title' => $this->title,
                'actionUrl' => 'student/view-details',
                'searchUrl' => 'student/approved'
            ]);
            ?>
        </div>
    </section>
</div>