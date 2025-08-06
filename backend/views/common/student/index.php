<?php
   use yii\helpers\Html;
   use yii\grid\GridView;
   use \yii\helpers\Url;
   use common\models\Student;
   use yii\bootstrap\ActiveForm;
   use common\models\search\StudentSearch;
   use common\models\StudentDocument;

   $studyCenterIsNodal = (isset($isNodal)) ? true : false;
   Yii::$app->session->set('backUrl', Url::current([], TRUE));
   $noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
   $identityTypes = \frontend\models\RegistrationForm::getIdentityType();
   $queryString = '';
   $role = '';

   $coursesData = components\Helper::buildModelData(\common\models\Course::getAll(['selectCols' => ['code','name']]),'code');
   $streamData = components\Helper::buildModelData(\common\models\Stream::getAll(['selectCols' => ['code','name']]),'code');
   $blockData = components\Helper::buildModelData(\common\models\Block::getAll(['selectCols' => ['code','name']]),'code');
   $stateData = components\Helper::buildModelData(\common\models\location\State::getAll(['selectCols' => ['code','name']]),'code');
   $religionData = components\Helper::buildModelData(\common\models\ListType::getAll(['selectCols' => ['id','name'],'type' => \common\models\ListType::RELIGION]),'id');
   $mediumData = components\Helper::buildModelData(\common\models\Medium::getAll(['selectCols' => ['code','name']]),'code');
   $tradeData = components\Helper::buildModelData(\common\models\Trade::getAll(['selectCols' => ['id','name']]),'id');

   $activeBlockDataByStreamCode = [];

    if(!empty(\Yii::$app->request->queryParams)) {
       $queryString = '?'.http_build_query(\Yii::$app->request->queryParams);
    }
    $isObeStudyCentre = isset($isObeStudyCentre) ? $isObeStudyCentre : false;
    $showBulkExamReg = ( $searchModel->stream_code == \common\models\Stream::STREAM_5CODE) ? true : false;
   
    $actionDropdown = '';
    if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasOnDemandMakerRole() ) {
   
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
               . "<div class='filters-wrapper__action mb-0'><div class='adm-c-button cml-10'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1 triggerAction'>Apply</a></div></div></div>";
    }
   
    if (Yii::$app->user->hasMakerRole()) {
       $role = Yii::$app->user->hasOnDemandMakerRole() ? 'rcmaker' : '';
       

        $actionDropdown = "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2'><div class='form-grider cop-form design1 mb-0'><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48 '>"
        . "<select class='chzn-select selectAction' data-role='$role'>"
        . "<option value=''>Select Action</option>"
        . "<option value='sendMessage'>Send Message</option>"
        . "<option value='sendEmail'>Send Email</option>"
        . "</select>"
        . "</div></div></div>"
        . "<div class='filters-wrapper__action mb-0'><div class='adm-c-button cml-10'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1 triggerAction'>Apply</a></div></div></div>";
    
               
    }
   
    if (Yii::$app->user->hasNodalCenterRole()) {
       

        $actionDropdown = "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2'><div class='form-grider cop-form design1 mb-0'><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48 '>"
        . "<select class='chzn-select selectAction' data-role='$role'>"
        . "<option value=''>Select Action</option>"
        . "<option value='buldIdCard'>Bulk Id-Card</option>"
        . "<option value='sendMessage'>Send Message</option>"
        . "<option value='sendEmail'>Send Email</option>"
        . "</select>"
        . "</div></div></div>"
        . "<div class='filters-wrapper__action mb-0'><div class='adm-c-button cml-10'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1 triggerAction'>Apply</a></div></div></div>";
    
    }
   
    if (Yii::$app->user->hasStudyCenterRole()) {
       
        $actionDropdown = "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2'><div class='form-grider cop-form design1 mb-0'><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48 '>"
        . "<select class='chzn-select selectAction' data-role='$role'>"
        . "<option value=''>Select Action</option>"
        . "<option value='sendMessage'>Send Message</option>"
        . "<option value='sendEmail'>Send Email</option>"
        . ( ( $isObeStudyCentre && Yii::$app->user->can(\common\models\AuthItem::STUDY_CENTER_APPROVED_STUDENT_REGISTER_FOR_EXAM) ) ? "<option value='bulkExamReg'>Bulk Register For Exam</option>" : "")
        . "<option value='buldIdCard'>Bulk Id-Card</option>";
        
        // && Yii::$app->user->isForeignStudyCenter() - This conditon removed on Sep 28,2022
        if(!empty($searchModel->unpaid)){
            $actionDropdown .= "<option value='bulkPayment' data-user='studycent'>Bulk Payment</option>";
        }

        if(!empty($searchModel->ooscUnpaid)){
            $actionDropdown .= "<option value='bulkPayment' data-user='studycent'>Bulk Payment</option>";
        }
        
        $actionDropdown .= "</select>"
        . "</div></div></div>"
        . "<div class='filters-wrapper__action mb-0'><div class='adm-c-button cml-10'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1 triggerAction'>Apply</a></div></div></div>";

    
    }
    if (Yii::$app->user->hasProjectManagerRole() || Yii::$app->user->hasProjectManagerJEURole()) {
        
        $actionDropdown = "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2'><div class='form-grider cop-form design1 mb-0'><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48 '>"
                . "<select class='chzn-select selectAction' >";

        if (Yii::$app->controller->action->id == 'approved') {
            $actionDropdown .= "<option value='pmBulkPaymentExamFee'>Bulk Payment Exam Fee</option>";
        }
        if (Yii::$app->controller->action->id == 'unpaid') {
            $actionDropdown .= "<option value='pmBulkPayment'>Bulk Payment Admission</option>";
        }    
        $actionDropdown .= "</select>"
            . "</div></div></div>"
            . "<div class='filters-wrapper__action mb-0'><div class='adm-c-button cml-10'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1 triggerAction'>Apply</a></div></div></div>";

    }
    $this->registerJs('CommonStudentController.listing();');
    $searchUrl = Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;
   ?>
    <?php
        $selectPages = Yii::$app->params['paginationLimitStudent'];
        if(Yii::$app->session->has("_pageSize")) {
        $selectPages =  Yii::$app->session->get("_pageSize");
        }
        $pages = [20,50,100,200,500];
    ?>
<div class="adm-c-mainContainer">
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_search-form.php', ['model' => $searchModel, 'url' => isset($searchUrl) ? $searchUrl : '']) ?>
            </div>
        </div>
        <div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2 pl-4">
            <div class="form-grider cop-form design1">
            <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                <select class="chzn-select js-pageSelect" name="StudentSearch[page_size]">
                    <?php foreach ($pages as $page): ?>
                        <option value="<?= $page ?>" <?= ($selectPages == $page)? "selected='selected'": ""?>><?= $page ?></option>
                    <?php endforeach; ?>
                </select>
            </div>  
        </div>
            <?php if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasMakerRole()): ?>
                    <div class="form-grider cop-form design1">
                    <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                        <select class="chzn-select selectAction moreActionPerform" data-url="<?= isset($exportUrl) ? $exportUrl.''.$queryString : Url::toRoute(['student/download']) ?>">
                            <option value="">More Action</option>
                            <option value="export">Export</option>
                        </select>
                    </div>
                </div>
            
            <?php endif;?>
            
    </div>        
    <div class="adm-c-tableGrid__container adm-c-tableGrid__container--scrolling">
        <div class="table__structure table__structure-scrollable">
            <div class="table__structure__head"></div>
                <?php
                    $gridView = GridView::begin([
                      'tableOptions' => [
                       'class' => 'table'
                         ],
                        'dataProvider' => $dataProvider,
                        'summary' => "<div class=''>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                        'layout' => "<div class='adm-u-flexed adm-u-align-center flex-column flex-md-row adm-u-justify-btw'><div class='w100p col-12 col-md-5'>$actionDropdown</div><div class='badges w100p adm-u-flexed flex-column flex-md-row adm-u-justify-end'><span class='bg__grey badge_color__element'>Missing AI Center</span><span class='bg__green badge_color__element'>Verified</span><span class='bg__red badge_color__element'>Rejected</span><span class='bg__yellow badge_color__element'>Doc Required</span><span class='bg__orange badge_color__element'>Doc Reuploaded</span></div></div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='clearfix'></div><div class='adm-c-tableGrid__box table-responsive withScroll  clearfix withrowcolor $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                        'emptyTextOptions' => ['class' => 'empty text-center'],
                        'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                        'pager' => [
                            'options' => ['class' =>  'pagination  cmr-10'],
                            'prevPageLabel' => 'Previous',
                            'nextPageLabel' => 'Next',
                            'linkOptions' => ['class' => 'page-link'],
                            'linkContainerOptions' => ['class' => 'page-item']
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
                                elseif ( $model->application_status == common\models\Student::APPLICATION_PERMANENTLY_REJECTED) {
                                    return ['class' => 'bg__red'];
                                }
                                elseif ($model->application_status == common\models\Student::APPLICATION_STATUS_DOC_REQUIRED) {
                                    // if (!empty($model->studentDocumentStatus) && in_array(StudentDocument::IS_RE_UPLOADED,explode(',', $model->studentDocumentStatus))) {
                                    if (common\models\StudentDocument::isReUploadedDocument($model->id)) {
                                        return ['class' => 'bg__orange'];
                                    }
                                    return ['class' => 'bg__yellow'];
                                }
                                // else if (!empty($model->studentDocumentStatus) && in_array(StudentDocument::IS_REJECTED_YES,explode(',', $model->studentDocumentStatus))) {
                                    else if (common\models\StudentDocument::isRejectedDocument($model->id)) {
                                    return ['class' => 'bg__yellow'];
                                }
                                // else if (!empty($model->studentDocumentStatus) && in_array(StudentDocument::IS_RE_UPLOADED,explode(',', $model->studentDocumentStatus))) {
                                    else if (common\models\StudentDocument::isReUploadedDocument($model->id)) {
                                    return ['class' => 'bg__orange'];
                                }  
                            },
                            'columns' => [
                                [
                                    'class' => 'yii\grid\SerialColumn',
                                    'contentOptions' => function($model) {
                                        return [
                                            'class' => $model->course_code == common\models\Course::SECONDARY ? '' : '',
                                        ];
                                        }
                                ],
                                [
                                    'class' => 'yii\grid\CheckboxColumn',
                                    'name' => 'id',
                                    // 'checkboxOptions' => ['class' => 'checkboxMessages', 'label' => '<span></span>', 'labelOptions' => ['class' => 'custom-checkbox']],
                                    'checkboxOptions' => function ($model, $key, $index, $column) {
                                        return [
                                            'class' => 'checkboxMessages',
                                            'label' => '<span></span>', 
                                            'labelOptions' => ['class' => 'custom-checkbox'],
                                            'data-year-code' => $model->academic_year_code,
                                            'data-status' => $model->application_status,
                                        ];
                                    },
                                    'visible' => (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasNodalCenterRole() || 
                                    Yii::$app->user->hasProjectManagerRole() || Yii::$app->user->hasProjectManagerJEURole() ||
                                    Yii::$app->user->hasStudyCenterRole()),
                                    'header' => Html::checkBox('id_all', false, [
                                        'class' => 'select-on-check-all',
                                        'label' => '<span></span>',
                                        'labelOptions' => ['class' => 'custom-checkbox']
                                    ]),
                                ],
                                        [
                                    'attribute' => 'student.is_books_sent',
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
                                    'attribute' => 'student.application_status',
                                    'label' => 'Adm. Status',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        if ($model->application_status === common\models\Student::APPLICATION_STATUS_APPROVED) {
                                            return '<div class="badge badge-success">Approved</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_VERIFIED) {
                                            return '<div class="check-status orange__color">Verified</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_REJECTED) {
                                            return '<div class="check-status red__color">Rejected</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_PERMANENTLY_REJECTED) {
                                            return '<div class="badge badge-danger">Permanently Rejected</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_PENDING) {
                                            return '<div class="badge badge-danger">Pending</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_DOC_REQUIRED) {
                                            return '<div class="badge badge-warning">Doc Required</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED) {
                                            return '<div class="check-status green__color">Provisional Approved</div>';
                                        }

                                        return '-';
                                    },
                                ],
                                [
                                    'attribute' => 'student.created_on',
                                    'label' => 'Date',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return \components\Helper::convertNetworkTimeZone($model->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC');
                                    }
                                ],
                                [
                                    'attribute' => 'is_exam_fee',
                                    'label' => 'Registered For Exam',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'contentOptions' => [
                                        'class' => 'text-center'
                                    ],
                                    'visible' => ( $isObeStudyCentre ? true : false ),
                                    'value' => function ($model) {
                                        return $model->stream_code == \common\models\Stream::STREAM_5CODE ? ($model->is_exam_fee == Student::EXAM_FEE_ELIGIBLE ? 'Yes' :  'No') : '';
                                    }
                                ],
                                [
                                    'attribute' => 'admission_type',
                                    'label' => 'Admission Type',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return Student::getAdmissionType($model->admission_type);
                                    }
                                ],
                                // [
                                //     'attribute' => 'is_special_category',
                                //     'label' => 'Special Category',
                                //     'filter' => false,
                                //     'sortLinkOptions' => ['class' => 'sort'],
                                //     'value' => function ($model) {
                                //         return Student::getSpecialCategory($model);
                                //     }
                                // ],
                                
                                [
                                    'attribute' => 'reference_no',
                                    'label' => 'Reference No',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort']
                                ],
                                [
                                    'attribute' => 'student.name',
                                    'filter' => false,
                                    'format' => 'raw', 
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model) use($actionUrl){
                                       return '<a target="_blank" href="'.(isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ).'" class="link-blue">'.strtoupper($model->name).'</a>'; 
                                    }
                                ],
                                [
                                    'attribute' => 'student.father_name',
                                    'label' => 'Father Name',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return (isset($model->father_name)) ? $model->father_name: '';
                                    }
                                ],
                                [
                                    'attribute' => 'student.stream_code',
                                    'label' => 'Stream',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) use($streamData, $blockData) {
                                        return isset( $streamData[$model->stream_code]['name'] ) ? ( $streamData[$model->stream_code]['name'] . ( isset($blockData[ $model->block_code ]['name']) ? ' ' . $blockData[ $model->block_code ]['name']  : '' ) ) : '';
                                    }
                                ],
                                [
                                    'attribute' => 'student.course_code',
                                    'label' => 'Course',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) use($coursesData) {
                                        return isset( $coursesData[$model->course_code]['name'] ) ? $coursesData[$model->course_code]['name'] : '';
                                    }
                                ],
                                
                                [
                                    'attribute' => 'student.state_code',
                                    'label' => 'State',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) use($stateData) {
                                        echo $model->state_code;
                                        return isset( $stateData[$model->state_code]['name'] ) ? $stateData[$model->state_code]['name'] : '';
                                    }
                                ],
                                [
                                    'attribute' => 'student_profile.religion_id',
                                    'label' => 'Religion',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) use ($religionData) {
                                        return isset( $religionData[$model->religion_id]['name'] ) ? $religionData[$model->religion_id]['name'] : '';
                                    }
                                ],
                                
                                [
                                    'attribute' => 'student.medium_code',
                                    'label' => 'Medium',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) use($mediumData) {
                                        return isset( $mediumData[$model->medium_code]['name'] ) ? $mediumData[$model->medium_code]['name'] : '';
                                    }
                                ],
                                [
                                    'attribute' => 'enrollment_no',
                                    'label' => 'Enrollment',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort']
                                ],
                                [
                                    'attribute' => 'student.email',
                                    'filter' => false,
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminViewRole()),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return \components\Helper::emailMasking($model->email);
                                    },
                                ],
                                [
                                    'attribute' => 'student.mobile_no',
                                    'filter' => false,
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminViewRole()),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return \components\Helper::mask($model->mobile_no, 0, 7);
                                    },
                                ],
                                [
                                    'attribute' => 'trade_id',
                                    'label' => 'Trade',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) use($tradeData) {
                                        return isset( $tradeData[$model->trade_id]['name'] ) ? $tradeData[$model->trade_id]['name'] : '';
                                    }
                                ],
                                [
                                    'attribute' => 'identity_type',
                                    'label' => 'Identity Type',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model,$identityTypes) {
                                        //return isset($model->identity_type) ? $identityTypes[$model->identity_type]: 'no';
                                    return $model->identity_type;
                                    }
                                ],
                                [
                                    'attribute' => 'identity_no',
                                    'label' => 'Identity No',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return isset($model->identity_no) ? $model->identity_no : '-';
                                    }
                                ],
                                [
                                    'attribute' => 'is_books_sent',
                                    'label' => 'Book Status',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMPDDRole() || Yii::$app->user->hasAdminViewRole()),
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
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMPDDRole() || Yii::$app->user->hasAdminViewRole()),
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
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMPDDRole() || Yii::$app->user->hasAdminViewRole()),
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
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMPDDRole() || Yii::$app->user->hasAdminViewRole()),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return !empty($model->tracking_no) ? $model->tracking_no : '';
                                    },
                                ],
                                [
                                    'attribute' => 'admin_action',
                                    'filter' => false,
                                    'format' => 'raw',
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return Html::a("<span class='badge badge-info'><span class='title'>logs</span></span>", [yii\helpers\Url::toRoute(['activity', 'guid' => $model->guid])], ['class' => 'FeeDetail', 'title' => 'View Detail', 'target' => '_blank']);
                                    }
                                ],
                                [
                                    'header' => 'Action',
                                    'class' => 'yii\grid\ActionColumn',
                                    'visibleButtons'=>[
                                        //'view' => !Yii::$app->user->hasAccountantRole(),
                                        'delete' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole()),
                                        'hall-ticket' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole() || Yii::$app->user->hasAdminViewRole()),
                                        'id-card' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole() || Yii::$app->user->hasAdminViewRole(),
                                        'print' => Yii::$app->user->hasSuperAdminRole() || Yii::$app->user->hasAdminRole() ||
                                                    Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasOnDemandCheckerRole(),
                                        'transaction' => Yii::$app->user->hasAccountantRole(),
                                        'login' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasProjectManagerRole() || Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasProjectManagerJEURole()),
                                        'processPayment' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() ||Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasStudyCenterRole()),
                                        'processReference' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() ||  Yii::$app->user->hasOnDemandMakerRole()),
                                            'result_entry' => (Yii::$app->user->hasAdminRole() ||Yii::$app->user->hasStudyCenterRole()) ,
                                        'bulkExamRegSingle' => (Yii::$app->user->can(\common\models\AuthItem::STUDY_CENTER_APPROVED_STUDENT_REGISTER_FOR_EXAM) && $isObeStudyCentre)
                                        //'call' =>  Yii::$app->user->hasAdminRole() ||Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole(),
                                    ],
                                    'template' => '<div class="action-bars dropdown show">'
                                    . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a>'
                                    . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                    . '{view}{bookStatus}{pcp-hall-ticket}{hall-ticket}{id-card}{transaction}{print}{login}{call}{processPayment}{processReference}{delete}{result_entry}{re-register}{user-activity}{bulkExamRegSingle}'
                                    . '</ul>'
                                    . '</div>',
                                    'buttons' => [
                                        'view' => function ($url, $model, $key) use($actionUrl) {
                                            return '<li><a  class="dropdown-item" href="'.(isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ).'"><i class="icon fa fa-eye"></i> View Details</a></li>';
                                        },
                                        'bookStatus' => function ($url, $model, $key) use($studyCenterIsNodal) {
                                            if((Yii::$app->user->identity->role_id == \common\models\Role::ROLE_MPDD) || (Yii::$app->user->identity->role_id == \common\models\Role::ROLE_STUDYCENTER && !empty($studyCenterIsNodal))) {
                                                return '<li><a   class="dropdown-item bookStatusClass" href="javascript:;" data-url="'.Url::toRoute(['common/student/update-book-status', 'guid' => $model->guid]).'"><i class="icon fa fa-bandcamp"></i> Update Books Status</a></li>';
                                            }
                                            return '';
                                        },
                                        'pcp-hall-ticket' => function ($url, $model, $key) {
                                            if($model->application_status == common\models\Student::APPLICATION_STATUS_APPROVED){
                                                return '<li><a  class="dropdown-item"  href="' . yii\helpers\Url::toRoute(['/modules/pcp-allocation/hall-ticket', 'guid' => $model->guid]) . '" target="_blank"><i class="icon fa fa-address-card"></i>PCP Hall Ticket</a></li>';
                                            }
                                            return '';
                                        },
                                        'hall-ticket' => function ($url, $model, $key) {
                                            if($model->application_status == common\models\Student::APPLICATION_STATUS_APPROVED){
                                                return '<li><a  class="dropdown-item"  href="' . yii\helpers\Url::toRoute(['hall-ticket', 'guid' => $model->guid]) . '" target="_blank"><i class="icon fa fa-address-card"></i> Hall Ticket</a></li>';
                                            }
                                            return '';
                                        },
                                        'id-card' => function ($url, $model, $key) {
                                            if (in_array($model->application_status, [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
                                                return '<li><a  class="dropdown-item" href="' . yii\helpers\Url::toRoute(['id-card', 'guid' => $model->guid]) . '" target="_blank"><i class="icon fa fa-address-card"></i> I Card</a></li>';
                                            }
                                            return '';
                                        },
                                        'call' => function ($url, $model, $key) {
                                            return '<li><a  class="dropdown-item callStudent" href="javascript:;" data-guid="'.$model->guid.'"><i class="icon fa fa-phone"></i>Call Student</a></li>';
                                            //return '<li><a href="'.yii\helpers\Url::toRoute(['call-student', 'guid' => $model->guid]).'" target="_blank"><i class="icon fa fa-phone"></i> Call Student</a></li>';
                                        },
                                        'print' => function ($url, $model, $key) {
                                            return '<li><a  class="dropdown-item" href="' . yii\helpers\Url::toRoute(['print-form', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon fa fa-print"></i> Print</a></li>';
                                        },
                                        'transaction' => function ($url, $model, $key) {
                                            return '<li><a  class="dropdown-item" href="' . yii\helpers\Url::toRoute(['view-transaction', 'guid' => $model->guid]) . '"><i class="icon fa fa-inr"></i> Transaction</a></li>';
                                        },
                                        'login' => function ($url, $model, $key) {
                                            return '<li><a  class="dropdown-item" href="' . yii\helpers\Url::toRoute([Yii::$app->controller->id.'/auto-login', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon fa fa-key"></i> Auto Login</a></li>';
                                        },
                                        'processPayment' => function ($url, $model, $key) {
                                            return '<li><a  class="dropdown-item queueTransaction" href="javascript:;" data-guid="'.$model->guid.'"><i class="icon fa fa-rocket"></i>Update Payment</a></li>';
                                        },
                                        'processReference' => function ($url, $model, $key) {
                                            if($model->pay_status == Student::PAY_STATUS_PAID && $model->reference_no == "" && $model->application_status == Student::APPLICATION_STATUS_PENDING) {
                                                return '<li><a  class="dropdown-item queueReference" href="javascript:;" data-guid="'.$model->guid.'"><i class="icon fa fa-exchange"></i>Generate Ref Number</a></li>';
                                            }
                                            return '';
                                        },
                                        'bulkExamRegSingle' => function ($url, $model, $key) use ($showBulkExamReg) {
                                            if(!empty($showBulkExamReg) && $model->application_status == Student::APPLICATION_STATUS_APPROVED) {
                                                $class = ''; 
                                                $text = 'Register For Exam';
                                                if($model->is_exam_fee == Student::EXAM_FEE_ELIGIBLE){
                                                    $class = 'deRegister';
                                                    $text = 'De-Register From Exam';
                                                }
                                                return '<li><a  class="dropdown-item js-bulkExamRegSingle '.$class.'" href="javascript:;" data-id="'.$model->id.'"><i class="icon fa fa-check-square"></i>'.$text.'</a></li>';
                                            }
                                            return '';
                                        },
                                        'delete' => function ($url, $model, $key) {
                                             if($model->pay_status == \common\models\STudent::PAY_STATUS_UNPAID  ){
                                            return '<li class="red"><a  class="dropdown-item deleteConfirmation" href="' . yii\helpers\Url::toRoute(['delete-unpaid', 'guid' => $model->guid]) . '"><i class="icon fa fa-trash"></i> Delete</a></li>';
                                            }else{
                                                return '';
                                            }
                                        },
                                        'result_entry' => function ($url, $model, $key) {
                                            if($model->stream_code == \common\models\Stream::STREAM_5CODE  ){
                                        return '<li><a  class="dropdown-item" href="'. yii\helpers\Url::toRoute(['result-entry', 'guid' => $model->guid] ).'"><i class="icon fa fa-laptop"></i> Result Entry</a></li>';
                                            }else{
                                                return '';
                                            }

                                        },
                                        'user-activity' => function ($url, $model, $key) {
                                            return '<li><a  class="dropdown-item" href="' . yii\helpers\Url::toRoute(['comment', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon fa fa-key"></i> User Activity</a></li>';
                                        },
                                        're-register' => function ($url, $model, $key) use(&$activeBlockDataByStreamCode) {
                                            $activeAcademicYear = $activeBlockCode = null; 
                                            if(!isset($activeBlockDataByStreamCode[ $model->stream_code ])){
                                                $data = \common\models\Block::getActiveBlockDate($model->stream_code);
                                                $data['academic_year_code'] = !empty($data['academic_year_code']) ? $data['academic_year_code'] : date('Y');
                                                $activeBlockDataByStreamCode[ $model->stream_code ] = $data;
                                            }
                                            if(!empty($activeBlockDataByStreamCode[ $model->stream_code ]['academic_year_code']) && !empty($activeBlockDataByStreamCode[ $model->stream_code ]['block_code'])){
                                                $activeAcademicYear = $activeBlockDataByStreamCode[ $model->stream_code ]['academic_year_code'];
                                                $activeBlockCode = $activeBlockDataByStreamCode[ $model->stream_code ]['block_code'];
                                                $yearDiff = $activeAcademicYear - $model->academic_year_code;
                                                if ($yearDiff >= Student::STUDENT_RE_REGISTER_YEARS_DIFF && $activeBlockCode == $model->block_code) {
                                                    return '<li class="red"><a  class="dropdown-item js-re-register" href="javascript:;" data-guid="'.$model->guid.'"><i class="icon fa fa-registered"></i> Re-Register Student</a></li>';
                                                }
                                            }
                                        },
                            ],
                            'headerOptions' => [
                                'class' => 'action__column border-bottom-0 pt-3 '

                            ],
                            'contentOptions' => [
                                'class' => 'action__column border-bottom-0 pt-3'
                            ]
                        ],
                    ],
                ]);

         $gridView->end();
         ?>
       </div>
    </div> 
</div>

<div id="exportModal" class="modal modal__wrapper fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Export Options</h4>
      </div>
      <div class="modal-body">
        <table class="table">
          <tbody>
            <tr>
              <td><label>
                  <input type="checkbox" class="export--options" name="export[option]" value="reference_no">
                  <span>Reference Number</span></label></td>
              <td><label>
                  <input type="checkbox" class="export--options" name="export[option]" value="enrollment_no">
                  <span>Enrollment Number</span></label></td>
              <td><label>
                  <input type="checkbox" class="export--options" name="export[option]" value="name">
                  <span>Name</span></label></td>
            </tr>
            <tr>
              <td><label>
                  <input type="checkbox" class="export--options" name="export[option]" value="stream_code">
                  <span>Stream</span></label></td>
              <td><label>
                  <input type="checkbox" class="export--options" name="export[option]" value="course_code">
                  <span>Course</span></label></td>
              <td><label>
                  <input type="checkbox" class="export--options" name="export[option]" value="medium_code">
                  <span>Medium</span></label></td>
            </tr>
            <tr>
              <td><label>
                  <input type="checkbox" class="export--options" name="export[option]" value="application_staus">
                  <span>Status</span></label></td>
              <td><label>
                  <input type="checkbox" class="export--options" name="export[option]" value="state_code">
                  <span>State</span></label></td>
              <td><label>
                  <input type="checkbox" class="export--options" name="export[option]" value="created_on">
                  <span>Date</span></label></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="button grey small" data-dismiss="modal">Close</button>
        <button type="button" class="button blue small exportForm">Export</button>
      </div>
    </div>
  </div>
</div>
<?php
    $form = ActiveForm::begin([
        'id' => 'indexForm',
        'action' => ['/student/download-address'],
        'options' => [
            'autocomplete' => 'off'
        ],
    ]);
?>
<?= Html::hiddenInput('studentIds', '', ['id' => 'selectedStudents'])?>
<?php ActiveForm::end(); ?>
