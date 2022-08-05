<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\Transaction;

$this->title = 'Bulk Transaction Logs';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$this->registerJs("TransactionController.summary();");

$accountHead = common\models\AccountHead::getAccountHeadTitleDropdown();

$this->params['breadcrumb'][] = ['label' => 'Dashboard ', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
    <?= $this->render('/layouts/partials/flash-message.php') ?>
</div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_search-form.php', [
                                    'searchModel' => $searchModel,
                                     'export' => '/bulk-transaction/export',            
                                    ]);
                                ?>
                
                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            
                            <?php
                            $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class='summary'>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                            'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                            'emptyTextOptions' => ['class' => 'empty text-center'],
                            'pager' => [
                                'options' => ['class' =>  'pagination  cmr-10'],
                                'prevPageLabel' => 'Previous',
                                'nextPageLabel' => 'Next',
                                'linkOptions' => ['class' => 'page-link'],
                                'linkContainerOptions' => ['class' => 'page-item']
                            ],
                            'columns' => [
                                [
                                    'attribute' => 'transaction_id',
                                    'label' => 'Transaction ID',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model) {
                                        if ($model->transaction_id != null) {
                                            return $model->transaction_id;
                                        } else {
                                            return '';
                                        }
                                    }
                                ],
                                [
                                    'attribute' => 'gateway_id',
                                    'label' => 'Gateway ID',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model) {
                                        if ($model->gateway_id != null) {
                                            return $model->gateway_id;
                                        } else {
                                            return '';
                                        }
                                    }
                                ],
                                [
                                    'attribute' => 'status',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
//                                [
//                                    'attribute' => 'student_id',
//                                    'label' => 'Student',
//                                    'filter' => false,
//                                    'sortLinkOptions' => ['class' => 'sort'],
//                                    'value' => function($model) {
//                                return strtoupper($model->student->name);
//                            }
//                                ],
//                                [
//                                    'attribute' => 'student_fee_id',
//                                    'label' => 'Account Head',
//                                    'filter' => false,
//                                    'sortLinkOptions' => ['class' => 'sort'],
//                                    'value' => function($model) {
//                                if ($model->studentFee->accountHead->title != null) {
//                                    return $model->studentFee->accountHead->title;
//                                } else {
//                                    return '';
//                                }
//                            }
//                                ],
                                [
                                    'attribute' => 'created_on',
                                    'label' => 'Transaction Date',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model) {
                                        return date('d-m-Y H:i:s', $model->created_on);
                                    }
                                ],
                                [
                                    'attribute' => 'type',
                                    'label' => 'Type',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model) {
                                        return $model->type;
                                    }
                                ],
                                [
                                    'attribute' => 'bank_type',
                                    'label' => 'Bank Type',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model) {
                                    if ($model->bank_type != null) {
                                            return $model->bank_type;
                                        } else {
                                            return '';
                                        }
                                    }
                                ],
                                [
                                    'attribute' => 'amount',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'header' => 'Action',
                                    'class' => 'yii\grid\ActionColumn',
                                    'template' => '{view} {transaction}',
                                    'buttons' => [
                                        'view' => function ($url, $model, $key) {
                                            return Html::a('<i class="far fa-eye"></i>', Url::toRoute(['view-details', 'id' => $model->id]), [
                                                            'title' => Yii::t('yii', 'View Details'),
                                                            'data-pjax' => '0',
                                                            'class' => 'update'
                                                ]);
                                            },
                                        'transaction' => function ($url, $model, $key) {
                                            return Html::a('<i class="fa fa-undo"></i>', 'javascript:void(0);', [
                                                            'title' => Yii::t('yii', 'Check Payment'),
                                                            'data-url' => Url::toRoute(['bulk-transaction/scheduler']),
                                                            'class' => 'view bulkScheduler',
                                                            'data-id' => $model->id,
                                                            'type' => 'POST',
                                                ]);
                                            },
                                            ],
                                            'headerOptions' => [
                                                'width' => '15%',
                                                'class' => 'scrolling__element head'
                                            ],
                                            'contentOptions' => [
                                                'class' => 'scrolling__element no-dropdown p-0'
                                            ],
                                            'visibleButtons' => [
                                                'transaction' => function ($model) {
                                                    return ($model->status == Transaction::TYPE_STATUS_FAILED || $model->status == Transaction::TYPE_STATUS_FOR_CREATED);
                                                },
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
                  
    <div id="viewTransactionModal" class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="viewTransactionModal"></div>
</div>