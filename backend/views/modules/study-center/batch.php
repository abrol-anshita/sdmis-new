<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'PCP Manager';
$this->params['breadcrumbs'][] = ['label' => $this->title];
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->registerJs('PcpController.batch();');
$this->registerJs('PcpController.calendar();');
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
                                    <div class="section-head--title">PCP Batch</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('/modules/study-center/partials/_search-form.php', ['model' => $searchModel, 'url' => 'modules/study-center/batch']) ?>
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
                                                    return $model->studyCenter->name;
                                                },
                                            ],
                                            [
                                                'attribute' => 'academic_year_code',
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
                                            [
                                                'attribute' => 'medium_code',
                                                'label'=>'Medium',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->mediumCode->name;
                                                },
                                            ],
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
                                                'header' => 'ACTION',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => '{delete} {add-calendar} {add-student}',
                                                'buttons' => [
                                                    'delete' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['modules/study-center/pcp-batch-delete', 'guid' => $model->guid]), [
                                                            'title' => Yii::t('yii', 'Pcp Batch Delete'),
                                                            'class' => 'delete deleteRecord'
                                                        ]);
                                                    },
                                                    'add-calendar' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-calendar"></i>', 'javascript:;', [
                                                            'data-url' => Url::toRoute(['modules/study-center/add-pcp-calendar', 'guid' => $model->guid]),
                                                            'title' => Yii::t('yii', 'Pcp Add Calendar'),
                                                            'class' => 'createCalendarClass'
                                                        ]);
                                                    },
                                                    'add-student' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-users"></i>', 'javascript:;', [
                                                            'data-url' => Url::toRoute(['modules/study-center/add-pcp-student', 'guid' => $model->guid]),
                                                            'title' => Yii::t('yii', 'Add Student'),
                                                            'class' => 'addStudentClass'
                                                        ]);
                                                    },
                                                ],
                                                'headerOptions' => [
                                                    'width' => '15%',
                                                    'class' => 'scrolling__element head'
                                                ],
                                                'contentOptions' => [
                                                    'class' => 'scrolling__element'
                                                ]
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
<div id="ShowModal" class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="ShowModal"></div>