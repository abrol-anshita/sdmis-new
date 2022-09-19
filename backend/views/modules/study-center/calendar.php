<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'PCP Manager / PCP Calender ';

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->registerJs('PcpController.calendarScreen();');
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">  
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('/modules/study-center/partials/_search-form.php', ['model' => $searchModel, 'url' => 'modules/study-center/calendar']) ?>
            </div>
                
            <div class="adm-c-tableGrid__container">
                <div class="adm-c-tableGrid__box table-responsive">
                    <div class="table__structure table__structure-scrollable">
                        <div class="table__structure__head"></div>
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
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'visibleButtons'=>[
                                                    'edit' => Yii::$app->user->hasStudyCenterRole(),
                                                    'delete' => Yii::$app->user->hasStudyCenterRole()
                                                ],
                                                'template' => '<div class="dropdown scrolling__element--dropdown">'
                                                . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>'
                                                . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                                . '{edit}{delete}'
                                                . '</ul>'
                                                . '</div>',
                                                'buttons' => [
                                                    'edit' => function ($url, $model, $key) {
                                                        return '<li><a class="updateClass" href="javascript:;" data-url="'.yii\helpers\Url::toRoute(['modules/study-center/update-calendar', 'guid' => $model->guid]).'"><i class="icon fa fa-edit"></i> Edit</a></li>';
                                                    },
                                                    'delete' => function ($url, $model, $key) {
                                                        return '<li class="red"><a  href="' . yii\helpers\Url::toRoute(['modules/study-center/pcp-calendar-delete', 'guid' => $model->guid]) . '" class ="deleteRecord"><i class="icon fa fa-trash"></i> Delete</a></li>';
                                                    },
                                                ],
                                                'headerOptions' => [
                                                    'width' => '15%',
                                                    'class' => 'scrolling__element head'
                                                ],
                                                'contentOptions' => [
                                                    'class' => 'scrolling__element no-padding'
                                                ]
                                            ],
                                        ],
                                    ]);

                                    $gridView->end();
                                    ?>
                                    <?php Pjax::end() ?>
                                </div>
                            </div>
                        </div>
                    </div>
            </section>
        </div> 
<div id="ShowModal" class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="ShowModal"></div>