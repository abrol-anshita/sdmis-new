<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\Transaction;

$this->title = 'Bulk Transaction Logs';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$this->registerJs("TransactionController.summary();");

$accountHead = common\models\AccountHead::getAccountHeadTitleDropdown();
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
                                    <div class="section-head--title"><?= $this->title?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;">Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-form.php', [
                                    'searchModel' => $searchModel,
                                     'export' => '/bulk-transaction/export',            
                                    ]);
                                ?>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                            'layout' => "<div class='c-table__elements c-table__elements--withborder'><div class='c-table__elements-gridinfo'><div class='grid__results'><div class='grid__results-summary'>{summary}</div><div class='grid__results-pagination'><div class='c-pagination'>{pager}</div></div></div></div></div><div class='table-responsive table-responsive-xl js-table-scrolling $noDataClass'>{items}</div>",
                            'emptyTextOptions' => ['class' => 'empty text-center'],
                            'pager' => [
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
                                            return Html::a('<i class="fa fa-eye"></i>', Url::toRoute(['view-details', 'id' => $model->id]), [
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
    </section>
    <div id="viewTransactionModal" class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="viewTransactionModal"></div>
</div>