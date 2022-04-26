<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Dashboard / Masters / Course / Index';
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
                                  <span class="adm-c-pageHeader__action-item-icon fa fa-search"></span>
                                <span class="adm-c-pageHeader__action-item-value">Search</span>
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
                                                return Html::a('<i class="fa fa-pen"></i>', yii\helpers\Url::toRoute(['course/save', 'guid' => $model->guid]), [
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