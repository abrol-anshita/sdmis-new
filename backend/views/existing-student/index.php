<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel common\models\search\CourseMediumSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */


$this->title = 'Existing Student';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$url =  Url::toRoute(['/course-medium/save']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>


<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
         <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">

                   <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>

                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                             
                                <!-- Search Filter Comes Here -->
                            
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table__bottom-section table__bottom-section--border-bottom'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>\n<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                            'firstPageLabel' => '<<',
                                            'lastPageLabel' => '>>',
                                        ],
                                        'columns' => [
                                            [
                                                'attribute' => 'REGION',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'ENROL_N',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'NAME',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'FNAME',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                             [
                                                'attribute' => 'MNAME',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            
                                            [
                                                    'header' => 'Action',
                                                    'class' => 'yii\grid\ActionColumn',
                                                    'template' => '{view}{update}',
                                                    'visibleButtons'=>[
                                                        'update' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
                                                    ],
                                                    'buttons' => [
                                                    'view' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-eye"></i>', yii\helpers\Url::toRoute(['existing-student/view', 'enrollment' => $model->ENROL_N]), [
                                                                    'title' => Yii::t('yii', 'View Details'),
                                                                    'class' => 'update'
                                                        ]);
                                                    },
                                                    'update' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-pencil"></i>', yii\helpers\Url::toRoute(['existing-student/update', 'enrollment' => $model->ENROL_N]), [
                                                            'title' => Yii::t('yii', 'Update'),
                                                            'class' => 'icons__edit'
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
   
</div>