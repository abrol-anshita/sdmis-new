<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;

$this->title = 'Student E-Service Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$typeArr = \common\models\Eservice::getList();
$deliveryTypeArr = \common\models\Eservice::getDeliveryType();
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>

    <div class="page-main-content">
       
    <section class="container" >
         <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
         <div class="fullwidth">
                <a class="button blue pull-right small" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
         </div> 
        <?php endif; ?>
       
        <div class="content-wrap">
        
            <div class ="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <section class="widget__wrapper">
                        <div class="is__review-container">
                            <h2 class="section__heading">Student Details</h2>
                            <div class="is__review-section has-margin-top-20">
                                <ul class="is__review-section__list">
                                    <li>
                                        <span class="is__review-section__list--field">Student Name</span>
                                        <span class="is__review-section__list--detail"><?php echo $studentModel['name'] ; ?></span>
                                    </li>
                                    <li>
                                        <span class="is__review-section__list--field">Academic Year</span>
                                        <span class="is__review-section__list--detail"><?php echo $studentModel['academic_year_code'] ; ?></span>
                                    </li>
                                    <li>
                                        <span class="is__review-section__list--field">Enrollment No</span>
                                        <span class="is__review-section__list--detail"><?php echo $studentModel['enrollment_no'] ; ?></span>
                                    </li>
                                    <li>
                                        <span class="is__review-section__list--field">Reference No</span>
                                        <span class="is__review-section__list--detail"><?php echo $studentModel['reference_no'] ; ?></span>
                                    </li>
                                    <li>
                                        <span class="is__review-section__list--field">Course Code</span>
                                        <span class="is__review-section__list--detail"><?php $course = \common\models\Course::findByCode( $studentModel['course_code']); echo $course['name'] ; ?></span>
                                    </li>
                                    <li>
                                        <span class="is__review-section__list--field">Block Code</span>
                                        <span class="is__review-section__list--detail"><?php $block =  \common\models\Block::findByCode($studentModel['block_code'])  ;echo $block['name']; ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    <div class="clearfix"></div>
                    </section>
                </div>
            </div>
             
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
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
                                    ['attribute' => 'request_id','sortLinkOptions' => ['class' => 'sort'],],
                                     [
                                        'attribute' => 'status',
                                        'label' => 'Request Status',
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
                                            elseif ($model->status === common\models\StudentEService::STATUS_REVERIFIED) {
                                                return '<div class="check-status green__color">Re-Verified</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_FINALVERIFIED) {
                                                return '<div class="check-status green__color">Final Verified</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_FORWARDED) {
                                                return '<div class="check-status green__color">Forwarded to DIR</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_FORWARDED_EVAL_VERIFIER) {
                                                return '<div class="check-status green__color">Forwarded to Eval Verifier</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_FORWARDED_EVAL_APPROVER) {
                                                return '<div class="check-status green__color">Forwarded to Eval Approver</div>';
                                            }
                                            elseif ($model->status === common\models\StudentEService::STATUS_SUSPENDED) {
                                                return '<div class="check-status green__color">Suspended</div>';
                                            }
                                            else {
                                                return '<div class="check-status red__color">Pending</div>';
                                            }

                                            return '-';
                                        },
                                    ],
                                    [
                                        'attribute' => 'created_on',
                                        'label' => 'Request Year',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::convertNetworkTimeZone($model->created_on, 'Y', Yii::$app->timeZone, 'UTC');
                                        }
                                    ],  
                                   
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
