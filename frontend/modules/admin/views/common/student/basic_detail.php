<?php
$this->title = "Update Basic Detail";
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-xs-12">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <?=  $this->render('partials/_edit-basic-detail.php', [
                    'model' => $model,
                    'saved' => $saved,
                    'backUrl' => $backUrl
                    ]); ?>
                </section>
            </div>
        </div>
    </div>
</div>
