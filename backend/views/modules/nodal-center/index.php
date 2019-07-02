<?php
$this->title = 'Student Manager';
$this->registerJs('MpddController.summary();');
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
                'url' => 'modules/mpdd',
                'actionUrl' => 'modules/nodal-center/view-details',
                'searchUrl' => 'modules/nodal-center/study-material-dispatch',
                'isNodal' => TRUE
            ]);
            ?>
        </div>
    </section>
</div>
<div id="ShowModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="ShowModal"></div>