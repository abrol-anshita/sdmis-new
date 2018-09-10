<?php
use yii\helpers\Html;
use yii\grid\GridView;
$noDataClass = ($eservices->getTotalCount() <= 0) ? ' no-data': '';
?>
<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">
                    <?= $this->render('partials/_dashboard-header.php'); ?>

                    <div class="counters__wrapper">
                        <div class="row">  
                            <div class="col-12">
                                <?= $this->render('/layouts/partials/flash-message.php') ?> 
                                <div class="page__head">
                                    <div class="page__head-applied">
                                        <span> List of E-Services </span>
                                    </div>
                                </div>
                            </div> 
                        </div> 
                        <!--                        <div class="row">
                                                    <div class="col-12">
                                                         <div class="page__head">
                                                        <div class="page__head-applied">
                        <?php foreach ($eservices as $eservice): ?>
                                                                <ul>
                                                                    <li><a href="#"><?php echo $eservice['title']; ?><span class="meta--info"></span><span><?php echo $eservice['fee']; ?></span></a></li>
                                                                </ul>
                        <?php endforeach; ?>
                                                        </div>
                                                         </div>
                                                    </div> 
                                                </div>-->

                        <div class="page-main-content">
                            <section class="container" >
                                <div class="content-wrap">
                                    <div class="row">
                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                            <?= $this->render('/layouts/partials/flash-message.php') ?>
                                            <section class="widget__wrapper">
                                                <div class="table__structure table__structure-scrollable">
                                                    <div class="table__structure__head">
                                                    </div>
                                                    <?php
                                                    $gridView = GridView::begin([
                                                                'tableOptions' => [
                                                                    'class' => 'table'
                                                                ],
                                                                'dataProvider' => $eservices,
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
                                                                        'attribute' => 'type',
                                                                        'format' => 'html',
                                                                        'filter' => false,
                                                                        'sortLinkOptions' => ['class' => 'sort'],
                                                                        'value' => function ($data) use($typeArr) {
                                                                    return $typeArr[$data->type];
                                                                },
                                                                    ],
                                                                    ['attribute' => 'title'],
                                                                    [
                                                                        'attribute' => 'is_active',
                                                                        'header' => 'Status',
                                                                        'format' => 'raw',
                                                                        'filter' => false,
                                                                        'sortLinkOptions' => ['class' => 'sort'],
                                                                        'value' => function ($model) {
                                                                    if ($model->is_active) {
                                                                        return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['eservice/status', 'guid' => $model->guid])]);
                                                                    } else {
                                                                        return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['eservice/status', 'guid' => $model->guid])]);
                                                                    }
                                                                },
                                                                    ],
                                                                    [
                                                                        'attribute' => 'id',
                                                                        'header' => 'Eservice Detail',
                                                                        'format' => 'raw',
                                                                        'filter' => false,
                                                                        'value' => function ($model) {
                                                                            if ($model->id) {
                                                                                return Html::a("<span class='badge badge-info'><span class='title'>Eservice Detail</span></span>", [yii\helpers\Url::toRoute(['eservice-detail/index', 'eserviceId' => $model->id])], ['class' => 'EserviceDetail', 'title' => 'EService Detail', 'target' => '_blank']);
                                                                            }
                                                                        },
                                                                            ],
                                                                            [
                                                                                'header' => 'Action',
                                                                                'class' => 'yii\grid\ActionColumn',
                                                                                'template' => '{update} {delete}',
                                                                                'buttons' => [
                                                                                    'update' => function ($url, $model, $key) {
                                                                                        return Html::a('<i class="fa fa-pencil"></i>', yii\helpers\Url::toRoute(['eservice/save', 'guid' => $model->guid]), [
                                                                                                    'title' => Yii::t('yii', 'Update'),
                                                                                                    'class' => 'update'
                                                                                        ]);
                                                                                    },
                                                                                            'delete' => function ($url, $model, $key) {
                                                                                        return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['eservice/delete', 'guid' => $model->guid]), [
                                                                                                    'title' => Yii::t('yii', 'Delete'),
                                                                                                    'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
                                                                                                    'data-method' => 'post',
                                                                                                    'data-pjax' => '0',
                                                                                                    'class' => 'delete'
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
                    </div>
                </div>   
            </div>
        </div>
    </div>
</div> 