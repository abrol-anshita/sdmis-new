<?php
    use yii\helpers\Html;
    use yii\grid\GridView;
    use \yii\helpers\Url;
    use common\models\Student;
    use common\models\StudentSubject;
    use common\models\Subject;
    use yii\bootstrap\ActiveForm;
    
    $this->registerJs('AgniveerController.createUpdate()');
    $noDataClass = ' no-data';
    if(!empty($dataProvider)){
        $noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
    }
    Yii::$app->session->set('backUrl', Url::current([], TRUE));
    
    $queryString = '';
    
    if(!empty(\Yii::$app->request->queryParams)) {
       $queryString = '?'.http_build_query(\Yii::$app->request->queryParams);
    } 

    $actionDropdown = '';
    if (\Yii::$app->user->hasAgniveerVerifierRole()) {
   
        $actionDropdown = "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2'><div class='form-grider cop-form design1 mb-0'><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48 '>"
               . "<select class='chzn-select selectAction'>"
               . "<option value=''>Select Action</option>"
               . "<option value='agniveerVerify'>Verify</option>"
               . "<option value='agniveerReject'>Reject</option>";
               
               $actionDropdown .= "</select>"
               . "</div></div></div>"
               . "<div class='filters-wrapper__action mb-0'><div class='adm-c-button cml-10'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1 js-triggerAction'>Apply</a></div></div></div>";
    }
    
?>
<div class="adm-c-tableGrid__wrapper">
    <div class="adm-c-tableGrid__wrapper__head">
        <?= $this->render('partials/_search-form-agniveer.php', ['model' => $searchModel]) ?>
    </div>
</div>    
<div class="adm-c-tableGrid__container adm-c-tableGrid__container--scrolling">
    <div class="table__structure table__structure-scrollable">
        <div class="table__structure__head"></div>
        <?php if(!empty($dataProvider)): ?>
            <?php
                $gridView = GridView::begin([
                    'tableOptions' => [
                        'class' => 'table'
                    ],
                    'dataProvider' => $dataProvider,
                    'summary' => "<div class='summary'>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                    'layout' => "<div class='adm-u-flexed adm-u-align-center flex-column flex-md-row adm-u-justify-btw'><div class='w100p col-12 col-md-5'>$actionDropdown</div><div class='badges w100p adm-u-flexed flex-column flex-md-row adm-u-justify-end'><span class='bg__green badge_color__element'>Verified</span><span class='bg__red badge_color__element'>Rejected</span></div></div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='clearfix'></div><div class='adm-c-tableGrid__box table-responsive withScroll  clearfix withrowcolor $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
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

                        if ($model->awd_status == StudentSubject::AGNIVEER_AWARD_ENTRY_APPROVED) {
                            return ['class' => 'bg__green'];
                        }
                        elseif ($model->awd_status == StudentSubject::AGNIVEER_AWARD_ENTRY_REJECTED) {
                            return ['class' => 'bg__red'];
                        }else {
                            return ['class' => ''];
                        }
                    },
                        
                        'columns' => [
                            [
                                'class' => 'yii\grid\SerialColumn',
                                
                            ],
                            [
                                'class' => 'yii\grid\CheckboxColumn',
                                'name' => 'id',
                                'checkboxOptions' => ['class' => 'checkboxMessages', 'label' => '<span></span>', 'labelOptions' => ['class' => 'custom-checkbox']],
                                'visible' => (Yii::$app->user->hasAgniveerVerifierRole()),
                                'header' => Html::checkBox('id_all', false, [
                                    'class' => 'select-on-check-all',
                                    'label' => '<span></span>',
                                    'labelOptions' => ['class' => 'custom-checkbox']
                                ]),
                            ],
                            
                            [
                                'attribute' => 'name',
                                'filter' => false,
                                'format' => 'raw', 
                                'sortLinkOptions' => ['class' => 'sort'],
                            ],
                            
                            [
                                'attribute' => 'enrollment_no',
                                'filter' => false,
                                'format' => 'raw', 
                                'sortLinkOptions' => ['class' => 'sort'],
                            ],
                            [
                                'attribute' => 'subject_code',
                                'label' => 'Subject', 
                                'filter' => false,
                                'contentOptions' => ['class' => 'js-subjectCode'],
                                'sortLinkOptions' => ['class' => 'sort'],
                                'value' => function ($model) {
                                    return (isset($model->subject_code)) ? $model->subject_code . "-". $model->subjectName : '';
                                }
                            ],
                            [
                                'attribute' => 'is_appear',
                                'label' => 'Mark Attendance', 
                                'format' => 'raw',
                                'value' => function ($model) {

                                    $attendance = StudentSubject::getAgniveerAttendanceDropdowns();
                                    if(Yii::$app->user->hasStudyCenterRole() && $model->awd_status != StudentSubject::AGNIVEER_AWARD_ENTRY_APPROVED){
                                       return Html::dropDownList('is_appear', $model->is_appear, $attendance,['class' => 'markAttendance','data-subject-code' => $model->subject_code,'data-student-guid' => $model->guid,'style' => 'width: 150px;']) ;
                                    }else{
                                        return (isset($model->is_appear) && in_array($model->is_appear, [7, 8,9])) ? $attendance[$model->is_appear] : 'Not Absent';
                                    }
                                }
                                
                            ],

                            [
                                'attribute' => 'maxMarks',
                                'label' => 'Maximum Marks', 
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'contentOptions' => ['style' => 'text-align: right;'],
                                'value' => function ($model) {
                                    return (isset($model->theoryMaxMarks) ?  "TH-".$model->theoryMaxMarks."," : '').(isset($model->practMaxMarks) ? "Pr-".($model->practMaxMarks  * 2)."," : '').(isset($model->tmaMaxMarks) ? "TMA-".$model->tmaMaxMarks : '');
                                }
                            ],

                            [
                                'attribute' => 'theory_marks',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    if(Yii::$app->user->hasStudyCenterRole() && ($model->is_appear != StudentSubject::ABSENT_IN_THEORY && $model->is_appear != StudentSubject::ABSENT_IN_BOTH && $model->awd_status != StudentSubject::AGNIVEER_AWARD_ENTRY_APPROVED)){
                                        $disabled = "";
                                    }else{
                                        $disabled = "readOnly = 'true'";
                                    }
                                    $marks = $model->theory_marks;
                                    return '<div class="field-registrationform-name required"> 
                                        <input type="text"  maxlength="3" style="width:100px;text-align: right;" class="theoryMarks marks form-control is__form__field text-uppercase"  
                                        value="' . $marks . '" name="" data-subject-code="' . $model->subject_code . '" 
                                        data-student-guid="' . $model->guid . ' " data-theory-marks="' . $model->theoryMaxMarks .'" placeholder="Marks" aria-required="true" '.$disabled .'"> 
                                    </div>';
                                }
                                
                            ],
                            [
                                'attribute' => 'practical_marks',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    if(Yii::$app->user->hasStudyCenterRole() && $model->is_practical == Subject::IS_PRACTICAL_YES && ($model->is_appear != StudentSubject::ABSENT_IN_PRACTICAL && $model->is_appear != StudentSubject::ABSENT_IN_BOTH && $model->awd_status != StudentSubject::AGNIVEER_AWARD_ENTRY_APPROVED)){
                                        $disabled = "";
                                    }else{
                                        $disabled = "readOnly = 'true'";
                                    }
                                    $marks = $model->practical_marks;
                                    return '<div class="field-registrationform-name required"> 
                                        <input type="text"  maxlength="3" style="width:100px;text-align: right;" class="practMarks marks form-control is__form__field text-uppercase"  
                                        value="' . $marks . '" name="" data-subject-code="' . $model->subject_code . '" 
                                        data-student-guid="' . $model->guid . ' "data-practical-marks="' . ($model->practMaxMarks*2) .' "placeholder="Marks" aria-required="true" '.$disabled .'"> 
                                    </div>';
                                }
                                
                            ],
                            [
                                'attribute' => 'tma_marks',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    if(Yii::$app->user->hasStudyCenterRole() && $model->is_vocational == Subject::IS_VOCATIONAL_NO && $model->awd_status != StudentSubject::AGNIVEER_AWARD_ENTRY_APPROVED){
                                        $disabled = "";
                                    }else{
                                        $disabled = "readOnly = 'true'";
                                    }
                                    $marks = $model->tma_marks;
                                    return '<div class="field-registrationform-name required"> 
                                        <input type="text"  maxlength="3" style="width:100px;text-align: right;" class="tmaMarks marks form-control is__form__field text-uppercase"  
                                        value="' . $marks . '" name="" data-subject-code="' . $model->subject_code . '" 
                                        data-student-guid="' . $model->guid . ' "data-tma-marks="' . $model->tmaMaxMarks .'" placeholder="Marks" aria-required="true"'.$disabled .'"> 
                                    </div>';
                                }
                                
                            ],
                            [
                                'header' => 'Action',
                                'class' => 'yii\grid\ActionColumn',
                                'visibleButtons'=>[
                                    'reject' => Yii::$app->user->hasAgniveerVerifierRole(),
                                ],
                                'template' => '<div class="action-bars dropdown show">'
                                . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a>'
                                . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                . '{view}{reject}{comments}'
                                . '</ul>'
                                . '</div>',
                                'buttons' => [
                                    'view' => function ($url, $model, $key) use($actionUrl) {
                                        return '<li><a  class="dropdown-item" href="'.(isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ).'"><i class="icon fa fa-eye"></i> View Details</a></li>';
                                    },
                                    'reject' => function ($url, $model, $key) {
                                        $rejectUrl = Url::toRoute(['reject-award-entry']);
                                        return '<li class="red"><a  class="dropdown-item js-rejectAwardEntry" data-url='.$rejectUrl.' data-student-id = '.$model->id.' data-subject-code = '.$model->subject_code.'><i class="icon fa fa-key"></i> Reject</a></li>';
                                    },
                                    'comments' => function ($url, $model, $key) {
                                        $comment = isset($model->awd_comments) ? $model->awd_comments : 'Reason not Mentioned';
                                        if($model->awd_status == StudentSubject::AGNIVEER_AWARD_ENTRY_REJECTED){
                                            return '<li><a  class="dropdown-item js-viewComments" href="'.'javascript:void(0);'.'" data-comments="'.$comment.'"><i class="icon fa fa-key"></i> View Comments</a></li>';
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
            <?php else: ?>
                <p style="text-align: center;"> Note : Please select Academic Year, Stream Code and Course Code </p>
            <?php endif; ?>
        </div>
    </div> 
</div>

