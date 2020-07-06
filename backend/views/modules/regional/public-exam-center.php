<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Public Exam Centre Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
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
                                    </div>
                                </div>
                                <?php if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()): ?>
                                <?= $this->render('partials/_search-form-public-exam-center.php', ['model' => $searchModel]) ?>
                                <?php endif;?>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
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
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>