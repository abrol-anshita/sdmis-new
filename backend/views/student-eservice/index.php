<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;

$this->title = 'Student E-Service Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$typeArr = \common\models\Eservice::getList();

$deliveryTypeArr = \common\models\Eservice::getDeliveryType();
Yii::$app->session->set('backUrl', Url::current([], TRUE));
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
                                        'class' => 'yii\grid\SerialColumn',
                                    ],
                                    [
                                        'attribute' => 'eservice_id',
                                        'label' => 'E-Service', 
                                        'format' => 'html',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) use($typeArr) {
                                            return isset($typeArr[$data->eservice_id]) ? $typeArr[$data->eservice_id] : $data->eservice_id;
                                        },
                                    ],
                                    ['attribute' => 'request_id'],
                                    [
                                        'attribute' => 'created_on',
                                        'label' => 'Request Date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::convertNetworkTimeZone($model->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC');
                                        }
                                    ],            
                                    [
                                        'attribute' => 'enrollment_no',
                                        'label' => 'Enrollment No', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return (isset($model->student->enrollment_no)) ? $model->student->enrollment_no : '';
                                        }
                                    ], 
                                    [
                                        'attribute' => 'reference_no',
                                        'label' => 'Reference No', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return (isset($model->student->reference_no)) ? $model->student->reference_no : '';
                                        }
                                    ], 
                                    [
                                        'attribute' => 'status',
                                        'label' => 'Adm. Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                           if ($model->status === common\models\StudentEservice::STATUS_APPROVED) {
                                                return '<div class="check-status green__color">Approved</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_REJECTED) {
                                                return '<div class="check-status red__color">Rejected</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_VERIFIED) {
                                                return '<div class="check-status green__color">Verified</div>';
                                            }
                                            else {
                                                return '<div class="check-status red__color">Pending</div>';
                                            }

                                            return '-';
                                        },
                                    ],
                                    [
                                        'attribute' => 'previous_details',
                                        'value' => function ($model) {
                                            if (in_array($model->eservice_id , array(common\models\Eservice::RELIGION_CHANGE, common\models\Eservice::PREV_QUALIFICATION_CHANGE,
                                            common\models\Eservice::SOCIAL_CATEGORY_CHANGE, common\models\Eservice::DISABILITY_CHANGE))) {
                                                return \common\models\ListType::getListTypeName($model->previous_details);
                                            }elseif($model->eservice_id == common\models\Eservice::STUDY_MEDIUM_CHANGE){
                                                return \common\models\Medium::getName($model->previous_details);
                                            }elseif($model->eservice_id == common\models\Eservice::STUDY_CENTER_CHANGE){
                                                return \common\models\StudyCenter::getCode($model->previous_details);
                                            }elseif(in_array($model->eservice_id, array(common\models\Eservice::CHANGE_CORRESPONDENCE_ADDRESS, common\models\Eservice::CHANGE_PERMANENT_ADDRESS))){
                                                return '-';
                                            }
                                            else {
                                                return $model->previous_details;
                                            }

                                            return '-';
                                        },
                                    ],
                                    [
                                        'attribute' => 'updated_details',
                                        'value' => function ($model) {
                                            if (in_array($model->eservice_id , array(common\models\Eservice::RELIGION_CHANGE,  common\models\Eservice::PREV_QUALIFICATION_CHANGE,
                                            common\models\Eservice::SOCIAL_CATEGORY_CHANGE, common\models\Eservice::DISABILITY_CHANGE))) {
                                                 return \common\models\ListType::getListTypeName($model->updated_details);
                                            }elseif($model->eservice_id == common\models\Eservice::STUDY_MEDIUM_CHANGE){
                                                return \common\models\Medium::getName($model->updated_details);
                                            }elseif($model->eservice_id == common\models\Eservice::STUDY_CENTER_CHANGE){
                                                return \common\models\StudyCenter::getCode($model->updated_details);
                                            }elseif(in_array($model->eservice_id, array(common\models\Eservice::CHANGE_CORRESPONDENCE_ADDRESS, common\models\Eservice::CHANGE_PERMANENT_ADDRESS))){
                                                return '-';
                                            }
                                            else {
                                                 return $model->updated_details;
                                            }
                                            


                                             return '-';
                                        },
                                    ],
                                    [
                                        'attribute' => 'delivery_mode',
                                        'format' => 'html',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) use($deliveryTypeArr) {
                                            return isset($data->delivery_mode) ? $deliveryTypeArr[$data->delivery_mode] : '';
                                        },
                                    ],
                                    [
                                        'attribute' => 'admin_action',
                                        'filter' => false,
                                        'format' => 'raw',
                                        'visible' => (Yii::$app->user->hasAdminRole()),
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return Html::a("<span class='badge badge-info'><span class='title'>logs</span></span>", [yii\helpers\Url::toRoute(['activity', 'guid' => $model->guid])], ['class' => 'FeeDetail', 'title' => 'View Detail', 'target' => '_blank']);
                                        }
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{view}{print}',
                                        'buttons' => [

                                            'view' => function ($url, $model, $key) use($actionUrl) {
                                                return Html::a('<i class="fa fa-eye"></i>', (isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ), [
                                                            'title' => Yii::t('yii', 'view Details'),
                                                            'class' => 'update'
                                                ]);
                                            },

                                            'print' => function ($url, $model, $key)use($printUrl) {
                                                return Html::a('<i class="fa fa-print"></i>', (isset($printUrl)? yii\helpers\Url::toRoute(['print-form', 'guid' => $model->guid]): 'javascript:void(0);' ), [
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
