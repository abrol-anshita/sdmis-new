<?php

use common\models\AuthItem;
use common\models\location\District;
use common\models\location\State;
use result\models\LogPlaResultApi;
use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
$this->title = 'Log PLA Result Manager';
$url =  Url::toRoute(['stream/save']);
$noDataClass = ($dataProvider && $dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];
$actions = '{update}{reject}{view}';
$this->registerJs('LogResultPlaController.createUpdate();');

$actionDropdown = '';
if (\Yii::$app->user->can(AuthItem::LOG_PLA_RESULT_EDIT)) {
       
    $actionDropdown = "";
    // "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2'><div class='form-grider cop-form design1 mb-0'><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48 '>"
    // . "<select class='chzn-select selectAction'>"
    // . "<option value=''>Select Action</option>"
    // . "<option value='".LogPlaResultApi::STATUS_APPROVED."'>Approve</option>"
    // . "<option value='".LogPlaResultApi::STATUS_REJECTED."'>Reject</option>"
    // . "</select>
    // . </div></div></div>"
    // . "<div class='filters-wrapper__action mb-0'><div class='adm-c-button cml-10'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1 triggerAction'>Apply</a></div></div></div>";
}

?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                   <?= $this->render('partials/_search-form-summary.php', ['model' => $searchModel]) ?>
                </div>
                <?php if ($dataProvider): ?>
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
                                    // [
                                    //     'attribute' => 'exam_year',
                                    //     'filter' => false,
                                    //     'sortLinkOptions' => ['class' => 'sort'],
                                    // ],
                                    // [
                                    //     'attribute' => 'exam_month',
                                    //     'filter' => false,
                                    //     'sortLinkOptions' => ['class' => 'sort'],
                                    // ],
                                    [
                                        'attribute' => 'exam_date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return date('d-M-Y', strtotime($model['exam_date']));
                                        }
                                    ],
                                    [
                                        'attribute' => 'state',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return State::getNameByNilpCode( (int) $model['state']);
                                        }
                                    ],
                                    [
                                        'attribute' => 'district',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model) {
                                            return District::getNameByNilpCode( (int) $model['district']);
                                        }
                                    ],
                                    [
                                        'attribute' => 'student_count',
                                        'label' => 'Total Students',
                                        'format' => 'raw',
                                        'value' => function ($model) {
                                            return '<a class="link-primary" href="' . yii\helpers\Url::toRoute(['log-pla-result/index', 'LogPlaResultApiSearch[exam_year]' => $model['exam_year'],'LogPlaResultApiSearch[exam_month]' => $model['exam_month'],'LogPlaResultApiSearch[exam_date]' => date('Y-m-d',strtotime($model['exam_date'])),'LogPlaResultApiSearch[state]' => $model['state']]) . '" target="_blank">'.$model['student_count'].'</a>';
                                        }
                                    ],
                                    [
                                        'attribute' => 'passed',
                                        'label' => 'Passed',
                                        'format' => 'raw',
                                        'value' => function ($model) {
                                            return '<a class="link-primary" href="' . yii\helpers\Url::toRoute(['log-pla-result/index', 'LogPlaResultApiSearch[exam_year]' => $model['exam_year'],'LogPlaResultApiSearch[exam_month]' => $model['exam_month'],'LogPlaResultApiSearch[exam_date]' => date('Y-m-d',strtotime($model['exam_date'])),'LogPlaResultApiSearch[state]' => $model['state'],'LogPlaResultApiSearch[status_key]' => LogPlaResultApi::STATUS_RESULT_PASSED]) . '" target="_blank">'.$model['passed'].'</a>';
                                        }
                                    ],
                                    [
                                        'attribute' => 'passed_with_improvement',
                                        'format' => 'raw',
                                        'value' => function ($model) {
                                            return '<a class="link-primary" href="' . yii\helpers\Url::toRoute(['log-pla-result/index', 'LogPlaResultApiSearch[exam_year]' => $model['exam_year'],'LogPlaResultApiSearch[exam_month]' => $model['exam_month'],'LogPlaResultApiSearch[exam_date]' => date('Y-m-d',strtotime($model['exam_date'])),'LogPlaResultApiSearch[state]' => $model['state'],'LogPlaResultApiSearch[status_key]' => LogPlaResultApi::STATUS_RESULT_IMPROMVEMENT]) . '" target="_blank">'.$model['passed_with_improvement'].'</a>';
                                        }
                                    ],
                                    [
                                        'attribute' => 'failed',
                                        'format' => 'raw',
                                        'value' => function ($model) {
                                            return '<a class="link-primary" href="' . yii\helpers\Url::toRoute(['log-pla-result/index', 'LogPlaResultApiSearch[exam_year]' => $model['exam_year'],'LogPlaResultApiSearch[exam_month]' => $model['exam_month'],'LogPlaResultApiSearch[exam_date]' => date('Y-m-d',strtotime($model['exam_date'])),'LogPlaResultApiSearch[state]' => $model['state'],'LogPlaResultApiSearch[status_key]' => LogPlaResultApi::STATUS_RESULT_FAILED]) . '" target="_blank">'.$model['failed'].'</a>';
                                        }
                                    ],
                                    [
                                        'attribute' => 'approved',
                                        'format' => 'raw',
                                        'value' => function ($model) {
                                            return '<a class="link-primary" href="' . yii\helpers\Url::toRoute(['log-pla-result/index', 'LogPlaResultApiSearch[exam_year]' => $model['exam_year'],'LogPlaResultApiSearch[exam_month]' => $model['exam_month'],'LogPlaResultApiSearch[exam_date]' => date('Y-m-d',strtotime($model['exam_date'])),'LogPlaResultApiSearch[state]' => $model['state'],'LogPlaResultApiSearch[status]' => LogPlaResultApi::STATUS_APPROVED]) . '" target="_blank">'.$model['approved'].'</a>';
                                        }
                                    ],
                                    [
                                        'attribute' => 'rejected',
                                        'format' => 'raw',
                                        'value' => function ($model) {
                                            return '<a class="link-primary" href="' . yii\helpers\Url::toRoute(['log-pla-result/index', 'LogPlaResultApiSearch[exam_year]' => $model['exam_year'],'LogPlaResultApiSearch[exam_month]' => $model['exam_month'],'LogPlaResultApiSearch[exam_date]' => date('Y-m-d',strtotime($model['exam_date'])),'LogPlaResultApiSearch[state]' => $model['state'],'LogPlaResultApiSearch[status]' => LogPlaResultApi::STATUS_REJECTED]) . '" target="_blank">'.$model['rejected'].'</a>';
                                        }
                                    ],
                                    [
                                        'attribute' => 'pending',
                                        'format' => 'raw',
                                        'value' => function ($model) {
                                            return '<a class="link-primary" href="' . yii\helpers\Url::toRoute(['log-pla-result/index', 'LogPlaResultApiSearch[exam_year]' => $model['exam_year'],'LogPlaResultApiSearch[exam_month]' => $model['exam_month'],'LogPlaResultApiSearch[exam_date]' => date('Y-m-d',strtotime($model['exam_date'])),'LogPlaResultApiSearch[state]' => $model['state'],'LogPlaResultApiSearch[status]' => LogPlaResultApi::STATUS_PENDING]) . '" target="_blank">'.$model['pending'].'</a>';
                                        }
                                    ],
                                    [
                                        'header' => 'ACTION',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => $actions,
                                        'visible' => Yii::$app->user->can(AuthItem::LOG_PLA_RESULT_EDIT)  ,
                                        'template' => '<div class="action-bars dropdown show"><a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a><ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">{approve}{reject}{view}{export}</ul></div>',
                                        'buttons' => [
                                            'approve' => function ($url, $model, $key) {
                                                return '<li><a class="dropdown-item action-bars__link updateLogResultPlaAllAction" href="javascript:void(0)" data-action="5" data-examyear="' . $model['exam_year'] . '" data-exammonth="' . $model['exam_month'] . '" data-examdate="' . $model['exam_date'] . '" data-state="' . $model['state'] . '" data-district="' . $model['district'] . '" data-newstatus="" data-statusreason="'.'"><i class="fa fa-check"></i> Approve </a></li>'; 
                                            },
                                            'reject' => function ($url, $model, $key) {
                                                return '<li><a class="dropdown-item action-bars__link updateLogResultPlaAllAction" href="javascript:void(0)" data-action="2" data-examyear="' . $model['exam_year'] . '" data-exammonth="' . $model['exam_month'] . '" data-examdate="' . $model['exam_date'] . '" data-state="' . $model['state'] . '" data-district="' . $model['district'] . '" data-statusreason="'.'"><i class="fa fa-times"></i> Reject </a></li>'; 
                                            },
                                            'view' => function ($url, $model, $key) {
                                                return '<li><a class="dropdown-item action-bars__link view" href="' . yii\helpers\Url::toRoute(['log-pla-result/index', 'LogPlaResultApiSearch[exam_year]' => $model['exam_year'],'LogPlaResultApiSearch[exam_month]' => $model['exam_month'],'LogPlaResultApiSearch[exam_date]' => date('Y-m-d',strtotime($model['exam_date'])),'LogPlaResultApiSearch[state]' => $model['state'],'LogPlaResultApiSearch[district]' => $model['district']]) . '" target="_blank"><i class="fa fa-eye"></i> View </a></li>';
                                            },
                                            'export' => function ($url, $model, $key) {
                                                return '<li><a class="dropdown-item action-bars__link view" href="' . yii\helpers\Url::toRoute(['log-pla-result/index','export' => 1, 'LogPlaResultApiSearch[exam_year]' => $model['exam_year'],'LogPlaResultApiSearch[exam_month]' => $model['exam_month'],'LogPlaResultApiSearch[exam_date]' => date('Y-m-d',strtotime($model['exam_date'])),'LogPlaResultApiSearch[state]' => $model['state'],'LogPlaResultApiSearch[district]' => $model['district']]) . '" target="_blank"><i class="fa fa-download"></i> Export </a></li>';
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
                    <?php endif; ?>
                </div> 
            </div>
        </div>
</div>

<?= $this->render('partials/_result-pla-update-action-modal.php')?>
