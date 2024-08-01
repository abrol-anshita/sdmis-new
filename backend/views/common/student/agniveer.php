<?php
    use yii\helpers\Html;
    use yii\grid\GridView;
    use \yii\helpers\Url;
    use common\models\Student;
use common\models\StudentSubject;
use common\models\Subject;
    use yii\bootstrap\ActiveForm;
    
    $this->registerJs('AgniveerController.createUpdate()');
    $noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
    
    $queryString = '';
    
    if(!empty(\Yii::$app->request->queryParams)) {
       $queryString = '?'.http_build_query(\Yii::$app->request->queryParams);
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
                                    return  '<div class="adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2  p-2" style ="width:150px;">
                                                <div class="form-grider cop-form design1 mb-0">
                                                    <div class="cop-form--container">
                                                        <div class="dropdowns-customized chosen fs14__regular adm-u-fieldHeight48">
                                                            <select class="chzn-select markAttendance" data-subject-code="'. $model->subject_code .'" data-student-guid="'. $model->guid .'">
                                                                <option value="">Select</option>
                                                                <option value="'.StudentSubject::ABSENT_IN_THEORY .'">Absent in Theory</option>
                                                                <option value="'.StudentSubject::ABSENT_IN_PRACTICAL .'">Absent in Practical</option>
                                                                <option value="'.StudentSubject::ABSENT_IN_BOTH .'">Absent in Both</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>';
                                }
                                
                            ],

                            [
                                'attribute' => 'tmaMaxMarks',
                                'label' => 'Tma Max Marks', 
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'contentOptions' => ['style' => 'text-align: right;'],
                                'value' => function ($model) {
                                    return (isset($model->tmaMaxMarks)) ? $model->tmaMaxMarks : '';
                                }
                            ],

                            [
                                'attribute' => 'tma_marks',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    if(Yii::$app->user->hasStudyCenterRole() && $model->is_vocational == Subject::IS_VOCATIONAL_NO){
                                        $disabled = "";
                                    }else{
                                        $disabled = "readOnly = 'true'";
                                    }
                                    $marks = $model->tma_marks;
                                    return '<div class="form-group  field-registrationform-name required"> 
                                        <input type="text"  maxlength = 2 style="width:100px;text-align: right;" class="tmaMarks marks form-control is__form__field text-uppercase"  
                                        value="' . $marks . '" name="" data-subject-code="' . $model->subject_code . '" 
                                        data-student-guid="' . $model->guid . ' "data-tma-marks="' . $model->tmaMaxMarks .'" placeholder="Marks" aria-required="true"'.$disabled .'"> 
                                    </div>';
                                }
                                
                            ],

                            [
                                'attribute' => 'theoryMaxMarks',
                                'label' => 'Theory Max Marks', 
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'contentOptions' => ['style' => 'text-align: right;'],
                                'value' => function ($model) {
                                    return (isset($model->theoryMaxMarks)) ? $model->theoryMaxMarks : '';
                                }
                            ],

                            [
                                'attribute' => 'theory_marks',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    if(Yii::$app->user->hasStudyCenterRole()){
                                        $disabled = "";
                                    }else{
                                        $disabled = "readOnly = 'true'";
                                    }
                                    $marks = $model->theory_marks;
                                    return '<div class="form-group  field-registrationform-name required"> 
                                        <input type="text"  maxlength = 2 style="width:100px;text-align: right;" class="theoryMarks marks form-control is__form__field text-uppercase"  
                                        value="' . $marks . '" name="" data-subject-code="' . $model->subject_code . '" 
                                        data-student-guid="' . $model->guid . ' " data-theory-marks="' . $model->theoryMaxMarks .' "placeholder="Marks" aria-required="true" '.$disabled .'"> 
                                    </div>';
                                }
                                
                            ],

                            [
                                'attribute' => 'practMaxMarks',
                                'label' => 'Practical Max Marks', 
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'contentOptions' => ['style' => 'text-align: right;'],
                                'value' => function ($model) {
                                    return (isset($model->practMaxMarks)) ? $model->practMaxMarks : '';
                                }
                            ],

                            [
                                'attribute' => 'practical_marks',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    if(Yii::$app->user->hasStudyCenterRole() && $model->is_practical == Subject::IS_PRACTICAL_YES){
                                        $disabled = "";
                                    }else{
                                        $disabled = "readOnly = 'true'";
                                    }
                                    $marks = $model->practical_marks;
                                    return '<div class="form-group  field-registrationform-name required"> 
                                        <input type="text"  maxlength = 2 style="width:100px;text-align: right;" class="practMarks marks form-control is__form__field text-uppercase"  
                                        value="' . $marks . '" name="" data-subject-code="' . $model->subject_code . '" 
                                        data-student-guid="' . $model->guid . ' "data-practical-marks="' . $model->practMaxMarks .' "placeholder="Marks" aria-required="true" '.$disabled .'"> 
                                    </div>';
                                }
                                
                            ],
                        ],
                    ]);
                $gridView->end();
            ?>
        </div>
    </div> 
</div>

