<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;

$this->title = 'Upload Secondary';


$this->params['breadcrumb'][] = ['label' => 'Dashboard / Existing student', 'url' => Url::toRoute(['home/index'])];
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
            
                <section class="adm-c-tableGrid__wrapper__head">
                    <div class="adm-c-tableGrid__container">
                        <div class="adm-basicBlock white adm-u-pad20_25">
                            <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]) ?>

    <?= $form->field($model, 'imageFiles[]')->fileInput(['multiple' => true, 'accept' => 'image/*']) ?>
    </div>
    <div class="adm-u-flexed adm-u-justify-start cmt-20">
        <button class='btn btn-primary adm-u-pad10_30 theme-button mb-3'>Submit</button>
    </div>
        <?php ActiveForm::end() ?>
                        </div>
                    </div>
                </section>                
            </div>
        </div>
    </div>             
                        
