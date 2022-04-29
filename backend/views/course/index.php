<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Course Manager';
$url =  Url::toRoute(['/course/save']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];
?>
<style>

.table__structure .table tbody>tr>td .badge{
    padding: 4px 9px;
    font-weight: normal;
    cursor: pointer;
    min-width: 70px;
}
    .badge-success, .label-success {
    background: #40dea0 none repeat scroll 0 0 !important;
}

.badge-danger, .label-danger {
    background: #d71f29 none repeat scroll 0 0 !important;
}

.fa-spin {
    -webkit-animation: fa-spin 2s infinite linear;
    animation: fa-spin 2s infinite linear;
}

.fa {
    display: inline-block;
    font: normal normal normal 14px/1 FontAwesome;
    font-size: inherit;
    text-rendering: auto;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

.badge {
    display: inline-block;
    min-width: 10px;
    padding: 3px 7px;
    font-size: 12px;
    font-weight: bold;
    color: #fff;
    line-height: 1;
    vertical-align: middle;
    white-space: nowrap;
    text-align: center;
    background-color: #777;
    border-radius: 10px;
}
.table__structure .table tbody>tr>td .badge .spinner{
    display: none;
}

.spinner {
    display: none;
}
.badge--spins {
    
        display: inline-block; 
    }

/* .badge {
        @include padding(4px 9px);
        font-weight: normal;
        cursor: pointer;
        min-width: 70px;
        .title {
            display: block;
        }
        .spinner {
            display: none;
        }
        &.badge--spins {
            .spinner {
                display: inline-block; 
            }
            .title {
                display: none;
            }
        }
    } */
    </style>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
<section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
    <div class="adm-c-tableGrid__wrapper">  
        <div class="adm-c-tableGrid__wrapper__head">
                
            <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                
            <div class="adm-c-tableGrid__container">
                <div class="table__structure table__structure-scrollable">
                    <div class="table__structure__head"></div>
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
                                        'attribute' => 'code',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'maximum_subjects',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'part_admission_maximum_subjects',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'is_active',
                                        'label' => 'Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->is_active) {
                                                return Html::a("<span class='badge badge-success'><span class='title'>Active</span> </span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['course/status', 'guid' => $model->guid])]);
                                            }
                                            else {
                                                return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> </span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['course/status', 'guid' => $model->guid])]);
                                            }
                                        },
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{update} {delete}',
                                        'buttons' => [
                                            'update' => function ($url, $model, $key) {
                                                return Html::a('<i class="far fa-edit"></i>', yii\helpers\Url::toRoute(['course/save', 'guid' => $model->guid]), [
                                                    'title' => Yii::t('yii', 'Update'),
                                                    'class' => 'update action-bars__link'
                                                ]);
                                            },
                                            'delete' => function ($url, $model, $key) {
                                                return Html::a('<i class="far fa-trash-alt"></i>', yii\helpers\Url::toRoute(['course/delete', 'guid' => $model->guid]), [
                                                    'title' => Yii::t('yii', 'Delete'),
                                                    'class' => 'delete action-bars__link deleteConfirmation',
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
                       
                </div>
            </div>   
        </div>
    </div>
</section>
</div>
