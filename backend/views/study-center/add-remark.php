<?php
use yii\helpers\Url;

$this->title = 'Add Remark';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Study Center / Summary', 'url' => Url::toRoute(['study-center/add-remark'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
        <div class="adm-basicBlock white adm-u-pad20_25">
        <?= $this->render('partials/_remark-form.php',['model' => $model]) ?>
        </div>
    </div>
</div>