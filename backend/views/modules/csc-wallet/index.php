<?php

use yii\helpers\Html;
use \yii\helpers\Url;

$this->title = 'MIS CSC Wallet Manager';
$this->params['breadcrumbs'][] = ['label' => 'MIS CSC Wallet'];
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->registerJs('CscWalletController.summary();');
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="clearfix"></div>
    <!-- Begin calendar view -->
    <div class="is__calendar examcenter">
        <div class="row has-margin-bottom-20">
            <form action="<?= \yii\helpers\Url::toRoute(['modules/csc-wallet/index']) ?>">
                <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2">
                <div class="col-md-4 col-sm-6 ">
                    <input type="hidden" name="csv" value="1" />
                    <input type="text" name="start" value="" class=" start__date cop-form--container-field fs14__regular adm-u-fieldHeight48" required="required" placeholder="FROM DATE" />
                </div>
                <div class="col-md-4 col-sm-6 ">
                    <input type="text" name="end" value="" class="end__date cop-form--container-field fs14__regular adm-u-fieldHeight48" required="required" placeholder="TO DATE" />
                </div>
                <div class="col-md-4 col-sm-6 ">
                    <button type="submit" class="btn theme-button adm-u-pad15_22 text-light mb-1">Search</button>
                </div>
                </div>
            </form>
        </div>
    </div>
    <!-- End calendar view -->
</div> 
