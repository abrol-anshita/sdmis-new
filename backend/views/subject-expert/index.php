<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Course;
use \yii\helpers\Url;

$this->title = 'Subject Expert Manager';
$url =  Url::toRoute(['/course/save']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];
?>
<?php

Yii::$app->session->set('backUrl', Url::current([], TRUE));

$this->title = 'Subject Expert Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
// echo '<pre>'; print_r($dataProvider);die;

$this->registerJs("SubjectExpertController.createUpdate()");
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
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
                                    <div class="section-head--title">SUBJECT EXPERT MANAGER</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex: none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['subject-expert/basic-details']) ?>"><i class="fa fa-plus"></i> New</a>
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
                                                'attribute' => 'firstname',
                                                'label' => 'Name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                   return $model->name;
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
                                                'attribute' => 'regional_code',
                                                'label' => 'Regional Center',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                   return !empty($model->regional_code) ? $model->regionalCode->name : '-';
                                                },
                                            ],
                                            [
                                                'attribute' => 'study_center_id',
                                                'label' => 'Study Center',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                   return !empty($model->study_center_id) ? $model->studyCenter->code.'-'.$model->studyCenter->name : '-';
                                                },
                                            ],
                                            [
                                                'attribute' => 'email',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return \components\Helper::emailMasking($model->user->email);
                                                }
                                            ],
                                            [
                                                'attribute' => 'mobile',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if(empty($model->user->mobile)){
                                                        return '-';
                                                    }
                                                    return $model->user->mobile;
                                                }
                                            ],
                                            [
                                                'attribute' => 'experience_year',
                                                'label' => 'Years Of Experience',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->experience_year;
                                                 },
                                            ],
                                            [
                                                'attribute' => 'level',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty($model->level) ? Course::getSubjectExpertCourseDropDown()[$model->level] : '';
                                                 },
                                            ],
                                            [
                                                'attribute' => 'designation',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->designation;
                                                 },
                                            ],

                                            // [
                                            //     'attribute' => 'subject_code',
                                            //     'label' => 'Subject',
                                            //     'filter' => false,
                                            //     'sortLinkOptions' => ['class' => 'sort'],
                                            //     'value' => function ($model) {
                                            //        return $model->subjectExpertDetails->subjectCode->name;
                                            //     },
                                            // ],
                                            [
                                                'attribute' => 'status',
                                                'label' => 'Status',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if ($model->status) {
                                                        return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['subject-expert/status', 'guid' => $model->guid])]);
                                                    }
                                                    else {
                                                        return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['subject-expert/status', 'guid' => $model->guid])]);
                                                    }
                                                },
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'visibleButtons'=>[
                                                    'changePassword' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudyCenterRole()),
                                                    'autoLogin' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole())
                                                ],
//                                                'template' => '{update} {delete} {changePassword}',
                                                'template' => '<div class="dropdown scrolling__element--dropdown">'
                                                . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>'
                                                . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                                . '{view}{update} {autoLogin} {delete}{changePassword}'
                                                . '</ul>'
                                                . '</div>',
                                                'buttons' => [                                                    
                                                    'view' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a('<i class="icon fa fa-eye"></i> View Details', yii\helpers\Url::toRoute(['subject-expert/view-details', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'View Details'),
//                                                                    'class' => 'update'
                                                        ]).'</li>';
                                                    },
                                                    'update' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a('<i class="fa fa-edit"></i> update', yii\helpers\Url::toRoute(['subject-expert/basic-details', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'Update'),
//                                                                    'class' => 'update'
                                                        ]).'</li>';
                                                    },
                                                    'autoLogin' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a('<i class="fa fa-key"></i> Auto Login', yii\helpers\Url::toRoute(['user/auto-login', 'guid' => $model->user->guid]), [
                                                                    'title' => Yii::t('yii', 'Auto Login'),
//                                                                    'class' => 'update'
                                                        ]).'</li>';
                                                    },
                                                    'delete' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a('<i class="fa fa-trash"></i> Delete', yii\helpers\Url::toRoute(['subject-expert/delete', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'Delete'),
//                                                                    'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
//                                                                    'data-method' => 'post',
                                                                    'data-pjax' => '0',
//                                                                    'class' => 'delete deleteRecord'
                                                        ]).'</li>';
                                                    },
                                                    'changePassword' => function ($url, $model, $key) {
                                                        return '<li>'.Html::a('<i class="fa fa-key"></i> Change Password', yii\helpers\Url::toRoute(['user/reset-subject-expert-password', 'guid' => $model->user->guid]), [
                                                                    'title' => Yii::t('yii', 'Change Password'),
//                                                                    'class' => 'update'
                                                        ]).'</li>';
                                                    },
                                                    // 'resetPassword' => function ($url, $model, $key) {
                                                    //     $resetUrl = Url::toRoute(['user/reset-password' ]);
                                                    //     return '<li><a data-url='.$resetUrl.' href="javascript:;" class="js-resetPassword" data-guid='.$model->user->guid.'><i class="icon fa fa-key"></i>Reset Password</a></li>';
                                                       
                                                    // },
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