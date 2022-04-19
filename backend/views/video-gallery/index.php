<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\VideoGallery;

$types = VideoGallery::getType();

$this->title = 'Dashboard / Masters / Video Gallery Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="adm-c-mainContainer">
<div class="adm-c-alert__customized">
<?= $this->render('/layouts/partials/flash-message.php') ?>
</div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
                <div class="filters-wrapper adm-u-pad7_10">
                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                </div>
                    <section class="adm-c-tableGrid__container">
                    <div class="grid-view">
                    <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15">
                    <div class="summary-actions"></div> 
                        </div>
                        <div class="table__structure table__structure-scrollable">
                            <!-- <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex: none;">Search <i class="icon fa fa-angle-down"></i></div>
                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['video-gallery/save']) ?>"><i class="fa fa-plus"></i> New</a>
                                        </div>
                                    </div>
                                </div>
                               
                            </div> -->
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                'columns' => [
                                    [
                                        'class' => 'yii\grid\SerialColumn'
                                    ],
                                    [
                                        'attribute' => 'media_id',
                                        'label' => 'Background Image',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->media_id && !empty($model->media)) {
                                                return Html::a("<span class='fa fa-image'><span class='title'></span>", Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path), ['class' => 'media', 'title' => $model->media->filename, 'data-fancybox' => '']);
                                            }
                                        },
                                    ],
                                    [
                                        'attribute' => 'course_code',
                                        'label' => 'Course',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return !empty($model->courseCode) ? $model->courseCode->name : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'medium_code',
                                        'label' => 'Medium',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return !empty($model->mediumCode) ? $model->mediumCode->name : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'type',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) use ($types){
                                            return !empty($types[$model->type]) ? $types[$model->type] : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'title',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'url',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    
                                    [
                                        'attribute' => 'is_active',
                                        'label' => 'Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->is_active) {
                                                return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['video-gallery/status', 'guid' => $model->guid])]);
                                            }
                                            else {
                                                return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['video-gallery/status', 'guid' => $model->guid])]);
                                            }
                                        },
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{update} {delete}',
                                        'buttons' => [
                                            'update' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-pencil"></i>', yii\helpers\Url::toRoute(['video-gallery/save', 'guid' => $model->guid]), [
                                                    'title' => Yii::t('yii', 'Update'),
                                                    'class' => 'update'
                                                ]);
                                            },
                                            'delete' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['video-gallery/delete', 'guid' => $model->guid]), [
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
          </div>
</div>