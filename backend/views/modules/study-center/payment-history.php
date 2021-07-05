<?php

use yii\grid\GridView;
use \yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Payment History';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
Yii::$app->session->set('backUrl', Url::current([], TRUE));
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
        <div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
        <section class="widget__wrapper">
            <div class="table__structure table__structure-scrollable">
                <div class="table__structure__head">
                    <div class="section-head">
                        <div class="section-head--title">Payment History</div>
                        <div class="section-head__optionSets">
                            <div class="section-head__optionSets--filter"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                            
                        </div>
                    </div>
                    <?= $this->render('partials/_payment-history-search-form.php', ['model' => $searchModel, 'url' => isset($searchUrl) ? $searchUrl : '']) ?>
                </div>
                <?php
               
                $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                            'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                            'emptyTextOptions' => ['class' => 'empty text-center'],
                            'pager' => [
                                'prevPageLabel' => 'Previous',
                                'nextPageLabel' => 'Next',
                                'firstPageLabel' => '<<',
                                'lastPageLabel' => '>>',
                            ],
                          
                            'columns' => [
                                [
                                    'class' => 'yii\grid\SerialColumn',
                                    
                                ],
                                
                                [
                                    'attribute' => 'transaction_id',
                                    'label' => 'Transaction Id',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'attribute' => 'created_on',
                                    'label' => 'Date',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return \components\Helper::convertNetworkTimeZone($model->created_on, 'd F Y', Yii::$app->timeZone, 'UTC');
                                    }
                                ],
                                
                                [
                                    'attribute' => 'module',
                                    'label' => 'Module',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return isset($model->otherFee->module) ? $model->otherFee->module : '';
                                    }
                                ],
                               
                                [
                                    'attribute' => 'status',
                                    'label' => 'Status',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'attribute' => 'amount',
                                    'label' => 'Amount',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'header' => 'Action',
                                    'class' => 'yii\grid\ActionColumn',
                                    'visibleButtons'=>[
                                        
                                    ],
                                    'template' => '<div class="dropdown scrolling__element--dropdown">'
                                    . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>'
                                    . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                    . '{view}{print}'
                                    . '</ul>'
                                    . '</div>',
                                    'buttons' => [
                                        
                                        'view' => function ($url, $model, $key) {
                                            return '<li><a href="' . yii\helpers\Url::toRoute(['view-payment-history-details', 'transactionId' => $model->id]) . '" target ="_blank"><i class="icon fa fa-eye"></i> View Details</a></li>';
                                        },

                                        'print' => function ($url, $model, $key) {
                                            return '<li><a href="' . yii\helpers\Url::toRoute(['payment-receipt', 'transactionId' => $model->id]) . '" target ="_blank"><i class="icon fa fa-print"></i>Print Receipt</a></li>';
                                        },
                                        
                                        
                                    ],
                                    'headerOptions' => [
                                        'width' => '15%',
                                        'class' => 'scrolling__element head'
                                    ],
                                    'contentOptions' => [
                                        'class' => 'scrolling__element no-padding'
                                    ]
                                ],       
                             
                                
                            ],
                ]);

                $gridView->end();
                ?>
            </div>
        </section>
    </div>
</div>
        </div>
    </section>
</div>