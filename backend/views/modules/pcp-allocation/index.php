<?php

use common\models\Course;
use common\models\location\State;
use common\models\Student;
use common\models\StudyCenter;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Pcp Allocation';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 flash_message-ajax">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title">Pcp Center</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                        
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                            </div>
                            <?php 
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table__bottom-section table__bottom-section--border-bottom'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>\n<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'filterSelector' => "input[name='ListTypeSearch[name]'],input[name='ListTypeSearch[type]']",
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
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
                                                        return Html::a('<i class="fa fa-pencil"></i>', Url::toRoute(['modules/pcp-allocation/bulk-assign',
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
                                                    'class' => 'scrolling__element no-dropdown p-0'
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