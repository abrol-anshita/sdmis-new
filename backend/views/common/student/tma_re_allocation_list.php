<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;
use common\models\search\TmaReAllocationSearch;

if(!empty($dataProvider)){
    $noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
}


$this->registerJs('TmaAllocationController.createUpdate();');
$this->params['breadcrumb'][] = ['label' => 'Dashboard / TMA Re-Allocated', 'url' => Url::toRoute(['student/tma-student-re-allocation-subject-list'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
     <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">  
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_tma-re-allocation-search-form.php', ['model' => $searchModel, 'regionalCenterCode' => $regionalCenterCode]) ?>
            </div>
            <div class="adm-c-tableGrid__container">
                    <div class="adm-c-tableGrid__box table-responsive">
                            <?php if(!empty($dataProvider)): ?>
                                <?php
                                    $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class=''>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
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
                                                'class' => 'yii\grid\SerialColumn'
                                            ],
                                            [
                                                'attribute' => 'action',
                                                'filter' => false,
                                                'format' => 'raw',
                                                'value'=>function($model){
                                                    if($model->TotAllocated_UnEvaluatedSubjects > 0 || $model->TotUnAllocatedSubjects > 0){
                                                        $allocationUrl = Url::toRoute(['re-allocation', 'subjectCode' => $model->subject_code, 'mediumCode' => $model->tma_medium_code, 'studyCentre' => $model->study_center_id, 'regionalCode' => $model->regional_code ]);
                                                        return '<a data-url='.$allocationUrl.' class="tmaReAllocationClass btn theme-button adm-u-pad15_22 text-light mb-1" href="javascript:;">Re-Allocate</a>';
                                                    }
                                                }
                                            ],
                                            [
                                                'attribute' => 'regional_code',
                                                'header' => 'Regional Code',
                                                'filter' => false,
                                                'visible' => ((\Yii::$app->user->hasAdminRole() || Yii::$app->user->hasAdminViewRole()) && ($searchModel->rc_level != TmaReAllocationSearch::SUBJECT_MEDIUM_LEVEL && $searchModel->rc_level != TmaReAllocationSearch::MEDIUM_LEVEL)),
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
                                                'visible' => ((\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasAdminViewRole()) && empty($searchModel->rc_level) ),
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
                                                //  'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    return !empty($model->mediumName) ? $model->mediumName : '';
                                                },
                                            ],
                                            [
                                                'attribute' => 'TotStudents',
                                                'label' => 'Total Students',
                                                // 'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    return !empty($model->TotStudents) ? $model->TotStudents : 0;
                                                },
                                            ],
                                            // [
                                            //     'attribute' => 'TotAllocatedSubjects',
                                            //     'label' => 'Total Allocated Students',
                                            //     'sortLinkOptions' => ['class' => 'sort'],
                                            //     'value' => function ($model) {
                                            //         return !empty($model->TotAllocatedSubjects) ? $model->TotAllocatedSubjects : 0;
                                            //     },
                                            // ],
                                            [
                                                'attribute' => 'TotUnAllocatedSubjects',
                                                'label' => 'Unallocated Students',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty($model->TotUnAllocatedSubjects) ? $model->TotUnAllocatedSubjects : 0;
                                                },
                                            ],
                                            [
                                                'attribute' => 'TotAllocated_UnEvaluatedSubjects',
                                                'label' => 'Allocated But Un-Evaluated Students',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty($model->TotAllocated_UnEvaluatedSubjects) ? $model->TotAllocated_UnEvaluatedSubjects : 0;
                                                },
                                            ],
                                            // [
                                            //     'attribute' => 'TotEvaluatedSubjects',
                                            //     'label' => 'Total Evaluated Students',
                                            //     'sortLinkOptions' => ['class' => 'sort'],
                                            //     'value' => function ($model) {
                                            //         return !empty($model->TotEvaluatedSubjects) ? $model->TotEvaluatedSubjects :0;
                                            //     },
                                            // ],                                  
                                        ],
                                    ]);

                                    $gridView->end();
                                ?>
                                <?php elseif(empty($dataProvider) && $searchModel->rc_level == TmaReAllocationSearch::MEDIUM_LEVEL): ?>
                                    <p style = "text-align: center; padding: 14px; font-weight: 600;"> Please select Medium Code </p>
                                <?php else: ?>
                                    <p style = "text-align: center; padding: 14px; font-weight: 600;"> Please select Subject Code </p>
                                <?php endif; ?>
                                <div id="ShowModal" class="modal modal__wrapper modal__wrapper--large fade" tabindex="-1" role="dialog"  aria-labelledby="ShowModal"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>