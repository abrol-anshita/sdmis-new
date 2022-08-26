<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\Student;

$studyCenterIsNodal = (isset($isNodal)) ? true : false;
$this->title = 'OBE Students';
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$queryString = '';
if (!empty(\Yii::$app->request->queryParams)) {
    $queryString = '?' . http_build_query(\Yii::$app->request->queryParams);
}

$actionDropdown = '';

$this->registerJs('CommonStudentController.listing();');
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
                                        <div class="section-head__optionSets--filter" style="flex:none;">Search <i class="icon fa fa-angle-down"></i></div>
                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['/modules/obe/basic-details']) ?>"><i class="fa fa-plus"></i> New</a>
                                        </div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-form.php', ['model' => $searchModel, 'url' => isset($searchUrl) ? $searchUrl : '']) ?>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table--additionalOptions'><div class='select-section'>$actionDropdown</div><div class='badges'><span class='bg__grey badge_color__element'>Missing AI Center</span><span class='bg__green badge_color__element'>Verified</span><span class='bg__red badge_color__element'>Rejected</span><span class='bg__yellow badge_color__element'>Doc Required</span><span class='bg__orange badge_color__element'>Doc Reuploaded</span></div></div><div class='table__bottom-section table__bottom-section--border-bottom'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>\n<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'options' => ['class' =>  'pagination  cmr-10'],
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                            'firstPageLabel' => '<<',
                                            'lastPageLabel' => '>>',
                                            'linkOptions' => ['class' => 'page-link'],
                                            'linkContainerOptions' => ['class' => 'page-item']
                                        ],
                                        'rowOptions' => function ($model) {

                                            if ($model->application_status == common\models\Student::APPLICATION_STATUS_APPROVED) {
                                                return ['class' => ''];
                                            }
                                            elseif ($model->application_status == common\models\Student::APPLICATION_STATUS_VERIFIED) {
                                                return ['class' => 'bg__green'];
                                            }
                                            elseif ($model->application_status == common\models\Student::APPLICATION_STATUS_REJECTED) {
                                                return ['class' => 'bg__red'];
                                            }
                                            elseif ($model->application_status == common\models\Student::APPLICATION_PERMANENTLY_REJECTED) {
                                                return ['class' => 'bg__red'];
                                            }
                                            elseif ($model->application_status == common\models\Student::APPLICATION_STATUS_DOC_REQUIRED) {
                                                if (common\models\StudentDocument::isReUploadedDocument($model->id)) {
                                                    return ['class' => 'bg__orange'];
                                                }
                                                return ['class' => 'bg__yellow'];
                                            }
                                            else if (common\models\StudentDocument::isRejectedDocument($model->id)) {
                                                return ['class' => 'bg__yellow'];
                                            }
                                            else if (common\models\StudentDocument::isReUploadedDocument($model->id)) {
                                                return ['class' => 'bg__orange'];
                                            }
                                        },
                                        'columns' => [
                                            [
                                                'class' => 'yii\grid\SerialColumn',
                                                'contentOptions' => function($model) {
                                                    return [
                                                        'class' => 'course-secondary',
                                                    ];
                                                }
                                            ],
                                            [
                                                'class' => 'yii\grid\CheckboxColumn',
                                                'name' => 'id',
                                                'checkboxOptions' => ['class' => 'checkboxMessages', 'label' => '<span></span>', 'labelOptions' => ['class' => 'custom-checkbox']],
                                                'visible' => (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasNodalCenterRole()),
                                                'header' => Html::checkBox('id_all', false, [
                                                    'class' => 'select-on-check-all',
                                                    'label' => '<span></span>',
                                                    'labelOptions' => ['class' => 'custom-checkbox']
                                                ]),
                                            ],
                                            [
                                                'attribute' => 'application_status',
                                                'label' => 'Adm. Status',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if ($model->application_status === common\models\Student::APPLICATION_STATUS_APPROVED) {
                                                        return '<div class="check-status green__color">Approved</div>';
                                                    }
                                                    elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_VERIFIED) {
                                                        return '<div class="check-status orange__color">Verified</div>';
                                                    }
                                                    elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_REJECTED) {
                                                        return '<div class="check-status red__color">Rejected</div>';
                                                    }
                                                    elseif ($model->application_status === common\models\Student::APPLICATION_PERMANENTLY_REJECTED) {
                                                        return '<div class="check-status red__color">Permanently Rejected</div>';
                                                    }
                                                    elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_PENDING) {
                                                        return '<div class="check-status red__color">Pending</div>';
                                                    }
                                                    elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_DOC_REQUIRED) {
                                                        return '<div class="check-status red__color">Doc Required</div>';
                                                    }
                                                    elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED) {
                                                        return '<div class="check-status green__color">Provisional Approved</div>';
                                                    }

                                                    return '-';
                                                },
                                            ],
                                            [
                                                'attribute' => 'created_on',
                                                'label' => 'Date',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return \components\Helper::convertNetworkTimeZone($model->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC');
                                                }
                                            ],
                                            [
                                                'attribute' => 'name',
                                                'filter' => false,
                                                'format' => 'raw',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model) use($actionUrl) {
                                                    return '<a href="' . (isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ) . '" class="link-blue">' . $model->name . '</a>';
                                                }
                                            ],
                                            [
                                                'attribute' => 'enrollment_no',
                                                'label' => 'Enrollment',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            [
                                                'attribute' => 'father_name',
                                                'filter' => false,
                                                'format' => 'raw',
                                                'sortLinkOptions' => ['class' => 'sort']
                                            ],
                                            [
                                                'attribute' => 'mother_name',
                                                'filter' => false,
                                                'format' => 'raw',
                                                'sortLinkOptions' => ['class' => 'sort']
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'visibleButtons' => [
                                                    'view' => !Yii::$app->user->hasAccountantRole(),
                                                    'delete' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
                                                    'print' => Yii::$app->user->hasSuperAdminRole() || Yii::$app->user->hasAdminRole() ||
                                                    Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasOnDemandCheckerRole(),
                                                ],
                                                'template' => '<div class="dropdown scrolling__element--dropdown">'
                                                . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>'
                                                . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                                . '{view}{bookStatus}{hall-ticket}{id-card}{transaction}{print}{login}{processPayment}{processReference}{delete}'
                                                . '</ul>'
                                                . '</div>',
                                                'buttons' => [
                                                    'view' => function ($url, $model, $key) use($actionUrl) {
                                                        return '<li><a href="' . (isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ) . '"><i class="icon fa fa-eye"></i> View Details</a></li>';
                                                    },
                                                    'print' => function ($url, $model, $key) {
                                                        return '<li><a href="' . yii\helpers\Url::toRoute(['print-form', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon fa fa-print"></i> Print</a></li>';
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