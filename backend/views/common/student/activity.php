<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Student Activity';
$url =  Url::toRoute(['']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Student Manager', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];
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
                    <?= $this->render('partials/_search-activity-form.php', ['model' => $searchModel]) ?>
               
              
                    <section class="adm-c-tableGrid__container">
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
                                        'filter' => false,
                                        'label' => 'Name',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->student->name; 
                                        }
                                    ],
                                    [
                                        'attribute' => 'student_id',
                                        'filter' => false,
                                        'label' => 'Reference No',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->student->reference_no; 
                                        }
                                    ],
                                    [
                                        'attribute' => 'student_id',
                                        'filter' => false,
                                        'label' => 'Enrollment No',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->student->enrollment_no; 
                                        }
                                    ],
                                    [
                                        'attribute' => 'application_status',
                                        'filter' => false,
                                        'format' => 'raw',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->application_status === common\models\Student::APPLICATION_STATUS_APPROVED) {
                                                 return '<div class="check-status green__color">Approved</div>';
                                             }
                                             elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_VERIFIED) {
                                                 return '<div class="check-status orange__color">Verified</div>';
                                             }
                                             elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_REJECTED) {
                                                 return '<div class="check-status red__color">Rejected</div>';
                                             }
                                             elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_PENDING) {
                                                 return '<div class="check-status red__color">Pending</div>';
                                             }
                                             elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_DOC_REQUIRED) {
                                                 return '<div class="check-status red__color">Doc Required</div>';
                                             }
                                             elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED) {
                                                 return '<div class="check-status green__color">Provisional Approved</div>';
                                             }

                                             return '-';
                                         },
                                    ],
                                    [
                                        'attribute' => 'user_by',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return !empty($model->userBy) ? $model->userBy->username : ''; 
                                        }
                                    ],
                                    [
                                        'attribute' => 'user_by',
                                        'filter' => false,
                                        'label' => 'Role',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return !empty($model->userBy) ? $model->userBy->role->name : ''; 
                                        }
                                    ],
                                    [
                                        'attribute' => 'device_type',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],
                                    [
                                        'attribute' => 'ip_address',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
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
                    </section>
                </div> 
            </div>
        </div>
        </div>
</div>