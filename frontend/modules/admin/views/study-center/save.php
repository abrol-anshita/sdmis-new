<?php
$this->title = (isset($model->id) && $model->id > 0) ? "Update Study Center" : "Create Study Center";
$this->registerJs('StudyCenterController.summary();');
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <?= $this->render('partials/_form.php',['model' => $model]) ?>
                </section>
            </div>
        </div>
    </div>
</div>

