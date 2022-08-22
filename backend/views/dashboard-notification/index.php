<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Dashboard Notification Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$notificationType = \common\models\ListType::getListTypeDropdown(\common\models\ListType::DASH_NOTIFICATION);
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
                                        <div class="section-head__optionSets--filter" style="flex: none;">Search <i class="icon fa fa-angle-down"></i></div>
                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['dashboard-notification/save']) ?>"><i class="fa fa-plus"></i> New</a>
                                        </div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-form.php', ['model' => $searchModel, 'notificationType' => $notificationType]) ?>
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
                                        'class' => 'yii\grid\SerialColumn'
                                    ],
                                    [
                                        'attribute' => 'title',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'label' => 'Title',
                                    ],
                                    [
                                        'attribute' => 'type',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'label' => 'Type',
                                        'value' => function ($model) use($notificationType) {
                                            return (!empty($notificationType[$model->type])) ? $notificationType[$model->type] : "N.A";
                                        },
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
                                        'attribute' => 'start_date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return  (!empty($model->start_date)) ? date("d-m-Y", strtotime($model->start_date)) : "";
                                        }
                                    ],
                                    [
                                        'attribute' => 'end_date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return  (!empty($model->end_date)) ? date("d-m-Y", strtotime($model->end_date)) : "";
                                        }
                                    ],
                                    [
                                        'attribute' => 'created_on',
                                        'label' => 'Uploaded Date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::convertNetworkTimeZone($model->created_on, 'd F Y', Yii::$app->timeZone, 'UTC');
                                        }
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
                                        'template' => '{update} {delete} {view}',
                                        'buttons' => [
                                            'update' => function ($url, $model, $key) {
                                                if ($model->created_by == Yii::$app->user->id) {
                                                    return Html::a('<i class="fa fa-pencil"></i>', yii\helpers\Url::toRoute(['dashboard-notification/save', 'guid' => $model->guid]), [
                                                        'title' => Yii::t('yii', 'Update'),
                                                        'class' => 'update'
                                                    ]);
                                                }
                                                return '';
                                                
                                            },
                                            'delete' => function ($url, $model, $key) {
                                                if ($model->created_by == Yii::$app->user->id) {
                                                    return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['dashboard-notification/delete', 'guid' => $model->guid]), [
                                                        'title' => Yii::t('yii', 'Delete'),
                                                        'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
                                                        'data-method' => 'post',
                                                        'data-pjax' => '0',
                                                        'class' => 'delete'
                                                    ]);
                                                }
                                            },
                                            'view' => function ($url, $model, $key) {
                                                if ($model->created_by != Yii::$app->user->id) {
                                                    return Html::a('<i class="icon fa fa-eye"></i>', yii\helpers\Url::toRoute(['dashboard-notification/view', 'guid' => $model->guid]), [
                                                        'title' => Yii::t('yii', 'View'),
                                                        'class' => 'view'
                                                    ]);
                                                }
                                                return '';
                                            }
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