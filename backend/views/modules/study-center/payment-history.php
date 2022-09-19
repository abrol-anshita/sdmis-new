<?php

use yii\grid\GridView;
use \yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Payment History';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

Yii::$app->session->set('backUrl', Url::current([], TRUE));
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
    <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>

        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                    <?= $this->render('partials/_payment-history-search-form.php', ['model' => $searchModel, 'url' => isset($searchUrl) ? $searchUrl : '']) ?>
                </div>
                <div class="adm-c-tableGrid__container">
                    <div class="adm-c-tableGrid__box table-responsive">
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
        </div>
    </div>
</div>
</div>