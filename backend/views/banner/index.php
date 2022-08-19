<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;


$this->title = 'Banner ';
$url =  Url::toRoute(['/banner/save']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];


?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
    <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
              
                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
            </div>
            <div class="adm-c-tableGrid__container">
                <div class="table__structure table__structure-scrollable">
                    <div class="table__structure__head">
                    </div>
                    <?php
                    $gridView = GridView::begin([
                        'tableOptions' => [
                            'class' => 'table'
                        ],
                        'dataProvider' => $dataProvider,
                        'summary' => "<div class='summary'>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                        'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                        'emptyTextOptions' => ['class' => 'empty text-center'],
                        'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                        'pager' => [
                            'options' => ['class' =>  'pagination  cmr-10'],
                            'prevPageLabel' => 'Previous',
                            'nextPageLabel' => 'Next',
                            'linkOptions' => ['class' => 'page-link'],
                            'linkContainerOptions' => ['class' => 'page-item']
                        ],
                        'columns' => [
                            [
                                'class' => 'yii\grid\SerialColumn'
                            ],
                            [
                                'attribute' => 'name',
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                            ],
                            [
                                'attribute' => 'media_id',
                                'label' => 'File',
                                'format' => 'raw',
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'value' => function ($model) {
                                    if ($model->media_id && !empty($model->media)) {
                                        return Html::a("<span class='fa fa-image'><span class='title'></span>", Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path), ['class' => 'media', 'title' => $model->media->filename, 'data-fancybox' => '']);
                                    }
                                },
                            ],
                            [
                                'attribute' => 'is_active',
                                'label' => 'Status',
                                'format' => 'raw',
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'value' => function ($model) {
                                    if ($model->is_active) {
                                        return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['banner/status', 'guid' => $model->guid])]);
                                    }
                                    else {
                                        return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['banner/status', 'guid' => $model->guid])]);
                                    }
                                },
                            ],
                            [
                                'header' => 'Action',
                                'class' => 'yii\grid\ActionColumn',
                                'template' => '{update} {delete}',
                                'buttons' => [
                                    'update' => function ($url, $model, $key) {
                                        return Html::a('<i class="far fa-edit"></i>', yii\helpers\Url::toRoute(['banner/save', 'guid' => $model->guid]), [
                                            'title' => Yii::t('yii', 'Update'),
                                            'class' => 'update action-bars__link'
                                        ]);
                                    },
                                    'delete' => function ($url, $model, $key) {
                                        return Html::a('<i class="far fa-trash-alt"></i>', yii\helpers\Url::toRoute(['banner/delete', 'guid' => $model->guid]), [
                                            'title' => Yii::t('yii', 'Delete'),
                                            'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
                                            'data-method' => 'post',
                                            'data-pjax' => '0',
                                            'class' => 'delete deleteRecord action-bars__link deleteConfirmation'
                                        ]);
                                    },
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
                                        'class' => 'yii\grid\SerialColumn'
                                    ],
                                    [
                                        'attribute' => 'name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'media_id',
                                        'label' => 'File',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->media_id && !empty($model->media)) {
                                                return Html::a("<span class='fa fa-image'><span class='title'></span>", Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path), ['class' => 'media', 'title' => $model->media->filename, 'data-fancybox' => '']);
                                            }
                                        },
                                    ],
                                    [
                                        'attribute' => 'is_active',
                                        'label' => 'Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->is_active) {
                                                return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['banner/status', 'guid' => $model->guid])]);
                                            }
                                            else {
                                                return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['banner/status', 'guid' => $model->guid])]);
                                            }
                                        },
                                    ],
                                    [
                                        'attribute' => 'display_order',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{update} {delete}',
                                        'buttons' => [
                                            'update' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-pencil"></i>', yii\helpers\Url::toRoute(['banner/save', 'guid' => $model->guid]), [
                                                    'title' => Yii::t('yii', 'Update'),
                                                    'class' => 'update'
                                                ]);
                                            },
                                            'delete' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['banner/delete', 'guid' => $model->guid]), [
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
            </div>
        </div>
    </section>
</div>










