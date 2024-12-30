<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'PCP Manager / PCP Batch';

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->registerJs('PcpController.batchScreen();');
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
                <?= $this->render('/modules/study-center/partials/_search-form.php', ['model' => $searchModel, 'url' => 'modules/study-center/batch']) ?>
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
                                                    return $model->studyCenter->name;
                                                },
                                            ],
                                            [
                                                'attribute' => 'action',
                                                'filter' => false,
                                                'format' => 'raw',
                                                'value'=>function($model){
                                                    $calendarUrl = Url::toRoute(['modules/study-center/add-pcp-calendar', 'guid' => $model->guid]);
                                                    $studentUrl = Url::toRoute(['modules/study-center/add-pcp-student', 'guid' => $model->guid]);
                                                    $deleteUrl = yii\helpers\Url::toRoute(['modules/study-center/pcp-batch-delete', 'guid' => $model->guid]);
                                                    return '<a data-url='.$calendarUrl.' class="createCalendarClass button blue small" href="javascript:;">Time Table</a>'
                                                            . '<a data-url='.$studentUrl.' class="addStudentClass button blue small has-margin-left-10" href="javascript:;">Manage Student</a>'
                                                            . '<a class="deleteRecord button blue small has-margin-left-10" href='.$deleteUrl.'>Delete</a>';
                                                }
                                            ],
                                            [
                                                'attribute' => 'academic_year_code',
                                                'label' => 'Year',
                                                'filter' => false
                                            ],
                                            [
                                                'attribute' => 'block_code',
                                                'label'=>'Block',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value'=>function($model){
                                                    return $model->blockCode->name;
                                                }
                                            ],
                                            [
                                                'attribute' => 'course_code',
                                                'label'=>'Course',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value'=>function($model){
                                                return $model->courseCode->name;
                                             
                                                }
                                            ],
                                            // [
                                            //     'attribute' => 'medium_code',
                                            //     'label'=>'Medium',
                                            //     'filter' => false,
                                            //     'sortLinkOptions' => ['class' => 'sort'],
                                            //     'value' => function ($model) {
                                            //         return $model->mediumCode->name;
                                            //     },
                                            // ],
                                            [
                                                'attribute' => 'subject_code',
                                                'label'=>'Subject',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->subjectCode->name;
                                                },
                                            ],
                                            [
                                                'attribute' => 'name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->name;
                                                },
                                            ],
                                            [
                                                'attribute' => 'totalstudents',
                                                'label' => 'Students Count',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return common\models\PcpBatchStudent::getTotalStudent(['pcpBatchId' => $model->id]);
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
                    </div>
            </section>
        </div> 
<div id="ShowModal" class="modal modal__wrapper modal__wrapper--large fade" tabindex="-1" role="dialog"  aria-labelledby="ShowModal"></div>