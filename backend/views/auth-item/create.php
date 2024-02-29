

 <?php

use \yii\helpers\Url;
use yii\widgets\LinkPager;

$title = (isset($model->id) && $model->id > 0) ? 'Update' : 'Create';
$this->title = $title;

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Users', 'url' => Url::toRoute(['/home/index'])];
$this->params['breadcrumb'][] = ['label' => 'User Role', 'url' => Url::toRoute(['/auth-item/index'])];
$this->params['breadcrumb'][] = ['label' => $title, 'class' => 'active'];
// $this->params['breadcrumbMenu'][] = ['label' => 'Permissions', 'icon' => 'fa fa-cog', 'url' => Url::toRoute(['/user/permission', 'guid' => $model->guid])];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
 <?= \backend\widgets\alert\AlertWidget::widget() ?>
 <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
     
 <?php if(!empty($records)): ?>   
 <?= $this->render('partials/_form.php', ['model' => $model,'records' => $records,
            'pages' => $pages]); ?>
<?php else: ?>
      <?= $this->render('partials/_form.php', ['model' => $model]); ?>
<?php endif; ?>    
 </div>
</div>