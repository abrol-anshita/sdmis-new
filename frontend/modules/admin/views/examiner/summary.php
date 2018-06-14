<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Examination Paper Summary';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$this->registerJs('ExaminerController.summary()');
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
                                   <div class="section-head--title">Summary</div>
                                   <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter">Advance Search <i class="icon fa fa-angle-down"></i></div>
                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['examiner/upload-secondary-exam']) ?>"><i class="fa fa-plus"></i> Upload</a>
                                        </div>
                                    </div>
                                </div>
                                <?php //$this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'filterSelector' => "input[name='ExamCenterSearch[search]']",
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                        ],
                                        'columns' => [
                                            [
                                                'attribute' => 'date',
                                                'value' => function ($model) {
                                                    return date('d F Y', strtotime($model->date));
                                                },
                                            ],
                                            [
                                                'attribute' => 'course_code',
                                                'header' => 'Course',
                                                'value' => function ($model) {
                                                    return $model->courseCode->name;
                                                },
                                            ],
                                            [
                                                'attribute' => 'subject_code',
                                                'header' => 'Subject',
                                                'value' => function ($model) {
                                                    return $model->subjectCode->name;
                                                },
                                            ],
                                            [
                                                'attribute' => 'is_verified',
                                                'header' => 'Status',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if ($model->is_verified) {
                                                        return Html::a("<span class='badge badge-success'><span class='title'>Verified</span></span>", "javascript:;", ['title' => 'Verified']);
                                                    }
                                                    else {
                                                        return Html::a("<span class='badge badge-danger'><span class='title'>Pending</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateExamPaper', 'title' => 'Pending', 'data-url' => yii\helpers\Url::toRoute(['examiner/verify-paper', 'guid' => $model->guid])]);
                                                    }
                                                },
                                            ],
                                            [
                                                'header' => 'Download',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                   return '<a href="'.yii\helpers\Url::toRoute(['examiner/download', 'guid' => $model->guid]).'"><i class="fa fa-cloud-download"></i></a>';
                                                },
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => '{delete}',
                                                'buttons' => [
                                                    'delete' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['examiner/delete', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'Delete'),
                                                                    'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
                                                                    'data-method' => 'post',
                                                                    'data-pjax' => '0',
                                                                    'class' => 'delete'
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
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>