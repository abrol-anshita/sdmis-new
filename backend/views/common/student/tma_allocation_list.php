<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'TMA Allocation Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->registerJs('TmaAllocationController.createUpdate();');

$this->params['breadcrumb'][] = ['label' => 'Dashboard / TMA Marking ', 'url' => Url::toRoute(['student/tma-student-subject-list'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
          <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
            <div class="adm-c-tableGrid__wrapper">  
                <div class="adm-c-tableGrid__wrapper__head">
                    <?= $this->render('partials/_tma-allocation-search-form.php', ['model' => $searchModel]) ?>
                </div>
                <div class="adm-c-tableGrid__container">
                    <div class="table__structure table__structure-scrollable">
                        <div class="table__structure__head"></div>
                    <?php Pjax::begin(['id' => 'tmaAllocationList']); ?>
                        <?php
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                                        'dataProvider' => $dataProvider,
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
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
                                                'visible' => (\Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()),
                                               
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
                                                     
                                                    if($model->total_teachers > 0 && $model->unallocated_students >= 0){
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
                    </div>   
                </div>
            </section>
        </div>
<div id="ShowModal" class="modal modal__wrapper modal__wrapper--large fade" tabindex="-1" role="dialog"  aria-labelledby="ShowModal"></div>