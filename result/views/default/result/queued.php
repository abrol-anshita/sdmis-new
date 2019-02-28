<?php

use yii\grid\GridView;

$this->title = 'Queued Result';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('@frontend/views/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="table__structure">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex: none;">Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                 <?= $this->render('partials/_search-form.php', ['model' => $searchModel]); ?>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                
                                'columns' => [
                                    ['class' => 'yii\grid\SerialColumn'],
                                    [
                                        'attribute' => 'olroll',
                                        'label' => 'ENROLL',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'name',
                                        'label' => 'NAME',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'is_processed',
                                        'label' => 'PROCESSED',
                                        'format' => 'raw',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if($model->is_processed == common\models\ResultBasket::IS_PROCESSED_FAILED) {
                                                return "<span class='badge badge-danger'><span class='Failed'>Failed</span></span>";
                                            }
                                            if($model->is_processed == common\models\ResultBasket::IS_READY_TO_PROCESS) {
                                                return "<span class='badge badge-warning'><span class='Queued'>Queued</span></span>";
                                            }
                                            if($model->is_processed == common\models\ResultBasket::IS_PROCESSED) {
                                                return "<span class='badge badge-success'><span class='Success'>Success</span></span>";
                                            }
                                            if($model->is_processed == common\models\ResultBasket::IS_NOT_PROCESS) {
                                                return "<span class='badge badge-info'><span class='Pending'>Pending</span></span>";
                                            }
                                        }
                                    ],
                                    [
                                        'attribute' => 'pros_error',
                                        'label' => 'ERROR',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    
//                                    [
//                                        'header' => 'Action',
//                                        'class' => 'yii\grid\ActionColumn',
//                                        'template' => '{delete}',
//                                        'buttons' => [
//                                            'delete' => function ($url, $model, $key) {
//                                                return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['result/delete', 'guid' => $model->guid]), [
//                                                    'title' => Yii::t('yii', 'Delete'),
//                                                    'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
//                                                    'data-method' => 'post',
//                                                    'data-pjax' => '0',
//                                                    'class' => 'delete'
//                                                ]);
//                                            },
//                                        ],
//                                        'headerOptions' => [
//                                            'width' => '15%',
//                                            'class' => 'scrolling__element head'
//                                        ],
//                                        'contentOptions' => [
//                                            'class' => 'scrolling__element'
//                                        ]
//                                    ],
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