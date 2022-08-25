<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = (isset($model->code) && $model->code > 0) ? "Update Exam Center" : "Create Exam Center";
$this->registerJs('AdminExamCenterController.summary()');
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Exam Center Practical', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
    <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>  
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
               
                <section class="adm-basicBlock white adm-u-pad20_25">
                    <?= $this->render('partials/_form.php',['model' => $model]) ?>
                </section>
            </div>
        </div>
    
</div>