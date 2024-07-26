<?php
    use yii\helpers\Html;
    use yii\grid\GridView;
    use \yii\helpers\Url;
    use common\models\Student;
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
                    'summary' => "<div class=''>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                    'layout' => "<div class='adm-u-flexed adm-u-align-center flex-column flex-md-row adm-u-justify-btw'><div class='badges w100p adm-u-flexed flex-column flex-md-row adm-u-justify-end'></div></div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='clearfix'></div><div class='adm-c-tableGrid__box table-responsive withScroll  clearfix withrowcolor $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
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
                                'attribute' => 'email',
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'value' => function ($model) {
                                    return \components\Helper::emailMasking($model->email);
                                },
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
                                'attribute' => 'tmaMaxMarks',
                                'label' => 'Tma Max Marks', 
                                'filter' => false,
                                'sortLinkOptions' => ['class' => 'sort'],
                                'value' => function ($model) {
                                    return (isset($model->tmaMaxMarks)) ? $model->tmaMaxMarks : '';
                                }
                            ],

                            [
                                'attribute' => 'tma_marks',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    if(Yii::$app->user->hasStudyCenterRole()){
                                        $disabled = "";
                                    }else{
                                        $disabled = "readOnly = 'true'";
                                    }
                                    $marks = $model->tma_marks;
                                    return '<div class="form-group  field-registrationform-name required"> 
                                        <input type="text"  maxlength = 2 style ="width:100px" class="tmaMarks marks form-control is__form__field text-uppercase"  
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
                                        <input type="text"  maxlength = 2 style ="width:100px" class="theoryMarks marks form-control is__form__field text-uppercase"  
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
                                'value' => function ($model) {
                                    return (isset($model->practMaxMarks)) ? $model->practMaxMarks : '';
                                }
                            ],

                            [
                                'attribute' => 'practical_marks',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    if(Yii::$app->user->hasStudyCenterRole()){
                                        $disabled = "";
                                    }else{
                                        $disabled = "readOnly = 'true'";
                                    }
                                    $marks = $model->practical_marks;
                                    return '<div class="form-group  field-registrationform-name required"> 
                                        <input type="text"  maxlength = 2 style ="width:100px" class="practMarks marks form-control is__form__field text-uppercase"  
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

