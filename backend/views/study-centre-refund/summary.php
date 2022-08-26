<?php
use yii\helpers\Html;
use yii\grid\GridView;
use common\models\TransactionRefund;
use common\models\Transaction;
use yii\helpers\Url;

$this->title = 'Transaction Refund Summary';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$this->registerJs("TransactionController.processRefund()");
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Study Centre Refund Manager', 'url' => Url::toRoute(['home/index'])];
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
                  
                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <?= $this->render('partials/_search-form.php', ['model' => $searchModel, 'export' => '/refund/refund-export']) ?>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'options' => ['class' =>  'pagination  cmr-10'],
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                            'linkOptions' => ['class' => 'page-link'],
                                            'linkContainerOptions' => ['class' => 'page-item']
                                        ],
                                        'columns' => [
                                            ['class' => 'yii\grid\SerialColumn'],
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
                                                'attribute' => 'other_transaction_id',
                                                'label' => 'Transaction No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return $model->otherTransaction->transaction_id;
                                                }
                                            ],
                                            [
                                                'attribute' => 'gateway_id',
                                                'label' => 'Gateway Id',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return $model->otherTransaction->gateway_id;
                                                }
                                            ],
                                            [
                                                'attribute' => 'amount',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort']
                                            ],
                                            [
                                                'attribute' => 'refund_reference_no',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort']
                                            ],
                                            [
                                                'attribute' => 'refund_date',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return !empty($model->refund_date) ? date('d-m-Y', strtotime($model->refund_date)) : '';
                                                }
                                            ],
                                            [
                                                'attribute' => 'other_transaction_id',
                                                'label' => 'Study Centre',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return \common\models\StudyCenter::getCode($model->otherTransaction->reference_id);
                                                }
                                            ],
                                            [
                                                'attribute' => 'type',
                                                'label' => 'Bank Name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->otherTransaction->type;
                                                }
                                            ],
                                            [
                                                'attribute' => 'is_consumed',
                                                'label' => 'Is Consumed',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty(Transaction::getIsconsumedStatus()[$model->otherTransaction->is_consumed]) ? Transaction::getIsconsumedStatus()[$model->otherTransaction->is_consumed] : '';
                                                }
                                            ],
                                            [
                                                'attribute' => 'status',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return !empty(TransactionRefund::getStatus()[$model->status]) ? TransactionRefund::getStatus()[$model->status] : '';
                                                }
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'visibleButtons' => [
                                                    'refund' => true
                                                ],
                                                'template' => '{refund}{view}',
                                                'buttons' => [
                                                    'refund' => function ($url, $model, $key) {
                                                        if($model->status == TransactionRefund::STATUS_PENDING){
                                                            return Html::a('<i class="fa fa-reply"></i>',  'javascript:void(0);', [
                                                                'title' => Yii::t('yii', 'Process Refund'),
                                                                'class' => 'update process-refund',
                                                                'transactionRefundId' => $model->id
                                                            ]);
                                                        }
                                                    },
                                                    'view' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-eye"></i>',  ['view-refund', 'guid' => $model->guid], [
                                                                    'title' => Yii::t('yii', 'View Details'),
                                                                    'class' => 'update'
                                                        ]);
                                                    },
                                                ],
                                                'headerOptions' => [
                                                    'width' => '15%',
                                                    'class' => 'scrolling__element head'
                                                ],
                                                'contentOptions' => [
                                                    'class' => 'scrolling__element'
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
   
</div>
<?=
$this->render('partials/_process-modal.php', [
    'model' => $processRefundForm
]);
?>