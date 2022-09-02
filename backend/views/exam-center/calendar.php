<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;


$this->title = 'Create Calender';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Exam Centre', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->registerJs('ExamCenterController.summary()');
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>



<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <?= $this->render('partials/_calendar_form.php',['model' => $model, 'examCenterModel' => $examCenterModel]) ?>
        </div>
    </div>
</div>