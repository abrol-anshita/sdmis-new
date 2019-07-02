<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\Student;
use common\models\PublicExamCenter;

Yii::$app->session->set('backUrl', Url::current([], TRUE));
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

?>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
        <section class="widget__wrapper">
            <div class="table__structure table__structure-scrollable">
                <div class="table__structure__head">
                    <div class="section-head">
                        <div class="section-head--title"><?= $title ?></div>
                        <div class="section-head__optionSets">
                            <div class="section-head__optionSets--filter"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                        </div>
                    </div>
                    <?= $this->render('partials/_search-attendance-form.php', ['model' => $searchModel, 'url' => isset($searchUrl) ? $searchUrl : '']) ?>
                </div>
                <?php
                $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                            'layout' => "<div class='table--additionalOptions'><div class='select-section'></div><div class='badges'></div></div><div class='table__bottom-section table__bottom-section--border-bottom'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>\n<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                            'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                            'emptyTextOptions' => ['class' => 'empty text-center'],
                            'pager' => [
                                'prevPageLabel' => 'Previous',
                                'nextPageLabel' => 'Next',
                                'firstPageLabel' => '<<',
                                'lastPageLabel' => '>>',
                            ],
                            'columns' => [
                                [
                                        'class' => 'yii\grid\SerialColumn',

                                ],
                                [
                                        'attribute' => 'regional_code',
                                        'header' => 'Regional Code',
                                        'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return PublicExamCenter::getRegionalCenter($model->publicExamCenterCode);
                                        }
                                ],
                                [
                                        'attribute' => 'public_exam_center_id',
                                        'header' => 'Public Exam Center Code',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->publicExamCenter->name;
                                        }
                                ],
                                [
                                        'attribute' => 'public_sub_exam_center_id',
                                        'header' => 'Public Sub Exam Center',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->publicSubExamCenter->code;
                                        }
                                ],
                                [
                                        'attribute' => 'public_exam_datesheet_id',
                                        'header' => 'Exam Date',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->publicExamDatesheet->theory_exam_date;
                                        }
                                ],
                                [
                                        'attribute' => 'public_exam_datesheet_id',
                                        'header' => 'Subject',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->publicExamDatesheet->subjectCode->name;
                                        }
                                ],
                                [
                                        'attribute' => 'total_students',
                                        'header' => 'Total Students',
                                        'sortLinkOptions' => ['class' => 'sort']
                                ],
                                [
                                        'attribute' => 'total_present',
                                        'header' => 'Total Present',
                                        'sortLinkOptions' => ['class' => 'sort']
                                ],
                                [
                                        'attribute' => 'total_absent',
                                        'header' => 'Total Absent',
                                        'sortLinkOptions' => ['class' => 'sort']
                                ],
                                [
                                        'attribute' => 'total_unfair',
                                        'header' => 'Total Unfair',
                                        'sortLinkOptions' => ['class' => 'sort']
                                ],
                        ],
                ]);
                $gridView->end();
                ?>
            </div>
        </section>
    </div> 
</div>