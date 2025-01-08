<?php

use common\models\ListType;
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
                    <?= $this->render('/study-center/partials/_search-form.php', ['model' => $searchModel]) ?>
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
                                                'attribute' => 'is_active',
                                                'label' => 'Change Status Request',
                                                'format' => 'raw',
                                                'filter' => false,
                                                 'visible' => Yii::$app->user->hasRegionalCenterRole(),
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if ($model->status_update_inprocess == 1) {
                                                        return "<span class='badge badge-danger' ><span class='title'>Status Change Requested</span> <i class='fa fa-spin fa-spinner spinner'></i></span>";
                                                    }
                                                    return Html::a("<span class='badge badge-info' ><span class='title'>Status Change Request</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", [
                                                        'class' => 'updateStatusRequest', 
                                                        'title' => 'Active', 
                                                        'data-guid' => $model->guid, 
                                                        'data-status' => $model->is_active, 
                                                        'data-reason' => $model->status_reason_id, 
                                                        'data-name' => $model->name, 
                                                        'data-code' => $model->code]);
                                                },
                                            ],
                                            [
                                                'attribute' => 'is_active',
                                                'label' => 'Change Status',
                                                'format' => 'raw',
                                                'filter' => false,
                                                 'visible' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole(),
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    //if ($model->is_active == 1) {
                                                        return Html::a("<span class='badge badge-info' ><span class='title'>Change Status</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active','data-guid' => $model->guid, 'data-status' => $model->is_active, 'data-reason' => $model->status_reason_id]);
//                                                    }
//                                                    elseif($model->is_active == 0) {
//                                                        return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive','data-guid' => $model->guid]);
//                                                    }
//                                                    else{
//                                                        return Html::a("<span class='badge badge-danger'><span class='title'>Disaccred</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive','data-guid' => $model->guid]);
//                                                    }
                                                },
                                            ],
                                            [
                                                'attribute' => 'is_active',
                                                'label' => 'Status',
                                                'format' => 'raw',
                                                'filter' => false,
                                                //'visible' => Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudyCenterAccrediationRole(),
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if ($model->is_active == 1) {
                                                        return "<span class='badge badge-success' ><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>";
                                                    }
                                                    elseif($model->is_active == 0) {
                                                        return "<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>";
                                                    }
                                                    else{
                                                        return "<span class='badge badge-danger'><span class='title'>Disaccrediated</span> <i class='fa fa-spin fa-spinner spinner'></i></span>";
                                                    }
                                                },
                                            ],  
                                            [
                                                'attribute' => 'is_user',
                                                'label' => 'Is User',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    $userConnectionModel = common\models\UserConnection::findByStudyCenterId($model->id);
                                                    if ($userConnectionModel == NULL) {
                                                        return "<span class='badge badge-danger' ><span class='title'>No</span> <i class='fa fa-spin fa-spinner spinner'></i></span>";
                                                    }
                                                    else {
                                                        return "<span class='badge badge-success'><span class='title'>Yes</span> <i class='fa fa-spin fa-spinner spinner'></i></span>";
                                                    }
                                                },
                                            ],  
                                            [
                                                'attribute' => 'short_fee',
                                                'label' => 'Short Fee',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'value' => function ($model) {
                                                    return "<span class='badge badge-success'><span class='title'><a href=". Url::toRoute(['/study-center/short-fee', 'guid' => $model->guid]) ." target='_blank'>Add</a></span> <i class='fa fa-spin fa-spinner spinner'></i></span>";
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
                                                'attribute' => 'accreditation_date',
                                                'label' => 'Accreditation Date',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return \components\Helper::convertNetworkTimeZone($model->accreditation_date, 'd-m-Y', Yii::$app->timeZone, 'UTC');
                                                }
                                            ], 
                                            [
                                                'attribute' => 'accreditation_media_id',
                                                'label' => 'Accreditation Media',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    //echo "<pre>";
                                                   //print_r($model);exit;
                                                    if ($model->accreditation_media_id) {
                                                        //return $model->accreditationMedia->cdn_path;
                                                return Html::a("<span class='fa fa-file-pdf-o'><span class='title'></span>", Yii::$app->amazons3->getPrivateMediaUrl($model->accreditationMedia->cdn_path), ['class' => 'media', 'title' => $model->accreditationMedia->filename, 'data-fancybox' => '']);
                                            }
                                                }
                                            ],
                                            
                                            [
                                                'attribute' => 'seat',
                                                'header' => 'Seat Details',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'visible' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() ,
                                                'value' => function ($model) {
                                                    if ($model->id) {
                                                        return Html::a("<span class='badge badge-info'><span class='title'>Seat Detail</span></span>", [yii\helpers\Url::toRoute(['study-center-seat/index', 'studyCenterId' => $model->id])], ['class' => 'FeeDetail', 'title' => 'Seat Detail', 'target' => '_blank']);
                                                    }
                                                },
                                            ],
                                            [
                                                'attribute' => 'study_center_category',
                                                'label'=>'Category',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) use($studyCenterCategories) {
                                                    return isset($studyCenterCategories[$model->category]) ? $studyCenterCategories[$model->category] :'-';
                                                },
                                            ],
                                            [
                                                'attribute' => 'code',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'state_code',
                                                'label'=>'State',
                                                'value'=>function($model){
                                                return isset($model->state_code) ? $model->stateCode->name : '-';
                                                
                                                }
                                            ],
                                            [
                                                'attribute' => 'district_code',
                                                'label'=>'District',
                                                'value'=>function($model){
                                                return isset($model->district_code) ? $model->districtCode->name : '-';
                                             
                                                }
                                            ],
                                            [
                                                'attribute' => 'name',
                                                'label'=>'Name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return isset($model->name) ? strtoupper($model->name) :'-';
                                                },
                                            ],
                                            [
                                                'attribute' => 'gender_for',
                                                'label'=>'Gender',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) use($genderList) {
                                                    return isset($genderList[$model->gender_for]) ? $genderList[$model->gender_for] :'-';
                                                },
                                            ],
//                                            [
//                                                'attribute' => 'jail',
//                                                'format'=>'html',
//                                                'filter' => false,
//                                                'sortLinkOptions' => ['class' => 'sort'],
//                                                'value' => function ($model) {
//                                                    return ($model->jail== 1) ? '<i class="fa fa-check"></i>' :'<i class="fa fa-close"></i>';
//                                                },
//                                            ],
                                            [
                                                'attribute' => 'study_center_type',
                                                'label'=>'Study Center Type',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) use($studyCenterTypes) {
                                                    return isset($studyCenterTypes[$model->study_center_type]) ? $studyCenterTypes[$model->study_center_type] :'-';
                                                },
                                            ],
                                            [
                                                'attribute' => 'is_science',
                                                'label' => 'Science',
                                                'format'=>'html',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return ($model->is_science== 1) ? '<i class="fa fa-check"></i>' :'<i class="fa fa-close"></i>';
                                                },
                                            ], 
                                            [
                                                'attribute' => 'renewal_required',
                                                'label' => 'Renewal Required',
                                                'format'=>'html',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return ($model->renewal_required== 1) ? '<i class="fa fa-check"></i>' :'<i class="fa fa-close"></i>';
                                                },
                                            ], 
                                            [
                                                'attribute' => 'address1'
                                            ],
                                            [
                                                'attribute' => 'email',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return \components\Helper::emailMasking($model->email);
                                                },
                                            ],
                                            [
                                                'attribute' => 'phone_no',
//                                                'value' => function ($model) {
//                                                    return \components\Helper::mask($model->phone_no, 0, 7);
//                                                },
                                            ],            
                                            [
                                                'header' => 'ACTION',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => $actions,
                                                'visible' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudyCenterAccrediationRole()  ,
                                                'template' => '<div class="action-bars dropdown show">'
                                    . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a>'
                                    . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                    . '{update}{delete}{logs}{comment}{view}{vocational-subjects}'
                                    . '</ul>'
                                    . '</div>',
                                                'buttons' => [
                                                    'update' => function ($url, $model, $key) {
//                                                       
                                                       return '<li><a class="dropdown-item action-bars__link update"  href="' . yii\helpers\Url::toRoute(['study-center/save', 'guid' => $model->guid]) . '" target="_blank"><i class="fa fa-edit"></i> Update Details </a></li>'; 
                                                    },
                                                    'delete' => function ($url, $model, $key) {
//                                                            
                                                        return '<li><a class="dropdown-item action-bars__link delete deleteConfirmation " href="' . yii\helpers\Url::toRoute(['study-center/delete', 'guid' => $model->guid]) . '" target="_blank"><i class="fa fa-trash"></i> Delete </a></li>';   
                                                        },
                                                    'logs' => function ($url, $model, $key) {
//                                                       
                                                        return '<li><a class="dropdown-item action-bars__link update" href="' . yii\helpers\Url::toRoute(['study-center/view', 'guid' => $model->guid]) . '" target="_blank"><i class="fa fa-eye"></i> Status Logs </a></li>';   
                                                    },
                                                    'comment' => function ($url, $model, $key) {
//                                                        
                                                        return '<li><a class="dropdown-item action-bars__link update" href="' . yii\helpers\Url::toRoute(['study-center/add-remark', 'guid' => $model->guid]) . '" target="_blank"><i class="fa fa-comment"></i> Add Remark </a></li>';
                                                    },
                                                    'view' => function ($url, $model, $key) {
//                                                        
                                                        return '<li><a class="dropdown-item action-bars__link update" href="' . yii\helpers\Url::toRoute(['study-center/remark', 'guid' => $model->guid]) . '" target="_blank"><i class="fa fa-eye"></i> View Remark </a></li>';
                                                    },
                                                    'vocational-subjects' => function ($url, $model, $key) {
                                                      if($model->category == \common\models\StudyCenter::CATEGORY_OBE){
                                                        return '<li><a class="dropdown-item action-bars__link update"  href="' . yii\helpers\Url::toRoute(['study-centre-subject/study-centre-subject-save', 'guid' => $model->guid]) . '" target="_blank"><i class="fa fa-edit"></i> Vocational Subject Details </a></li>'; 
                                                      }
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
                                                            
                                                    [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => '{password}',
                                                'visible' => Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasRegionalCenterRole(),
                                                'buttons' => [
                                                    'password' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-key"></i>', yii\helpers\Url::toRoute(['study-center/change-password', 'guid' => $model->guid]), [
                                                            'title' => Yii::t('yii', 'Change Password'),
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
                                    <?php Pjax::end() ?>
                        </div>
                    </section>
                </div> 
            </div>
        </div>
</div>
<div id="statusModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-bell"></i>Message</h4>
            </div>
            <div class="modal-body">
                <p class="notyMessage">Choose the Status</p>
                <div class="form-group">
                    <select class="chzn-select js_aiStatus">
                        <option value="">Select Status</option>
                        <?php if(!empty($statusList)): ?>
                            <?php foreach ($statusList as $key => $val): ?>
                               
                                <option value="<?= $key ?>"><?= $val ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <p class="notyReason">Select Reason to Change</p>
                <div class="form-group">
                    <select class="chzn-select js_aiReason">
                        <option value="">Select Reason to Change</option>
                        <?php if(!empty($aiReasonDropdown)): ?>
                            <?php foreach ($aiReasonDropdown as $key => $val): ?>
                               
                                <option value="<?= $key ?>"><?= $val ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="button grey small" data-dismiss="modal">Cancel</button>
                <button type="button" class="button blue small js-confirmMessage">Confirm</button>
            </div>
        </div>
    </div>
</div>
<div id="statusChangeRequestModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="max-height: inherit">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" style="width: 90%;"><i class="fa fa-bell"></i><span id="titleMsg"></span></h4>
            </div>
            <div class="modal-body">
                <p class="notyMessage">Choose the Status</p>
                <div class="form-group">
                    <select class="chzn-select sc-status">
                        <option value="">Select Status</option>
                        <?php if(!empty($statusList)): ?>
                            <?php foreach ($statusList as $key => $val): ?>
                               
                                <option value="<?= $key ?>"><?= $val ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <p class="notyReason">Select Reason to Change</p>
                <div class="form-group">
                    <select class="chzn-select sc-reason">
                        <option value="">Select Reason to Change</option>
                        <?php if(!empty($aiReasonDropdown)): ?>
                            <?php foreach ($aiReasonDropdown as $key => $val): ?>
                               
                                <option value="<?= $key ?>"><?= $val ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <p>Supporting Document <span style="color:red">*</span></p>
                <div class="form-group field-subjectexpertform-profile_media has-success">
                    <label class="control-label button blue" for="fileUploadInput"><p class="mb-0" aria-hidden="true">Upload</p></label>
                    <span id="scFileName"></span>
                    <div class="fileuploadsection">
                        <div class="file-upload-wrapper">
                            <input style="display:none;" type="file" id="fileUploadInput" class="file-upload-field" aria-invalid="false">
                        </div>
                    </div>
                    <p class="help-block help-block-error"></p>
                </div>
                <p class="notyMessage">Choose a reason to change the Status.</p>
                <div class="form-group">
                    <textarea class="form-conrol comments" placeholder="Comments..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="button grey small" data-dismiss="modal">Cancel</button>
                <button type="button" class="button blue small confirmMessage">Confirm</button>
            </div>
        </div>
    </div>
</div>
<script>
    var aiActiveStatusDropdown = JSON.parse('<?=json_encode(ListType::getAiStatusReasonDropdown(['type' => ListType::AI_STATUS_ACTIVE_REASON]))?>')
    var aiInactiveStatusDropdown = JSON.parse('<?=json_encode(ListType::getAiStatusReasonDropdown(['type' => ListType::AI_STATUS_INACTIVE_REASON]))?>')
    var aiDissacreditStatusDropdown = JSON.parse('<?=json_encode(ListType::getAiStatusReasonDropdown(['type' => ListType::AI_STATUS_DISACCREDIT_REASON]))?>')
</script>