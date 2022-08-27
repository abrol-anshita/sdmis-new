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
                                    <div class="section-head--title"> TMA Allocation List</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_tma-allocation-search-form.php', ['model' => $searchModel]) ?>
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
                                            'options' => ['class' =>  'pagination  cmr-10'],
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                            'firstPageLabel' => '<<',
                                            'lastPageLabel' => '>>',
                                            'linkOptions' => ['class' => 'page-link'],
                                            'linkContainerOptions' => ['class' => 'page-item']
                                        ],
                                        'columns' => [
                                            [
                                                'class' => 'yii\grid\SerialColumn'
                                            ],
                                            [
                                                'attribute' => 'rc_code',
                                                'header' => 'Regional Code',
                                                'filter' => false,
                                                'visible' => (\Yii::$app->user->hasAdminRole()),
                                               
                                            ],
                                            [
                                                'attribute' => 'ai_name',
                                                'header' => 'Study Center',
                                                'filter' => false,
                                                'visible' => (!\Yii::$app->user->hasStudyCenterRole()),
                                                
                                            ],
                                                        
                                            [
                                                'attribute' => 'action',
                                                'filter' => false,
                                                'format' => 'raw',
                                                'value'=>function($model){
                                                     
                                                    if($model->total_teachers > 0 && $model->unallocated_students > 0){
                                                        $mapped = 0;
                                                       if (Yii::$app->controller->action->id == 'tma-mapped-student-subject-list') {
                                                            $mapped = 1;
                                                        }
                                                        $allocationUrl = Url::toRoute(['allocate-tma', 'subjectCode' => $model->subject_code, 'mediumCode' => $model->tma_medium_code, 'studyCentre' => $model->ai_id, 'mapped' => $mapped]);
                                                        return '<a data-url='.$allocationUrl.' class="tmaAllocationClass button blue small" href="javascript:;">Allocate</a>';
                                                    }
                            
                                                   else if( $model->total_teachers == 0 || empty($model->total_teachers)){
                                                        $url = Url::toRoute(['/subject-expert/basic-details']);
                                                        return '<a href='.$url.' class=" button red small" href="javascript:;">Add Expert</a>';
                                                    }
                                                    elseif($model->allocated_students == $model->total_students){
                                                        return '<a  class=" button green small" href="javascript:;">All Allocated</a>';
                                                    }
                                                }
                                            ],
                                            
                                            [
                                                'attribute' => 'subject_code',
                                                'label'=>'Subject',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value'=>function($model){
                                                   return $model->subject_code . ' - ' . $model->subjectCode->name;
                                                }
                                            ],
                                            [
                                                'attribute' => 'tma_medium_code',
                                                'label'=>'Medium',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value'=>function($model){
                                                return !empty($model->tmaMediumCode->name)? $model->tmaMediumCode->name : '';
                                             
                                                }
                                            ],
                                           
                                            [
                                                'attribute' => 'total_students',
                                                'label' => 'Total Students',
                                //                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->total_students;
                                                },
                                            ],
                                            [
                                                'attribute' => 'allocated_students',
                                                'label' => 'Allocated Studemts',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->allocated_students;
                                                },
                                            ],
                                            [
                                                'attribute' => 'unallocated_students',
                                                'label' => 'Unallocated Students',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->unallocated_students;
                                                },
                                            ],
                                            [
                                                'attribute' => 'total_teachers',
                                                'label' => 'Subject Experts',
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