<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'TMA Allocation Manager';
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
                                    <div class="section-head--title">PCP Batch</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                
                            </div>
                            <?php Pjax::begin(['id' => 'tmaAllocationList']); ?>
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
                                                    return $model->studyCenter->name;
                                                },
                                            ],
                                            [
                                                'attribute' => 'action',
                                                'filter' => false,
                                                'format' => 'raw',
                                                'value'=>function($model){
                                                    if($model->tma_allocation_status == \common\models\StudentSubject:: TMA_ALLOCATION_STATUS_PENDING && $model->total_teachers > 0){
                                                        $allocationUrl = Url::toRoute(['modules/study-center/allocate-tma', 'subject_code' => $model->subject_code, 'medium_code' => $model->tma_medium_code]);
                                                        return '<a data-url='.$allocationUrl.' class="tmaAllocationClass button blue small" href="javascript:;">Allocate</a>';
                                                    }
                                                    if($model->tma_allocation_status == \common\models\StudentSubject:: TMA_ALLOCATION_STATUS_ALLOCATED && $model->total_teachers > 0){
                                                        $allocationUrl = Url::toRoute(['modules/study-center/allocate-tma', 'subject_code' => $model->subject_code, 'medium_code' => $model->tma_medium_code]);
                                                        return '<a data-url='.$allocationUrl.' class="tmaAllocationClass button blue small" href="javascript:;">Re-Allocate</a>';
                                                    }
                            
                                                    if( $model->total_teachers == 0 || empty($model->total_teachers)){
                                                        $url = yii\helpers\Url::toRoute(['modules/study-center/pcp-batch-delete', 'guid' => $model->guid]);
                                                        $url = Url::toRoute(['modules/study-center/allocate-tma', 'subject_code' => $model->subject_code, 'medium_code' => $model->tma_medium_code]);
                                                        return '<a href='.$url.' class=" button blue small" href="javascript:;">Add Expert</a>';
                                                    }
                                                }
                                            ],
                                            
                                            [
                                                'attribute' => 'subject_code',
                                                'label'=>'Subject',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value'=>function($model){
                                                    return $model->subjectCode->name;
                                                }
                                            ],
                                            [
                                                'attribute' => 'tma_medium_code',
                                                'label'=>'Medium',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value'=>function($model){
                                                return $model->tmaMediumCode->name;
                                             
                                                }
                                            ],
                                           
                                            [
                                                'attribute' => 'total_students',
                                                'label' => 'Students Count',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->total_students;
                                                },
                                            ],
                                            [
                                                'attribute' => 'total_teachers',
                                                'label' => 'Teachers Count',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return isset($model->total_teachers)? $model->total_teachers : 0;
                                                },
                                            ],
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
<div id="ShowModal" class="modal modal__wrapper modal__wrapper--large fade" tabindex="-1" role="dialog"  aria-labelledby="ShowModal"></div>