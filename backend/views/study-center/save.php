<?php
use yii\helpers\Url;
$this->title = (isset($model->id) && $model->id > 0) ? "Update Study Center" : "Create Study Center";
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Study Center / Summary ', 'url' => Url::toRoute(['study-center/view'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
   <!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
      <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
               <?= $this->render('partials/_form.php',['model' => $model]) ?>
            </div>
        </div>
    </div>
</div>


