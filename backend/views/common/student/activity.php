<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Student Activity';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Student Manager', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>

<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>


<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_search-activity-form.php', ['model' => $searchModel]) ?>
            </div>
            <div class="adm-c-tableGrid__container">
                <div class="table__structure">
                    <div class="table__structure__head"></div>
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
                                            return '<div class="badge badge-success">Approved</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_VERIFIED) {
                                            return '<div class="badge badge-success">Verified</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_REJECTED) {
                                            return '<div class="badge badge-danger">Rejected</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_PENDING) {
                                            return '<div class="badge badge-warning">Pending</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_DOC_REQUIRED) {
                                            return '<div class="badge badge-danger">Doc Required</div>';
                                        }
                                        elseif ($model->application_status === common\models\Student::APPLICATION_STATUS_PROVISIONAL_APPROVED) {
                                            return '<div class="badge badge-success">Provisional Approved</div>';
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
                                    return (!empty($model->userBy) && !empty($model->userBy->role) && !empty($model->userBy->role->name)) ? $model->userBy->role->name : ''; 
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
            </div> 
        </div>
    </section>
</div>