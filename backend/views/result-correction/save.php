<?php
use \yii\helpers\Url;

$label = "Result Correction";
$url =  Url::toRoute(['/result-correction/index']);
$title = (isset($model->guid) && $model->id > 0) ? "Update Result Correction" : "Add Result Correction";
$this->title = $title;
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['/home/index'])];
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
