<?php
   use yii\helpers\Html;
   use yii\grid\GridView;
   use \yii\helpers\Url;
   use common\models\OtpLogs;

   
   $this->title = 'Log Student Delete Manager';
   $noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
   $this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
   $this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
   $this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
   $courseCode = common\models\Course::getCourseDropdown();
    $streamCodes = common\models\Stream::getStreamDropdown();
    $blockCodes =  common\models\Block::getBlockDropdown();
   ?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
    <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>

        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                    <?= $this->render('partials/_search-form.php', [
                        'model' => $searchModel,
                        'streamCodes' => $streamCodes,
                        'blockCodes' => $blockCodes,
                        'courseCodes' => $courseCode,
                        ]) ?>
                </div>
                <div class="adm-c-tableGrid__container">
                    <div class="adm-c-tableGrid__box table-responsive">
                        <?php
                        $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class=''>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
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
                                    ['class' => 'yii\grid\SerialColumn'],
                                    
                                    [
                                        'attribute' => 'stream_code',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) use($streamCodes) {
                                            return isset( $streamCodes[$model->stream_code] ) ? $streamCodes[$model->stream_code] : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'block_code',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) use($blockCodes) {
                                            return isset( $blockCodes[$model->block_code] ) ? $blockCodes[$model->block_code] : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'course_code',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) use($courseCode) {
                                            return $courseCode[$data->course_code];
                                        },
                                    ],
                                    [
                                        'attribute' => 'name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'master_name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'email',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::emailMasking($model->email);
                                        },
                                    ],
                                    [
                                        'attribute' => 'mobile_no',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::mobileMasking($model->mobile_no);
                                        },
                                    ],
                                    [
                                        'attribute' => 'registration_date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::convertNetworkTimeZone($model->registration_date, 'd F Y', Yii::$app->timeZone, 'UTC');
                                        }
                                    ],
                                    [
                                        'attribute' => 'last_modified_date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return $model->last_modified_date ? \components\Helper::convertNetworkTimeZone($model->last_modified_date, 'd F Y', Yii::$app->timeZone, 'UTC') : "";
                                        }
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        
                                        'template' => '<div class="action-bars dropdown show">'
                                        . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a>'
                                        . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                        . '{view}'
                                        . '</ul>'
                                        . '</div>',
                                        'buttons' => [
                                            'view' => function ($url, $model, $key) {
                                                return '<li><a  class="dropdown-item" href="javascript:;"><i class="icon fa fa-eye"></i> View Details</a></li>';
                                            },
                                        ],
                                        'headerOptions' => [
                                            'class' => 'action__column border-bottom-0 pt-3 '
            
                                        ],
                                        'contentOptions' => [
                                            'class' => 'action__column border-bottom-0 pt-3'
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