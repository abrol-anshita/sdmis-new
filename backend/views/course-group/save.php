<?php
use yii\helpers\Html;
//$this->title = (isset($model->id) && $model->id > 0) ? "Dashboard / Masters / Course-group / Update Course Group" : "Create Course Group";
$this->title = 'Dashboard / Masters/ Course / Create Course Group';
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
<div class="adm-c-alert__customized">
</div>
    <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
        <div class="adm-basicBlock white adm-u-pad20_25">
        <?= $this->render('partials/_form.php',['model' => $model]) ?>
         <?= $this->render('/layouts/partials/flash-message.php') ?>
              
        </div>
    </div>
</div>