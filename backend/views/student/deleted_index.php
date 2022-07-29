<?php

use yii\helpers\Html;
use yii\grid\GridView;

$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
?>
<div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
    <div class="adm-c-tableGrid__wrapper">
      
        <div class="adm-c-tableGrid__wrapper__head">
        <?= $this->render('/common/student/partials/_search-form.php', ['model' => $searchModel]) ?>
</div>
            <div class="adm-c-tableGrid__container">
            <div class="table__structure table__structure-scrollable">
                <div class="table__structure__head">
                    <!-- <div class="section-head">
                        <div class="section-head--title"><?= $title ?></div>
                        <div class="section-head__optionSets">
                            <div class="section-head__optionSets--filter"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                        </div>
                    </div> -->
                
                </div>
                <?php
                $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                            'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                            'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                            'emptyTextOptions' => ['class' => 'empty text-center'],
                            'pager' => [
                                'prevPageLabel' => 'Previous',
                                'nextPageLabel' => 'Next',
                            ],
                            'columns' => [
                                ['class' => 'yii\grid\SerialColumn'],
//                                [
//                                    'attribute' => 'registration_date',
//                                    'label' => 'Date',
//                                    'filter' => false,
//                                    'sortLinkOptions' => ['class' => 'sort'],
//                                    'value' => function ($model) {
//                                        return isset(json_decode($model->data)->studentData->registration_date) ? json_decode($model->data)->studentData->registration_date : '';
//                                    }
//                                ],
                                [
                                    'attribute' => 'reference_no',
                                    'label' => 'Reference No',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'attribute' => 'name',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                // [
                                //     'attribute' => 'state_code',
                                //     'label' => 'State',
                                //     'filter' => false,
                                //     'sortLinkOptions' => ['class' => 'sort'],
                                //     'value' => function ($model) {
                                //     	$stateCode = json_decode($model->data)->studentData->state_code;
                                //     	$state = common\models\location\State::findByCode($stateCode);
                                //        	return isset($state['name']) ? $state['name'] : '';
                                //     }
                                // ],
                                [
                                    'attribute' => 'stream_code',
                                    'label' => 'Stream',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                       return isset($model->streamCode->name) ? $model->streamCode->name : '';
                                    }
                                ],
                                [
                                    'attribute' => 'course_code',
                                    'label' => 'Course',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return isset($model->courseCode->name) ? $model->courseCode->name : '';
                                    }
                                ],
                                [
                                    'attribute' => 'medium_code',
                                    'label' => 'Medium',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                    	$mediumCode = json_decode($model->data)->studentData->medium_code;
                                    	$medium = common\models\Medium::findByCode($mediumCode);
                                       	return isset($medium['name']) ? $medium['name'] : '';
                                    }
                                ],
                                [
                                    'attribute' => 'enrollment_no',
                                    'label' => 'Enrollment',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                       return isset(json_decode($model->data)->studentData->enrollment_no) ? json_decode($model->data)->studentData->enrollment_no : '';
                                    }
                                ],
                                [
                                    'attribute' => 'email',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return \components\Helper::emailMasking($model->email); 
                                    }
                                ],
                                [
                                    'attribute' => 'mobile_no',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'header' => 'Action',
                                    'class' => 'yii\grid\ActionColumn',
                                    'template' => '{restore}',
                                    'buttons' => [
                                        'restore' => function ($url, $model, $key) {
                                            return Html::a('<i class="fa fa-undo"></i>', yii\helpers\Url::toRoute(['student/restore-deleted-student', 'id' => $model->id]), [
                                                        'title' => Yii::t('yii', 'Restore'),
                                                        'data-method' => 'post',
                                                        'data-pjax' => '0',
                                                        'data-confirm' => 'Are you sure you want to Restore this student ?'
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
            </div>
            </div>
    </div> 
</div>