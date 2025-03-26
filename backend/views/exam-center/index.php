<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Summary';
$url =  Url::toRoute(['exam-center/create']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Exam Center Manager', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];

$regionalData = components\Helper::buildModelData(\common\models\Regional::getAll(['selectCols' => ['code','name']]),'code');
$stateData = components\Helper::buildModelData(\common\models\location\State::getAll(['selectCols' => ['code','name']]),'code');
$districtData = components\Helper::buildModelData(\common\models\location\District::getAll(['selectCols' => ['code','name']]),'code');
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                   <?=  $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                  </div> 
                 
                    <section class="adm-c-tableGrid__container">
                        <div class="">
                            <div class="table__structure table__structure-scrollable">
                              
                           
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
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return '<a href="'.\yii\helpers\Url::toRoute(['exam-center/view', 'guid' => $model->guid]).'" class="link-blue" target="_blank">'.$model->code.'</a>';
                                                }
                                            ],
                                            [
                                                'attribute' => 'name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'regional_code',
                                                'label' => 'Regional Center',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) use($regionalData) {
                                                    return isset( $regionalData[$model->regional_code]['name'] ) ? ( $regionalData[$model->regional_code]['name'] . '(' . $regionalData[$model->regional_code]['code'] . ')' ) : '';
                                                }
                                            ],
                                            [
                                                'attribute' => 'seats_available',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'address',
                                                'value' => function ($model) {
                                                    return $model->address . ' ' . $model->address1 . ' ' . $model->address2;
                                                }
                                            ],
                                            [
                                                'attribute' => 'state_code',
                                                'label' => 'State',
                                                'value' => function ($model) use($stateData) {
                                                    return isset( $stateData[$model->state_code]['name'] ) ? $stateData[$model->state_code]['name'] : '';
                                                }
                                            ],
                                            [
                                                'attribute' => 'district_code',
                                                'label' => 'District',
                                                'value' => function ($model) use($districtData) {
                                                    return isset( $districtData[$model->district_code]['name'] ) ? $districtData[$model->district_code]['name'] : '';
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
                                                        return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['exam-center/status', 'guid' => $model->guid])]);
                                                    }
                                                    else {
                                                        return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['exam-center/status', 'guid' => $model->guid])]);
                                                    }
                                                },
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => '{calendar}{update} {delete}',
                                                'buttons' => [
                                                    'calendar' => function ($url, $model, $key) {
                                                        return Html::a('<i class="far fa-calendar-alt"></i>', yii\helpers\Url::toRoute(['exam-center/calendar', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'calendar'),
                                                                    'class' => 'update  action-bars__link'
                                                        ]);
                                                    },
                                                    'update' => function ($url, $model, $key) {
                                                        return Html::a('<i class="icon far fa-edit"></i>', yii\helpers\Url::toRoute(['exam-center/edit', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'Update'),
                                                                    'class' => ' update action-bars__link'
                                                        ]);
                                                    },
                                                    'delete' => function ($url, $model, $key) {
                                                        return Html::a('<i class="far fa-trash-alt"></i>', yii\helpers\Url::toRoute(['exam-center/delete', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'Delete'),
                                                                    // 'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
                                                                    // 'data-method' => 'post',
                                                                    // 'data-pjax' => '0',
                                                                    'class' => 'delete action-bars__link deleteConfirmation'
                                                        ]);
                                                    },
                                                ],
                                                'headerOptions' => [
                                                    'width' => '15%',
                                                    'class' => 'scrolling__element'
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
                </section>
                       
            </div>
        </div>
     </div>