<?php

use common\models\OtherTransaction;
use yii\grid\GridView;
   use yii\helpers\Html;
   use yii\helpers\Url;
   $this->title = 'Other Transaction Summary';
   $noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
   $referenceTypes = \common\models\OtherFee::getReferenceTypeDropdown();
   
   $this->params['breadcrumb'][] = ['label' => 'Dashboard ', 'url' => Url::toRoute(['home/index'])];
   $this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
   $this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

   $this->registerJs('TransactionController.summary();');
   
   ?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
    <div class="adm-c-mainContainer">
      <div class="adm-c-alert__customized"> <?= $this->render('/layouts/partials/flash-message.php') ?> 
      </div>
         <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                    <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
               </div>
                <div class="adm-c-tableGrid__container">
                    <div class="table__structure table__structure-scrollable">
                        <?php
                          $gridView = GridView::begin([
                              'tableOptions' => [
                             'class' => 'table'
                              ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class=''>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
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
                                                        'attribute' => 'reference_type',
                                                        'label' => 'Reference Type',
                                                        'filter' => false,
                                                        'sortLinkOptions' => ['class' => 'sort'],
                                                        'value' => function ($model)  use($referenceTypes){
                                                            return !empty($referenceTypes[$model->reference_type]) ? $referenceTypes[$model->reference_type] : '';
                                                        }
                                                        
                                                    ],
                                                    [
                                                        'attribute' => 'reference_id',
                                                        'label' => 'Study Center',
                                                        'filter' => false,
                                                        'sortLinkOptions' => ['class' => 'sort'],
                                                        'value' => function ($model) {
                                                            return \common\models\StudyCenter::getCode($model->reference_id);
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
                                                        'attribute' => 'amount',
                                                        'filter' => false,
                                                        'sortLinkOptions' => ['class' => 'sort']
                                                    ],
                                                    [
                                                        'header' => 'Action',
                                                        'class' => 'yii\grid\ActionColumn',
                                                        'template' => '{print}{update}',
                                                        'buttons' => [
                                                            'print' => function ($url, $model, $key) {
                                                                return Html::a('<i class="fa fa-print"></i>', yii\helpers\Url::toRoute(['payment/payment-receipt', 'transactionId' => $model->id]), [
                                                                    'title' => Yii::t('yii', 'Receipt'),
                                                                    'class' => 'update',
                                                                    'target' => '_blank'
                                                                ]);
                                                            },
                                                            'update' => function ($url, $model, $key) {
                                                            return Html::a('<i class="fa fa-undo"></i>', 'javascript:void(0);', [
                                                                            'title' => Yii::t('yii', 'Check Payment'),
                                                                            'data-url' => Url::toRoute(['other-transaction/check-status']),
                                                                            'class' => 'view checkOtherTransactionStatus',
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
                                                            'class' => 'scrolling__element'
                                                        ],
                                                        'visibleButtons' => [
                                                            'update' => function ($model) {
                                                                return ($model->status == OtherTransaction::TYPE_STATUS_FAILED || $model->status == OtherTransaction::TYPE_STATUS_FOR_CREATED);
                                                            },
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