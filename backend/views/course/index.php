<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Dashboard / Masters / Course Manager / Index';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
?>
<?php

//echo '<pre>'; print_r($counters);die;
?>
<!-- Header Title -->
<div class="adm-c-pageHeader design1 cmt-15">
    <div class="adm-c-pageHeader__item">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb adm-c-pageHeader__breadcrumb">
                <li class="breadcrumb-item "><a href="javascript:void()"><?= $this->title ?></a></li>
            </ol>
        </nav>
    </div>
    <!-- Header title End -->
    <div class="adm-c-pageHeader__item ml-auto">
        <ul class="adm-c-pageHeader__action">
            <li class="adm-c-pageHeader__action-item">
              <a href="javascript:;" class="adm-c-pageHeader__action-item-link js-searchBreadcrumb">
                  <span class="adm-c-pageHeader__action-item-icon "></span>
                     <span class="adm-c-pageHeader__action-item-value">Search <i class="icon fa fa-angle-down"></i> </span>
              </a>
            </li>
             <li class="adm-c-pageHeader__action-item">
                <a href="" class="adm-c-pageHeader__action-item-link ">
                    <span class="adm-c-pageHeader__action-item-icon fa fa-plus"></span>
                    <span class="adm-c-pageHeader__action-item-value"> <a class="" href="<?= yii\helpers\Url::toRoute(['course/save']) ?>">New</a> </span>
                 </a>
             </li>
         </ul>
    </div>
</div>
<!-- Header Title End -->
<!-- Main container -->
<div class="adm-c-mainContainer">
<div class="adm-c-alert__customized">
      <?= $this->render('/layouts/partials/flash-message.php') ?>
   
</div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">  
            <div class="adm-c-tableGrid__wrapper__head">
                <div class="filters-wrapper adm-u-pad7_10">
                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                </div>
            
        <!-- <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex: none;">Search <i class="icon fa fa-angle-down"></i></div>
                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['course/save']) ?>"><i class="fa fa-plus"></i> New</a>
                                        </div>
                                    </div>
                                </div>
                                
        </div> -->
                    <div class="adm-c-tableGrid__container">
                        <div class="grid-view">
                            <div class="summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15">
                            <!-- <div class="grid__results-summary"><div class="summary">Showing <strong>1 - 5</strong> of <strong>5</strong> items.</div></div>    -->
                            <div class="grid__results-summary">
                            <div class="summary">
                                   <div class="summary">
                                      
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                        <div class="adm-c-tableGrid__box table-responsive withScroll ">
                        <div class="table">
                           
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='summary'>{summary}</div></div>\n<div class='table__bottom-section--pagination'>{pager}</div>\n<div class='adm-c-tableGrid__box table-responsive withScroll  $noDataClass'>{items}</div>",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                'columns' => [
                                    [
                                        'attribute' => 'code',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'maximum_subjects',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'part_admission_maximum_subjects',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'is_active',
                                        'label' => 'Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->is_active) {
                                                return Html::a("<span class='badge badge-success'><span class='title'>Active</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateStatus', 'title' => 'Active', 'data-url' => yii\helpers\Url::toRoute(['course/status', 'guid' => $model->guid])]);
                                            }
                                            else {
                                                return Html::a("<span class='badge badge-danger'><span class='title'>Inactive</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateStatus', 'title' => 'Inactive', 'data-url' => yii\helpers\Url::toRoute(['course/status', 'guid' => $model->guid])]);
                                            }
                                        },
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{update} {delete}',
                                        'buttons' => [
                                            'update' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-pencil"></i>', yii\helpers\Url::toRoute(['course/save', 'guid' => $model->guid]), [
                                                    'title' => Yii::t('yii', 'Update'),
                                                    'class' => 'update'
                                                ]);
                                            },
                                            'delete' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['course/delete', 'guid' => $model->guid]), [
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
                
        </div>
       </div>
</div>