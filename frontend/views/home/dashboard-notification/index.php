<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Dashboard Notifications';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$notificationType = \common\models\ListType::getListTypeDropdown(\common\models\ListType::DASH_NOTIFICATION);

$allNotifications = $dataProvider->query->all();
?>
<div class="dashboard-notification">
<div class="page-main-content">
    <section class="container" style="background: white;">
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 student-dashboard__content">
                    <?= $this->render('../partials/_dashboard-header.php'); ?>
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">                        
                        <div class="portal__wrapper">
                            <div class="row">
                                <div class="col-md-4 col-sm-12 col-xs-12">
                                    <div class="portal__wrapper__main1 m-0">
                                        <div class="portal__wrapper__main--tile m-0">
                                            <div class="portal__wrapper__main--tile--head">
                                                From HQ
                                            </div>
                                            <div class="portal__wrapper__main--tile--content withImages">
                                                <ul class="newsSlide list__card">
                                                <?php                                                        
                                                    foreach($allNotifications as $notification):
                                                        if ($notification->createdBy->role_id == \common\models\Role::ROLE_SUPERADMIN):
                                                    ?>
                                                    <li class="news-item">
                                                        <a href="<?=$notification->external_link?>" target="_blank" rel="noopener noreferrer">
                                                    <?php 
                                                        if(!empty($notification->media_id)):
                                                            $mediaUrl = Yii::$app->amazons3->getPrivateMediaUrl($notification->media->cdn_path);
                                                            ?>
                                                        <figure class="imagewrap">
                                                            <img src="<?=$mediaUrl?>"/>
                                                        </figure>
                                                    <?php endif; ?>
                                                    <?php
                                                    $date = date("d-m-Y", strtotime($notification->start_date));?>
                                                        <?=$notification->title?><span class="meta--info"><?=$date?></span></a></li> 
                                                    <?php endif;?>
                                                <?php endforeach;?>
                                                </ul>
                                            </div>
                                        </div>               
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12 col-xs-12">
                                    <div class="portal__wrapper__main1">
                                        <div class="portal__wrapper__main--tile m-0">
                                            <div class="portal__wrapper__main--tile--head">
                                                From Regional Center
                                            </div>
                                            <div class="portal__wrapper__main--tile--content withImages">
                                                <ul class="newsSlide list__card">
                                                <?php                                                        
                                                    foreach($allNotifications as $notification):
                                                        if ($notification->createdBy->role_id == \common\models\Role::ROLE_REGIONALCENTER):
                                                    ?>
                                                    <li class="news-item">
                                                        <a href="<?=$notification->external_link?>" target="_blank" rel="noopener noreferrer">
                                                    <?php 
                                                        if(!empty($notification->media_id)):
                                                            $mediaUrl = Yii::$app->amazons3->getPrivateMediaUrl($notification->media->cdn_path);
                                                            ?>
                                                        <figure class="imagewrap">
                                                            <img src="<?=$mediaUrl?>"/>
                                                        </figure>
                                                    <?php endif; ?>
                                                    <?php
                                                    $date = date("d-m-Y", strtotime($notification->start_date));?>
                                                        <?=$notification->title?><span class="meta--info"><?=$date?></span></a></li> 
                                                    <?php endif;?>
                                                <?php endforeach;?>
                                                </ul>
                                            </div>
                                        </div>               
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12 col-xs-12">
                                    <div class="portal__wrapper__main1">
                                        <div class="portal__wrapper__main--tile m-0">
                                            <div class="portal__wrapper__main--tile--head">
                                                From Study Center
                                            </div>
                                            <div class="portal__wrapper__main--tile--content withImages">
                                                <ul class="newsSlide list__card">
                                                <?php foreach($allNotifications as $notification): ?>
                                                    <?php if ($notification->createdBy->role_id == \common\models\Role::ROLE_STUDYCENTER):?>
                                                        <li class="news-item">
                                                            <a href="<?=$notification->external_link?>" target="_blank" rel="noopener noreferrer">
                                                        <?php 
                                                            if(!empty($notification->media_id)):
                                                                $mediaUrl = Yii::$app->amazons3->getPrivateMediaUrl($notification->media->cdn_path);
                                                                ?>
                                                            <figure class="imagewrap">
                                                                <img src="<?=$mediaUrl?>"/>
                                                            </figure>
                                                        <?php endif; ?>
                                                        <?php
                                                        $date = date("d-m-Y", strtotime($notification->start_date));?>
                                                            <?=$notification->title?><span class="meta--info"><?=$date?></span></a>
                                                        </li> 
                                                    <?php endif;?>
                                                <?php endforeach;?>
                                                </ul>
                                            </div>
                                        </div>               
                                    </div>
                                </div>
                            </div>
                        </div>                        
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <!-- <div class="section-head">
                                    <div class="section-head--title"><?= $this->title?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex: none;">Search <i class="icon fa fa-angle-down"></i></div>                                        
                                    </div>
                                </div> -->
                                <?= $this->render('_dashboard-notification-search-form.php', ['model' => $searchModel, 'notificationType' => $notificationType]) ?>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table new-table-header'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section mb-5'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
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
                                        'attribute' => 'title',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'label' => 'Title',
                                    ],
                                    [
                                        'attribute' => 'type',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'label' => 'Type',
                                        'value' => function ($model) use($notificationType) {
                                            return (!empty($notificationType[$model->category_id])) ? $notificationType[$model->category_id] : "N.A";
                                        },
                                    ],
                                    [
                                        'attribute' => 'media_id',
                                        'label' => 'File',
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
                                        'attribute' => 'start_date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return  (!empty($model->start_date)) ? date("d-m-Y", strtotime($model->start_date)) : "";
                                        }
                                    ],
                                    [
                                        'attribute' => 'end_date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return  (!empty($model->end_date)) ? date("d-m-Y", strtotime($model->end_date)) : "";
                                        }
                                    ],
                                    [
                                        'attribute' => 'created_on',
                                        'label' => 'Uploaded Date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::convertNetworkTimeZone($model->created_on, 'd F Y', Yii::$app->timeZone, 'UTC');
                                        }
                                    ],
                                    [
                                        'attribute' => 'is_active',
                                        'label' => 'Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->is_active) {
                                                return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['banner/status', 'guid' => $model->guid])]);
                                            }
                                            else {
                                                return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['banner/status', 'guid' => $model->guid])]);
                                            }
                                        },
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{view}',
                                        'buttons' => [
                                            'view' => function ($url, $model, $key) {
                                                return Html::a('<i class="icon fa fa-eye"></i>', yii\helpers\Url::toRoute(['home/dashboard-notification-detail', 'guid' => $model->guid]), [
                                                    'title' => Yii::t('yii', 'View'),
                                                    'class' => 'view'
                                                ]);
                                            }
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