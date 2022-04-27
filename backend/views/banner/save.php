<?php
use yii\helpers\Html;
//$this->title = (isset($model->guid) && $model->id > 0) ? "Update Banner" : "Add Banner";
$this->title = 'Add Banner';
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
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