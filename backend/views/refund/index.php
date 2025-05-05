<?php
use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Transaction;
use common\models\AccountHead;
use \yii\helpers\Url;
$accountHeads = AccountHead::getAccountHeadDropdown();

$this->title = 'Transaction Summary';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$this->registerJs("TransactionController.summary()");

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Refund Manager ', 'url' => Url::toRoute(['home/index'])];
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
                        <div class="table__structure">
                            <div class="table__structure__head">
                                <?= $this->render('partials/_search-form.php', ['model' => $searchModel, 'initiate' => true, 'export' => '/refund/export-transaction']) ?>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class=''>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                                      'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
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
                                                'attribute' => 'transaction_id',
                                                'label' => 'Transaction No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'gateway_id',
                                                'label' => 'Gateway Id',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'student_id',
                                                'label' => 'Student Name',
                                                'filter' => false,
                                                'format' => 'raw',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminViewRole()){
                                                        return '<a href="'.yii\helpers\Url::toRoute(['/student/view-details', 'guid' => $model->student->guid]).'" class="link-blue" target="_blank">'.strtoupper($model->student->name).'</a>';
                                                    }
                                                    return $model->student->name;
                                                }
                                            ],
                                            [
                                                'attribute' => 'student_fee_id',
                                                'label' => 'Account Head',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model) use($accountHeads){
                                                    return !empty($accountHeads[$model->studentFees->account_head]) ? $accountHeads[$model->studentFees->account_head] : '';
                                                }
                                            ],
                                            [
                                                'attribute' => 'type',
                                                'label' => 'Bank Name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'status',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort']
                                            ],
                                            [
                                                'attribute' => 'is_consumed',
                                                'label' => 'Is Consumed',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    if (in_array($model->is_consumed, [Transaction::IS_CONSUMED_YES, Transaction::IS_CONSUMED_NO])) {
                                                        return Html::dropDownList('is_consumed', $model->is_consumed, [Transaction::IS_CONSUMED_YES => 'Yes', Transaction::IS_CONSUMED_NO => 'No'], [
                                                                    'class' => 'isConsumed form-control',
                                                                    'studentId' => $model->student_id,
                                                                    'id' => $model->id,
                                                                    'data' => [
                                                                        'transaction_id' => $model->id
                                                                    ]
                                                        ]);
                                                    }
                                                    else {
                                                        return !empty(Transaction::getIsconsumedStatus()[$model->is_consumed]) ? Transaction::getIsconsumedStatus()[$model->is_consumed] : '';
                                                    }
                                                }
                                            ],
                                            [
                                                'attribute' => 'amount',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort']
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'visibleButtons' => [
                                                    'initiate' => true
                                                ],
                                                'template' => '{initiate}{view}{schedule}',
                                                'buttons' => [
                                                    'initiate' => function ($url, $model, $key) {
                                                        if($model->status == Transaction::TYPE_STATUS_PAID && in_array($model->is_consumed, [Transaction::IS_CONSUMED_NO])){
                                                            return Html::a('<i class="fa fa-reply"></i>',  'javascript:void(0);', [
                                                                        'title' => Yii::t('yii', 'Initiate Refund'),
                                                                        'class' => 'update initiate-refund',
                                                                        'transactionId' => $model->id
                                                            ]);
                                                        }
                                                    },
                                                    'view' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-eye"></i>',  ['view', 'guid' => Yii::$app->security->hashData($model->id, Yii::$app->params['hashKey'])], [
                                                                    'title' => Yii::t('yii', 'View Details'),
                                                                    'class' => 'update'
                                                        ]);
                                                    },
                                                    'schedule' => function ($url, $model, $key) {
                                                        if(in_array($model->status, [Transaction::TYPE_STATUS_FAILED, Transaction::TYPE_STATUS_PENDING, Transaction::TYPE_STATUS_FOR_CREATED])){
                                                            return Html::a('<i class="fa fa-clock-o"></i>', yii\helpers\Url::toRoute(['refund/schedule', 'guid' => Yii::$app->security->hashData($model->id, Yii::$app->params['hashKey'])]), [
                                                                'title' => Yii::t('yii', 'Schedule'),
                                                                'data-confirm' => Yii::t('yii', 'Are you sure to schedule this transaction?'),
                                                                'data-method' => 'post',
                                                                'data-pjax' => '0',
                                                                'class' => 'delete'
                                                            ]);
                                                        }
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
$this->render('partials/_initiation-modal.php', [
    'model' => $processRefundForm
]);
?>