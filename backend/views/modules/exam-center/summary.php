    <?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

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

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['modules/exam-center/summary'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <section class="widget__wrapper">
        <div class="table__structure table__structure-scrollable">
            <div class="table__structure__head">
                <div class="section-head res-just-end">
                    <div class="section-head--title section-head--title-only">Examination Papers</div>
                    <div class="section-head__optionSets">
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
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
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
                    'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                    'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                    'filterSelector' => "select[name='ExamOnDemandSearch[course_code]'], select[name='ExamOnDemandSearch[subject_code]']",
                    'emptyTextOptions' => ['class' => 'empty text-center'],
                    'pager' => [
                        'prevPageLabel' => 'Previous',
                        'nextPageLabel' => 'Next',
                        'linkOptions' => ['class' => 'page-link'],
                        'linkContainerOptions' => ['class' => 'page-item']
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
                </div>
            </div>
        </section>
        </div> 
    </div>     
</section>