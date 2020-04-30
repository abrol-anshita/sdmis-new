<?php
use yii\helpers\Html;
use yii\grid\GridView;
$title = 'Award Entry';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$actionUrl = 'award-entry/index';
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
                                    <div class="section-head--title"><?= $title ?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-form.php', ['model' => $searchModel, 'url' => isset($searchUrl) ? $searchUrl : '']) ?>
                            </div>
                            <?php
                            $actionDropdown = 0; //to be made change
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table--additionalOptions'></div><div class='table__bottom-section table__bottom-section--border-bottom'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>\n<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                            'firstPageLabel' => '<<',
                                            'lastPageLabel' => '>>',
                                        ],
                                        'columns' => [
                                            [
                                                'class' => 'yii\grid\SerialColumn',
                                                'contentOptions' => function($model) {
                                                   return [
                                                        //'class' => $model->course_code == common\models\Course::SECONDARY ? 'course-secondary' : 'course-senior-secondary',
                                                    ];
                                                 }
                                            ],

                                            [
                                                'attribute' => 'academic_year_code',
                                                'label' => 'Academic Year', 
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return !empty($model->academicYearCode) ? $model->academicYearCode->name : '';
                                                }
                                                
                                            ], 
                                            [
                                                'attribute' => 'block_code',
                                                'label' => 'Block', 
                                                'filter' => false,
                                                'format' => 'raw', 
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model) {
                                                 return !empty($model->blockCode) ? 'Stream '. $model->blockCode->stream_code. ' ' . $model->blockCode->name : '';
                                                }
                                            ],
                                            [
                                                'attribute' => 'regional_code',
                                                'label' => 'Regional code',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return !empty($model->regionalCode) ? $model->regional_code.'-'.$model->regionalCode->name : '';
                                                }
                                            ],
                                            [
                                                'attribute' => 'subject_code',
                                                'label' => 'Subject',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty($model->subjectCode) ? $model->subject_code.'-'.$model->subjectCode->name : ''    ;
                                                }
                                            ],

                                            [
                                                'attribute' => 'exam_date',
                                                'label' => 'Exam Date',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->exam_date;
                                                }
                                            ],

                                            [
                                                'attribute' => 'sheet_serial_no',
                                                'label' => 'Sheet serial No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                
                                            ],
                                            [
                                                'attribute' => 'fictitious_rollno',
                                                'label' => 'Roll no',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                               
                                            ],
                                            [
                                                'attribute' => 'marks',
                                                'label' => 'Marks',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->marks;
                                                }
                                            ],
                                            
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
//                                                'visibleButtons'=>[
//                                                    'view' => !Yii::$app->user->hasAccountantRole(),
//                                                    'delete' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
//                                                    'hall-ticket' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()),
//                                                    'id-card' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole(),
//                                                    'print' => Yii::$app->user->hasSuperAdminRole() || Yii::$app->user->hasAdminRole() ||
//                                                                Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasOnDemandCheckerRole(),
//                                                    'transaction' => Yii::$app->user->hasAccountantRole(),
//                                                    'login' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
//                                                    'processPayment' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
//                                                    'processReference' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() ||  Yii::$app->user->hasOnDemandMakerRole()),
//                                                     'result_entry' => (Yii::$app->user->hasAdminRole() ||Yii::$app->user->hasStudyCenterRole()) ,
//                                                ],
                                                'template' => '<div class="dropdown scrolling__element--dropdown">'
                                                . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>'
                                                . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                                . '{view}{bookStatus}{hall-ticket}{id-card}{transaction}{print}{login}{processPayment}{processReference}{delete}{result_entry}'
                                                . '</ul>'
                                                . '</div>',
//                                                'buttons' => [
//                                                    'view' => function ($url, $model, $key) use($actionUrl) {
//                                                        return '<li><a href="'.(isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ).'"><i class="icon fa fa-eye"></i> View Details</a></li>';
//                                                    },
//                                                    
//                                                    'hall-ticket' => function ($url, $model, $key) {
//                                                        if($model->application_status == common\models\Student::APPLICATION_STATUS_APPROVED){
//                                                            return '<li><a href="' . yii\helpers\Url::toRoute(['hall-ticket', 'guid' => $model->guid]) . '" target="_blank"><i class="icon fa fa-ticket"></i> Hall Ticket</a></li>';
//                                                        }
//                                                        return '';
//                                                    },
//                                                    'id-card' => function ($url, $model, $key) {
//                                                        if (in_array($model->application_status, [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
//                                                            return '<li><a href="' . yii\helpers\Url::toRoute(['id-card', 'guid' => $model->guid]) . '" target="_blank"><i class="icon fa fa-address-card"></i> I Card</a></li>';
//                                                        }
//                                                        return '';
//                                                    },
//                                                    'print' => function ($url, $model, $key) {
//                                                        return '<li><a href="' . yii\helpers\Url::toRoute(['print-form', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon fa fa-print"></i> Print</a></li>';
//                                                    },
//                                                    'transaction' => function ($url, $model, $key) {
//                                                        return '<li><a href="' . yii\helpers\Url::toRoute(['view-transaction', 'guid' => $model->guid]) . '"><i class="icon fa fa-inr"></i> Transaction</a></li>';
//                                                    },
//                                                    'login' => function ($url, $model, $key) {
//                                                        return '<li><a href="' . yii\helpers\Url::toRoute(['student/auto-login', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon fa fa-key"></i> Auto Login</a></li>';
//                                                    },
//                                                    'processPayment' => function ($url, $model, $key) {
//                                                        return '<li><a href="javascript:;" class="queueTransaction" data-guid="'.$model->guid.'"><i class="icon fa fa-rocket"></i>Update Payment</a></li>';
//                                                    },
//                                                    'processReference' => function ($url, $model, $key) {
//                                                        if($model->pay_status == Student::PAY_STATUS_PAID && $model->reference_no == "" && $model->application_status == Student::APPLICATION_STATUS_PENDING) {
//                                                            return '<li><a href="javascript:;" class="queueReference" data-guid="'.$model->guid.'"><i class="icon fa fa-exchange"></i>Generate Ref Number</a></li>';
//                                                        }
//                                                        return '';
//                                                    },
//                                                    'delete' => function ($url, $model, $key) {
//                                                        return '<li class="red"><a href="' . yii\helpers\Url::toRoute(['delete', 'guid' => $model->guid]) . '" class ="deleteRecord"><i class="icon fa fa-trash"></i> Delete</a></li>';
//                                                    },
//                                                      'result_entry' => function ($url, $model, $key) {
//                                                         if($model->stream_code == \common\models\Stream::STREAM_5CODE  ){
//                                                        return '<li><a href="'. yii\helpers\Url::toRoute(['result-entry', 'guid' => $model->guid] ).'"><i class="icon fa fa-laptop"></i> Result Entry</a></li>';
//                                                         }else{
//                                                             return '';
//                                                         }
//                                                    },
//                                                ],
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