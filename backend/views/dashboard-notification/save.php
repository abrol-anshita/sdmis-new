<?php

use \yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$label = "Dashboard Notification";
$url =  Url::toRoute(['/dashboard-notification/index']);


$title = (isset($model->guid) && !empty($model->guid)) ? 'Update' : 'Create';
$this->title = $title;

$this->params['breadcrumb'][] = ['label' => 'Dashboard ', 'url' => Url::toRoute(['/home/index'])];
$this->params['breadcrumb'][] = ['label' => $label, 'url' =>$url];
$this->params['breadcrumb'][] = ['label' => $title, 'class' => 'active'];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
        <div class="adm-basicBlock white adm-u-pad20_25">
           
            <?= $this->render('partials/_form.php',['model' => $model]) ?>
                
         </div>
    </div>
</div>