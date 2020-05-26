<?php
use yii\helpers\Html;
use yii\grid\GridView;
use common\models\StudentSubject;
use common\models\Student;

$this->title = 'TOC Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$actionUrl = 'award-entry/index';
$this->registerJs('TocController.summary()');
$this->registerJs('CommonStudentController.getSubject()');
$statusList = StudentSubject::getTocStatus();
if(Yii::$app->user->hasMakerRole()){
    $statusList = StudentSubject::getMakerTocStatus();
}
if(Yii::$app->user->hasJDSSSRole()){
    $statusList = StudentSubject::getJDSSSTocStatus();
}
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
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
                                        <div class="section-head__optionSets--filter"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-form.php', [
                                    'model' => $searchModel, 
                                    'url' => isset($searchUrl) ? $searchUrl : '',
                                    'regionalCode' => $regionalCode,
                                    'statusList' => $statusList
                                ]) ?>
                            </div>
                            <?php
                            $actionDropdown = 0; //to be made change
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table--additionalOptions'></div><div class='table__bottom-section table__bottom-section--border-bottom'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>\n<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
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
                                                'attribute' => 'regional_code',
                                                'label' => 'RC',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return !empty($model->student->regionalCode) ? $model->student->regional_code : '';
                                                }
                                            ],
                                            [
                                                'attribute' => 'reference_no',
                                                'label' => 'Reference No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort']
                                            ],
                                            [
                                                'attribute' => 'enrollment_no',
                                                'label' => 'Enrollment No', 
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort']
                                            ],
                                            [
                                                'attribute' => 'prev_board',
                                                'label' => 'Prev. Board',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) use($statusList){
                                                    return Html::dropDownList('prev_board', $model->student->previous_board, \common\models\Board::getBoardDropdown(), [
                                                            'class' =>  'prev-board form-control',
                                                            'studentId' => $model->student_id, 
                                                    ]);
                                                },
                                                'format' => 'raw',
                                            ],
                                            [
                                                'attribute' => 'prev_year',
                                                'label' => 'Prev. Exam Year',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) use($statusList){
                                                    return Html::dropDownList('prev_year', $model->student->previous_year_of_passing, \frontend\models\RegistrationForm::getYear(), [
                                                            'class' =>  'prev-year form-control',
                                                            'studentId' => $model->student_id, 
                                                    ]);
                                                },
                                                'format' => 'raw',
                                            ],
                                            [
                                                'attribute' => 'prev_roll',
                                                'label' => 'Prev. Roll No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) use($statusList){
                                                    return Html::textInput('prev_roll', $model->student->previous_roll_number, [
                                                        'class' =>  'prev-roll form-control', 
                                                        'studentId' => $model->student_id,
                                                        'prevRoll' => $model->student->previous_roll_number,
                                                    ]);
                                                },
                                                'format' => 'raw',
                                            ],
                                            [
                                                'attribute' => 'subject_code',
                                                'label' => 'Subject',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty($model->subjectCode) ? $model->subject_code.'-'.$model->subjectCode->name : ''    ;
                                                }
                                            ],
                                            [
                                                'attribute' => 'transfer_of_credit_thory_mark',
                                                'label' => 'Theory Marks',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return Html::textInput('marks', $model->transfer_of_credit_thory_mark, [
                                                        'class' =>  'add_marks form-control', 
                                                        'prevMarks' => $model->transfer_of_credit_thory_mark, 
                                                        'studentId' => $model->student_id, 
                                                        'subjectCode' => $model->subject_code, 
                                                        'type' => StudentSubject::TYPE_THEORY, 
                                                        'id' => $model->student_id.$model->subject_code.'_th'
                                                    ]);
                                                },
                                                'format' => 'raw',
                                            ],
                                            [
                                                'attribute' => 'transfer_of_credit_practical_mark',
                                                'label' => 'Practical Marks',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return Html::textInput('practical_marks', $model->transfer_of_credit_practical_mark, [
                                                        'class' =>  'add_marks form-control',
                                                        'prevMarks' => $model->transfer_of_credit_practical_mark,
                                                        'studentId' => $model->student_id, 
                                                        'subjectCode' => $model->subject_code, 
                                                        'type' => StudentSubject::TYPE_PRACTICAL, 
                                                        'id' => $model->student_id.$model->subject_code.'_pr'
                                                    ]);
                                                },
                                                'format' => 'raw',
                                            ],
                                            [
                                                'attribute' => 'total_marks',
                                                'label' => 'Total Marks',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    $string = $model->student_id.$model->subject_code.'_tot';
                                                    return "<span id= $string >".($model->transfer_of_credit_thory_mark + $model->transfer_of_credit_practical_mark)."</span>";
                                                }
                                            ],
                                            [
                                                'attribute' => 'status',
                                                'label' => 'TOC Status',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) use($statusList){
                                                    return Html::dropDownList('status', $model->transfer_of_credit_status, $statusList, ['class' =>  'toc-status form-control','studentId' => $model->student_id, 'subjectCode' => $model->subject_code, 'id' => $model->student_id.$model->subject_code.'status']);
                                                },
                                                'format' => 'raw',
                                            ],
                                            [ 
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => '{upload} {view}',
                                                'buttons' => [
                                                    'upload' => function ($url, $model, $key) {
                                                        if($model->student->marksheet_received == Student::MARSHEET_RECEIVED_NO){
                                                            return Html::button('<i class="fa fa-upload"></i>', [
                                                                'title' => Yii::t('yii', 'Marksheet Status'),
                                                                'class' => 'icon upload',
                                                                'studentId' => $model->student_id
                                                            ]);
                                                        }
                                                    },
                                                    'view' => function ($url, $model, $key) {
                                                        return Html::button('<i class="fa fa-eye"></i>', [
                                                            'title' => Yii::t('yii', 'View Marksheet'),
                                                            'class' => 'icon view',
                                                            'href' => $model->cdn_path,
                                                            'data' => [
                                                                'fancybox' => ''
                                                            ]
                                                            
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
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </section>
</div>
<?=
    $this->render('partials/_upload-file-modal.php', [
       'model' => $model
    ]);
?>
