<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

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
                                <div class="section-head res-just-end">
                                    <div class="section-head--title section-head--title-only">Examination Papers</div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--addButton">
                                        <?php if(Yii::$app->user->hasExaminerRole()):?>
                                            <a href="<?= yii\helpers\Url::toRoute(['modules/examiner/upload-secondary-exam']) ?>">Upload</a>
                                        <?php endif;?>
                                        </div>
                                        <div class="section-head__optionSets--dropdown cog-select">
                                            <select class="chzn-select moreActionPerform">
                                                <option value="">More Options</option>
                                                <?php if(Yii::$app->user->hasExaminerRole()):?>
                                                    <option value="delete-all">Delete All</option>
                                                <?php endif;?>
                                                <option value="download-all">Download All</option>
                                                <option value="verified-all">Mark As Verified</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table__structure__head second">
                                <div class="section-head">
                                    <div class="section-head--title">
                                        <div class="section-head--title--txt">Show</div>
                                        <div class="section-head--title--dropdown cog-select">
                                            <select class="chzn-select" name="ExaminationPaperSearch[pagesize]">
                                                <option value="10" <?= ($searchModel->pagesize == 10) ? 'selected="selected"' : '' ?>>10</option> 
                                                <option value="30" <?= ($searchModel->pagesize == 30) ? 'selected="selected"' : '' ?>>30</option>
                                                <option value="50" <?= ($searchModel->pagesize == 50 || empty($searchModel->pagesize)) ? 'selected="selected"' : '' ?>>50</option>
                                                <option value="100" <?= ($searchModel->pagesize == 100) ? 'selected="selected"' : '' ?>>100</option>
                                            </select>
                                        </div>
                                        <div class="section-head--title--txt section-head--title--res-hide480">entries</div>
                                    </div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--search">
                                            <div class="form-group">
                                                <input type="text" name="ExaminationPaperSearch[search]" placeholder="Search here..." />
                                                <button type="button" class="search-btn"><i class="fa fa-search"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                            Pjax::begin(['id' => 'examinerSubjectList']);
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'filterSelector' => "select[name='ExaminationPaperSearch[pagesize]'],input[name='ExaminationPaperSearch[search]']",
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
                                                'class' => 'yii\grid\CheckboxColumn',
                                                'name' => 'id',
                                                'checkboxOptions' => ['class' => 'checkboxMessages', 'label' => '<span></span>', 'labelOptions' => ['class' => 'custom-checkbox']],
                                                'header' => Html::checkBox('id_all', false, [
                                                    'class' => 'select-on-check-all',
                                                    'label' => '<span></span>',
                                                    'labelOptions' => ['class' => 'custom-checkbox']
                                                ]),
                                            ],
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
                                                        return Html::a("<span class='badge badge-danger'><span class='title'>Pending</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateExamPaper', 'title' => 'Pending', 'data-url' => yii\helpers\Url::toRoute(['modules/examiner/verify-paper', 'guid' => $model->guid])]);
                                                    }
                                                },
                                            ],
                                            [
                                                'header' => 'Download',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                   return '<a href="'.yii\helpers\Url::toRoute(['modules/examiner/download', 'guid' => $model->guid]).'" data-pjax=0><i class="fa fa-cloud-download"></i></a>';
                                                },
                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => '{delete}',
                                                'buttons' => [
                                                    'delete' => function ($url, $model, $key) {
                                                        return (Yii::$app->user->hasExaminerRole()) ? Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['modules/examiner/delete', 'guid' => $model->guid]), [
                                                                    'title' => Yii::t('yii', 'Delete'),
                                                                    'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
                                                                    'data-method' => 'post',
                                                                    'data-pjax' => '0',
                                                                    'class' => 'delete'
                                                        ]) : '';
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
                            <?php Pjax::end() ?>
                        </div>
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div> 