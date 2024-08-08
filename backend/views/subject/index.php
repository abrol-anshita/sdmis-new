<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Subject';
$url =  Url::toRoute(['/subject/save']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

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
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
            </div>
            <div class="adm-c-tableGrid__container">
                <?php
                    $gridView = GridView::begin([
                        'tableOptions' => [
                            'class' => 'table'
                        ],
                        'dataProvider' => $dataProvider,
                        'summary' => "<div class='summary'>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                        //  'layout' => "<div class='c-table__elements c-table__elements--withborder'><div class='c-table__elements-gridinfo'><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div></div></div><div class='table-responsive table-responsive-xl js-table-scrolling $noDataClass'>{items}</div>",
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
                                'attribute' => 'course_code',
                                'label' => 'Course',
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'value' => function ($data) {
                                    return (isset($data->courseCode->name)) ? $data->courseCode->name : '';
                                }
                            ],
                            [
                                'attribute' => 'name',
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                            ],
                            [
                                'attribute' => 'tma_max_marks',
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                            ],
                            [
                                'attribute' => 'tma_min_marks',
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                            ],
                            [
                                'attribute' => 'is_practical',
                                'label' => 'Practical',
                                'format' => 'raw',
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'value' => function ($model) {
                                    return ($model->is_practical) ? 'Yes' : 'No';
                                },
                            ],
                            [
                                'attribute' => 'on_demand',
                                'label' => 'On Demand',
                                'format' => 'raw',
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'value' => function ($model) {
                                    return ($model->on_demand) ? 'Yes' : 'No';
                                },
                            ],
                            [
                                'attribute' => 'is_toc',
                                'label' => 'Is Toc',
                                'format' => 'raw',
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'value' => function ($model) {
                                    return ($model->is_toc) ? 'Yes' : 'No';
                                },
                            ],
                            [
                                'attribute' => 'is_iti_toc',
                                'label' => 'Is ITI Toc',
                                'format' => 'raw',
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'value' => function ($model) {
                                    return ($model->is_iti_toc) ? 'Yes' : 'No';
                                },
                            ],
                            [
                                'attribute' => 'is_vocational',
                                'label' => 'Is Vocational',
                                'format' => 'raw',
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'value' => function ($model) {
                                    return ($model->is_vocational) ? 'Yes' : 'No';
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
                                        return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['subject/status', 'guid' => $model->guid])]);
                                    }
                                    else {
                                        return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['subject/status', 'guid' => $model->guid])]);
                                    }
                                },
                            ],
                            [
                            'header' => 'Action',
                            'class' => 'yii\grid\ActionColumn',
                            'template' => '<div class="action-bars">{update} {delete}</div>',
                            'buttons' => [
                                    'update' => function ($url, $model, $key)  {

                                    
                                    return Html::a('<em class="far fa-edit"></em>', Url::toRoute(['subject/save', 'guid' => $model->guid]), [
                                        'title' => Yii::t('yii', 'Update'),
                                        'data-pjax' => '0',
                                        'class' => 'update action-bars__link'
                                    ]);
                                    },
                                    'delete' => function ($url, $model, $key) {
                                    return Html::a('<em class="far fa-trash-alt"></em>', 'javascript:void(0);', [
                                        'title' => Yii::t('yii', 'Delete'),
                                        'data-url' => Url::toRoute(['subject/delete', 'guid' => $model->guid]),
                                        'class' => 'delete action-bars__link deleteConfirmation'
                                    ]);
                                    },
                                ],
                            ],
                        ],
                    ]);

                    $gridView->end();
                ?>
            </div>
        </div>
    </section>
</div>