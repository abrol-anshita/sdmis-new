<?php

use yii\grid\GridView;

$this->title = 'Transaction Summary';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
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
                                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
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
                                                'attribute' => 'transaction_id',
                                                'label' => 'Transaction No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'student_id',
                                                'label' => 'Student Name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->student->name;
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
//                                            [
//                                                'header' => 'Action',
//                                                'class' => 'yii\grid\ActionColumn',
//                                                'visibleButtons' => [
//                                                    'delete' => Yii::$app->user->hasAdminRole()
//                                                ],
//                                                'template' => '{update}{delete}',
//                                                'buttons' => [
//                                                    'update' => function ($url, $model, $key) use($actionUrl) {
//                                                        return Html::a('<i class="fa fa-eye"></i>', (isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'id' => $model->id]) : 'javascript:void(0);'), [
//                                                                    'title' => Yii::t('yii', 'view Details'),
//                                                                    'class' => 'update'
//                                                        ]);
//                                                    },
//                                                    'delete' => function ($url, $model, $key) use($deleteUrl) {
//                                                        return Html::a('<i class="fa fa-trash"></i>', (isset($deleteUrl) ? yii\helpers\Url::toRoute([$deleteUrl, 'id' => $model->id]) : 'javascript:void(0);'), [
//                                                                    'title' => Yii::t('yii', 'Delete'),
//                                                                    'class' => 'delete'
//                                                        ]);
//                                                    }
//                                                ],
//                                                'headerOptions' => [
//                                                    'width' => '15%',
//                                                    'class' => 'scrolling__element head'
//                                                ],
//                                                'contentOptions' => [
//                                                    'class' => 'scrolling__element'
//                                                ]
//                                            ],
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