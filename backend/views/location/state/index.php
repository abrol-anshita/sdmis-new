<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'State Manager';
$this->params['breadcrumbs'][] = ['label' => 'State'];
$url =  Url::toRoute(['location/add-state']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->registerJs('LocationController.createUpdate();');
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Location Manager', 'url' => Url::toRoute(['location/add-country'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];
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
                    <?= $this->render('/location/partials/_search-form.php', ['model' => $searchModel,'url'=>  Url::toRoute(['location/state']),'showCountry'=>TRUE]) ?>
                </div>
                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                           
                            </div>
                            <?php Pjax::begin(['id' => 'DataList']); ?>
                            <?php
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'dataProvider' => $dataProvider,
                                        'filterSelector' => "input[name='StateSearch[search]']",
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'options' => ['class' =>  'pagination  cmr-10'],
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                            'linkOptions' => ['class' => 'page-link'],
                                            'linkContainerOptions' => ['class' => 'page-item']
                                        ],
                                        'columns' => [
                                            [
                                                'attribute'=>'code',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                
                                            ],
                                            [
                                                'attribute' => 'name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return strtoupper($model->name);
                                                },
                                            ],
                                            [
                                                'attribute' => 'is_active',
                                                'label' => 'Status',
                                                'format' => 'html',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($data) {
                                                    return (($data->is_active) == 1) ? "<div class='check-status'><span class='badge badge-success'>Active</span><i class='fa fa-spin fa-spinner hide'></i></div>" : "<div class='check-status'><span class='badge badge-danger'>Inactive</span><i class='fa fa-spin fa-spinner hide'></i></div>";
                                                },
                                                'headerOptions' => array(
                                                    'width' => '10%'
                                                ),
                                                'contentOptions' => function ($model) {
                                                    return array(
                                                    'align' => 'center',
                                                    'class' => 'updateLocationStatus',
                                                    'data-url' => Url::toRoute(['location/status', 'guid' => $model->guid,'type'=>'state'])
                                                );
                                                }
                                                 ,
                                                'filter' => array('1' => 'Active', '0' => 'Inactive'),
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => '{update} {delete}',
                                                'buttons' => [
                                                    'update' => function ($url, $model, $key) {
                                                        return Html::a('<i class="far fa-edit"></i>', Url::toRoute(['location/update-state', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'Update'),
                                                                    'data-pjax' => '0',
                                                                    'class' => 'update'
                                                        ]);
                                                    },
                                                    'delete' => function ($url, $model, $key) {
                                                        return Html::a('<i class="far fa-trash-alt"></i>','javascript:;', [
                                                                    'title' => Yii::t('yii', 'Delete'),
                                                                    'data-url' => Url::toRoute(['location/delete', 'guid' => $model->guid ,'type'=>'state']),
                                                                    'class' => 'delete deleteLocRecord delete action-bars__link deleteConfirmation'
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
                                            <?php Pjax::end() ?>
                                        </div>
                                    </section>
                                </div> 
                            </div>
                        </div>
                  
                </div>