<?php

use yii\grid\GridView;

$this->title = 'Queued Result';

$guid = $resultStats['guid'];
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->registerJs('ResultController.summary();');
?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('@frontend/views/layouts/partials/flash-message.php') ?>
                    <div class="fullwidth ">
                        <a class="button blue pull-right small" href="<?= \yii\helpers\Url::toRoute(['process/index'])?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
                    </div> 
                    <div class="clearfix"></div>
                    <section class="widget__wrapper has-margin-top-20">
                        
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex: none;">Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                 <?= $this->render('partials/_search-form.php', ['model' => $searchModel, 'resultStats' => $resultStats]); ?>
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
                                            if($model->is_processed == result\models\ResultBasket::IS_PROCESSED_FAILED) {
                                                return "<span class='badge badge-danger'><span class='Failed'>Failed</span></span>";
                                            }
                                            if($model->is_processed == result\models\ResultBasket::IS_READY_TO_PROCESS) {
                                                return "<span class='badge badge-warning'><span class='Queued'>Queued</span></span>";
                                            }
                                            if($model->is_processed == result\models\ResultBasket::IS_PROCESSED) {
                                                return "<span class='badge badge-success'><span class='Success'>Success</span></span>";
                                            }
                                            if($model->is_processed == result\models\ResultBasket::RETRY_IS_PROCESSED_FAILED) {
                                                return "<span class='badge badge-warning'><span class='Success retryPending' data-id='$model->id'>Retry Pending</span></span>";
                                            }
                                            if($model->is_processed == result\models\ResultBasket::IS_NOT_PROCESS) {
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
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{view}',
                                        'buttons' => [
                                            'view' => function ($url, $model, $key) use($guid) {
                                        
                                                return \yii\bootstrap\Html::a('<i class="fa fa-eye"></i>', yii\helpers\Url::toRoute(['process/view', 'id' => $model->id, 'guid' => $guid]), [
                                                    'title' => Yii::t('yii', 'view'),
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