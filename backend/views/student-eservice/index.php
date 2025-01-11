<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\StudentEservice;

if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudyCenterAccrediationRole()){

}

$typeArr = \common\models\Eservice::getList();
$params['selectCols'] = array('id', 'guid');
$historyUrl = 'history';
Yii::$app->session->set('summaryUrl', Url::current([], TRUE));
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$actionDropdown = '';
$role = '';
if(Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminRole()|| Yii::$app->user->hasStudentEserviceApproverRole()){



$actionDropdown = "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2'><div class='form-grider cop-form design1 mb-0'><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48 '>"
        . "<select class='chzn-select selectAction' data-role='$role'>"
        . "<option value='approve'>Approve Request</option>"
        . "<option value='reject'>Reject Request</option>"
        . "<option value='sendMessage'>Send Message</option>"
        . "<option value='sendEmail'>Send Email</option>"
         . "</select>"
        . "</div></div></div>"
        . "<div class='filters-wrapper__action mb-0'><div class='adm-c-button ml-5'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1 triggerAction'>Apply</a></div></div></div>";
} elseif(Yii::$app->user->hasStudentEserviceViewerRole()){
   

        $actionDropdown = "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2'><div class='form-grider cop-form design1 mb-0'><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48 '>"
        . "<select class='chzn-select selectAction' data-role='$role'>"
        . "<option value='sendMessage'>Send Message</option>"
        . "<option value='sendEmail'>Send Email</option>"
        . "<option value='exportAddress'>Export Address</option>"
        . "</select>"
        . "</div></div></div>"
        . "<div class='filters-wrapper__action mb-0'><div class='adm-c-button ml-5'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1 triggerAction'>Apply</a></div></div></div>";

}
else{
    

        $actionDropdown = "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2'><div class='form-grider cop-form design1 mb-0'><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48 '>"
        . "<select class='chzn-select selectAction' data-role='$role'>"
        . "<option value='sendMessage'>Send Message</option>"
        . "<option value='sendEmail'>Send Email</option>"
        . "</select>"
        . "</div></div></div>"
        . "<div class='filters-wrapper__action mb-0'><div class='adm-c-button ml-5'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1 triggerAction'>Apply</a></div></div></div>";
}
$this->registerJs('StudentEserviceController.rejectEservice();');
$this->registerJs('StudentEserviceController.confirmEservice();');
$this->registerJs('StudentEserviceController.bulkApprove();');
$this->registerJs('StudentEserviceController.callStudent();');
//$this->registerJs('StudentEserviceController.sendMessage();');
//$this->registerJs('StudentEserviceController.sendEmail();');
$this->title = 'Student E-Service Manager';

$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard ', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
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
                    <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                </div>
                <div class="adm-c-tableGrid__container adm-c-tableGrid__container--scrolling">
                    <div class="table__structure table__structure-scrollable">
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                //'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                'layout' => "<div class='table--additionalOptions'><div class='select-section'>$actionDropdown</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                'filterSelector' => "input[name='ListTypeSearch[name]'],input[name='ListTypeSearch[type]']",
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
                                    ],
                                    [
                                        'class' => 'yii\grid\CheckboxColumn',
                                        'name' => 'id',
                                        'checkboxOptions' => ['class' => 'checkboxMessages', 'label' => '<span></span>', 'labelOptions' => ['class' => 'custom-checkbox']],
                                        //'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudentEserviceApproverRole()),
                                        'header' => Html::checkBox('id_all', false, [
                                            'class' => 'select-on-check-all',
                                            'label' => '<span></span>',
                                            'labelOptions' => ['class' => 'custom-checkbox']
                                        ]),
                                    ], 
                                    [
                                        'attribute' => 'eservice_id',
                                        'label' => 'E-Service', 
                                        'format' => 'html',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) use($typeArr) {
                                            return isset($typeArr[$data->eservice_id]) ? $typeArr[$data->eservice_id] : $data->eservice_id;
                                        },
                                    ],
                                    [
                                        'attribute' => 'academic_year_code',
                                        'label' => 'Academic Year', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return (isset($model->student->academic_year_code)) ? $model->student->academic_year_code : '';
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
                                    'attribute' => 'name',
                                    'label' => 'Student Name', 
                                    'filter' => false,
                                    'format' => 'raw', 
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model) use($actionUrl){
                                     return '<a href="'.(isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ).'" class="link-blue">'.strtoupper( $model->student->name ).'</a>'; 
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
                                    ['attribute' => 'request_id','sortLinkOptions' => ['class' => 'sort'],],
                                        [
                                        'attribute' => 'status',
                                        'label' => 'Request Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                           if ($model->status === common\models\StudentEservice::STATUS_APPROVED) {
                                                return '<div class="check-status green__color">Approved</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_REJECTED) {
                                                return '<div class="check-status red__color">Rejected</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_VERIFIED) {
                                                return '<div class="check-status green__color">Verified</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_REVERIFIED) {
                                                return '<div class="check-status green__color">Re-Verified</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_FINALVERIFIED) {
                                                return '<div class="check-status green__color">Final Verified</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_FORWARDED) {
                                                return '<div class="check-status green__color">Forwarded to DIR</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_FORWARDED_EVAL_VERIFIER) {
                                                return '<div class="check-status green__color">Forwarded to Eval Verifier</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_FORWARDED_EVAL_APPROVER) {
                                                return '<div class="check-status green__color">Forwarded to Eval Approver</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_SUSPENDED) {
                                                return '<div class="check-status green__color">Suspended</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_HIGHLIGHTED) {
                                                return '<div class="check-status green__color">Marked Master Name exists</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_FORWARD_TO_COMPUTER_UNIT) {
                                                return '<div class="check-status red__color">Forwarded To Computer Unit</div>';
                                            }
                                            else {
                                                return '<div class="check-status red__color">Pending</div>';
                                            }

                                            return '-';
                                        },
                                    ],
                                    [
                                        'attribute' => 'created_on',
                                        'label' => 'Request Date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::convertNetworkTimeZone($model->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC');
                                        }
                                    ],
                                    [
                                        'attribute' => 'modified_on',
                                        'label' => 'Approval Date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                             // Fetch the latest activity for the student
                                            $latestActivity = $model->getStudentActivities()
                                                ->orderBy(['created_on' => SORT_DESC]) // Sort by created_on in descending order
                                                ->one(); // Get the first result, which is the latest activity

                                            // Check if the latest activity exists and has an 'APPROVED' status
                                            if ($latestActivity && $latestActivity->application_status === common\models\StudentEservice::STATUS_APPROVED) {
                                                return \components\Helper::convertNetworkTimeZone($latestActivity->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC');
                                            }

                                            // Check if the eservice_id is one of the auto-approved eservices
                                            if (in_array($model->eservice_id, \common\models\Eservice::autoApprovedEservices(), true)) {
                                                return \components\Helper::convertNetworkTimeZone($model->modified_on, 'd-m-Y', Yii::$app->timeZone, 'UTC');
                                            }

                                            // Return '-' if no approved status or no matching conditions
                                            return '-';
    }
                                    ],    
                                    
                                    
                                    [
                                        'attribute' => 'admin_action',
                                        'filter' => false,
                                        'format' => 'raw',
                                        'visible' => (Yii::$app->user->hasAdminRole()  || Yii::$app->user->hasStudentEserviceApproverRole()
                                       || Yii::$app->user->hasAsstSSSRole() || Yii::$app->user->hasSOSSSRole() || Yii::$app->user->hasAdminViewRole()),
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return Html::a("<span class='badge badge-info'><span class='title'>logs</span></span>", [yii\helpers\Url::toRoute(['activity', 'guid' => $model->guid])], ['class' => 'FeeDetail', 'title' => 'View Detail', 'target' => '_blank']);
                                        }
                                    ],
                                                                    [
                                    'header' => 'Action',
                                    'class' => 'yii\grid\ActionColumn',
                                    'visibleButtons'=>[
                                        'approveRequest' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudentEserviceApproverRole()),
                                        'rejectRequest' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudentEserviceApproverRole() ),
                                    ],
                                    'template' => '<div class="action-bars dropdown show">'
                               . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a>'
                               . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                               . '{view}{bookStatus}{pcp-hall-ticket}{hall-ticket}{id-card}{transaction}{print}{login}{call}{processPayment}{processReference}{result_entry}'
                               . '</ul>'
                               . '</div>',
                                    'buttons' => [
                                        'view' => function ($url, $model, $key) use($actionUrl) {
                                            return '<li><a  class="dropdown-item" href="'.(isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ).'"><i class="icon fa fa-eye"></i> View Details</a></li>';
                                        },

                                        'print' => function ($url, $model, $key) use($printUrl) {
                                            return '<li><a  class="dropdown-item" href="'.(isset($printUrl)? yii\helpers\Url::toRoute(['print-form', 'guid' => $model->guid]): 'javascript:void(0);') . '" target ="_blank"><i class="icon fa fa-print"></i> Print</a></li>';
                                        },
 
                                        'view-eservices' => function ($url, $model, $key) use($historyUrl) {
                                            return '<li><a  class="dropdown-item" href="'.(isset($historyUrl) ? yii\helpers\Url::toRoute([$historyUrl, 'guid' => $model->student->guid]) : 'javascript:void(0);' ) . '" target ="_blank"><i class="icon fa fa-eye"></i> View History</a></li>';
                                        },
 
                                     
                                        'approveRequest' => function ($url, $model, $key) {
                                            if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()  
                                                    ||  Yii::$app->user->hasStudentEserviceApproverRole()): 
                                            if ($model->status != StudentEservice::STATUS_APPROVED && $model->status != StudentEservice::STATUS_REJECTED):
                                                return '<li><a class="dropdown-item" href="javascript:;" class="confirmEservice" data-guid="'.$model->guid.'"><i class="fa fa fa-diamond"></i>Approve Request</a></li>';
                                         endif; endif;  return ''; } ,

                                        'rejectRequest' => function ($url, $model, $key) {
                                            if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()  
                                                    ||  Yii::$app->user->hasStudentEserviceApproverRole()): 
                                            if ($model->status != StudentEservice::STATUS_APPROVED && $model->status != StudentEservice::STATUS_REJECTED):
                                                return '<li><a href="javascript:;" class="rejectEservice" data-guid="'.$model->guid.'"><i class="fa fa fa-thumbs-o-down"></i>Reject Request</a></li>';
                                         endif; endif;   return ''; } ,
                                         'result' => function ($url, $model, $key) {
                                            return '<li><a href="https://results.nios.ac.in/" target ="_blank"><i class="icon fa fa-eye"></i> View Result</a></li>';
                                        },

                                        'call' => function ($url, $model, $key) {
                                            return '<li><a class="dropdown-item callStudent"  href="javascript:;"  data-guid="'.$model->guid.'"><i class="icon fa fa-phone"></i>Call Student</a></li>';
                                        }
                                                
                                           // return '';
                                       // },
                                        
                                    ],
                                    'headerOptions' => [
                                        'class' => 'action__column border-bottom-0 pt-3 '
                                        
                                    ],
                                    'contentOptions' => [
                                        'class' => 'action__column border-bottom-0 pt-3'
                                    ]
                                ],        
//                                    [
//                                        'header' => 'Action',
//                                        'class' => 'yii\grid\ActionColumn',
//                                        'template' => '{view}{print}{view-eservices}',
//                                        'buttons' => [
//
//                                            'view' => function ($url, $model, $key) use($actionUrl) {
//                                                return Html::a('<i class="fa fa-eye"></i>', (isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ), [
//                                                            'title' => Yii::t('yii', 'View Details'),
//                                                            'class' => 'update'
//                                                ]);
//                                            },
//                                            'view-eservices' => function ($historyUrl, $model, $key) use($historyUrl) {
//                                            return Html::a('<i class="fa fa-eye"></i>', (isset($historyUrl) ? yii\helpers\Url::toRoute([$historyUrl, 'guid' => $model->student->guid]) : 'javascript:void(0);' ), [
//                                                       'title' => Yii::t('yii', 'View History'),
//                                                       'class' => 'update'
//                                            ]);
//                                            },
//
//                                            'print' => function ($url, $model, $key)use($printUrl) {
//                                                return Html::a('<i class="fa fa-print"></i>', (isset($printUrl)? yii\helpers\Url::toRoute(['print-form', 'guid' => $model->guid]): 'javascript:void(0);' ), [
//                                                        'title' => Yii::t('yii', 'Print'),
//                                                        'target' => '_blank',
//                                                        'class' => 'icons__edit'
//                                                 ]);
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
            </div>
        </div>
    </section>
</div>

<?= $this->render('partials/_eservice-modal') ?>