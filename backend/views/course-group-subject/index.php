<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Course Group Subject Manager';
$url =  Url::toRoute(['/course-group-subject/save']);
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

<div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
    <section class="adm-c-tableGrid__wrapper" >
        <div class="adm-c-tableGrid__wrapper__head">
        <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
        </div>
            <div class="adm-c-tableGrid__container">
                <div class="table__structure table__structure-scrollable">
                 
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                             
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='table-responsive scrolling noFix $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                'dataProvider' => $dataProvider,
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                'columns' => [
                                    [
                                        'attribute' => 'course_group_id',
                                        'label' => 'Course Group',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) {
                                            return (isset($data->courseGroup->name)) ? $data->courseGroup->name : NULL;
                                        },
                                        'filter' => false,
                                    ],
                                    [
                                        'attribute' => 'subject_code',
                                        'label' => 'Subject',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) {
                                            return (isset($data->subjectCode->name)) ? $data->subjectCode->name : NULL;
                                        }
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{delete}',
                                        'buttons' => [
                                            'delete' => function ($url, $model, $key) {
                                                return yii\bootstrap\Html::a('<i class="far fa-trash-alt"></i>', yii\helpers\Url::toRoute(['course-group-subject/delete', 'id' => $model->id]), [
                                                    'title' => Yii::t('yii', 'Delete'),
                                                    'class' => 'delete deleteRecord delete action-bars__link deleteConfirmation',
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
      
    </section>
</div>