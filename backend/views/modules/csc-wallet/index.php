<?php

use yii\helpers\Html;
use \yii\helpers\Url;

$this->title = 'MIS CSC Wallet Manager';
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
                            <form action="<?= \yii\helpers\Url::toRoute(['modules/csc-wallet/index']) ?>">
                                <div class="col-md-4 col-sm-6 ">
                                    <input type="hidden" name="csv" value="1" />
                                    <input type="text" name="start" value="" class="start__date" required="required" placeholder="FROM DATE" />
                                </div>
                                <div class="col-md-4 col-sm-6 ">
                                    <input type="text" name="end" value="" class="end__date" required="required" placeholder="TO DATE" />
                                </div>
                                <div class="col-md-4 col-sm-6 ">
                                    <button type="submit" class="button blue small">Search</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- End calendar view -->
                </div> 
            </div>
        </div>
    </section>
</div>