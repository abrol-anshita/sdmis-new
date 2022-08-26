<?php
$this->title = 'Unpaid Student Manager';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="adm-c-mainContainer" >
        <div class="content-wrap">
            <?=
            $this->render('index.php', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'title' => $this->title,
                'actionUrl' => 'student/view-details',
                'searchUrl' => 'student/index'
            ]);
            ?>
        </div>
    </section>
</div>