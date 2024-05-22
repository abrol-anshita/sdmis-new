<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\Course;
use \yii\helpers\Url;

$this->title = 'Summary';
$url = Url::toRoute(['/study-center-datesheet/save']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title, 'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'Upload', 'icon' => 'fa fa-plus', 'url' => $url];
?>
<?php
Yii::$app->session->set('backUrl', Url::current([], TRUE));

// echo '<pre>'; print_r($dataProvider);die;
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">  
            <div class="adm-c-tableGrid__wrapper__head">

                <?= $this->render('partials/_search-form.php', ['model' => $searchModel, $regionalCenterCode => 'regionalCenterCode', $studyCenterId => 'studyCenterId']) ?>
            </div>
            <div class="adm-c-tableGrid__container">
                <div class="adm-c-tableGrid__box table-responsive">
                    <div class="table__structure table__structure-scrollable">
                        <div class="table__structure__head"></div>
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
                                        'options' => ['class' => 'pagination  cmr-10'],
                                        'prevPageLabel' => 'Previous',
                                        'nextPageLabel' => 'Next',
                                        'linkOptions' => ['class' => 'page-link'],
                                        'linkContainerOptions' => ['class' => 'page-item']
                                    ],
                                    'columns' => [
                                        ['class' => 'yii\grid\SerialColumn'],
                                        [
                                            'attribute' => 'study_center_id',
                                            'label' => 'Study Center',
                                            'filter' => false,
                                            'sortLinkOptions' => ['class' => 'sort'],
                                            'value' => function ($model) {
                                                return !empty($model->study_center_id) ? $model->studyCenter->code . '-' . $model->studyCenter->name : '-';
                                            },
                                        ],
                                        [
                                            'attribute' => 'academic_year_code',
                                            'filter' => false,
                                            'sortLinkOptions' => ['class' => 'sort'],
                                            'value' => function ($model) {
                                                return $model->academic_year_code;
                                            }
                                        ],
                                        [
                                            'attribute' => 'stream_code',
                                            'filter' => false,
                                            'sortLinkOptions' => ['class' => 'sort'],
                                            'value' => function ($model) {
                                                return $model->stream_code;
                                            }
                                        ],
                                        [
                                            'attribute' => 'block_code',
                                            'filter' => false,
                                            'sortLinkOptions' => ['class' => 'sort'],
                                            'value' => function ($model) {
                                                return $model->block_code;
                                            }
                                        ],
                                        [
                                            'attribute' => 'modified_on',
                                            'filter' => false,
                                            'sortLinkOptions' => ['class' => 'sort'],
                                            'value' => function ($model) {
                                                return date('d-m-Y H:i:s', $model->modified_on);
                                            }
                                        ],
                                        [
                                            'header' => 'Action',
                                            'class' => 'yii\grid\ActionColumn',
                                            'template' => '{view}', //{update} {autoLogin}{delete}
                                            'buttons' => [
                                                'view' => function ($url, $model, $key) {
                                                    if (isset($model->media->cdn_path)) {
                                                        $fileUrl = Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path);
                                                        return '<a  class="dropdown-item" href="javascript:void(0)" onclick="viwePdfFile(\'' . $fileUrl . '\')"><i class="icon far fa-eye"></i></a>';
                                                    }
                                                },
                                            //  'update' => function ($url, $model, $key) {
                                            //      return '<li><a  class="dropdown-item" href="' .yii\helpers\Url::toRoute(['study-center-datesheet/basic-details', 'guid' => $model->guid]). '" target ="_blank"><i class="icon far fa-edit"></i> Update </a></li>';
                                            //  },
                                            //  'autoLogin' => function ($url, $model, $key) {
                                            //      return '<li><a  class="dropdown-item" href="' .yii\helpers\Url::toRoute(['user/auto-login', 'guid' => $model->user->guid]). '" target ="_blank"><i class="icon fas fa-key"></i> Auto Login </a></li>';
                                            //  },
                                            //  'delete' => function ($url, $model, $key) {
                                            //     return Html::a('<i class="icon far fa-trash-alt"> Delete </i>', yii\helpers\Url::toRoute(['study-center-datesheet/delete', 'guid' => $model->guid]), [
                                            //         'title' => Yii::t('yii', 'Delete'),
                                            //         'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
                                            //         'data-method' => 'post',
                                            //         'data-pjax' => '0',
                                            //         'class' => 'dropdown-item delete action-bars__link deleteConfirmation',
                                            //     ]);
                                            // },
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
                </div>   
            </div>
    </section>
</div>
<?= $this->render('partials/_view_datesheet_modal.php') ?>
