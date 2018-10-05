<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use common\models\StudentExamAttendance;

$this->title = 'Public Exam Sub Centers';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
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

                            <?php
                            print Html::beginForm([yii\helpers\Url::toRoute(['exam/attendance/marked'])], 'POST');
                            Pjax::begin(['id' => 'examAttendanceList']);
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table-responsive scrolling noFix $noDataClass'>{items}</div>\n<div class='table__bottom-section'>{summary}\n<div class='table__bottom-section--pagination'>{pager}  </div></div>",
                                        'dataProvider' => $dataProvider,
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                        ],
                                        'columns' => [
                                            [
                                                'attribute' => 'code',
                                                'header' => 'Sub Center Code',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                            ],
                                            
                                            [
                                                'attribute' => 'created_by',
                                                'header' => 'Added By',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return $model->createdBy->username;
                                                }
                                            ],
                                            [
                                                'attribute' => 'created_on',
                                                'header' => 'Added On',
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model){
                                                    return !empty($model->created_on) ? $model->created_on : '--';
                                                }
                                            ],
                                        ],
                            ]);

                            $gridView->end();
                            ?>
                            <?php
                            Pjax::end();
                            echo Html::endForm();
                            ?>

                        </div>
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>