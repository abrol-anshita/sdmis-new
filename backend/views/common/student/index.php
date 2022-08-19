<?php
   use yii\helpers\Html;
   use yii\grid\GridView;
   use \yii\helpers\Url;
   use common\models\Student;
   use yii\bootstrap\ActiveForm;
   
   $studyCenterIsNodal = (isset($isNodal)) ? true : false;
   Yii::$app->session->set('backUrl', Url::current([], TRUE));
   $noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
   
   $queryString = '';
   if(!empty(\Yii::$app->request->queryParams)) {
       $queryString = '?'.http_build_query(\Yii::$app->request->queryParams);
   }
   
   $actionDropdown = '';
   if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasOnDemandMakerRole()) {
   
       $role = Yii::$app->user->hasOnDemandMakerRole() ? 'maker' : '';
   
       $actionDropdown = "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2'><div class='form-grider cop-form design1 mb-0'><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48 '>"
               . "<select class='chzn-select selectAction' data-role='$role'>"
               . "<option value=''>Select Action</option>"
               . "<option value='confirm'>Confirm Admission</option>"
               . "<option value='provisionalConfirm'>Provisional Confirm Admission</option>"
               . "<option value='sendMessage'>Send Message</option>"
               . "<option value='sendEmail'>Send Email</option>"
               . "<option value='buldIdCard'>Bulk Id-Card</option>";
               if(\Yii::$app->user->hasAdminRole() ){
                   $actionDropdown .= "<option value='assignVerifier'>Assign Verifier</option>";
                   $actionDropdown .= "<option value='assignApprover'>Assign Approver</option>";
                   $actionDropdown .= "<option value='downloadAddress'>Download Address</option>";
                   
               }
               $actionDropdown .= "</select>"
               . "</div></div></div>"
               . "<div class='filters-wrapper__action mb-0'><div class='adm-c-button cml-10'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1'>Apply</a></div></div></div>";
   }
   
   if (Yii::$app->user->hasMakerRole()) {
       $role = Yii::$app->user->hasOnDemandMakerRole() ? 'rcmaker' : '';
       $actionDropdown = "<div class='cog-select'>"
               . "<select class='chzn-select selectAction' data-role='$role'>"
               . "<option value=''>Select Action</option>"
               . "<option value='sendMessage'>Send Message</option>"
               . "<option value='sendEmail'>Send Email</option>"
               . "</select>"
               . "</div>"
               . "<a href='javascript:;' class='button small grey triggerAction'>Apply</a>";
   }
   
   if (Yii::$app->user->hasNodalCenterRole()) {
       $actionDropdown = "<div class='cog-select'>"
               . "<select class='chzn-select selectAction'>"
               . "<option value=''>Select Action</option>"
               . "<option value='buldIdCard'>Bulk Id-Card</option>"
               . "<option value='sendMessage'>Send Message</option>"
               . "<option value='sendEmail'>Send Email</option>"
               . "</select>"
               . "</div>"
               . "<a href='javascript:;' class='button small grey triggerAction'>Apply</a>";
   }
   
   if (Yii::$app->user->hasStudyCenterRole()) {
       $actionDropdown = "<div class='cog-select'>"
               . "<select class='chzn-select selectAction'>"
               . "<option value=''>Select Action</option>"
               . "<option value='sendMessage'>Send Message</option>"
               . "<option value='sendEmail'>Send Email</option>";
       
               if(!empty($searchModel->unpaid)&& Yii::$app->user->isForeignStudyCenter()){
                   $actionDropdown .= "<option value='bulkPayment' data-user='studycent'>Bulk Payment</option>";
               }
   
               if(!empty($searchModel->ooscUnpaid)){
                   $actionDropdown .= "<option value='bulkPayment' data-user='studycent'>Bulk Payment</option>";
               }
               
               $actionDropdown .= "</select>"
               . "</div>"
               . "<a href='javascript:;' class='button small grey triggerAction'>Apply</a>";
              }
                if (Yii::$app->user->hasProjectManagerRole()) {
                    $actionDropdown = "<div class='cog-select'>"
                            . "<select class='chzn-select selectAction'>";
                    if (Yii::$app->controller->action->id == 'approved') {
                        $actionDropdown .= "<option value='pmBulkPaymentExamFee'>Bulk Payment Exam Fee</option>";
                    }
                    if (Yii::$app->controller->action->id == 'unpaid') {
                        $actionDropdown .= "<option value='pmBulkPayment'>Bulk Payment Admission</option>";
                    }    
                    $actionDropdown .= "</select></div><a href='javascript:;' class='button small grey triggerAction'>Apply</a>";
                }
                $this->registerJs('CommonStudentController.listing();');
                ?>
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_search-form.php', ['model' => $searchModel, 'url' => isset($searchUrl) ? $searchUrl : '']) ?>
            </div>


use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\Student;
use yii\bootstrap\ActiveForm;

$studyCenterIsNodal = (isset($isNodal)) ? true : false;
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$queryString = '';
if(!empty(\Yii::$app->request->queryParams)) {
    $queryString = '?'.http_build_query(\Yii::$app->request->queryParams);
}

$actionDropdown = '';
if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasOnDemandMakerRole()) {

    $role = Yii::$app->user->hasOnDemandMakerRole() ? 'maker' : '';

    $actionDropdown = "<div class='cog-select'>"
            . "<select class='chzn-select selectAction' data-role='$role'>"
            . "<option value=''>Select Action</option>"
            . "<option value='confirm'>Confirm Admission</option>"
            . "<option value='provisionalConfirm'>Provisional Confirm Admission</option>"
            . "<option value='sendMessage'>Send Message</option>"
            . "<option value='sendEmail'>Send Email</option>"
            . "<option value='buldIdCard'>Bulk Id-Card</option>";
            if(\Yii::$app->user->hasAdminRole() ){
                $actionDropdown .= "<option value='assignVerifier'>Assign Verifier</option>";
                $actionDropdown .= "<option value='assignApprover'>Assign Approver</option>";
                $actionDropdown .= "<option value='downloadAddress'>Download Address</option>";
                
            }
            $actionDropdown .= "</select>"
            . "</div>"
            . "<a href='javascript:;' class='button small grey triggerAction'>Apply</a>";
}

if (Yii::$app->user->hasMakerRole()) {
    $role = Yii::$app->user->hasOnDemandMakerRole() ? 'rcmaker' : '';
    $actionDropdown = "<div class='cog-select'>"
            . "<select class='chzn-select selectAction' data-role='$role'>"
            . "<option value=''>Select Action</option>"
            . "<option value='sendMessage'>Send Message</option>"
            . "<option value='sendEmail'>Send Email</option>"
            . "</select>"
            . "</div>"
            . "<a href='javascript:;' class='button small grey triggerAction'>Apply</a>";
}

if (Yii::$app->user->hasNodalCenterRole()) {
    $actionDropdown = "<div class='cog-select'>"
            . "<select class='chzn-select selectAction'>"
            . "<option value=''>Select Action</option>"
            . "<option value='buldIdCard'>Bulk Id-Card</option>"
            . "<option value='sendMessage'>Send Message</option>"
            . "<option value='sendEmail'>Send Email</option>"
            . "</select>"
            . "</div>"
            . "<a href='javascript:;' class='button small grey triggerAction'>Apply</a>";
}

if (Yii::$app->user->hasStudyCenterRole()) {
    $actionDropdown = "<div class='cog-select'>"
            . "<select class='chzn-select selectAction'>"
            . "<option value=''>Select Action</option>"
            . "<option value='sendMessage'>Send Message</option>"
            . "<option value='sendEmail'>Send Email</option>";
    
            if(!empty($searchModel->unpaid)&& Yii::$app->user->isForeignStudyCenter()){
                // $actionDropdown .= "<option value='bulkPayment' data-user='studycent'>Bulk Payment</option>";
            }

            if(!empty($searchModel->ooscUnpaid)){
                // $actionDropdown .= "<option value='bulkPayment' data-user='studycent'>Bulk Payment</option>";
            }
            
            $actionDropdown .= "</select>"
            . "</div>"
            . "<a href='javascript:;' class='button small grey triggerAction'>Apply</a>";
}
if (Yii::$app->user->hasProjectManagerRole()) {
    $actionDropdown = "<div class='cog-select'>"
            . "<select class='chzn-select selectAction'>";
    if (Yii::$app->controller->action->id == 'approved') {
        // $actionDropdown .= "<option value='pmBulkPaymentExamFee'>Bulk Payment Exam Fee</option>";
    }
    if (Yii::$app->controller->action->id == 'unpaid') {
        // $actionDropdown .= "<option value='pmBulkPayment'>Bulk Payment Admission</option>";
    }    
    $actionDropdown .= "</select></div><a href='javascript:;' class='button small grey triggerAction'>Apply</a>";
}
$this->registerJs('CommonStudentController.listing();');
?>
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
                             <?php if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasMakerRole()): ?>
                                <div class="section-head__optionSets--dropdown cog-select">

                                    <select class="chzn-select moreActionPerform" data-url="<?= isset($exportUrl) ? $exportUrl.''.$queryString : Url::toRoute(['student/download']) ?>">
                                        <option value="">More Action</option>
                                        <option value="export">Export</option>
                                    </select>
                                </div>
                            <?php endif;?>
                        </div>
                    </div>
                    <?= $this->render('partials/_search-form.php', ['model' => $searchModel, 'url' => isset($searchUrl) ? $searchUrl : '']) ?>
                </div>
                <?php
                $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                            'layout' => "<div class='table--additionalOptions'><div class='select-section'>$actionDropdown</div><div class='badges'><span class='bg__grey badge_color__element'>Missing AI Center</span><span class='bg__green badge_color__element'>Verified</span><span class='bg__red badge_color__element'>Rejected</span><span class='bg__yellow badge_color__element'>Doc Required</span><span class='bg__orange badge_color__element'>Doc Reuploaded</span></div></div><div class='table__bottom-section table__bottom-section--border-bottom'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>\n<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                            'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                            'emptyTextOptions' => ['class' => 'empty text-center'],
                            'pager' => [
                                'prevPageLabel' => 'Previous',
                                'nextPageLabel' => 'Next',
                                'firstPageLabel' => '<<',
                                'lastPageLabel' => '>>',
                            ],
                            'rowOptions' => function ($model) {
                    
                                if($model->block_code == common\models\Block::STREAM_1BLOCK_1_CODE
                                        && ! \common\models\StudentStudyCenter::findByStudentId($model->id, ['existOnly' => TRUE])) {
                                    return ['class' => 'bg__grey'];
                                }
                                
                                if ($model->application_status == common\models\Student::APPLICATION_STATUS_APPROVED) {
                                    return ['class' => ''];
                                }
                                elseif ($model->application_status == common\models\Student::APPLICATION_STATUS_VERIFIED) {
                                    return ['class' => 'bg__green'];
                                }
                                elseif ($model->application_status == common\models\Student::APPLICATION_STATUS_REJECTED) {
                                    return ['class' => 'bg__red'];
                                }
                                elseif ($model->application_status == common\models\Student::APPLICATION_PERMANENTLY_REJECTED) {
                                    return ['class' => 'bg__red'];
                                }
                                elseif ($model->application_status == common\models\Student::APPLICATION_STATUS_DOC_REQUIRED) {
                                    if (common\models\StudentDocument::isReUploadedDocument($model->id)) {
                                        return ['class' => 'bg__orange'];
                                    }
                                    return ['class' => 'bg__yellow'];
                                }
                                else if (common\models\StudentDocument::isRejectedDocument($model->id)) {
                                    return ['class' => 'bg__yellow'];
                                }
                                else if (common\models\StudentDocument::isReUploadedDocument($model->id)) {
                                    return ['class' => 'bg__orange'];
                                }  
                            },
                            'columns' => [
                                [
                                    'class' => 'yii\grid\SerialColumn',
                                    'contentOptions' => function($model) {
                                       return [
                                            'class' => $model->course_code == common\models\Course::SECONDARY ? 'course-secondary' : 'course-senior-secondary',
                                        ];
                                     }
                                ],
                                [
                                    'class' => 'yii\grid\CheckboxColumn',
                                    'name' => 'id',
                                    'checkboxOptions' => ['class' => 'checkboxMessages', 'label' => '<span></span>', 'labelOptions' => ['class' => 'custom-checkbox']],
                                    'visible' => (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasNodalCenterRole() || 
                                    Yii::$app->user->hasProjectManagerRole() || 
                                    Yii::$app->user->hasStudyCenterRole()),
                                    'header' => Html::checkBox('id_all', false, [
                                        'class' => 'select-on-check-all',
                                        'label' => '<span></span>',
                                        'labelOptions' => ['class' => 'custom-checkbox']
                                    ]),
                                ],
                                        [
                                    'attribute' => 'is_books_sent',
                                    'label' => 'Book Status',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'visible' => (Yii::$app->user->identity->role_id == \common\models\Role::ROLE_STUDYCENTER && !empty($studyCenterIsNodal)),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        if ($model->is_books_sent) {
                                            return '<div class="check-status"><i class="fa fa-check green__color"></i></div>';
                                        }
                                        return '<div class="check-status"><i class="fa fa-close red__color"></i></div>';
                                    },
                                ],
                                [
                                    'attribute' => 'application_status',
                                    'label' => 'Adm. Status',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                       if ($model->application_status === common\models\Student::APPLICATION_STATUS_APPROVED) {
                                            return '<div class="check-status green__color">Approved</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_VERIFIED) {
                                            return '<div class="check-status orange__color">Verified</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_REJECTED) {
                                            return '<div class="check-status red__color">Rejected</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_PERMANENTLY_REJECTED) {
                                            return '<div class="check-status red__color">Permanently Rejected</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_PENDING) {
                                            return '<div class="check-status red__color">Pending</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_DOC_REQUIRED) {
                                            return '<div class="check-status red__color">Doc Required</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED) {
                                            return '<div class="check-status green__color">Provisional Approved</div>';
                                        }

                                        return '-';
                                    },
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
                                    'attribute' => 'is_special_category',
                                    'label' => 'Admission Type',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return Student::getSpecialCategory($model);
                                    }
                                ],
                                [
                                    'attribute' => 'reference_no',
                                    'label' => 'Reference No',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'attribute' => 'name',
                                    'filter' => false,
                                    'format' => 'raw', 
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model) use($actionUrl){
                                     return '<a target="_blank" href="'.(isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ).'" class="link-blue">'.strtoupper($model->name).'</a>'; 
                                    }
                                ],
                                [
                                    'attribute' => 'stream_code',
                                    'label' => 'Stream',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return (isset($model->streamCode->name)) ? $model->streamCode->name. ' ' . $model->blockCode->name : '';
                                    }
                                ],
                                [
                                    'attribute' => 'course_code',
                                    'label' => 'Course',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return isset($model->courseCode->name) ? $model->courseCode->name : '';
                                    }
                                ],
                                        
                                [
                                    'attribute' => 'state_code',
                                    'label' => 'State',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return  isset($model->stateCode->name) ? $model->stateCode->name : '';
                                    }
                                ],
                                
                                [
                                    'attribute' => 'medium_code',
                                    'label' => 'Medium',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return isset($model->mediumCode->name) ? $model->mediumCode->name: '';
                                    }
                                ],
                                [
                                    'attribute' => 'enrollment_no',
                                    'label' => 'Enrollment',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'attribute' => 'email',
                                    'filter' => false,
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                       return \components\Helper::emailMasking($model->email);
                                    },
                                ],
                                [
                                    'attribute' => 'mobile_no',
                                    'filter' => false,
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return $model->mobile_no;
                                    },
                                ],
                                [
                                    'attribute' => 'is_books_sent',
                                    'label' => 'Book Status',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMPDDRole()),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        if ($model->is_books_sent) {
                                            return '<div class="check-status"><i class="fa fa-check green__color"></i></div>';
                                        }
                                        return '<div class="check-status"><i class="fa fa-close red__color"></i></div>';
                                    },
                                ],
                                [
                                    'attribute' => 'is_books_received',
                                    'label' => 'Is Book Received',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMPDDRole()),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        if ($model->is_books_received == common\models\Student::IS_BOOKS_RECEIVED_YES) {
                                            return '<div class="check-status"><i class="fa fa-check green__color"></i></div>';
                                        }
                                        return '<div class="check-status"><i class="fa fa-close red__color"></i></div>';
                                    },
                                ],
                                [
                                    'attribute' => 'books_received_response_date',
                                    'label' => 'Books Received Date',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMPDDRole()),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return !empty($model->books_received_response_date) ? $model->books_received_response_date : '';
                                    },
                                ],
                                [
                                    'attribute' => 'tracking_no',
                                    'label' => 'Book Tracking No',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMPDDRole()),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return !empty($model->tracking_no) ? $model->tracking_no : '';
                                    },
                                ],
                                [
                                    'attribute' => 'admin_action',
                                    'filter' => false,
                                    'format' => 'raw',
                                    'visible' => (Yii::$app->user->hasAdminRole()),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return Html::a("<span class='badge badge-info'><span class='title'>logs</span></span>", [yii\helpers\Url::toRoute(['activity', 'guid' => $model->guid])], ['class' => 'FeeDetail', 'title' => 'View Detail', 'target' => '_blank']);
                                    }
                                ],
                                [
                                    'header' => 'Action',
                                    'class' => 'yii\grid\ActionColumn',
                                    'visibleButtons'=>[
                                        'view' => !Yii::$app->user->hasAccountantRole(),
                                        'delete' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
                                        'hall-ticket' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()),
                                        'id-card' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole(),
                                        'print' => Yii::$app->user->hasSuperAdminRole() || Yii::$app->user->hasAdminRole() ||
                                                    Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasOnDemandCheckerRole(),
                                        'transaction' => Yii::$app->user->hasAccountantRole(),
                                        'login' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasProjectManagerRole()),
                                        'processPayment' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
                                        'processReference' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() ||  Yii::$app->user->hasOnDemandMakerRole()),
                                         'result_entry' => (Yii::$app->user->hasAdminRole() ||Yii::$app->user->hasStudyCenterRole()) ,
                                        //'call' =>  Yii::$app->user->hasAdminRole() ||Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole(),
                                    ],
                                    'template' => '<div class="dropdown scrolling__element--dropdown">'
                                    . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>'
                                    . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                    . '{view}{bookStatus}{pcp-hall-ticket}{hall-ticket}{id-card}{transaction}{print}{login}{call}{processPayment}{processReference}{delete}{result_entry}'
                                    . '</ul>'
                                    . '</div>',
                                    'buttons' => [
                                        'view' => function ($url, $model, $key) use($actionUrl) {
                                            return '<li><a target="_blank" href="'.(isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ).'"><i class="icon fa fa-eye"></i> View Details</a></li>';
                                            
                                            
                                        },
                                        'bookStatus' => function ($url, $model, $key) use($studyCenterIsNodal) {
                                            if((Yii::$app->user->identity->role_id == \common\models\Role::ROLE_MPDD) || (Yii::$app->user->identity->role_id == \common\models\Role::ROLE_STUDYCENTER && !empty($studyCenterIsNodal))) {
                                                return '<li><a href="javascript:;" class="bookStatusClass" data-url="'.Url::toRoute(['common/student/update-book-status', 'guid' => $model->guid]).'"><i class="icon fa fa-bandcamp"></i> Update Books Status</a></li>';
                                            }
                                            return '';
                                        },
                                        'pcp-hall-ticket' => function ($url, $model, $key) {
                                            if($model->application_status == common\models\Student::APPLICATION_STATUS_APPROVED){
                                                return '<li><a href="' . yii\helpers\Url::toRoute(['/modules/pcp-allocation/hall-ticket', 'guid' => $model->guid]) . '" target="_blank"><i class="icon fa fa-ticket"></i>PCP Hall Ticket</a></li>';
                                            }
                                            return '';
                                        },
                                        'hall-ticket' => function ($url, $model, $key) {
                                            if($model->application_status == common\models\Student::APPLICATION_STATUS_APPROVED){
                                                return '<li><a href="' . yii\helpers\Url::toRoute(['hall-ticket', 'guid' => $model->guid]) . '" target="_blank"><i class="icon fa fa-ticket"></i> Hall Ticket</a></li>';
                                            }
                                            return '';
                                        },
                                        'id-card' => function ($url, $model, $key) {
                                            if (in_array($model->application_status, [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
                                                return '<li><a href="' . yii\helpers\Url::toRoute(['id-card', 'guid' => $model->guid]) . '" target="_blank"><i class="icon fa fa-address-card"></i> I Card</a></li>';
                                            }
                                            return '';
                                        },
                                        'call' => function ($url, $model, $key) {
                                            return '<li><a href="javascript:;" class="callStudent" data-guid="'.$model->guid.'"><i class="icon fa fa-phone"></i>Call Student</a></li>';
                                            //return '<li><a href="'.yii\helpers\Url::toRoute(['call-student', 'guid' => $model->guid]).'" target="_blank"><i class="icon fa fa-phone"></i> Call Student</a></li>';
                                        },
                                        'print' => function ($url, $model, $key) {
                                            return '<li><a href="' . yii\helpers\Url::toRoute(['print-form', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon fa fa-print"></i> Print</a></li>';
                                        },
                                        'transaction' => function ($url, $model, $key) {
                                            return '<li><a href="' . yii\helpers\Url::toRoute(['view-transaction', 'guid' => $model->guid]) . '"><i class="icon fa fa-inr"></i> Transaction</a></li>';
                                        },
                                        'login' => function ($url, $model, $key) {
                                            return '<li><a href="' . yii\helpers\Url::toRoute([Yii::$app->controller->id.'/auto-login', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon fa fa-key"></i> Auto Login</a></li>';
                                        },
                                        'processPayment' => function ($url, $model, $key) {
                                            return '<li><a href="javascript:;" class="queueTransaction" data-guid="'.$model->guid.'"><i class="icon fa fa-rocket"></i>Update Payment</a></li>';
                                        },
                                        'processReference' => function ($url, $model, $key) {
                                            if($model->pay_status == Student::PAY_STATUS_PAID && $model->reference_no == "" && $model->application_status == Student::APPLICATION_STATUS_PENDING) {
                                                return '<li><a href="javascript:;" class="queueReference" data-guid="'.$model->guid.'"><i class="icon fa fa-exchange"></i>Generate Ref Number</a></li>';
                                            }
                                            return '';
                                        },
                                        'delete' => function ($url, $model, $key) {
                                            return '<li class="red"><a href="' . yii\helpers\Url::toRoute(['delete', 'guid' => $model->guid]) . '" class ="deleteRecord"><i class="icon fa fa-trash"></i> Delete</a></li>';
                                        },
                                          'result_entry' => function ($url, $model, $key) {
                                             if($model->stream_code == \common\models\Stream::STREAM_5CODE  && $model->academic_year_code != \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE)){
                                            return '<li><a href="'. yii\helpers\Url::toRoute(['result-entry', 'guid' => $model->guid] ).'"><i class="icon fa fa-laptop"></i> Result Entry</a></li>';
                                             }else{
                                            return '';
                                        }
                                },
                            ],
                            'headerOptions' => [
                                'class' => 'action__column'
                                
                            ],
                            'contentOptions' => [
                                'class' => 'action__column'
                            ]
                        ],
                    ],
                ]);
            
            $gridView->end();
            ?>
    </div>
</div>