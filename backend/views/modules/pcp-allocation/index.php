<?php

use common\models\Course;
use common\models\location\State;
use common\models\Student;
use common\models\StudyCenter;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
$this->title = 'Allocation Process'; 
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / PCP Centre Allocation', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];


?>

<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
    <?= $this->render('/layouts/partials/flash-message.php') ?>
</div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head flash_message-ajax">
                   
                    <section class="adm-c-tableGrid__container">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">

                                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                            </div>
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
                                                'attribute' => 'regional_centre_code',
                                                'label' => 'Regional Centre',
                                                'value' => function($model) {
                                                    return !empty($model->regionalCenterCode) ? $model->regionalCenterCode->name : '-';
                                                }
                                            ],
                                            [
                                                'attribute' => 'state_code',
                                                'label' => 'State',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model) {
                                                    return State::getName($model->state_code);
                                                }
                                            ],
                                            [
                                                'attribute' => 'district_code',
                                                'label' => 'District',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model) {
                                                    return !empty($model->districtCode) ? $model->districtCode->name : '-';
                                                }
                                            ],
                                            [
                                                'attribute' => 'name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return strtoupper($model->code . '-' . $model->name);
                                                },
                                            ],
                                            [
                                                'attribute' => 'address',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return strtoupper($model->address1 . ','.$model->address2. ','. $model->address3);
                                                },
                                            ],
                                            [
                                                'attribute' => 'pincode',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                
                                            ],
                                            [
                                                'attribute' => 'is_active',
                                                'label' => 'Status',
                                                'format' => 'html',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($data) {
                                                    return (($data->is_active) == 1) ? "<div class='check-status'><span class='badge badge-success'>Active</span></div>" : "<div class='check-status'><span class='badge badge-danger'>Inactive</span></div>";
                                                },
                                                'headerOptions' => array(
                                                    'width' => '10%'
                                                ),
                                                'filter' => array('1' => 'Active', '0' => 'Inactive'),
                                            ],
                                            [
                                                'attribute' => 'is_science',
                                                'label' => 'Science',
                                                'format' => 'html',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($data) {
                                                    return (($data->is_science) == 1) ? "<div class='check-status'><span class='badge badge-success'>Yes</span></div>" : "<div class='check-status'><span class='badge badge-danger'>No</span></div>";
                                                },
                                                'headerOptions' => array(
                                                    'width' => '10%'
                                                ),
                                                'filter' => array('1' => 'Yes', '0' => 'No'),
                                            ],
                                            [
                                                'attribute' => 'is_disabled',
                                                'label' => 'Disabled',
                                                'format' => 'html',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($data) {
                                                    return (($data->is_disabled) == 1) ? "<div class='check-status'><span class='badge badge-success'>Yes</span></div>" : "<div class='check-status'><span class='badge badge-danger'>No</span></div>";
                                                },
                                                'headerOptions' => array(
                                                    'width' => '10%'
                                                ),
                                                'filter' => array('1' => 'Yes', '0' => 'No'),
                                            ],
                                            [
                                                'attribute' => 'jail',
                                                'label' => 'Jail',
                                                'format' => 'html',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($data) {
                                                    return (($data->jail) == 1) ? "<div class='check-status'><span class='badge badge-success'>Yes</span></div>" : "<div class='check-status'><span class='badge badge-danger'>No</span></div>";
                                                },
                                                'headerOptions' => array(
                                                    'width' => '10%'
                                                ),
                                                'filter' => array('1' => 'Yes', '0' => 'No'),
                                            ],
                                            [
                                                'attribute' => 'student_count',
                                                'label' => 'Counts',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    $secCount = !empty($model->sec_student) ? 'S-' . $model->sec_student : '';
                                                    $srSecCount = !empty($model->sr_sec_student) ? 'SS-' . $model->sr_sec_student : '';
                                                    return $secCount . ' ' . $srSecCount ;
                                                },
                                            ],
                                           
                                            [
                                                'attribute' => 'total_student',
                                                'label' => 'Total Student',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty($model->total_student) ?  $model->total_student : '';
                                                },
                                            ],
                                            [
                                                'attribute' => 'sec',
                                                'label' => '10th Allocated',
                                                'filter' => false,
                                                'format' => 'raw',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty($model->sec) ? StudyCenter::getCode($model->sec) : '';
                                                },
                                            ],
                                            [
                                                'attribute' => 'sr_sec',
                                                'label' => '12th Allocated',
                                                'filter' => false,
                                                'format' => 'raw',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return !empty($model->sr_sec) ? StudyCenter::getCode($model->sr_sec) : '';
                                                },
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => '{update}',
                                                'buttons' => [
                                                    'update' => function ($url, $model, $key) {
                                                        return Html::a('<i class="far fa-edit"></i>', Url::toRoute(['modules/pcp-allocation/bulk-assign',
                                                                            'guid' => $model->guid,
                                                                            'course' => Course::SECONDARY]), [
                                                                    'title' => Yii::t('yii', 'Update'),
                                                                    'data-pjax' => '0',
                                                                    'class' => 'update'
                                                        ]);
                                                    }
                                                ],
                                                'headerOptions' => [
                                                    'width' => '15%',
                                                    'class' => 'scrolling__element head'
                                                ],
                                                'contentOptions' => [
                                                    'class' => 'scrolling__element no-dropdown'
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