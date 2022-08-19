<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
$this->title = 'Message Log';
$url =  Url::toRoute(['/student-connection/save']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard ', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>

<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
<div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
               
               <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>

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
                                'layout' => "<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                'columns' => [
                                    [
                                        'attribute' => 'student_id',
                                        'label' =>  'Student Name',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return isset($model->student->name) ? $model->student->name : '';
                                        }
                                    ],
                                    [
                                    'attribute' => 'type',
                                    'label' =>  'Type',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return isset($model->messageLog->type) ? $model->messageLog->type : '';
                                    }
                                    ],
                                    
                                    [
                                    'attribute' => 'subject',
                                    'label' =>  'Subject',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return isset($model->messageLog->subject) ? $model->messageLog->subject : '';
                                    }
                                    ],
                                    [
                                        'attribute' => 'message_log_id',
                                        'label' => 'Message',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return isset($model->messageLog->message) ? $model->messageLog->message : '';
                                        }
                                    ],
                                    [
                                    'attribute' => 'created_on',
                                    'label' => 'Sent On',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return \components\Helper::convertNetworkTimeZone($model->messageLog->created_on, 'd F Y', Yii::$app->timeZone, 'UTC');
                                    }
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