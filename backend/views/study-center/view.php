<?php

use yii\grid\GridView;
use common\models\StudyCenterLog;
use yii\helpers\Url;
$this->title = 'View Details';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Study Center', 'url' => Url::toRoute(['study-center/view'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
   <!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
    <div class="adm-c-mainContainer">
        <div class="adm-c-alert__customized">
            <?= $this->render('/layouts/partials/flash-message.php') ?>
        </div>
        
            <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
                <div class="adm-c-tableGrid__wrapper">  
                    <div class="adm-c-tableGrid__wrapper__head">
                        <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
                            <a class="btn btn-info pull-right small text-white" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
                        <?php endif; ?>
                    </div>
                <div class="adm-c-tableGrid__container">
                    <div class="adm-c-tableGrid__box table-responsive">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head"></div>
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
                                        'class' => 'yii\grid\SerialColumn',
                                    ],
                                    [
                                        'attribute' => 'study_center_id',
                                        'filter' => false,
                                        'label' => 'Code',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->studyCenter->code; 
                                        }
                                    ],
                                    [
                                        'attribute' => 'study_center_id',
                                        'filter' => false,
                                        'label' => 'Name',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->studyCenter->name; 
                                        }
                                    ],
                                    [
                                        'attribute' => 'status',
                                        'filter' => false,
                                        'format' => 'raw',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->status === StudyCenterLog::STATUS_ACTIVE) {
                                                 return '<div class="check-status green__color">Active</div>';
                                             }
                                             elseif ($model->status === StudyCenterLog::STATUS_INACTIVE) {
                                                 return '<div class="check-status red__color">Inactive</div>';
                                             }
                                             elseif ($model->status === StudyCenterLog::STATUS_DISACCREDIATED) {
                                                 return '<div class="check-status red__color">Disaccrediated</div>';
                                             }
                                             return '-';
                                         },
                                    ],
                                    [
                                        'attribute' => 'user_by',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->createdBy->username; 
                                        }
                                    ],
                                    [
                                        'attribute' => 'user_by',
                                        'filter' => false,
                                        'label' => 'Role',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->createdBy->role->name; 
                                        }
                                    ],
                                    [
                                        'attribute' => 'created_on',
                                        'filter' => false,
                                        'label' => 'Date',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return date('d-m-Y H:i:s', $model->created_on); 
                                        }
                                    ],
                                ],
                            ]);
                            $gridView->end();
                            ?>
                        </div>
                    </div>   
                </div>
            
            <div class="adm-c-mainContainer">
                <div class="adm-c-alert__customized">
                    <?= $this->render('partials/_transaction-details', ['model' => $model]) ?>
                </div>
            </div>
        </section>
        </div>
   