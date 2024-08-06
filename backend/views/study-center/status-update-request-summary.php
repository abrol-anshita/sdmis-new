<?php

use common\models\AuthItem;
use common\models\StudyCenterStatus;
use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;
use yii\helpers\ArrayHelper;


$genderList = \common\models\StudyCenter::getGenderForList();
$studyCenterTypes = common\models\StudyCenter::getStudyCenterType();
$studyCenterCategories = common\models\StudyCenter::getStudyCenterCategories();
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->registerJs('StudyCenterController.inactiveSC();');
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$statusList = ['1' => 'Active', '0' =>'Inactive', '2' => 'Disaccrediated'];
$aiReasonDropdown = common\models\ListType::getAiStatusReasonDropdown();
$actions = '';
if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()){
    $actions = '{update}{delete}{logs}{comment}{view}{password}';
}
if(Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudyCenterAccrediationRole()){
    $actions = '{update}';
}

$url =  Url::toRoute(['study-center/save']);

$this->title = 'Summary';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Study Center', 'url' => Url::toRoute(['study-center/save'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudyCenterAccrediationRole()){
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];
}

?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>


<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                    <?= $this->render('/study-center/partials/_search_status-update-request-form.php', ['model' => $searchModel]) ?>
                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            
                            <?php Pjax::begin(['id' => 'studyCenterList']); ?>
                            <?php
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'summary' => "<div class=''>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                                        'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                                        'dataProvider' => $dataProvider,
                                        'filterSelector' => "input[name='CountrySearch[search]']",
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
                                                'class' => 'yii\grid\SerialColumn'
                                            ],
                                            [
                                                'attribute' => 'is_approved',
                                                'label' => 'Request Status',
                                                'format' => 'raw',
                                                'filter' => false,
                                                //'visible' => Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudyCenterAccrediationRole(),
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if ($model->is_approved == 1) {
                                                        return "<span class='badge badge-success' ><span class='title'>Approved</span> <i class='fa fa-spin fa-spinner spinner'></i></span>";
                                                    } elseif($model->is_approved == 2) {
                                                        return "<span class='badge badge-danger'><span class='title'>Rejected</span> <i class='fa fa-spin fa-spinner spinner'></i></span>";
                                                    } else{
                                                        return "<span class='badge badge-danger'><span class='title'>Pending</span> <i class='fa fa-spin fa-spinner spinner'></i></span>";
                                                    }
                                                },
                                            ], 
                                            [
                                                'attribute' => 'status',
                                                'label' => 'Study Center Status Proposed',
                                                'format' => 'raw',
                                                'filter' => false,
                                                //'visible' => Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudyCenterAccrediationRole(),
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if ($model->studyCenter->is_active == StudyCenterStatus::STATUS_ACTIVE) {
                                                        return "<span class='badge badge-success' ><span class='title'>Active</span></span>";
                                                    } elseif($model->studyCenter->is_active == StudyCenterStatus::STATUS_INACTIVE) {
                                                        return "<span class='badge badge-warning'><span class='title'>Inactive</span></span>";
                                                    } elseif($model->studyCenter->is_active == StudyCenterStatus::STATUS_DISACCREDIATED) {
                                                        return "<span class='badge badge-danger'><span class='title'>DisAccrediated</span></span>";
                                                    }
                                                },
                                            ],
                                            [
                                                'attribute' => 'status_reason_id',
                                                'label'=>'Status Update Reason',
                                                'value'=>function($model){
                                                    return isset($model->statusReason->name) ? $model->statusReason->name : '-';
                                                }
                                            ],
                                            [
                                                'attribute' => 'created_on',
                                                'label' => 'Date',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return \components\Helper::convertNetworkTimeZone($model->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC');
                                                }
                                            ], 
                                            [
                                                'attribute' => 'code',
                                                'label'=>'Study Center Code',
                                                'value'=>function($model){
                                                return isset($model->studyCenter->code) ? $model->studyCenter->code : '-';
                                                
                                                }
                                            ],
                                            [
                                                'attribute' => 'name',
                                                'label'=>'Study Center',
                                                'value'=>function($model){
                                                return isset($model->studyCenter->name) ? strtoupper($model->studyCenter->name) : '-';
                                             
                                                }
                                            ],  
                                            [
                                                'attribute' => 'media_id',
                                                'label'=>'Supporting Document',
                                                "format" => 'raw',
                                                'value'=>function($model){
                                                    // print_r($model->media);
                                                    if (!empty($model->media)) {
                                                        $fileUrl = Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path);
                                                        return '<a class="dropdown-item" href="javascript:void(0)" onclick="viewDocument(\''.$fileUrl.'\', \''.$model->media->media_type.'\')"><i class="icon far fa-eye"></i></a>';
                                                    }
                                                    
                                                    return isset($model->media) ? strtoupper($model->studyCenter->cdn_path) : '-';
                                                }
                                            ],        
                                            [
                                                'header' => 'ACTION',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => $actions,
                                                'visible' => Yii::$app->user->can(AuthItem::STUDY_CENTRE_UPDATE_REQUEST)  ,
                                                'template' => '<div class="action-bars dropdown show"><a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a><ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">{approve}{reject}{view}</ul></div>',
                                                'buttons' => [
                                                    'approve' => function ($url, $model, $key) {
                                                        return '<li><a class="dropdown-item action-bars__link updateStatusRequestAction" href="javascript:void(0)" data-action="1" data-guid="' . $model->guid . '" data-newstatus="' .StudyCenterStatus::getStudyCenterStatusTitle($model->status). '" data-statusreason="'.$model->statusReason->name.'"><i class="fa fa-check"></i> Approve </a></li>'; 
                                                    },
                                                    'reject' => function ($url, $model, $key) {
                                                        return '<li><a class="dropdown-item action-bars__link updateStatusRequestAction" href="javascript:void(0)" data-action="2" data-guid="' . $model->guid . '" data-newstatus="' .StudyCenterStatus::getStudyCenterStatusTitle($model->status). '" data-statusreason="'.$model->statusReason->name.'"><i class="fa fa-times"></i> Reject </a></li>'; 
                                                    },
                                                    'view' => function ($url, $model, $key) {
                                                        return '<li><a class="dropdown-item action-bars__link view" href="' . yii\helpers\Url::toRoute(['study-center/view-status-update-request', 'guid' => $model->guid]) . '" target="_blank" rel="noopener noreferrer"><i class="fa fa-eye"></i> View </a></li>';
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
                                    <?php Pjax::end() ?>
                        </div>
                    </section>
                </div> 
            </div>
        </div>
</div>
<?= $this->render('partials/_sc-status-update-request-action-modal.php') ?>
<?= $this->render('partials/_study-center-status-document-modal.php')?>