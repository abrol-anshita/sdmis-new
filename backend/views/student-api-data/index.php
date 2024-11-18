<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Course;
use common\models\LogStudentProfile;
use \yii\helpers\Url;

$this->title = 'Student Api Data Summary';

$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
if (!empty($searchModel->source_type)) {
    $url =  Url::toRoute(['student-api-data/sync-data', 'sourceId' => $searchModel->source_type]);
    // $this->params['breadcrumbMenu'][] = ['label' => 'Process Pending Data', 'icon' => 'fa fa-sync', 'url' => $url,'class' => 'btn btn-success'];
}
?>
<?php
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$this->registerJs("StudentApiData.syncData();");
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
            </div>

            <div class="adm-c-tableGrid__container">
                <?php if (!empty($searchModel->source_type)): ?>
                    <?php $url =  Url::toRoute(['student-api-data/sync-data', 'sourceId' => $searchModel->source_type]); ?>
                    <div class="adm-c-tableGrid__box table-responsive">
                        <a href="javascript:;" data-source-id="<?= $searchModel->source_type ?>" data-guid="/student-api-data/sync-data?sourceId=pm_vikas" class="adm-c-pageHeader__action-item-link btn btn-success js-startDataApiProcess mt-2 ml-2">
                            <span class="adm-c-pageHeader__action-item-icon fa fa-sync text-white"></span>
                            <span class="adm-c-pageHeader__action-item-value text-default text-white">Process Pending Data</span>
                        </a>
                    </div>
                <?php endif; ?>
                <div class="adm-c-tableGrid__box table-responsive">
                    <div class="table__structure table__structure-scrollable">
                        <div class="table__structure__head">
                            <?php if (empty($searchModel->source_type)): ?>
                                <div class="row">
                                    <div class="col-12 text-center mt-1">
                                        <strong class=" label label-default text-primary fs16">
                                            Note: Select Source Filter To Process Pending Data
                                        </strong>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php
                        $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class=''>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                            'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                            'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                            'emptyTextOptions' => ['class' => 'empty text-center'],
                            'pager' => [
                                'options' => ['class' =>  'pagination  cmr-10'],
                                'prevPageLabel' => 'Previous',
                                'nextPageLabel' => 'Next',
                                'linkOptions' => ['class' => 'page-link'],
                                'linkContainerOptions' => ['class' => 'page-item']
                            ],
                            'columns' => [
                                ['class' => 'yii\grid\SerialColumn'],
                                [
                                    'attribute' => 'source_type',
                                    'label' => 'Source',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return strtoupper(str_replace('_', ' ', $model->source_type));
                                    },
                                ],
                                [
                                    'attribute' => 'identity_no',
                                    'label' => 'Reference No/Candidate Id',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return !empty($model->identity_no) ? $model->identity_no : '-';
                                    },
                                ],
                                [
                                    'attribute' => 'name',
                                    'label' => 'Name',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return !empty($model->student_name) ? $model->student_name : '-';
                                    },
                                ],
                                [
                                    'attribute' => 'status',
                                    'label' => 'Status',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        $statues = LogStudentProfile::getDataStatus();
                                        return $statues[$model->status];
                                    },
                                ],
                                [
                                    'attribute' => 'error',
                                    'label' => 'Error',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return !empty($model->error) ? $model->error : '';
                                    },
                                ],
                                // [
                                //     'header' => 'Action',
                                //     'class' => 'yii\grid\ActionColumn',
                                //     'visibleButtons' => [
                                //         'changePassword' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudyCenterRole()),
                                //         'autoLogin' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole())
                                //     ],
                                //     //                                                'template' => '{update} {delete} {changePassword}',
                                //     'template' => '<div class="action-bars dropdown show">'
                                //         . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a>'
                                //         . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                //         . '{view}{update} {autoLogin} {delete}{changePassword}'
                                //         . '</ul>'
                                //         . '</div>',
                                //     'buttons' => [
                                //         'view' => function ($url, $model, $key) {
                                //             return '<li><a  class="dropdown-item" href="' . yii\helpers\Url::toRoute(['subject-expert/view-details', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon far fa-eye"></i> View </a></li>';
                                //         },

                                //         'update' => function ($url, $model, $key) {
                                //             return '<li><a  class="dropdown-item" href="' . yii\helpers\Url::toRoute(['student-api-data', 'guid' => $model->guid]) . '" target ="_blank"><i class="icon far fa-edit"></i> Update </a></li>';
                                //         },
                                //         'autoLogin' => function ($url, $model, $key) {
                                //             return '<li><a  class="dropdown-item" href="' . yii\helpers\Url::toRoute(['user/auto-login', 'guid' => $model->user->guid]) . '" target ="_blank"><i class="icon fas fa-key"></i> Auto Login </a></li>';
                                //         },
                                //         'delete' => function ($url, $model, $key) {
                                //             return Html::a('<i class="icon far fa-trash-alt"> Delete </i>', yii\helpers\Url::toRoute(['subject-expert/delete', 'guid' => $model->guid]), [

                                //                 'title' => Yii::t('yii', 'Delete'),
                                //                 'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
                                //                 'data-method' => 'post',
                                //                 'data-pjax' => '0',
                                //                 'class' => 'dropdown-item delete action-bars__link deleteConfirmation',
                                //             ]);
                                //         },



                                //     ],
                                //     'headerOptions' => [
                                //         'width' => '15%',
                                //         'class' => 'scrolling__element head'
                                //     ],
                                //     'contentOptions' => [
                                //         'class' => 'scrolling__element'
                                //     ]
                                // ],
                            ],
                        ]);

                        $gridView->end();
                        ?>
                    </div>
                </div>
            </div>

    </section>
</div>