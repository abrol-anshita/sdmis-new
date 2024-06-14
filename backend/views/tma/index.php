<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\Tma;
use common\models\Permission;

$this->title = 'Tma Upload Summary';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$urlTma =  Url::toRoute(['/tma/upload-tma']);
$this->registerJs('TmaController.createUpdate()');

$this->params['breadcrumb'][] = ['label' => 'Dashboard / TMA Upload', 'url' => Url::toRoute(['tma/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $urlTma];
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
                                        'filterSelector' => "input[name='ListTypeSearch[name]'],input[name='ListTypeSearch[type]']",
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
                                    'attribute' => 'academic_year_code',
                                    'label' => 'Academic Year', 
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return (isset($model->academicYearCode->name)) ? $model->academicYearCode->name : '';
                                    }
                                ], 
                                [
                                    'attribute' => 'subject_code',
                                    'label' => 'Subject',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return isset($model->subjectCode->name) ? $model->subjectCode->code.'-'.$model->subjectCode->name : '';
                                    }
                                ],
                                [
                                    'attribute' => 'medium_code',
                                    'label' => 'Medium',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return isset($model->mediumCode->name) ? $model->mediumCode->name: '';
                                    }
                                ],
                                [
                                    'attribute' => 'weightage_marks',
                                    'label' => 'Weightage Marks',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return isset($model->weightage_marks) ? $model->weightage_marks: '';
                                    }
                                ],
                                [
                                    'attribute' => 'media_id',
                                    'label' => 'View TMA',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        if ($model->media_id && !empty($model->media)) {
                                            return Html::a("<span class='fa fa-file-pdf-o'><span class='title'></span>", Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path).'#toolbar=0', ['class' => 'media', 'title' => $model->media->filename, 'data-fancybox' => '']);
                                        }
                                        return "-";
                                    },
                                ],
                                [
                                    'attribute' => 'media_id',
                                    'label' => 'Filename', 
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model){
                                        return isset($model->media->filename) ? $model->media->filename : '';
                                    }
                                    
                                ],
                                [
                                    'attribute' => 'is_verified',
                                    'header' => 'Status',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'visible' => \Yii::$app->user->hasAdminRole(),
                                    'value' => function ($model) {
                                        if ($model->is_verified) {
                                            return Html::a("<span class='badge badge-success'><span class='title'>Verified</span></span>", "javascript:;", ['title' => 'Verified']);
                                        }
                                        else {
                                            return Html::a("<span class='badge badge-danger'><span class='title'>Pending</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateTma', 'title' => 'Pending', 'data-url' => yii\helpers\Url::toRoute(['/tma/verify-tma', 'guid' => $model->guid])]);
                                        }
                                    },
                                ],
                                [
                                    'attribute' => 'is_active',
                                    'header' => 'Is Active',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'visible' => \Yii::$app->user->hasAdminRole(),
                                    'value' => function ($model) {
                                        if ($model->is_active) {
                                            return Html::a("<span class='badge badge-success'><span class='title'>Active</span></span>", "javascript:;", ['title' => 'Active']);
                                        }
                                        else {
                                            return Html::a("<span class='badge badge-danger'><span class='title'>InActive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'js-activeTma', 'title' => 'InActive', 'data-url' => yii\helpers\Url::toRoute(['/tma/active-tma', 'guid' => $model->guid])]);
                                        }
                                    },
                                ],
                                // [
                                //     'attribute' => 'created_by',
                                //     'label' => 'Username',
                                //     'filter' => false,
                                //     'sortLinkOptions' => ['class' => 'sort'],
                                //     'value' => function ($model) {
                                //         return isset($model->createdBy->username) ? $model->createdBy->username: '';
                                //     }
                                // ],
                                [
                                    'attribute' => 'created_on',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return \components\Helper::convertNetworkTimeZone($model->created_on, 'd F Y', Yii::$app->timeZone, 'UTC');
                                    }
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
      

