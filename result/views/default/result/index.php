<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Result Analytics';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('@frontend/views/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex: none;">Search <i class="icon fa fa-angle-down"></i></div>
<!--                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['academic-year/save']) ?>"><i class="fa fa-plus"></i> New</a>
                                        </div>-->
                                    </div>
                                </div>
                                 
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
                                    [
                                        'class' => 'yii\grid\SerialColumn',
                                        'contentOptions' => function($model) {
                                            return [
                                                 'class' => $model->exam_type == common\models\ResultStats::EXAM_TYPE_PUBLIC ? 'course-secondary' : 'course-senior-secondary',
                                             ];
                                         }
                                    ],
                                    [
                                        'attribute' => 'file_name',
                                        'filter' => false,
                                        'format' => 'raw',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                         return \yii\bootstrap\Html::a($model->file_name, yii\helpers\Url::toRoute(['result/queued', 'guid' => $model->guid]), ['class' => 'link-blue']);
                                        }
                                    ],
                                   
                                    [
                                        'label' => 'Status',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'total',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'success',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'processed',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'failed',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'created_at',
                                        'label' => 'Date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return \components\Helper::convertNetworkTimeZone($model->created_on, 'd M Y', Yii::$app->timeZone, 'UTC');
                                        }
                                    ],
                                    [
                                        'attribute' => 'created_at',
                                        'label' => 'Time',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return \components\Helper::convertNetworkTimeZone($model->created_on, 'h:i A', Yii::$app->timeZone, 'UTC');
                                        }
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{delete}',
                                        'buttons' => [
                                            'delete' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['result/delete', 'guid' => $model->guid]), [
                                                    'title' => Yii::t('yii', 'Delete'),
                                                    'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
                                                    'data-method' => 'post',
                                                    'data-pjax' => '0',
                                                    'class' => 'delete'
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