<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\StudentDocument;
use \yii\helpers\Url;

$this->title = 'Student video Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->registerJs('CommonStudentController.createUpdate();');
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
                                        'attribute' => 'filename',
                                        'label' => 'Video Name', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return (isset($model->media->filename)) ? $model->media->filename : '-';
                                        }
                                    ],
                                    [
                                        'attribute' => 'created_on',
                                        'label' => 'Uploaded Date & Time',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::convertNetworkTimeZone($model->media->created_on, 'd-m-Y H:i:s', Yii::$app->timeZone, 'UTC');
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
                                        'visibleButtons'=>[
                                            'approveRequest' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMediaUserRole()  ),
                                            'rejectRequest' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMediaUserRole()),
                                        ],
                                        'template' => '<div class="dropdown scrolling__element--dropdown">'
                                        . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>'
                                        . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                        . '{approveRequest}{rejectRequest}{view}{download}'
                                        . '</ul>'
                                        . '</div>',
                                        'buttons' => [
                                            
                                            'approveRequest' => function ($url, $model, $key) {
                                                if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): 
                                                if ($model->is_approved != StudentDocument::IS_APPROVED_YES && $model->is_approved != StudentDocument::IS_REJECTED_YES):
                                                    return '<li><a href="javascript:;" class=" confirmVideo" data-guid="'.$model->student->guid.'" data-mediaid="'.$model->media_id.'"><i class="fa fa fa-diamond"></i>Approve Video</a></li>';
                                             endif; endif;  return ''; } ,
                                            'rejectRequest' => function ($url, $model, $key) {
                                                if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()): 
                                                if ($model->is_approved != StudentDocument::IS_APPROVED_YES && $model->is_approved != StudentDocument::IS_REJECTED_YES):
                                                    return '<li><a href="javascript:;" class=" rejectVideo" data-guid="'.$model->student->guid.'" data-mediaid="'.$model->media_id.'"><i class="fa fa fa-thumbs-o-down"></i>Reject Video</a></li>';
                                             endif; endif;   return ''; } ,
                                               // return '';
                                            
                                            'view' => function ($url, $model, $key)  {
                                                return '<li><a href="'.Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path).'" data-fancybox><i class="icon fa fa-eye"></i> View Video</a></li>';
                                            },
                                            
                                            'download' => function ($url, $model, $key)  {
                                                return '<li><a href="'.Yii::$app->amazons3->getDownloadMediaUrl($model->media->cdn_path, $model->media->filename).'"><i class="icon fa fa-download"></i> Download Video</a></li>';
                                            },
                                            // 'delete' => function ($url, $model, $key) {
                                            //     return '<li class="red"><a href="' . yii\helpers\Url::toRoute(['student/delete-student-video-screen', 'studentId' => $model->student_id, 'mediaId' => $model->media_id]) . '" class ="deleteRecord"><i class="icon fa fa-trash"></i> Delete</a></li>';
                                            // },

                                            
                                        ],
                                        'headerOptions' => [
                                            'width' => '15%',
                                            'class' => 'scrolling__element head'
                                        ],
                                        'contentOptions' => [
                                            'class' => 'scrolling__element no-padding'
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
<?= $this->render('partials/_video-modal') ?>