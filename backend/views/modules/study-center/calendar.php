<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'PCP Manager';
$this->params['breadcrumbs'][] = ['label' => $this->title];
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->registerJs('PcpController.calendarScreen();');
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
                                    <div class="section-head--title">PCP Calendar</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('/modules/study-center/partials/_search-form.php', ['model' => $searchModel, 'url' => 'modules/study-center/calendar']) ?>
                            </div>
                            <?php Pjax::begin(['id' => 'pcpBatchList']); ?>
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
                                                'attribute' => 'study_center_id',
                                                'header' => 'Study Center',
                                                'filter' => false,
                                                'visible' => (!\Yii::$app->user->hasStudyCenterRole()),
                                                'value' => function ($model) {
                                                    return $model->batch->studyCenter->name;
                                                },
                                            ],
                                            [
                                                'attribute' => 'academic_year_code',
                                                'label'=>'Year',
                                                'filter' => false,
                                                'value' => function ($model) {
                                                    return $model->pcpBatch->academic_year_code;
                                                },
                                            ],
                                            [
                                                'attribute' => 'block_code',
                                                'label'=>'Block',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value'=>function($model){
                                                return $model->pcpBatch->blockCode->name;
                                                
                                                }
                                            ],
                                            [
                                                'attribute' => 'course_code',
                                                'label'=>'Course',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value'=>function($model){
                                                return $model->pcpBatch->courseCode->name;
                                             
                                                }
                                            ],
                                            [
                                                'attribute' => 'medium_code',
                                                'label'=>'Medium',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->pcpBatch->mediumCode->name;
                                                },
                                            ],
                                            [
                                                'attribute' => 'subject_code',
                                                'label'=>'Subject',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->pcpBatch->subjectCode->name;
                                                },
                                            ],
                                            [
                                                'attribute' => 'batch',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->pcpBatch->name;
                                                },
                                            ],
                                            [
                                                'attribute' => 'tutor_name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort']
                                            ],
                                            [
                                                'attribute' => 'date',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->date;
                                                },
                                            ],
                                            [
                                                'attribute' => 'start_time',
                                                'label' => 'Time',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->start_time.' - '.$model->end_time;
                                                },
                                            ],
                                            [
                                                'attribute' => 'totalstudents',
                                                'label' => 'Students Count',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return common\models\PcpBatchStudent::getTotalStudent(['pcpBatchId' => $model->pcp_batch_id]);
                                                },
                                            ],
                                            [
                                                'attribute' => 'action',
                                                'filter' => false,
                                                'format' => 'raw',
                                                'value'=>function($model){
                                                    $deleteUrl = yii\helpers\Url::toRoute(['modules/study-center/pcp-calendar-delete', 'guid' => $model->guid]);
                                                    $editUrl = yii\helpers\Url::toRoute(['modules/study-center/update-calendar', 'guid' => $model->guid]);
                                                    return '<a data-url='.$editUrl.' class="updateClass button blue small has-margin-left-10" href="javascript:;">Edit</a>'
                                                            . '<a class="deleteRecord has-margin-left-10" href='.$deleteUrl.'><i class="fa fa-trash"></i></a>';
                                                },
                                                'headerOptions' => [
                                                    'width' => '15%',
                                                    'class' => 'scrolling__element head'
                                                ],
                                                'contentOptions' => [
                                                    'class' => 'scrolling__element'
                                                ]
                                            ]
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
<div id="ShowModal" class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="ShowModal"></div>