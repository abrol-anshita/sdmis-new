<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Role';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <?= $this->render('partials/_form.php',['model' => $model]) ?>
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title">ROLE MANAGER</div>
                                </div>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'columns' => [
                                            [
                                                'attribute' => 'id',
                                            ],
                                            [
                                                'attribute' => 'name',
                                                'header' => 'Name',
                                            ],
                                            [
                                                'attribute' => 'status',
                                                'header' => 'Status',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if ($model->status) {
                                                        return Html::a("<span class='badge badge-success'>Active</span>", "javascript:;", ['title' => 'Active']);
                                                    }
                                                    else {
                                                        return Html::a("<span class='badge badge-danger'>Inactive</span>", 'javascript:;', ['title' => 'Inactive']);
                                                    }
                                                },
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => '{update} {delete}',
                                                'visibleButtons' => [
                                                    'update' => function ($url, $id, $key) {
                                                        return (!yii\helpers\ArrayHelper::isIn($id , common\models\Role::PREFIX_ROLES))? TRUE : FALSE;
                                                    },
                                                   'delete' => function ($url, $id, $key) {
                                                        return (!yii\helpers\ArrayHelper::isIn($id , common\models\Role::PREFIX_ROLES))? TRUE : FALSE;
                                                    },
                                                ],
                                                'buttons' => [
                                                    'update' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-pencil"></i>', yii\helpers\Url::toRoute(['role/index', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'Update'),
                                                        ]);
                                                    },
                                                    'delete' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['role/delete', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'Delete'),
                                                                    'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
                                                                    'data-method' => 'post',
                                                                    'data-pjax' => '0',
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