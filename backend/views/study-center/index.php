<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'Study Center Manager';
$this->params['breadcrumbs'][] = ['label' => $this->title];
$genderList = \common\models\StudyCenter::getGenderForList();
$studyCenterTypes = common\models\StudyCenter::getStudyCenterType();
$studyCenterCategories = common\models\StudyCenter::getStudyCenterCategories();
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->registerJs('StudyCenterController.inactiveSC();');
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$statusList = ['1' => 'Active', '0' =>'Inactive', '2' => 'Disaccrediated'];
$actions = '';
if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()){
    $actions = '{update}{delete}{logs}{comment}{view}{password}';
}
if(Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudyCenterAccrediationRole()){
    $actions = '{update}';
}

?>
<div class="page__bar">
<div class="container">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="section">
                <h2 class="section__heading"><?= $this->title ?></h2>
            </div>
        </div>
    </div>
</div>
</div>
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
                                    <div class="section-head--title"><?= $this->title; ?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                        <?php if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudyCenterAccrediationRole()) : ?>
                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['study-center/save']) ?>"><i class="fa fa-plus"></i> New</a>
                                        </div>
                                         <?php endif; ?>
<!--                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['study-center/import']) ?>">Import</a>
                                        </div>-->
                                    </div>
                                </div>
                                <?= $this->render('/study-center/partials/_search-form.php', ['model' => $searchModel]) ?>
                            </div>
                            <?php Pjax::begin(['id' => 'studyCenterList']); ?>
                            <?php
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table__bottom-section table__bottom-section--border-bottom'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>\n<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'dataProvider' => $dataProvider,
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                            'firstPageLabel' => '<<',
                                            'lastPageLabel' => '>>',
                                        ],
                                        'columns' => [
                                            [
                                                'class' => 'yii\grid\SerialColumn'
                                            ],
                                            [
                                                'attribute' => 'is_active',
                                                'label' => 'Change Status',
                                                'format' => 'raw',
                                                'filter' => false,
                                                 'visible' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() ,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    //if ($model->is_active == 1) {
                                                        return Html::a("<span class='badge badge' ><span class='title'>Change Status</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active','data-guid' => $model->guid, 'data-status' => $model->is_active]);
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
                                                'header' => 'ACTION',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => $actions,
                                                'visible' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudyCenterAccrediationRole()  ,
                                                'template' => '<div class="dropdown scrolling__element--dropdown">'
                                    . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>'
                                    . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                    . '{update}{delete}{logs}{comment}{view}{vocational-subjects}'
                                    . '</ul>'
                                    . '</div>',
                                                'buttons' => [
                                                    'update' => function ($url, $model, $key) {
//                                                        return Html::a('<i class="fa fa-pencil"></i>', Url::toRoute(['study-center/save', 'guid' => $model->guid]), [
//                                                                    'title' => Yii::t('yii', 'Update'),
//                                                                    'data-pjax' => '0',
//                                                                    'class' => 'update'
//                                                        ]);
                                                       return '<li><a class="update"  href="' . yii\helpers\Url::toRoute(['study-center/save', 'guid' => $model->guid]) . '" target="_blank"><i class="fa fa-pencil"></i> Update Details </a></li>'; 
                                                    },
                                                    'delete' => function ($url, $model, $key) {
//                                                            return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['study-center/delete', 'guid' => $model->guid]), [
//                                                                'title' => Yii::t('yii', 'Delete'),
//                                                                'class' => 'delete deleteRecord'
//                                                            ]);
                                                        return '<li><a class="delete deleteRecord" href="' . yii\helpers\Url::toRoute(['study-center/delete', 'guid' => $model->guid]) . '" target="_blank"><i class="fa fa-trash"></i> Delete </a></li>';   
                                                        },
                                                    'logs' => function ($url, $model, $key) {
//                                                        return Html::a('<i class="fa fa-eye"></i>', Url::toRoute(['study-center/view', 'guid' => $model->guid]), [
//                                                                    'title' => Yii::t('yii', 'Status Logs'),
//                                                                    'data-pjax' => '0',
//                                                                    'class' => 'update'
//                                                        ]);
                                                        return '<li><a class="update" href="' . yii\helpers\Url::toRoute(['study-center/view', 'guid' => $model->guid]) . '" target="_blank"><i class="fa fa-eye"></i> Status Logs </a></li>';   
                                                    },
                                                    'comment' => function ($url, $model, $key) {
//                                                        return Html::a('<i class="fa fa-comment"></i>', Url::toRoute(['study-center/add-remark', 'guid' => $model->guid]), [
//                                                                    'title' => Yii::t('yii', 'Add Remark'),
//                                                                    'data-pjax' => '0',
//                                                                    'class' => 'update'
//                                                        ]);
                                                        return '<li><a class="update" href="' . yii\helpers\Url::toRoute(['study-center/add-remark', 'guid' => $model->guid]) . '" target="_blank"><i class="fa fa-comment"></i> Add Remark </a></li>';
                                                    },
                                                    'view' => function ($url, $model, $key) {
//                                                        return Html::a('<i class="fa fa-eye"></i>', Url::toRoute(['study-center/remark', 'guid' => $model->guid]), [
//                                                                    'title' => Yii::t('yii', 'View Remark'),
//                                                                    'data-pjax' => '0',
//                                                                    'class' => 'update'
//                                                        ]);
                                                        return '<li><a class="update" href="' . yii\helpers\Url::toRoute(['study-center/remark', 'guid' => $model->guid]) . '" target="_blank"><i class="fa fa-eye"></i> View Remark </a></li>';
                                                    },
                                                    'vocational-subjects' => function ($url, $model, $key) {
                                                      if($model->category == \common\models\StudyCenter::CATEGORY_OBE){
                                                        return '<li><a class="update"  href="' . yii\helpers\Url::toRoute(['study-centre-subject/study-centre-subject-save', 'guid' => $model->guid]) . '" target="_blank"><i class="fa fa-pencil"></i> Vocational Subject Details </a></li>'; 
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
                                                'header' => 'ACTION',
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
    </section>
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
                    <select class="chzn-select sc-status">
                        <option value="">Select Status</option>
                        <?php if(!empty($statusList)): ?>
                            <?php foreach ($statusList as $key => $val): ?>
                               
                                <option value="<?= $key ?>"><?= $val ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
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