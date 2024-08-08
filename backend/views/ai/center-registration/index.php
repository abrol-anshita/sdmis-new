<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
$this->title = 'Center Registration';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$this->registerJs("CenterRegistrationController.summary()");
$listTypeArr = \common\models\ListType::getTypeList();
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

$actionDropdown = "<div class='cog-select'>"
            . "<select class='chzn-select selectAction'>"
            . "<option value=''>Select Action</option>"
            . "<option value='1'>APPROVED</option>"
            . "<option value='2'>REJECTED</option>"
            . "<option value='3'>DOC REQUIRED</option>"
            . "<option value='4'>VERIFIED</option>"
            . "</select>"
            . "</div>"
            . "<a href='javascript:;' class='button small grey triggerAction'>Apply</a>";


?>

<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
             <div class="adm-c-tableGrid__wrapper__head">
                    <?=  $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
            </div>
                <div class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head"> 
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class='summary'>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                                        'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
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
                                                'class' => 'yii\grid\CheckboxColumn',
                                                'name' => 'id',
                                                'checkboxOptions' => ['class' => 'checkboxMessages', 'label' => '<span></span>', 'labelOptions' => ['class' => 'custom-checkbox']],
                                                'visible' => (\Yii::$app->user->hasAdminRole()),
                                                'header' => Html::checkBox('id_all', false, [
                                                    'class' => 'select-on-check-all',
                                                    'label' => '<span></span>',
                                                    'labelOptions' => ['class' => 'custom-checkbox']
                                                ]),
                                            ],
                                            [
                                                'attribute' => 'application_no',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return '<a href="'.\yii\helpers\Url::toRoute(['ai/center-registration/view', 'guid' => $model->guid]).'" class="link-blue" target="_blank" rel="noopener noreferrer">'.$model->application_no.'</a>';
                                                }
                                            ],
                                            [
                                                'attribute' => 'name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'regional_code',
                                                'label' => 'Regional Center',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty($model->regional_code) ? $model->regionalCode->name. '(' . $model->regional_code . ')' : '-';
                                                }
                                            ],
                                            [
                                                'attribute' => 'address',
                                                'value' => function ($model) {
                                                    return $model->address1 . ' ' . $model->address2;
                                                }
                                            ],
                                            [
                                                'attribute' => 'state_code',
                                                'label' => 'State',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->countryCode->stateCode->name;
                                                }
                                            ],
                                            [
                                                'attribute' => 'district_code',
                                                'label' => 'District',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->countryCode->name;
                                                }
                                            ],
                                            [
                                                'attribute' => 'application_status',
                                                'label' => 'Application Status',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    $activityStatus = \common\models\CenterRegistrationActivity::getApplicationStatusByRegistrationId($model->id);
                                                    if ($activityStatus == \common\models\CenterRegistrationActivity::APPLICATION_STATUS_APPROVED) {
                                                        return '<div class="check-status green__color">Approved</div>';
                                                    }
                                                    elseif ($activityStatus == \common\models\CenterRegistrationActivity::APPLICATION_STATUS_VERIFIED) {
                                                        return '<div class="check-status orange__color">Verified</div>';
                                                    }
                                                    elseif ($activityStatus == \common\models\CenterRegistrationActivity::APPLICATION_STATUS_REJECTED) {
                                                        return '<div class="check-status red__color">Rejected</div>';
                                                    }
                                                    elseif ($activityStatus == \common\models\CenterRegistrationActivity::APPLICATION_STATUS_PENDING) {
                                                        return '<div class="check-status red__color">Pending</div>';
                                                    }
                                                    elseif ($activityStatus == \common\models\CenterRegistrationActivity::APPLICATION_STATUS_DOC_REQUIRED) {
                                                        return '<div class="check-status red__color">Doc Required</div>';
                                                    }

                                                    return '-';
                                                },
                                            ],
                                            [
                                                'attribute' => 'pay_status',
                                                'label' => 'Payment Status',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if ($model->pay_status == \common\models\CenterRegistration::PAY_STATUS_PAID) {
                                                        return '<div class="check-status green__color">Paid</div>';
                                                    }
                                                    else {
                                                        return '<div class="check-status red__color">Unpaid</div>';
                                                    }

                                                    return '-';
                                                },
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'visibleButtons'=>[
                                                    'view' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
                                                    'delete' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
                                                    'print' => (Yii::$app->user->hasSuperAdminRole() || Yii::$app->user->hasAdminRole()),
                                                    'login' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole())
                                                ],
                                                'template' => '<div class="action-bars dropdown show">'
                                                . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a>'
                                                . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                                . '{view}{print}{login}{delete}'
                                                . '</ul>'
                                                . '</div>',
                                                'buttons' => [
                                                    'view' => function ($url, $model, $key) {
                                                        return '<li><a  class="dropdown-item" href="'. yii\helpers\Url::toRoute(['view', 'guid' => $model->guid]).'"><i class="icon fa fa-eye"></i> View Details</a></li>';
                                                    },
                                                    'print' => function ($url, $model, $key) {
                                                        return '<li><a  class="dropdown-item" href="' . yii\helpers\Url::toRoute(['print-form', 'guid' => $model->guid]) . '" target ="_blank" rel="noopener noreferrer"><i class="icon fa fa-print"></i> Print</a></li>';
                                                    },
                                                    'transaction' => function ($url, $model, $key) {
                                                        return '<li> <a  class="dropdown-item" href="' . yii\helpers\Url::toRoute(['view-transaction', 'guid' => $model->guid]) . '"><i class="icon fa fa-inr"></i> Transaction</a></li>';
                                                    },
                                                    'login' => function ($url, $model, $key) {
                                                        return '<li><a  class="dropdown-item" href="' . yii\helpers\Url::toRoute(['auto-login', 'guid' => $model->guid]) . '" target ="_blank" rel="noopener noreferrer"><i class="icon fa fa-key"></i> Auto Login</a></li>';
                                                    },
                                                    'delete' => function ($url, $model, $key) {
                                                        return '<li  class="dropdown-item" class="red"><a href="' . yii\helpers\Url::toRoute(['delete', 'guid' => $model->guid]) . '" class ="dropdown-item deleteConfirmation"><i class="icon fa fa-trash"></i> Delete</a></li>';
                                                    },
                                                ],
                                                'headerOptions' => [
                                                    'width' => '15%',
                                                    'class' => 'scrolling__element head'
                                                ],
                                                'contentOptions' => [
                                                    'class' => 'scrolling__element no-padding'
                                                ]
                                            ]
                                        ],
                            ]);

                            $gridView->end();
                            ?>
                        </div>
                    </div>
                </div> 
           </div>
     </div>
</div>
