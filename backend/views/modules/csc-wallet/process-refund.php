<?php

use yii\helpers\Html;
use \yii\helpers\Url;

$this->title = 'Process Refund';
$this->params['breadcrumbs'][] = ['label' => 'MIS CSC Wallet'];
$this->registerJs('CscWalletController.summary();');
?>
<div class="page__bar">
<div class="container">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="section">
                <h2 class="section__heading"><?= $this->title ?></h2>
            </div>
        </div>
    </div>
</div>
</div>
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