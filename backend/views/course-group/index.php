<?php

use yii\helpers\Html;
use yii\grid\GridView;
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->title = 'Dashboard / Masters /  Course Group Manager/ Index';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>


<div class="adm-c-mainContainer">
<div class="adm-c-alert__customized">
<?= $this->render('/layouts/partials/flash-message.php') ?>
</div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
                <div class="filters-wrapper adm-u-pad7_10">
                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                </div>
      
                
                    <div class="adm-c-tableGrid__container">
                       <div class="grid-view">
                           <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15">
                           <div class="grid__results-summary">
                               <div class="summary">
                                   <div class="summary">
                                       Showing <strong>1 - 27</strong> of <strong>27</strong> items.
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="summary-actions"><ul class="pagination  cmr-10"><li class="page-item prev disabled"><span>Previous</span></li>
                            <li class="page-item active"><a class="page-link" href="/admin/cms/form/index?page=1" data-page="0">1</a></li>
                            <li class="page-item"><a class="page-link" href="/admin/cms/form/index?page=2" data-page="1">2</a></li>
                            <li class="page-item"><a class="page-link" href="/admin/cms/form/index?page=3" data-page="2">3</a></li>
                            <li class="page-item"><a class="page-link" href="/admin/cms/form/index?page=4" data-page="3">4</a></li>
                            <li class="page-item"><a class="page-link" href="/admin/cms/form/index?page=5" data-page="4">5</a></li>
                            <li class="page-item"><a class="page-link" href="/admin/cms/form/index?page=6" data-page="5">6</a></li>
                            <li class="page-item"><a class="page-link" href="/admin/cms/form/index?page=7" data-page="6">7</a></li>
                            <li class="page-item"><a class="page-link" href="/admin/cms/form/index?page=8" data-page="7">8</a></li>
                            <li class="page-item"><a class="page-link" href="/admin/cms/form/index?page=9" data-page="8">9</a></li>
                            <li class="page-item"><a class="page-link" href="/admin/cms/form/index?page=10" data-page="9">10</a></li>
                            <li class="page-item next"><a class="page-link" href="/admin/cms/form/index?page=2" data-page="1">Next</a></li></ul>
                        </div> -->
</div>
                            <div class="adm-c-tableGrid__box table-responsive withScroll ">
                            <div class="table">
                                <!-- <div class="section-head">
                                    <div class="section-head--title"><?= $this->title?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none">Search <i class="icon fa fa-angle-down"></i></div>
                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['course-group/save']) ?>"><i class="fa fa-plus"></i> New</a>
                                        </div>
                                    </div>
                                </div> -->
                              
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='summary-actions'><div class='pagination  cmr-10'>{summary}</div>\n<div class='page-item prev'>{pager}  </div></div></div>",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                'columns' => [
                                    [
                                        'attribute' => 'course_code',
                                        'label' => 'Course',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) {
                                            return (isset($data->courseCode->name)) ? $data->courseCode->name : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'parent_id',
                                        'label' => 'Parent Course Group ',
                                        'value' => function ($data) {
                                            return (isset($data->parent->name)) ? $data->courseCode->name.' - '. $data->parent->name : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'name',
                                        'label' => 'Name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) {
                                            return (isset($data->courseCode->name)) ? $data->courseCode->name.' - '. $data->name : '';
                                        }
                                    ],
                                    
                                    
                                    [
                                        'attribute' => 'is_active',
                                        'label' => 'Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->is_active) {
                                                return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['course-group/status', 'guid' => $model->guid])]);
                                            }
                                            else {
                                                return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['course-group/status', 'guid' => $model->guid])]);
                                            }
                                        },
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{update} {delete}',
                                        'buttons' => [
                                            'update' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-pencil"></i>', yii\helpers\Url::toRoute(['course-group/save', 'guid' => $model->guid]), [
                                                    'title' => Yii::t('yii', 'Update'),
                                                    'class' => 'update'
                                                ]);
                                            },
                                            'delete' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['course-group/delete', 'guid' => $model->guid]), [
                                                    'title' => Yii::t('yii', 'Delete'),
                                                    'class' => 'delete deleteRecord',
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
                        </div>
                    </div>
                </div> 
        
    </section>
</div>