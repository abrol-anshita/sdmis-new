<?php

use yii\helpers\Html;
use yii\grid\GridView;
use result\models\Result;

$this->title = 'Result Master';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->registerJs('ResultController.summary();');
?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('@frontend/views/layouts/partials/flash-message.php') ?>
                    
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="table__structure__head">
                                    <div class="section-head">
                                        <div class="section-head--title"><?= $this->title ?></div>
                                        <div class="section-head__optionSets">
                                            <div class="section-head__optionSets--filter" style="flex: none;">Search <i class="icon fa fa-angle-down"></i></div>
                                        </div>
                                    </div>
                                    <?= $this->render('partials/_search-form.php', ['model' => $searchModel]); ?>
                                </div>
                                 
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                
                                'columns' => [
                                    [
                                        'class' => 'yii\grid\SerialColumn',
                                    ],
                                    [
                                        'attribute' => 'enrollment_no',
                                        'label' => 'ROLL',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'contentOptions' => function($data) { 
                                            return [
                                                'data-guid' => $data->guid,
                                                'class' => 'viewResult link-blue cursor-pointer'
                                            ];
                                        } 
                                    ],
                                    [
                                        'attribute' => 'student_name',
                                        'label' => 'NAME',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'father_name',
                                        'label' => 'FNAME',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'academic_year_code',
                                        'label' => 'YR',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort']
                                    ],
                                    [
                                        'attribute' => 'final_result',
                                        'label' => 'RESULT',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'content' => function($model) {
                                            if($model->final_result == Result::RESULT_PASS) {
                                                return "<span class='badge badge-success'>Pass</span>";
                                            }
                                            if($model->final_result == Result::RESULT_PASSED_APPEARED) {
                                                return "<span class='badge badge-success'>Pass</span>";
                                            }
                                            if($model->final_result == Result::RESULT_FAILED) {
                                                return "<span class='badge badge-danger'>Fail</span>";
                                            }
                                            if($model->final_result == Result::RESULT_ADDITIONAL_EXAM) {
                                                return "<span class='badge badge-info'>Addition Exam</span>";
                                            }
                                            if($model->final_result == Result::RESULT_RW_RL) {
                                                return "<span class='badge badge-info'>RW/RL</span>";
                                            }
                                        }
                                    ],
               
                                    [
                                        'header' => 'ACTION',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{view}',
                                        'buttons' => [
                                            'view' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-eye"></i>', yii\helpers\Url::toRoute(['result/view', 'guid' => $model->guid]), [
                                                    'title' => Yii::t('yii', 'View Results'),
                                                    'class' => 'update'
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