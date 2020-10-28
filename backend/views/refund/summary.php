<?php
use yii\helpers\Html;
use yii\grid\GridView;
use common\models\TransactionRefund;
use common\models\Transaction;

$this->title = 'Transaction Refund Summary';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$this->registerJs("TransactionController.summary()");
?>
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
                                    <div class="section-head--title"><?= $this->title ?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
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
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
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
                                                'attribute' => 'transaction_id',
                                                'label' => 'Transaction No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return $model->transaction->transaction_id;
                                                }
                                            ],
                                            [
                                                'attribute' => 'gateway_id',
                                                'label' => 'Gateway Id',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return $model->transaction->gateway_id;
                                                }
                                            ],
                                            [
                                                'attribute' => 'amount',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort']
                                            ],
                                            [
                                                'attribute' => 'student_id',
                                                'label' => 'Student Name',
                                                'filter' => false,
                                                'format' => 'raw',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()){
                                                        return '<a href="'.yii\helpers\Url::toRoute(['/student/view-details', 'guid' => $model->transaction->student->guid]).'" class="link-blue" target="_blank">'.strtoupper($model->transaction->student->name).'</a>';
                                                    }
                                                    return $model->transaction->student->name;
                                                }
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
                                                'attribute' => 'student_id',
                                                'label' => 'Student Name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->transaction->student->name;
                                                }
                                            ],
                                            [
                                                'attribute' => 'type',
                                                'label' => 'Bank Name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->transaction->type;
                                                }
                                            ],
                                            [
                                                'attribute' => 'is_consumed',
                                                'label' => 'Is Consumed',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty(Transaction::getIsconsumedStatus()[$model->transaction->is_consumed]) ? Transaction::getIsconsumedStatus()[$model->transaction->is_consumed] : '';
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
    </section>
</div>
<?=
$this->render('partials/_process-modal.php', [
    'model' => $processRefundForm
]);
?>