<?php
use \yii\helpers\Url;

$label = "Stream";
$url =  Url::toRoute(['/stream/index']);
$title = (isset($model->code) && $model->code > 0) ? "Update Stream" : "Create Stream";

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Setup', 'url' => Url::toRoute(['/home/index'])];
$this->params['breadcrumb'][] = ['label' => $label, 'url' =>$url];
$this->params['breadcrumb'][] = ['label' => $title, 'class' => 'active'];
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainert">
    <div class="adm-c-alert__customized">
       <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__container">
                <div class="adm-basicBlock white adm-u-pad20_25">
                    <?= $this->render('partials/_form.php',['model' => $model]) ?>
                </div>
            </div>
        </div>
 </div>