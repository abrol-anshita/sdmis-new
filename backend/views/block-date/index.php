<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $searchModel common\models\search\BlockSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */


$this->title = ' Block Date';
$url =  Url::toRoute(['/block-date/save']);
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
                
                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                         
                                <!-- <div class="section-head">
                                    <div class="section-head--title"><?= $this->title?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style='flex:none;'>Search <i class="icon fa fa-angle-down"></i></div>
                                        -<div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['block-date/save']) ?>"><i class="fa fa-plus"></i> New</a>
                                        </div>-->
                                  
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
                                        'attribute' => 'academic_year_code',
                                        'label' => 'Academic Year',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) {
                                            return (isset($data->academicYearCode->name)) ? $data->academicYearCode->name : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'stream_code',
                                        'label' => 'Stream',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) {
                                            return isset($data->blockCode->streamCode->name) ? $data->blockCode->streamCode->name : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'block_code',
                                        'label' => 'Block',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) {
                                            return (isset($data->blockCode->name)) ? $data->blockCode->name : '';
                                        }
                                    ],                                    
                                    [
                                        'attribute' => 'start_date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return date('d-m-Y', strtotime($model->start_date));
                                        }
                                    ],
                                    [
                                        'attribute' => 'end_date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return date('d-m-Y', strtotime($model->end_date));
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
                                                return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['block-date/status', 'streamCode' => $model->stream_code, 'blockCode' => $model->block_code, 'academicYearCode' => $model->academic_year_code])]);
                                            }
                                            else {
                                                return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['block-date/status', 'streamCode' => $model->stream_code, 'blockCode' => $model->block_code, 'academicYearCode' => $model->academic_year_code])]);
                                            }
                                        },
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{update} {delete}',
                                        'buttons' => [
                                            'update' => function ($url, $model, $key) {
                                                return Html::a('<i class="far fa-edit"></i>', yii\helpers\Url::toRoute(['block-date/save', 'streamCode' => $model->stream_code, 'blockCode' => $model->block_code, 'academicYearCode' => $model->academic_year_code]), [
                                                    'title' => Yii::t('yii', 'Update'),
                                                    'class' => 'update action-bars__link'
                                                ]);
                                            },
                                            'delete' => function ($url, $model, $key) {
                                                return Html::a('<i class="far fa-trash-alt"></i>', yii\helpers\Url::toRoute(['block-date/delete', 'streamCode' => $model->stream_code, 'blockCode' => $model->block_code, 'academicYearCode' => $model->academic_year_code]), [
                                                    'title' => Yii::t('yii', 'Delete'),
                                                    'class' => 'delete deleteRecord action-bars__link deleteConfirmation',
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
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>
