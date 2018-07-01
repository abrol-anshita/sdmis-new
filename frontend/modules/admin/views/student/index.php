<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Student Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                        
                                    </div>
                                </div>
                                <?=$this->render('partials/_search-form.php', ['model' => $searchModel ,'type' => $type]) ?>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='table-responsive scrolling noFix $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                'filterSelector' => "input[name='StudentSearch[name]'],input[name='StudentSearch[type]']",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                'columns' => [
                                    [
                                     'header' => 'S.no',
                                     'class' => 'yii\grid\SerialColumn'
                                    ],
                                    [
                                        'attribute' => 'created_on',
                                        'label' => 'Date',
                                        'value' => function ($data) {
                                            return (isset($data->created_on)) ? date('Y-m-d',$data->created_on) : '-';
                                        }
                                    ],
                                    [
                                        'attribute' => 'stream_code',
                                        'label' => 'Stream',
                                        'value' => function ($data) {
                                            return (isset($data->stream_code)) ?   $data->streamCode->name: '-';
                                        }
                                    ],
                                    [
                                        'attribute' => 'course_code',
                                        'label' => 'Course',
                                        'value' => function ($data) {
                                             return (isset($data->course_code)) ?   $data->courseCode->name: '-';
                                        }
                                    ],
//                                    [
//                                        'attribute' => 'reference_no',
//                                        'label' => 'Date',
//                                        'value' => function ($data) {
//                                            return (isset($data->created_on)) ? date('Y-m-d',$data->created_on) : '-';
//                                        }
//                                    ],        
                                    [
                                        'attribute' => 'enrollment_no',
                                        'label' => 'Enrollment No',
                                        'value' => function ($data) {
                                            return (isset($data->enrollment_no)) ? $data->enrollment_no : '-';
                                        }
                                    ],
                                    [
                                        'attribute' => 'name',
                                    ],        
                                    [
                                        'attribute' => 'email',
                                    ],
                                    [
                                        'attribute' => 'mobile_no',
                                    ],
                                    [
                                        'attribute' => 'medium_code',
                                        'label' => 'Medium',
                                        'value' => function ($data) {
                                            return (isset($data->medium_code)) ?  $data->mediumCode->name: '-';
                                        }
                                    ],
//                                    [
//                                        'attribute' => 'sent_status',
//                                        'label' => 'Date',
//                                        'value' => function ($data) {
//                                            return (isset($data->created_on)) ? date('Y-m-d',$data->created_on) : '-';
//                                        }
//                                    ],
                                    [
                                        'attribute' => 'is_active',
                                        'header' => 'Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->is_active) {
                                                return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['subject/status', 'guid' => $model->guid])]);
                                            }
                                            else {
                                                return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['subject/status', 'guid' => $model->guid])]);
                                            }
                                        },
                                    ],
//                                    [
//                                        'header' => 'Action',
//                                        'class' => 'yii\grid\ActionColumn',
//                                        'template' => '{update} {delete}',
//                                        'buttons' => [
//                                            'update' => function ($url, $model, $key) {
//                                                return Html::a('<i class="fa fa-pencil"></i>', yii\helpers\Url::toRoute(['subject/save', 'guid' => $model->guid]), [
//                                                    'title' => Yii::t('yii', 'Update'),
//                                                    'class' => 'update'
//                                                ]);
//                                            },
//                                            'delete' => function ($url, $model, $key) {
//                                                return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['subject/delete', 'guid' => $model->guid]), [
//                                                    'title' => Yii::t('yii', 'Delete'),
//                                                    'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
//                                                    'data-method' => 'post',
//                                                    'data-pjax' => '0',
//                                                    'class' => 'delete',
//                                                ]);
//                                            },
//                                        ],
//                                        'headerOptions' => [
//                                            'width' => '15%',
//                                            'class' => 'scrolling__element head'
//                                        ],
//                                        'contentOptions' => [
//                                            'class' => 'scrolling__element'
//                                        ]
//                                    ],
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