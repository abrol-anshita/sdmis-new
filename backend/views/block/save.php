<?php
$this->title = (isset($model->code) && $model->code > 0) ? "Update Block" : "Create Block";
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
</div>
        <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
            <div class="adm-basicBlock white adm-u-pad20">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <?= $this->render('partials/_form.php',['model' => $model]) ?>
            </div>
         </div>
    </div>