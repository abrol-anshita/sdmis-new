<?php

use yii\helpers\Html;
use \yii\helpers\Url;

$this->title = 'Process Refund';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->registerJs('CscWalletController.summary();');
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="clearfix"></div>
                    <!-- Begin calendar view -->
                    <div class="is__calendar examcenter">
                        <div class="row has-margin-bottom-20">
                            <?= $this->render('partials/_process-refund-form.php', [
                                'model' => $model
                            ]) ?>
                        </div>
                    </div>
                    <!-- End calendar view -->
                </div> 
            </div>
        </div>
    </section>
</div>