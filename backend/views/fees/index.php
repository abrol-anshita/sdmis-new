<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $searchModel common\models\search\FeesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Summary';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$url =  Url::toRoute(['fees/save']);
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Fees', 'url' => Url::toRoute(['fees/index'])];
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
                <div class="adm-c-tableGrid__box table-responsive">
                <div class="table__structure table__structure-scrollable">
                    
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                                'filterSelector' => "input[name='ListTypeSearch[name]'],input[name='ListTypeSearch[type]']",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                'columns' => [
                                    [
                                        'attribute' => 'admission_type',
                                        'label' => 'Admission Type',
                                        'value' => function ($data) {
                                            return $data->admission_type == 1 ? 'Domestic' : 'Foreign';
                                        }
                                    ],
                                    [
                                        'attribute' => 'academic_year_code',
                                        'label' => 'Academic Year',
                                        'value' => function ($data) {
                                            return (isset($data->academicYearCode->name)) ? $data->academicYearCode->name : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'stream_code',
                                        'label' => 'Stream',
                                        'value' => function ($data) {
                                            return (isset($data->streamCode->name)) ? $data->streamCode->name : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'course_code',
                                        'label' => 'Course',
                                        'value' => function ($data) {
                                            return (isset($data->courseCode->name)) ? $data->courseCode->name : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'is_active',
                                        'header' => 'Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->is_active) {
                                                return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['fees/status', 'guid' => $model->guid])]);
                                            }
                                            else {
                                                return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['fees/status', 'guid' => $model->guid])]);
                                            }
                                        },
                                    ],
                                    [
                                        'attribute' => 'id',
                                        'header' => 'Fee Detail',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'value' => function ($model) {
                                            if ($model->id) {
                                                return Html::a("<span class='badge badge-info'><span class='title'>Fee Detail</span></span>", [yii\helpers\Url::toRoute(['fee-detail/index', 'feeId' => $model->id])], ['class' => 'FeeDetail', 'title' => 'Fee Detail', 'target' => '_blank']);
                                            }
                                        },
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{update} {delete}',
                                        'buttons' => [
                                            'update' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-edit"></i>', yii\helpers\Url::toRoute(['fees/save', 'guid' => $model->guid]), [
                                                    'title' => Yii::t('yii', 'Update'),
                                                    'class' => 'update action-bars__link update'
                                                ]);
                                            },
                                            'delete' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['fees/delete', 'guid' => $model->guid]), [
                                                    'title' => Yii::t('yii', 'Delete'),
                                                    'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
                                                    'data-method' => 'post',
                                                    'data-pjax' => '0',
                                                    'class' => 'delete action-bars__link deleteConfirmation'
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
