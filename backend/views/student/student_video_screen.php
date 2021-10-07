<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;

$this->title = 'Student video Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';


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
                                        <div class="section-head__optionSets--filter" style="flex: none;">Search <i class="icon fa fa-angle-down"></i></div>
                                        <!-- <div class="section-head__optionSets--addButton">
                                            <a class="" href="</?= yii\helpers\Url::toRoute(['event/save']) ?>"><i class="fa fa-plus"></i> New</a>
                                        </div> -->
                                    </div>
                                </div>
                                <?= $this->render('partials/_video-search-form.php', ['model' => $model]) ?>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='table-responsive scrolling '>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                'columns' => [
                                    [
                                        'class' => 'yii\grid\SerialColumn'
                                    ],
                                    [
                                        'attribute' => 'name',
                                        'label' => 'Student Name', 
                                        'filter' => false,
                                        'format' => 'raw', 
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return (isset($model->student->name)) ? $model->student->name : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'course_code',
                                        'label' => 'Course Code', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return (isset($model->student->courseCode->name)) ? $model->student->courseCode->name : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'reference_no',
                                        'label' => 'Reference No', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return (isset($model->student->reference_no)) ? $model->student->reference_no : '';
                                        }
                                    ], 
                                    [
                                        'attribute' => 'enrollment_no',
                                        'label' => 'Enrollment No', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return (isset($model->student->enrollment_no)) ? $model->student->enrollment_no : '';
                                        }
                                    ], 
                                    [
                                        'attribute' => 'media_id',
                                        'label' => 'Video',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            
                                            if ($model->media_id && !empty($model->media)) {
                                                return Html::a("<span class='fa fa-file-video-o'><span class='title'></span>", Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path), ['class' => 'media', 'title' => $model->media->filename, 'data-fancybox' => '']);
                                            }
                                        },
                                    ],
                                    [
                                        'attribute' => 'created_on',
                                        'label' => 'Uploaded Date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::convertNetworkTimeZone($model->media->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC');
                                        }
                                    ],
                                    [
                                        'attribute' => 'is_approved',
                                        'label' => 'Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                           if ($model->is_approved === common\models\StudentDocument::IS_APPROVED_YES) {
                                                return '<div class="check-status green__color">Approved</div>';
                                            }
                                            elseif ($model->is_approved === common\models\StudentDocument::IS_RE_UPLOADED) {
                                                return '<div class="check-status orange__color">Re Uploaded</div>';
                                            }
                                            elseif ($model->is_approved === common\models\StudentDocument::IS_REJECTED_YES) {
                                                return '<div class="check-status red__color">Rejected</div>';
                                            }
                                            elseif ($model->is_approved === common\models\StudentDocument::IS_APPROVED_NO) {
                                                return '<div class="check-status red__color">Pending</div>';
                                            }
                                            return '-';
                                        },
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{view}{download} {delete} {approve}{reject}',
                                        'buttons' => [
                                            'view' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-eye"></i>', Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path), [
                                                    'data-fancybox' => '',        
                                                    'title' => Yii::t('yii', 'view'),
                                                            'data-pjax' => '0',
                                                            'class' => 'update media'
                                                ]);
                                            },
                                            'download' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-download"></i>', Yii::$app->amazons3->getDownloadMediaUrl($model->media->cdn_path, $model->media->filename), [
                                                    'title' => Yii::t('yii', 'download'),
                                                            
                                                            
                                                ]);
                                            },
                                            'delete' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-trash"></i>', 'javascript:void(0);', [
                                                            'title' => Yii::t('yii', 'Delete'),
                                                            'data-url' => Url::toRoute(['student/delete-student-video-screen', 'guid' => $model->guid ,]),
                                                            'class' => 'delete deleteRecord'
                                                ]);
                                            },
                                            'approve' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-check"></i>', 'javascript:void(0);', [
                                                            'title' => Yii::t('yii', 'Approve'),
                                                            
                                                            'class' => 'update'
                                                ]);
                                            },
                                            'reject' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-times"></i>', 'javascript:void(0);', [
                                                            'title' => Yii::t('yii', 'Reject'),
                                                            
                                                            'class' => ''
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