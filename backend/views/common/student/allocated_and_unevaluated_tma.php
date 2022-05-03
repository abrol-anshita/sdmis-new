<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'Allocated and Evaluation Pending TMA List';
$this->params['breadcrumbs'][] = ['label' => $this->title];
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->registerJs('TmaController.createUpdate()');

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
                                    <div class="section-head--title"> <?= $this->title ?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                        <div class="section-head__optionSets--dropdown cog-select">

                                    <select class="chzn-select js-bulk_unallocate_student_tma" >
                                        <option value="">Select Action</option>
                                        <option value="bulkTmaUnallocate">Un Allocate Tma</option>
                                    </select>
                                </div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_tma-allocated-and-unevaluated-search-form.php', ['model' => $searchModel]) ?>
                            </div>
                           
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
                                                'class' => 'yii\grid\CheckboxColumn',
                                                'name' => 'id',
                                                'checkboxOptions' => ['class' => 'checkboxMessages', 'label' => '<span></span>', 'labelOptions' => ['class' => 'custom-checkbox']],
                                                
                                                'header' => Html::checkBox('id_all', false, [
                                                    'class' => 'select-on-check-all',
                                                    'label' => '<span></span>',
                                                    'labelOptions' => ['class' => 'custom-checkbox']
                                                ]),
                                            ],
                                            // [
                                            //     'attribute' => 'action',
                                            //     'filter' => false,
                                            //     'format' => 'raw',
                                            //     'value'=>function($model){
                                            //         if($model->TotAllocated_UnEvaluatedSubjects > 0 || $model->TotUnAllocatedSubjects > 0){
                                            //             $allocationUrl = Url::toRoute(['re-allocation', 'subjectCode' => $model->subject_code, 'mediumCode' => $model->tma_medium_code, 'studyCentre' => $model->study_center_id, 'regionalCode' => $model->regional_code ]);
                                            //             return '<a data-url='.$allocationUrl.' class="tmaReAllocationClass button blue small" href="javascript:;">Re-Allocate</a>';
                                            //         }
                                            //     }
                                            // ],
                                            [
                                                'attribute' => 'RCCode',
                                                'header' => 'Regional Code',
                                                'filter' => false,
                                                'visible' => (\Yii::$app->user->hasAdminRole()),
                                                'value'=>function($model){
                                                   
                                                    return !empty($model->RCName)? $model->RCCode.'-'.$model->RCName : '';
                                                
                                                }
                                            ],
                                            [
                                                'attribute' => 'AiCode',
                                                'header' => 'Study Center',
                                                'filter' => false,
                                                'visible' => ((\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasRegionalCenterRole()) && empty($searchModel->rc_level) ),
                                                'value'=>function($model){
                                                    return !empty($model->AiCode)? $model->AiCode.'-'.$model->AiName : '';
                                                
                                                }
                                            ],
                                            [
                                                'attribute' => 'stuEnroll',
                                                'label' => 'Enrollment No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'name',
                                                'label' => 'Name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'label'=>'subjectCode',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    return !empty($model->subjectCode) ? $model->subjectCode ."-". $model->subjectName: '';
                                                },
                                            ],
                                            [
                                                'attribute' => 'mediumName',
                                                'label' => 'Medium',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    return !empty($model->mediumName) ? $model->mediumName : '';
                                                },
                                            ],
                                            
                                            
                                            

                                            
                                        ],
                                    ]);

                                    $gridView->end();
                                    ?>
                                    

                                    <div id="ShowModal" class="modal modal__wrapper modal__wrapper--large fade" tabindex="-1" role="dialog"  aria-labelledby="ShowModal"></div>
                        </div>
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>
