<?php
use \yii\helpers\Url;
$this->title = "Map Practical Center";
$this->registerJs('RegionalController.summary();');

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['modules/exam-center/map-practical-centre'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_map-practical-centre-form.php',['model' => $model]) ?>
            </div>
        </div>
    </div>
</div>