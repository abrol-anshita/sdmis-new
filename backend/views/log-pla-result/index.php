<?php

use common\models\AuthItem;
use result\models\LogPlaResultApi;
use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
$this->title = 'Log PLA Result Manager';
$url =  Url::toRoute(['stream/save']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Setup', 'url' => Url::toRoute(['location/add-country'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];
$actions = '{update}{reject}{view}';
$this->registerJs('LogResultPlaController.updateLogResultPlaStatus();');
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                   <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                </div>
                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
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
                                        'attribute' => 'enrollment_no',
                                        'label' => 'Enrollment Code',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'first_name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'last_name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'mother_name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'father_name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'age',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'mobile',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'state',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'district',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'status',
                                        'label' => 'Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->status == 1) {
                                                return Html::a("<span class='badge badge-success'><span class='title'>Verfied</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Verified']);
                                            } elseif ($model->status == 2) {
                                                return Html::a("<span class='badge badge-danger'><span class='title'>Rejected</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Rejected']);
                                            } else {
                                                return Html::a("<span class='badge badge-info'><span class='title'>Pending</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Pending']);
                                            }
                                        },
                                    ],
                                    [
                                        'header' => 'ACTION',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => $actions,
                                        'visible' => Yii::$app->user->can(AuthItem::RESULT_CORRECTION_EDIT)  ,
                                        'template' => '<div class="action-bars dropdown show"><a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a><ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">{approve}{reject}{view}</ul></div>',
                                        'buttons' => [
                                            'approve' => function ($url, $model, $key) {
                                                return '<li><a class="dropdown-item action-bars__link updateLogResultPlaAction" href="javascript:void(0)" data-action="1" data-id="' . $model->id . '" data-newstatus="' . LogPlaResultApi::getLogResultPlaStatusTitle($model->status). '" data-statusreason="'.'"><i class="fa fa-check"></i> Approve </a></li>'; 
                                            },
                                            'reject' => function ($url, $model, $key) {
                                                return '<li><a class="dropdown-item action-bars__link updateLogResultPlaAction" href="javascript:void(0)" data-action="2" data-id="' . $model->id . '" data-newstatus="' .LogPlaResultApi::getLogResultPlaStatusTitle($model->status). '" data-statusreason="'.'"><i class="fa fa-times"></i> Reject </a></li>'; 
                                            },
                                            'view' => function ($url, $model, $key) {
                                                return '<li><a class="dropdown-item action-bars__link view" href="' . yii\helpers\Url::toRoute(['log-pla-result/view', 'guid' => $model->learner_id]) . '" target="_blank"><i class="fa fa-eye"></i> View </a></li>';
                                            },
                                        ],
                                        'visibleButtons' => [
                                            'approve' => function ($model) {
                                                return ($model->status == LogPlaResultApi::STATUS_PENDING || $model->status == LogPlaResultApi::STATUS_REJECTED);
                                            },
                                            'reject' => function ($model) {
                                                return ($model->status == LogPlaResultApi::STATUS_PENDING);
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
<?= $this->render('partials/_result-pla-update-action-modal.php')?>