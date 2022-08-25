<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'On Demand Award Entry Media';
$actionUrl = 'award-entry/index';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$actionUrl = 'award-entry/index';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>

<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">  
            <div class="adm-c-tableGrid__wrapper__head">
                
                <?= $this->render('partials/media_search-form.php', ['model' => $searchModel, 'url' => isset($searchUrl) ? $searchUrl : '']) ?>
            </div>
                
            <div class="adm-c-tableGrid__container">
                <div class="table__structure table__structure-scrollable">
                    <div class="table__structure__head"></div>
                    <?php
                        $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class='summary'>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                            'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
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
                                    'class' => 'yii\grid\SerialColumn',
                                    'contentOptions' => function($model) {
                                       return [
                                            //'class' => $model->course_code == \common\models\Course::SECONDARY ? 'course-secondary' : 'course-senior-secondary',
                                        ];
                                     }
                                ],

                                [
                                    'attribute' => 'filename',
                                    'label' => 'Filename', 
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model){
                                        return $model->filename;
                                    }
                                    
                                ], 
                                [
                                    'attribute' => 'total_rows',
                                    'label' => 'Total rows', 
                                    'filter' => false,
                                    'format' => 'raw', 
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model) {
                                     return $model->total_rows;
                                    }
                                ],
                                [
                                    'attribute' => 'processed_rows',
                                    'label' => 'Proccessed Rows',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return $model->processed_rows;
                                    }
                                ],      
                                [
                                    'attribute' => 'success_rows',
                                    'label' => 'Success Rows',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model){
                                        return $model->success_rows;
                                    }
                                ],
                                
                                [
                                    'attribute' => 'failed_rows',
                                    'label' => 'Failed Rows',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return $model->failed_rows;
                                    }
                                ],
                                [
                                    'attribute' => 'created_on',
                                    'label' => 'Created On',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' =>  function ($model) {
                                                    return \components\Helper::convertNetworkTimeZone($model->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC');
                                                }
                                ],
//                                            [
//                                                'header' => 'Action',
//                                                'class' => 'yii\grid\ActionColumn',
////                                                'visibleButtons'=>[
////                                                    'view' => !Yii::$app->user->hasAccountantRole(),
////                                                    'delete' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
////                                                    'hall-ticket' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()),
////                                                    'id-card' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole(),
////                                                    'print' => Yii::$app->user->hasSuperAdminRole() || Yii::$app->user->hasAdminRole() ||
////                                                                Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasOnDemandCheckerRole(),
////                                                    'transaction' => Yii::$app->user->hasAccountantRole(),
////                                                    'login' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
////                                                    'processPayment' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
////                                                    'processReference' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() ||  Yii::$app->user->hasOnDemandMakerRole()),
////                                                     'result_entry' => (Yii::$app->user->hasAdminRole() ||Yii::$app->user->hasStudyCenterRole()) ,
////                                                ],
//                                                'template' => '<div class="dropdown scrolling__element--dropdown">'
//                                                . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>'
//                                                . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
//                                                . '{view}{bookStatus}{hall-ticket}{id-card}{transaction}{print}{login}{processPayment}{processReference}{delete}{result_entry}'
//                                                . '</ul>'
//                                                . '</div>',
////                                                'buttons' => [
////                                                    'view' => function ($url, $model, $key) use($actionUrl) {
////                                                        return '<li><a href="'.(isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ).'"><i class="icon fa fa-eye"></i> View Details</a></li>';
////                                                    },
////                                                    
////                                                    'hall-ticket' => function ($url, $model, $key) {
////                                                        if($model->application_status == common\models\Student::APPLICATION_STATUS_APPROVED){
////                                                            return '<li><a href="' . yii\helpers\Url::toRoute(['hall-ticket', 'guid' => $model->guid]) . '" target="_blank"><i class="icon fa fa-ticket"></i> Hall Ticket</a></li>';
////                                                        }
////                                                        return '';
////                                                    },
////                                                    'id-card' => function ($url, $model, $key) {
////                                                        if (in_array($model->application_status, [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
////                                                            return '<li><a href="' . yii\helpers\Url::toRoute(['id-card', 'guid' => $model->guid]) . '" target="_blank"><i class="icon fa fa-address-card"></i> I Card</a></li>';
////                                                        }
////                                                        return '';
////                                                    },
////                                                    'print' => function ($url, $model, $key) {
////                                                        return '<li><a href="' . yii\helpers\Url::toRoute(['print-form', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon fa fa-print"></i> Print</a></li>';
////                                                    },
////                                                    'transaction' => function ($url, $model, $key) {
////                                                        return '<li><a href="' . yii\helpers\Url::toRoute(['view-transaction', 'guid' => $model->guid]) . '"><i class="icon fa fa-inr"></i> Transaction</a></li>';
////                                                    },
////                                                    'login' => function ($url, $model, $key) {
////                                                        return '<li><a href="' . yii\helpers\Url::toRoute(['student/auto-login', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon fa fa-key"></i> Auto Login</a></li>';
////                                                    },
////                                                    'processPayment' => function ($url, $model, $key) {
////                                                        return '<li><a href="javascript:;" class="queueTransaction" data-guid="'.$model->guid.'"><i class="icon fa fa-rocket"></i>Update Payment</a></li>';
////                                                    },
////                                                    'processReference' => function ($url, $model, $key) {
////                                                        if($model->pay_status == Student::PAY_STATUS_PAID && $model->reference_no == "" && $model->application_status == Student::APPLICATION_STATUS_PENDING) {
////                                                            return '<li><a href="javascript:;" class="queueReference" data-guid="'.$model->guid.'"><i class="icon fa fa-exchange"></i>Generate Ref Number</a></li>';
////                                                        }
////                                                        return '';
////                                                    },
////                                                    'delete' => function ($url, $model, $key) {
////                                                        return '<li class="red"><a href="' . yii\helpers\Url::toRoute(['delete', 'guid' => $model->guid]) . '" class ="deleteRecord"><i class="icon fa fa-trash"></i> Delete</a></li>';
////                                                    },
////                                                      'result_entry' => function ($url, $model, $key) {
////                                                         if($model->stream_code == \common\models\Stream::STREAM_5CODE  ){
////                                                        return '<li><a href="'. yii\helpers\Url::toRoute(['result-entry', 'guid' => $model->guid] ).'"><i class="icon fa fa-laptop"></i> Result Entry</a></li>';
////                                                         }else{
////                                                             return '';
////                                                         }
////                                                    },
////                                                ],
//                                                'headerOptions' => [
//                                                    'width' => '15%',
//                                                    'class' => 'scrolling__element head'
//                                                ],
//                                                'contentOptions' => [
//                                                    'class' => 'scrolling__element no-padding'
//                                                ]
//                                            ],
                            ],
                        ]);

                        $gridView->end();
                    ?>
                </div>
            </div>   
        </div>
    </section>
</div>
