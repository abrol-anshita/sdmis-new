<?php
$this->title = 'Student Manager';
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
                'url' => 'nepia/maker',
                'actionUrl' => 'nepia/maker/view-details',
                'searchUrl' => 'nepia/maker/index',
                'exportUrl' => 'nepia/maker/download',
            ]);
            ?>
        </div>
    </section>
</div>