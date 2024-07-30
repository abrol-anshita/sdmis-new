<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
$this->title = 'Public Exam Centre Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Public Exam', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()){
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
}
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                    <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
                                <?= $this->render('partials/_search-form-public-exam-center.php', ['model' => $searchModel]) ?>
                                <?php endif;?>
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
                                        'attribute' => 'regional_code',
                                        'label' => 'Regional Code',
                                        'filter' => false,
                                        'visible' => (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()),
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return $model->regionalCode->name.'('.$model->regional_code.')';
                                        },
                                    ],
                                    [
                                        'attribute' => 'name',
                                        'label' => 'Public Exam Centre',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return $model->code.'-'.$model->name;
                                        },
                                    ],
                                    [
                                        'attribute' => 'mobile',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::mobileMasking($model->mobile);
                                        }
                                    ],
                                    [
                                        'attribute' => 'email',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::emailMasking($model->email);
                                        }
                                    ],
                                    [
                                        'attribute' => 'id',
                                        'label' => 'No. of Sub Centre',
                                        'filter' => false,
                                        'value' => function ($model) {
                                            return common\models\PublicSubExamCenter::getCountByPublicExamCenterId($model->id);
                                        },
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{attendance}',
                                        'buttons' => [
                                            'attendance' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-file-pdf-o"></i>', yii\helpers\Url::toRoute(['modules/regional/sub-exam-center', 'guid' => $model->guid]), [
                                                    'title' => Yii::t('yii', 'Attendance'),
                                                    'class' => 'update'
                                                ]);
                                            }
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