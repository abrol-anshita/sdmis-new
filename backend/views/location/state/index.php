<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'State Manager';
$this->params['breadcrumbs'][] = ['label' => 'State'];
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->registerJs('LocationController.createUpdate();');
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
                                    <div class="section-head--title"><?= $this->title ?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['location/add-state']) ?>"><i class="fa fa-plus"></i> New</a>
                                        </div>
                                    </div>
                                </div>
                                <?= $this->render('/location/partials/_search-form.php', ['model' => $searchModel,'url'=>  Url::toRoute(['location/state']),'showCountry'=>TRUE]) ?>
                            </div>
                            <?php Pjax::begin(['id' => 'DataList']); ?>
                            <?php
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'dataProvider' => $dataProvider,
                                        'filterSelector' => "input[name='StateSearch[search]']",
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                        ],
                                        'columns' => [
                                            [
                                                'attribute'=>'code',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                
                                            ],
                                            [
                                                'attribute' => 'name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return strtoupper($model->name);
                                                },
                                            ],
                                            [
                                                'attribute' => 'is_active',
                                                'label' => 'Status',
                                                'format' => 'html',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($data) {
                                                    return (($data->is_active) == 1) ? "<div class='check-status'><span class='badge badge-success'>Active</span><i class='fa fa-spin fa-spinner hide'></i></div>" : "<div class='check-status'><span class='badge badge-danger'>Inactive</span><i class='fa fa-spin fa-spinner hide'></i></div>";
                                                },
                                                'headerOptions' => array(
                                                    'width' => '10%'
                                                ),
                                                'contentOptions' => function ($model) {
                                                    return array(
                                                    'align' => 'center',
                                                    'class' => 'updateLocationStatus',
                                                    'data-url' => Url::toRoute(['location/status', 'guid' => $model->guid,'type'=>'state'])
                                                );
                                                }
                                                 ,
                                                'filter' => array('1' => 'Active', '0' => 'Inactive'),
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => '{update} {delete}',
                                                'buttons' => [
                                                    'update' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-pencil"></i>', Url::toRoute(['location/update-state', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'Update'),
                                                                    'data-pjax' => '0',
                                                                    'class' => 'update'
                                                        ]);
                                                    },
                                                    'delete' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-trash"></i>','javascript:;', [
                                                                    'title' => Yii::t('yii', 'Delete'),
                                                                    'data-url' => Url::toRoute(['location/delete', 'guid' => $model->guid ,'type'=>'state']),
                                                                    'class' => 'delete deleteLocRecord'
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