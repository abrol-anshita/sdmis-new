<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel common\models\search\CourseMediumSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */


$this->title = 'Student Manager / Existing Student';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$this->params['breadcrumb'][] = ['label' => 'Dashboard ', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>


<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
            </div>
                <div class="adm-c-tableGrid__container">
                    <div class="adm-c-tableGrid__box table-responsive withScroll"> 
                        
                        <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class=''>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                                'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll  $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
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
                                                return Html::a('<i class="far fa-eye"></i>', yii\helpers\Url::toRoute(['existing-student/view', 'enrollment' => $model->ENROL_N]), [
                                                            'title' => Yii::t('yii', 'View Details'),
                                                            'class' => 'text-primary action-bars__link'
                                                ]);
                                            },
                                            'update' => function ($url, $model, $key) {
                                                return Html::a('<i class="far fa-edit"></i>', yii\helpers\Url::toRoute(['existing-student/update', 'enrollment' => $model->ENROL_N]), [
                                                    'title' => Yii::t('yii', 'Update'),
                                                    'class' => 'success action-bars__link'
                                                ]);
                                            },
                                        ],
                                        'headerOptions' => [
                                           
                                            'class' => 'action-bars ' 
                                        ],
                                        'contentOptions' => [
                                            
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
    </section>
</div>