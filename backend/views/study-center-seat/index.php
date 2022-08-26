<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'Study Center Seat Manager';
$this->params['breadcrumbs'][] = ['label' => $this->title];
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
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
        <?php if(!empty(Yii::$app->request->referrer)): ?> 
            <div class="fullwidth">
                <a class="button blue pull-right small" href="<?= Yii::$app->request->referrer; ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
            </div> 
        <?php endif;?>
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title; ?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                <?php //echo$this->render('/study-center-seat/partials/_search-form.php', ['model' => $searchModel]) ?>
                            </div>
                            <?php Pjax::begin(['id' => 'studyCenterList']); ?>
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
                                                'label'=>'Study Center',
                                                'value'=>function($model){
                                                return isset($model->study_center_id) ? $model->studyCenter->name : '';
                                                
                                                }
                                            ],
                                            [
                                                'attribute' => 'stream_code',
                                                'label'=>'Stream',
                                                'value'=>function($model){
                                                return isset($model->stream_code) ? $model->streamCode->name : '';
                                                
                                                }
                                            ],
                                            [
                                                'attribute' => 'block_code',
                                                'label'=>'Block',
                                                'value'=>function($model){
                                                return isset($model->block_code) ? $model->blockCode->name : '-';
                                             
                                                }
                                            ],
                                            [
                                                'attribute' => 'academic_year_code',
                                                'label'=>'Academic Year',
                                                'value'=>function($model){
                                                return isset($model->academic_year_code) ? $model->academicYearCode->name : '-';
                                             
                                                }
                                            ],
                                            [
                                                'attribute' => 'seats_available',
                                                'label'=>'Seats Available',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->seats_available;
                                                },
                                            ],
                                            [
                                                'attribute' => 'seats_consumed',
                                                'label'=>'Seats Consumed',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->seats_consumed;
                                                },
                                            ],
                                            [
                                                'attribute' => 'preference1',
                                                'label'=>'Preference 1',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->preference1;
                                                },
                                            ],
                                            [
                                                'header' => 'ACTION',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => '{update}',
                                                'buttons' => [
                                                    'update' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-edit"></i>', Url::toRoute(['study-center-seat/save', 
                                                                    'studyCenterId' => $model->study_center_id,
                                                                    'streamCode' => $model->stream_code,
                                                                    'blockCode' => $model->block_code,
                                                                    'academicYearCode' => $model->academic_year_code,
                                                                ]), [
                                                                    'title' => Yii::t('yii', 'Update'),
                                                                    'data-pjax' => '0',
                                                                    'class' => 'update'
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