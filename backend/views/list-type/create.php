<?php
use \yii\helpers\Url;
$this->title = ($model->id > 0)? "Update List" : "Create List";
$this->params['breadcrumb'][] = ['label' => 'Dashboard / List type', 'url' => Url::toRoute(['location/add-country'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
      <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
     <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-basicBlock white adm-u-pad20_25">
         <?= $this->render('partials/_form.php',['model' => $model]) ?>
        </div>
        </div>
    </div>
 </div>
