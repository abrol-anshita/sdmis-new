<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Exam Center Paper';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$showDownload = FALSE;
$showPassword = FALSE;
$networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i', Yii::$app->timeZone, 'UTC');
if ($networkCurrentTime >= Yii::$app->params['paper.downloading.time']) {
    $showDownload = TRUE;
}

if ($examCentreCode == 10000 && $networkCurrentTime >= Yii::$app->params['hq.paper.downloading.time']) {
    $showPassword = TRUE;
}

if ($examCentreCode != 10000 && $networkCurrentTime >= Yii::$app->params['other.paper.downloading.time']) {
    $showPassword = TRUE;
}

$this->registerJs('ExamCenterController.moreActionPerform()');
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
                                        <div class="section-head__optionSets--filter"><i class="fa fa-search right-margin icon"></i>Search</div>
                                        <div class="section-head__optionSets--dropdown cog-select">
                                            <select class="chzn-select moreActionPerform">
                                                <option value="">More Options</option>
                                                <?php if($showDownload): ?>
                                                    <option value="download-all">Download All</option>
                                                <?php endif; ?>
                                            </select>
                                        </div>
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
                                'layout' => "<div class='table-responsive scrolling $noDataClass noFix'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                'filterSelector' => "select[name='ExamOnDemandSearch[course_code]'], select[name='ExamOnDemandSearch[subject_code]']",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                'columns' => [
                                    [
                                        'class' => 'yii\grid\CheckboxColumn',
                                        'name' => 'id',
                                        'checkboxOptions' => function($model, $key, $index, $widget) {
                                            return ['class' => 'checkboxMessages', 'value' => $model->subject_code, 'label' => '<span></span>', 'labelOptions' => ['class' => 'custom-checkbox']];
                                        },
                                        'header' => Html::checkBox('id_all', false, [
                                            'class' => 'select-on-check-all',
                                            'label' => '<span></span>',
                                            'labelOptions' => ['class' => 'custom-checkbox']
                                        ]),
                                    ],
                                    [
                                        'attribute' => 'confirm_date',
                                        'label' => 'Date',
                                        'value' => function ($data) {
                                            return date('d F Y', strtotime($data->confirm_date));
                                        }
                                    ],
                                    [
                                        'attribute' => 'subject',
                                        'label' => 'Subject',
                                        'value' => function ($data) {
                                            return $data->subjectCode->name . '-' . $data->subject_code;
                                        }
                                    ],
                                    [
                                        'label' => 'Total Students',
                                        'value' => function ($data) {
                                            return $data->totalStudent;
                                        }
                                    ],
                                    [
                                        'header' => 'Password for Qp',
                                        'visible' => $showPassword,
                                        'value' => function ($data) {
                                            return 
                                        base64_decode($data->hash_password);
                                        },
                                    ],
                                    [
                                        'header' => 'Download',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'visible' => $showDownload,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return '<a href="' . yii\helpers\Url::toRoute(['modules/exam-center/download', 'subjectCode' => $model->subject_code]) . '"><i class="fa fa-cloud-download"></i></a>';
                                        },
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