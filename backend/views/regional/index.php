<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Regional Center';
$url =  Url::toRoute(['/regional/create']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard ', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];

$stateData = components\Helper::buildModelData(\common\models\location\State::getAll(['selectCols' => ['code','name']]),'code');
$districtData = components\Helper::buildModelData(\common\models\location\District::getAll(['selectCols' => ['code','name']]),'code');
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
                <div class="adm-c-tableGrid__box table-responsive">
                <div class="table__structure table__structure-scrollable">
                    <div class="table__structure__head"></div>
                    <?php
                        $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class=''>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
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
                                    'label' => 'State',
                                    'attribute' => 'state_code',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) use($stateData) {
                                        return isset( $stateData[$model->state_code]['name'] ) ? $stateData[$model->state_code]['name'] : '';
                                    }
                                ],
                                [
                                    'label' => 'District',
                                    'attribute' => 'district_code',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) use($districtData) {
                                        return isset( $districtData[$model->district_code]['name'] ) ? $districtData[$model->district_code]['name'] : '';
                                    }
                                ],
                                [
                                    'attribute' => 'email',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return \components\Helper::emailMasking($model->email);
                                    }
                                ],
                                [
                                    'label' => 'Mobile',
                                    'attribute' => 'mobile_no',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return \components\Helper::mask($model->mobile_no, 0, 7);
                                    },
                                ],
                                [
                                    'header' => 'Phone',
                                    'attribute' => 'phone_no',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'label' => 'Fax',
                                    'attribute' => 'fax_no',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'label' => 'Alternate Email',
                                    'attribute' => 'alternet_email',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                    return \components\Helper::emailMasking($model->alternet_email);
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
                                            return Html::a("<span class='badge badge-success'>Active</span><i class='fa fa-spin fa-spinner hide'></i>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['regional/status', 'guid' => $model->guid])]);
                                        }
                                        else {
                                            return Html::a("<span class='badge badge-danger'>Inactive</span><i class='fa fa-spin fa-spinner hide'></i>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['regional/status', 'guid' => $model->guid])]);
                                        }
                                    },
                                ],
                                [
                                    'header' => 'Action',
                                    'class' => 'yii\grid\ActionColumn',
                                    'template' => '{update} {delete}',
                                    'buttons' => [
                                        'update' => function ($url, $model, $key) {
                                            return Html::a('<i class="fa fa-edit"></i>', yii\helpers\Url::toRoute(['regional/edit', 'guid' => $model->guid]), [
                                                'title' => Yii::t('yii', 'Update'),
                                                'class' => 'update action-bars__link'
                                            ]);
                                        },
                                        'delete' => function ($url, $model, $key) {
                                            return Html::a('<i class="far fa-trash-alt"></i>', yii\helpers\Url::toRoute(['regional/delete', 'guid' => $model->guid]), [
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
