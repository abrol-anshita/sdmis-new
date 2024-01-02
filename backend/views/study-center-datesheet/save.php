<?php
$this->title = (isset($model->id) && $model->id > 0) ? "Edit Subject Expert" : "Create Subject Expert";
$this->registerJs("SubjectExpertController.createUpdate()");
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?> 
    </div>
    <div class="fullwidth">
        <a class="btn btn-info pull-right small text-white" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
    </div>   
    <div class="clearfix"></div>
    <div class="has-margin-top-20">       
        <div class="adm-basicBlock white adm-u-pad20_25">
            <section class="adm-c-tableGrid__container">          
                <?= $this->render('partials/_form.php', ['model' => $model, 'profile' => (isset($profile) ? $profile : FALSE)]) ?>
            </section>
        </div>
    </div>
</div>