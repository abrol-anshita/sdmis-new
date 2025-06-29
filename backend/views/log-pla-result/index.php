<?php

use common\models\AuthItem;
use common\models\location\District;
use common\models\location\State;
use components\Helper;
use result\models\LogPlaResultApi;
use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
$this->title = 'Log PLA Result Manager';
$url =  Url::toRoute(['stream/save']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / ', 'url' => Url::toRoute([''])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];
$actions = '{update}{reject}{view}';
$this->registerJs('LogResultPlaController.createUpdate();');

$actionDropdown = '';
if (\Yii::$app->user->can(AuthItem::LOG_PLA_RESULT_EDIT)) {
       
    $actionDropdown = "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2'><div class='form-grider cop-form design1 mb-0'><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48 '>"
    . "<select class='chzn-select selectAction'>"
    . "<option value=''>Select Action</option>"
    . "<option value='".LogPlaResultApi::STATUS_APPROVED."'>Approve</option>"
    . "<option value='".LogPlaResultApi::STATUS_REJECTED."'>Reject</option>"
    . "</select>
    . </div></div></div>"
    . "<div class='filters-wrapper__action mb-0'><div class='adm-c-button cml-10'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1 triggerAction'>Apply</a></div></div></div>";
}

?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<style>
    .table-container {
        overflow-x: auto;
        position: relative;
    }
    .table thead th:first-child, .table tbody td:first-child {
        position: sticky;
        left: 0;
        background: white; /* Needed to hide overlap */
        z-index: 2;
        box-shadow: 2px 0 2px rgba(0, 0, 0, 0.1);
    }
    .table thead th:nth-child(2), .table tbody td:nth-child(2) {
        position: sticky;
        left: 0;
        background: white; /* Needed to hide overlap */
        z-index: 2;
        box-shadow: 2px 0 2px rgba(0, 0, 0, 0.1);
    }
    .table thead th:nth-child(3), .table tbody td:nth-child(3) {
        position: sticky;
        left: 0;
        background: white; /* Needed to hide overlap */
        z-index: 2;
        box-shadow: 2px 0 2px rgba(0, 0, 0, 0.1);
    }
</style>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                   <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                </div>
                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='w100p col-12 col-md-4'>$actionDropdown</div><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                'pager' => [
                                    'options' => ['class' =>  'pagination  cmr-10'],
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                    'linkOptions' => ['class' => 'page-link'],
                                    'linkContainerOptions' => ['class' => 'page-item']
                                ],
                                'columns' => [
                                    [
                                        'class' => 'yii\grid\SerialColumn'
                                    ],
                                    [
                                        'class' => 'yii\grid\CheckboxColumn',
                                        'name' => 'id',
                                        // 'checkboxOptions' => ['class' => 'checkboxMessages', 'label' => '<span></span>', 'labelOptions' => ['class' => 'custom-checkbox']],
                                        'checkboxOptions' => function ($model, $key, $index, $column) {
                                            return [
                                                'class' => 'checkboxMessages',
                                                'label' => '<span></span>', 
                                                'labelOptions' => ['class' => 'custom-checkbox'],
                                                'data-id' => $model->id,
                                                'data-status' => $model->status,
                                            ];
                                        },
                                        'visible' => (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->can(AuthItem::LOG_PLA_RESULT_EDIT)),
                                        'header' => Html::checkBox('id_all', false, [
                                            'class' => 'select-on-check-all',
                                            'label' => '<span></span>',
                                            'labelOptions' => ['class' => 'custom-checkbox']
                                        ]),
                                    ],
                                    [
                                        'attribute' => 'status',
                                        'label' => 'Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->status == 5) {
                                                return Html::a("<span class='badge badge-success'><span class='title'>Approved</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Approved']);
                                            } elseif ($model->status == 2) {
                                                return Html::a("<span class='badge badge-danger'><span class='title'>Rejected</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Rejected']);
                                            } else {
                                                return Html::a("<span class='badge badge-info'><span class='title'>Pending</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Pending']);
                                            }
                                        },
                                    ],
                                    [
                                        'attribute' => 'exam_year',
                                    ],
                                    [
                                        'attribute' => 'exam_month',
                                         'value' => function($model) {
                                            return LogPlaResultApi::getMonthNameArr(str_pad($model->exam_month, 2, '0', STR_PAD_LEFT));
                                        }
                                    ],
                                    [
                                        'attribute' => 'exam_date',
                                        'value' => function($model) {
                                            return date('d-M-Y', strtotime($model->exam_date));
                                        }
                                    ],
                                    [
                                        'attribute' => 'enrollment_no',
                                        'label' => 'Enrollment Code',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'first_name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'mother_name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'father_name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'age',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'gender',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return LogPlaResultApi::getGenderArr($model->gender);
                                        }
                                    ],
                                    'social_category',
                                    'profession',
                                    [
                                        'attribute' => 'mobile',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return Helper::mobileMasking($model->mobile);
                                        }
                                    ],
                                    [
                                        'attribute' => 'state',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return State::getNameByNilpCode($model->state);
                                        }
                                    ],
                                    [
                                        'attribute' => 'district',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return District::getNameByNilpCode($model->district);
                                        }
                                    ],
                                    [
                                        'attribute' => 'marks_status',
                                        'label' => 'Result Status',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return strtoupper($model->marks_status);
                                        }
                                    ],
                                    [
                                        'attribute' => 'reading',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            $marks = $model->reading;
                                            if ($model->reading_grace_mark > 0) {
                                                $marks .= ' (Grace - ' . $model->reading_grace_mark . ')';
                                            }
                                            return $marks;
                                        }
                                    ],
                                    [
                                        'attribute' => 'writing',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            $marks = $model->writing;
                                            if ($model->writing_grace_mark > 0) {
                                                $marks .= ' (Grace - ' . $model->writing_grace_mark . ')';
                                            }
                                            return $marks;
                                        }
                                    ],
                                    [
                                        'attribute' => 'numeracy',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            $marks = $model->numeracy;
                                            if ($model->numeracy_grace_mark > 0) {
                                                $marks .= ' (Grace - ' . $model->numeracy_grace_mark . ')';
                                            }
                                            return $marks;
                                        }
                                    ],
                                    [
                                        'attribute' => 'total_marks',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'discrepancy_details',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'nic_api_error',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'header' => 'ACTION',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => $actions,
                                        'visible' => Yii::$app->user->can(AuthItem::LOG_PLA_RESULT)  ,
                                        'template' => '<div class="action-bars dropdown show"><a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a><ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">{approve}{reject}{view}</ul></div>',
                                        'buttons' => [
                                            'approve' => function ($url, $model, $key) {
                                                return '<li><a class="dropdown-item action-bars__link updateLogResultPlaAction" href="javascript:void(0)" data-action="5" data-id="' . $model->id . '" data-newstatus="' . LogPlaResultApi::getLogResultPlaStatusTitle($model->status). '" data-statusreason="'.'"><i class="fa fa-check"></i> Approve </a></li>'; 
                                            },
                                            'reject' => function ($url, $model, $key) {
                                                return '<li><a class="dropdown-item action-bars__link updateLogResultPlaAction" href="javascript:void(0)" data-action="2" data-id="' . $model->id . '" data-newstatus="' .LogPlaResultApi::getLogResultPlaStatusTitle($model->status). '" data-statusreason="'.'"><i class="fa fa-times"></i> Reject </a></li>'; 
                                            },
                                            'view' => function ($url, $model, $key) {
                                                return '<li><a class="dropdown-item action-bars__link view" href="' . yii\helpers\Url::toRoute(['log-pla-result/view', 'learnerId' => $model->learner_id]) . '" target="_blank"><i class="fa fa-eye"></i> View </a></li>';
                                            },
                                        ],
                                        'visibleButtons' => [
                                            'approve' => function ($model) {
                                                return ($model->status == LogPlaResultApi::STATUS_PENDING || $model->status == LogPlaResultApi::STATUS_REJECTED);
                                            },
                                            'reject' => function ($model) {
                                                return ($model->status == LogPlaResultApi::STATUS_PENDING);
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
<?= $this->render('partials/_result-pla-update-action-modal.php')?>