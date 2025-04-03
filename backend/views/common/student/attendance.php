<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\Student;
use common\models\PublicExamCenter;

Yii::$app->session->set('backUrl', Url::current([], TRUE));
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$subjectData = components\Helper::buildModelData(\common\models\Subject::getAll(['selectCols' => ['code','name']]),'code');
$regionalData = components\Helper::buildModelData(\common\models\Regional::getAll(['selectCols' => ['code','name']]),'code');
?>
<div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
    <div class="adm-c-tableGrid__wrappe">
    
        <div class="adm-c-tableGrid__wrapper__head">
        <?= $this->render('partials/_search-attendance-form.php', ['model' => $searchModel, 'url' => isset($searchUrl) ? $searchUrl : '']) ?>
        </div>

        <div class="adm-c-tableGrid__container">
            <div class="table__structure table__structure-scrollable">
                <div class="table__structure__head">
                   
                </div>
                <?php
                $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class='summary'>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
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
                                        'class' => 'yii\grid\SerialColumn',

                                ],
                                [
                                        'attribute' => 'regional_code',
                                        'header' => 'Regional Code',
                                        'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminViewRole()),
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) use($regionalData) {
                                                if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasAdminViewRole()){
                                                        $regionalCode = $model->publicExamCenterRegionalCode;
                                                } else {
                                                        $regionalCode = $model->publicExamCenterCode;
                                                }
                                                return isset( $regionalData[$regionalCode]['name'] ) ? $regionalData[$regionalCode]['name'] : '';
                                        }
                                ],
                                [
                                        'attribute' => 'public_exam_center_id',
                                        'header' => 'Public Exam Center',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->publicExamCenterName;
                                        }
                                ],
                                [
                                        'attribute' => 'public_sub_exam_center_id',
                                        'header' => 'Public Sub Exam Center',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->publicSubExamCenterCode;
                                        }
                                ],
                                [
                                        'attribute' => 'public_exam_datesheet_id',
                                        'header' => 'Exam Date',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->theoryExamDate;
                                        }
                                ],
                                [
                                        'attribute' => 'public_exam_datesheet_id',
                                        'header' => 'Subject',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) use($subjectData) {
                                            return isset( $subjectData[$model->subjectCode]['name'] ) ? $subjectData[$model->subjectCode]['name'] : '';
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
            </div>
    </div> 
</div>