<?php
use \yii\helpers\Url;
$this->title = (isset($model->id) && $model->id > 0) ? "Edit TMA Details" : "Create TMA Details";
$this->params['breadcrumb'][] = ['label' => 'Dashboard / TMA Detail Manager ', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
    </div>

    <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
        <div class="adm-basicBlock white adm-u-pad20_25">
            <?= $this->render('/layouts/partials/flash-message.php') ?>
            <?= $this->render('partials/_form.php',['model' => $model]) ?>
        </div>
    </div>
</div>