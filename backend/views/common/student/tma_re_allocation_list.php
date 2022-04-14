<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'TMA Re-Allocation Manager';
$this->params['breadcrumbs'][] = ['label' => $this->title];
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->registerJs('TmaAllocationController.createUpdate();');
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
                        <div class="table__structure">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"> TMA Re-Allocation List</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_tma-re-allocation-search-form.php', ['model' => $searchModel]) ?>
                            </div>
                            <?php Pjax::begin(['id' => 'tmaReAllocationList']); ?>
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
                                                'attribute' => 'action',
                                                'filter' => false,
                                                'format' => 'raw',
                                                'value'=>function($model){
                                                    if($model->TotAllocated_UnEvaluatedSubjects > 0 || $model->TotUnAllocatedSubjects > 0){
                                                        $allocationUrl = Url::toRoute(['re-allocation', 'subjectCode' => $model->subject_code, 'mediumCode' => $model->tma_medium_code, 'studyCentre' => $model->study_center_id, 'regionalCode' => $model->regional_code ]);
                                                        return '<a data-url='.$allocationUrl.' class="tmaReAllocationClass button blue small" href="javascript:;">Re-Allocate</a>';
                                                    }
                            
                                                    elseif($model->TotAllocatedSubjects == $model->TotStudents){
                                                        return '<a  class=" button green small" href="javascript:;">All Allocated</a>';
                                                    }
                                                }
                                            ],
                                            [
                                                'attribute' => 'regional_code',
                                                'header' => 'Regional Code',
                                                'filter' => false,
                                                'visible' => (\Yii::$app->user->hasAdminRole()),
                                                'value'=>function($model){
                                                    // echo "<pre>";
                                                    // print_r($model);
                                                    // die;
                                                    return !empty($model->regionalCode->name)? $model->regional_code.'-'.$model->regionalCode->name : '';
                                                
                                                }
                                            ],
                                            [
                                                'attribute' => 'study_center_id',
                                                'header' => 'Study Center',
                                                'filter' => false,
                                                'visible' => (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasRegionalCenterRole()),
                                                'value'=>function($model){
                                                    return !empty($model->studyCenter->name)? $model->studyCenter->code.'-'.$model->studyCenter->name : '';
                                                
                                                }
                                            ],
                                            [
                                                'label'=>'Subject',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    return !empty($model->subject_code) ? $model->subject_code ."-". $model->subjectName: 0;
                                                },
                                            ],
                                            [
                                                'attribute' => 'mediumName',
                                                'label' => 'Medium',
                                //                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    return !empty($model->mediumName) ? $model->mediumName : '';
                                                },
                                            ],
                                            [
                                                'attribute' => 'TotStudents',
                                                'label' => 'Total Students',
                                //                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    return !empty($model->TotStudents) ? $model->TotStudents : 0;
                                                },
                                            ],
                                            [
                                                'attribute' => 'TotAllocatedSubjects',
                                                'label' => 'Total Allocated Students',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty($model->TotAllocatedSubjects) ? $model->TotAllocatedSubjects : 0;
                                                },
                                            ],
                                            [
                                                'attribute' => 'TotUnAllocatedSubjects',
                                                'label' => 'Total Unallocated Students',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty($model->TotUnAllocatedSubjects) ? $model->TotUnAllocatedSubjects : 0;
                                                },
                                            ],
                                            [
                                                'attribute' => 'TotEvaluatedSubjects',
                                                'label' => 'Total Evaluated Students',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty($model->TotEvaluatedSubjects) ? $model->TotEvaluatedSubjects :0;
                                                },
                                            ],

                                            [
                                                'attribute' => 'TotAllocated_UnEvaluatedSubjects',
                                                'label' => 'Total Allocated Un-Evaluated Students',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty($model->TotAllocated_UnEvaluatedSubjects) ? $model->TotAllocated_UnEvaluatedSubjects : 0;
                                                },
                                            ],

                                            
                                        ],
                                    ]);

                                    $gridView->end();
                                    ?>
                                    <?php Pjax::end() ?>

                                    <div id="ShowModal" class="modal modal__wrapper modal__wrapper--large fade" tabindex="-1" role="dialog"  aria-labelledby="ShowModal"></div>
                        </div>
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>
