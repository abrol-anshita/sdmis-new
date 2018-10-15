<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Student E-Service Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$typeArr = \common\models\Eservice::getList();
$deliveryTypeArr = \common\models\Eservice::getDeliveryType();
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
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
                                    <div class="section-head--title"><?= $this->title?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                'filterSelector' => "input[name='ListTypeSearch[name]'],input[name='ListTypeSearch[type]']",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                'columns' => [
                                    [
                                        'attribute' => 'eservice_id',
                                        'label' => 'E-Service', 
                                        'format' => 'html',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) use($typeArr) {
                                            return $typeArr[$data->eservice_id];
                                        },
                                    ],
                                    ['attribute' => 'request_id'],
                                    [
                                        'attribute' => 'enrollment_no',
                                        'label' => 'Enrollment No', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return (isset($model->student->enrollment_no)) ? $model->student->enrollment_no : '';
                                        }
                                    ], 
                                    ['attribute' => 'previous_details'],
                                    ['attribute' => 'updated_details'],
                                    [
                                        'attribute' => 'delivery_mode',
                                        'format' => 'html',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) use($deliveryTypeArr) {
                                            return isset($data->delivey_mode) ? $deliveryTypeArr[$data->delivery_mode] : '';
                                        },
                                    ],
                                    [
                                        'attribute' => 'is_active',
                                        'header' => 'Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->status) {
                                                return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['student-eservice/status', 'guid' => $model->guid])]);
                                            }
                                            else {
                                                return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['student-eservice/status', 'guid' => $model->guid])]);
                                            }
                                        },
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{update}{print}',
                                        'buttons' => [
//                                            'update' => function ($url, $model, $key) {
//                                                return Html::a('<i class="fa fa-pencil"></i>', yii\helpers\Url::toRoute(['student-eservice/save', 'guid' => $model->guid]), [
//                                                    'title' => Yii::t('yii', 'Update'),
//                                                    'class' => 'update'
//                                                ]);
//                                            },
                                            'print' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-file"></i>', yii\helpers\Url::toRoute(['print-form', 'guid' => $model->guid]), [
                                                        'title' => Yii::t('yii', 'Print'),
                                                        'target' => '_blank',
                                                        'class' => 'icons__edit'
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
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>
