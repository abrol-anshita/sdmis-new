<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Course;
use \yii\helpers\Url;
use common\models\LogStudentProfile;

Yii::$app->session->set('backUrl', Url::current([], TRUE));

$this->title = 'Summary';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
// echo '<pre>'; print_r($dataProvider);die;
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title">Summary</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex: none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['tejasvini/get-data']) ?>"> Get Data</a>
                                        </div>
                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['tejasvini/sync-data']) ?>"> Sync Data</a>
                                        </div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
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
                                        'pager' => [
                                            'options' => ['class' =>  'pagination  cmr-10'],
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                            'linkOptions' => ['class' => 'page-link'],
                                            'linkContainerOptions' => ['class' => 'page-item']
                                        ],
                                        'columns' => [
                                            ['class' => 'yii\grid\SerialColumn'],
                                            [
                                                'attribute' => 'student_name',
                                                'label' => 'Name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                   return $model->student_name;
                                                },
                                            ],                                                                                        
                                            [
                                                'attribute' => 'application_no',
                                                'label' => 'Application No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                   return !empty($model->application_no) ? $model->application_no : '-';
                                                },
                                            ],                                            
                                            [
                                                'attribute' => 'enrollment_no',
                                                'label' => 'Enrollment No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                   return !empty($model->enrollment_no) ? $model->enrollment_no : '-';
                                                },
                                            ],
                                            [
                                                'attribute' => 'reference_no',
                                                'label' => 'Reference No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                   return $model->reference_no;
                                                },
                                            ],
                                            [
                                                'attribute' => 'allocated_study_centre',
                                                'label' => 'Allocated Study Center',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                   return $model->allocated_study_centre;
                                                },
                                            ],
                                            [
                                                'attribute' => 'email',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->email;
                                                }
                                            ],
                                            [
                                                'attribute' => 'mobile',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {                                                    
                                                    return $model->mobile_no;
                                                }
                                            ],
                                            [
                                                'attribute' => 'course',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {                                                    
                                                    return LogStudentProfile::getCourseName($model->course_name);
                                                }
                                            ],
                                            [
                                                'attribute' => 'error',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {                                                    
                                                    return $model->error;
                                                }
                                            ],
                                            [
                                                'attribute' => 'status',
                                                'label' => 'Status',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if ($model->status == LogStudentProfile::STATUS_APPROVED) {
                                                        return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Approved']);
                                                    } elseif ($model->status == LogStudentProfile::STATUS_REJECTED) {
                                                        return Html::a("<span class='badge badge-danger'><span class='title'>Rejected</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Rejected']);
                                                    } else {
                                                        return Html::a("<span class='badge badge-danger'><span class='title'>Pending</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Pending']);
                                                    }
                                                },
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'visibleButtons'=>[
                                                    // 'changePassword' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole()),
                                                    // 'autoLogin' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole())
                                                ],
//                                                'template' => '{update} {delete} {changePassword}',
                                                'template' => 
                                                '<div class="dropdown scrolling__element--dropdown">'
                                                // . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>'
                                                // . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                                // . '{view}{update} {autoLogin} {delete} {changePassword}'
                                                // . '</ul>'
                                                . '</div>',
                                                'buttons' => [                                                    
                                                    'view' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a('<i class="icon fa fa-eye"></i> View Details', yii\helpers\Url::toRoute(['subject-expert/view-details', 'id' => $model->id]), [
                                                                    'title' => Yii::t('yii', 'View Details'),
//                                                                    'class' => 'update'
                                                        ]).'</li>';
                                                    },
                                                    'update' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a('<i class="fa fa-edit"></i> update', yii\helpers\Url::toRoute(['subject-expert/basic-details', 'id' => $model->id]), [
                                                                    'title' => Yii::t('yii', 'Update'),
//                                                                    'class' => 'update'
                                                        ]).'</li>';
                                                    },
                                                    'changePassword' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a('<i class="fa fa-key"></i> Change Password', yii\helpers\Url::toRoute(['user/change-password', 'id' => $model->id]), [
                                                                    'title' => Yii::t('yii', 'Change Password'),
//                                                                    'class' => 'update'
                                                        ]).'</li>';
                                                    },
                                                    'autoLogin' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a('<i class="fa fa-key"></i> Auto Login', yii\helpers\Url::toRoute(['user/auto-login', 'id' => $model->id]), [
                                                                    'title' => Yii::t('yii', 'Auto Login'),
//                                                                    'class' => 'update'
                                                        ]).'</li>';
                                                    },
                                                    'delete' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a('<i class="fa fa-trash"></i> Delete', yii\helpers\Url::toRoute(['subject-expert/delete', 'id' => $model->id]), [
                                                                    'title' => Yii::t('yii', 'Delete'),
//                                                                    'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
//                                                                    'data-method' => 'post',
                                                                    'data-pjax' => '0',
//                                                                    'class' => 'delete deleteRecord'
                                                        ]).'</li>';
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