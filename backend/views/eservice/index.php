<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'E-Service Manager';
$url =  Url::toRoute(['/eservice/save']);

$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$typeArr = \common\models\Eservice::getTypeList();
$validationList = \common\models\Eservice::getValidationType();

$this->params['breadcrumb'][] = ['label' => 'Dashboard ', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];

?>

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
            </div>
                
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
                                    'attribute' => 'type',
                                    'format' => 'html',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($data) use($typeArr) {
                                        return $typeArr[$data->type];
                                    },
                                ],
                                ['attribute' => 'title'],
                                ['attribute' => 'valid_upto'],  
                                [
                                    'attribute' => 'validation_type',
                                    'label'=>'Validation Type',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) use($validationList) {
                                        return isset($validationList[$model->validation_type]) ? $validationList[$model->validation_type] :'-';
                                    },
                                ],
                                [
                                    'attribute' => 'is_active',
                                    'header' => 'Status',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        if ($model->is_active) {
                                            return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['eservice/status', 'guid' => $model->guid])]);
                                        }
                                        else {
                                            return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['eservice/status', 'guid' => $model->guid])]);
                                        }
                                    },
                                ],
                                
                                [
                                    'attribute' => 'id',
                                    'header' => 'Eservice Detail',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'value' => function ($model) {
                                        if ($model->id) {
                                            return Html::a("<span class='badge badge-info'><span class='title'>Eservice Detail</span></span>", [yii\helpers\Url::toRoute(['eservice-detail/index', 'eserviceId' => $model->id])], ['class' => 'EserviceDetail', 'title' => 'EService Detail', 'target' => '_blank']);
                                        }
                                    },
                                ],
                                
                                [
                                    'header' => 'Action',
                                    'class' => 'yii\grid\ActionColumn',
                                    'template' => '{update} {delete}',
                                    'buttons' => [
                                        'update' => function ($url, $model, $key) {
                                            return Html::a('<i class="far fa-edit"></i>', yii\helpers\Url::toRoute(['eservice/save', 'guid' => $model->guid]), [
                                                'title' => Yii::t('yii', 'Update'),
                                                'class' => 'update action-bars__link'
                                            ]);
                                        },
                                        'delete' => function ($url, $model, $key) {
                                            return Html::a('<i class="far fa-trash-alt"></i>', yii\helpers\Url::toRoute(['eservice/delete', 'guid' => $model->guid]), [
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
    </section>
</div>
