<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Center Registration Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$this->registerJs("CenterRegistrationController.summary()");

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
                                    <div class="section-head--title"><?= $this->title ?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex: none;">Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                <?=  $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table--additionalOptions'><div class='select-section'>$actionDropdown</div></div><div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'filterSelector' => "input[name='ExamCenterSearch[search]']",
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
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
                                                    return '<a href="'.\yii\helpers\Url::toRoute(['ai/center-registration/view', 'guid' => $model->guid]).'" class="link-blue" target="_blank">'.$model->application_no.'</a>';
                                                }
                                            ],
                                            [
                                                'attribute' => 'code',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return '<a href="'.\yii\helpers\Url::toRoute(['ai/center-registration/view', 'guid' => $model->guid]).'" class="link-blue" target="_blank">'.$model->code.'</a>';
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
                                                'value' => function ($model) {
                                                    return $model->countryCode->stateCode->name;
                                                }
                                            ],
                                            [
                                                'attribute' => 'district_code',
                                                'label' => 'District',
                                                'value' => function ($model) {
                                                    return $model->countryCode->name;
                                                }
                                            ],
                                            [
                                                'attribute' => 'is_active',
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
                                                'template' => '<div class="dropdown scrolling__element--dropdown">'
                                                . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>'
                                                . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                                . '{view}{print}{login}{delete}'
                                                . '</ul>'
                                                . '</div>',
                                                'buttons' => [
                                                    'view' => function ($url, $model, $key) {
                                                        return '<li><a href="'. yii\helpers\Url::toRoute(['view', 'guid' => $model->guid]).'"><i class="icon fa fa-eye"></i> View Details</a></li>';
                                                    },
                                                    'print' => function ($url, $model, $key) {
                                                        return '<li><a href="' . yii\helpers\Url::toRoute(['print-form', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon fa fa-print"></i> Print</a></li>';
                                                    },
                                                    'transaction' => function ($url, $model, $key) {
                                                        return '<li><a href="' . yii\helpers\Url::toRoute(['view-transaction', 'guid' => $model->guid]) . '"><i class="icon fa fa-inr"></i> Transaction</a></li>';
                                                    },
                                                    'login' => function ($url, $model, $key) {
                                                        return '<li><a href="' . yii\helpers\Url::toRoute(['auto-login', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon fa fa-key"></i> Auto Login</a></li>';
                                                    },
                                                    'delete' => function ($url, $model, $key) {
                                                        return '<li class="red"><a href="' . yii\helpers\Url::toRoute(['delete', 'guid' => $model->guid]) . '" class ="deleteRecord"><i class="icon fa fa-trash"></i> Delete</a></li>';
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
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>