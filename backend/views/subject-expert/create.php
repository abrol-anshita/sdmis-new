<?php
$this->title = (isset($model->id) && $model->id > 0) ? "Edit Subject Expert" : "Create Subject Expert";
$this->registerJs("SubjectExpertController.createUpdate()");
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?> 
                    <div class="fullwidth">
                    <a class="btn btn-info pull-right small text-white" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
                    </div>               
                    <section class="">
                        <?= $this->render('partials/_form.php', ['model' => $model, 'profile' => (isset($profile) ? $profile : FALSE)]) ?>
                    </section>  
                <!-- End tabbing section -->
            </div>
        </div>
    </div>
</div>