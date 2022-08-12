<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;

$this->title = 'Student E-Service Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$typeArr = \common\models\Eservice::getList();
$deliveryTypeArr = \common\models\Eservice::getDeliveryType();
$this->params['breadcrumb'][] = ['label' => 'Student E-Service Manager ', 'url' => Url::toRoute(['home/index'])];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
  <div class="adm-c-alert__customized" >
    <?= $this->render('/layouts/partials/flash-message.php') ?>
  </div>
      <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
         <div class="adm-u-flexed adm-u-justify-end">
            <div class="adm-c-button">
                <a class="btn theme-button adm-u-pad15_22 text-light mb-3 " href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
         </div> 
      </div>
        <?php endif; ?>
       
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        
            <div class ="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                    <section class="adm-c-tableGrid__container">
                        <div class="is__review-container">
                            <div class="adm-c-readOnly__screen design1">
                            <div class="adm-c-sectionHeader design4">
                            <div class="adm-c-sectionHeader__container">
                                <div class="adm-c-sectionHeader__label">
                                <div class="adm-c-sectionHeader__label__title fs16__medium">Student Details</div>
                                
                                </div>
                                        
                            </div>
                            </div>
                        <div class="adm-c-readOnly__screen__container">
                                <ul class="adm-c-readOnly__screen__container__grid col2">
                                    <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Student Name</div>
                                    <div class="field-value"><?php echo $studentModel['name'] ; ?></div>
                                    </li>
                                    <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Academic Year</div>
                                    <div class="field-value"><?php echo $studentModel['academic_year_code'] ; ?></div>
                                    </li>
                                    <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Enrollment No</div>
                                    <div class="field-value"><?php echo $studentModel['enrollment_no'] ; ?></div>
                                    </li>
                                    <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Reference No</div>
                                    <div class="field-value"><?php echo $studentModel['reference_no'] ; ?></div>
                                    </li>
                                    <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Course Code</div>
                                    <div class="field-value"><?php $course = \common\models\Course::findByCode( $studentModel['course_code']); echo $course['name'] ; ?></div>
                                    </li>
                                    <li class="adm-c-readOnly__screen__container__list">
                                    <div class="field-label">Block Code</div>
                                    <div class="field-value"><?php $block =  \common\models\Block::findByCode($studentModel['block_code'])  ;echo $block['name']; ?></div>
                                    </li>
                                
                                </ul>
                                </div>
                            </div>
                        </div>
                    <div class="clearfix"></div>
                    </section>
                </div>
            </div>
             
            <div class="adm-c-tableGrid__container">
                    <section class="adm-c-tableGrid__box table-responsive">
                        <div class="table__structure table__structure-scrollable">
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                                'filterSelector' => "input[name='ListTypeSearch[name]'],input[name='ListTypeSearch[type]']",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'pager' => [
                                    'options' => ['class' =>  'pagination  cmr-10'],
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                    'linkOptions' => ['class' => 'page-link'],
                                    'linkContainerOptions' => ['class' => 'page-item']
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
                                            return Html::a("<span class='badge badge-success'><span class='title'>logs</span></span>", [yii\helpers\Url::toRoute(['activity', 'guid' => $model->guid])], ['class' => 'FeeDetail', 'title' => 'View Detail', 'target' => '_blank']);
                                        }
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{view}{print}',
                                        'buttons' => [

                                            'view' => function ($url, $model, $key) use($actionUrl) {
                                                return Html::a('<i class="icon far fa-eye"></i>', (isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ), [
                                                            'title' => Yii::t('yii', 'view Details'),
                                                            'class' => 'update action-bars__link'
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