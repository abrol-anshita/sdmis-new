<?php
use \yii\helpers\Url;
$this->title = (isset($model->code) && $model->code > 0) ? "Update Stream" : "Create Stream";
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Location Manager', 'url' => Url::toRoute(['location/add-country'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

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