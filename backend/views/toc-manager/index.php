<?php
use yii\helpers\Html;
use yii\grid\GridView;
use common\models\StudentSubject;

$this->title = 'TOC Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$actionUrl = 'award-entry/index';
$this->registerJs('AwardEntryController.addMarks()');
$this->registerJs('AwardEntryController.getSubjectCode()');
$this->registerJs('AwardEntryController.getSerialCode()');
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
                                    'regionalCode' => $regionalCode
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
                                                'class' => 'yii\grid\SerialColumn',
                                                'contentOptions' => function($model) {
                                                   return [
                                                        //'class' => $model->course_code == \common\models\Course::SECONDARY ? 'course-secondary' : 'course-senior-secondary',
                                                    ];
                                                 }
                                            ],

                                            [
                                                'attribute' => 'academic_year_code',
                                                'label' => 'Academic Year', 
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return !empty($model->student->academicYearCode) ? $model->student->academicYearCode->name : '';
                                                }
                                                
                                            ], 
                                            [
                                                'attribute' => 'block_code',
                                                'label' => 'Block', 
                                                'filter' => false,
                                                'format' => 'raw', 
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model) {
                                                 return !empty($model->student->blockCode) ? 'Stream '. $model->student->blockCode->stream_code. ' ' . $model->student->blockCode->name : '';
                                                }
                                            ],
                                            [
                                                'attribute' => 'regional_code',
                                                'label' => 'Regional code',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return !empty($model->student->regionalCode) ? $model->student->regional_code.'-'.$model->student->regionalCode->name : '';
                                                }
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
                                                'attribute' => 'transfer_of_credit_theory_mark',
                                                'label' => 'Theory Marks',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return Html::textInput('marks', $model->transfer_of_credit_theory_mark, ['class' =>  'add_marks', 'guid' => $model->student_id, 'id' => $model->student_id.'mr']);
                                                },
                                                'format' => 'raw',
                                            ],
                                            [
                                                'attribute' => 'transfer_of_credit_practical_mark',
                                                'label' => 'Practical Marks',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return Html::textInput('practical_marks', $model->transfer_of_credit_practical_mark, ['class' =>  'add_marks', 'guid' => $model->student_id, 'id' => $model->student_id.'pr']);
                                                },
                                                'format' => 'raw',
                                            ],
                                            [
                                                'attribute' => 'status',
                                                'label' => 'TOC Status',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return Html::dropDownList('status', $model->transfer_of_credit_status, StudentSubject::getTocStatus(), ['class' =>  'add_marks', 'guid' => $model->student_id, 'id' => $model->student_id.'pr']);
                                                },
                                                'format' => 'raw',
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

