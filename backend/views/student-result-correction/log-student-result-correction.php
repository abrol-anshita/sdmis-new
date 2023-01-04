<?php

use yii\grid\GridView;

$this->title = 'Student Activity';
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
<!--                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex: none;">Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>-->
                                </div>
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
                                            if ($model->application_status === common\models\StudentEservice::STATUS_APPROVED) {
                                                 return '<div class="check-status green__color">Approved</div>';
                                             }
                                             elseif ($model->application_status === common\models\StudentEservice::STATUS_VERIFIED) {
                                                 return '<div class="check-status orange__color">Verified</div>';
                                             }
                                            elseif ($model->application_status === common\models\StudentEservice::STATUS_REVERIFIED) {
                                                 return '<div class="check-status orange__color">Re-Verified</div>';
                                            }
                                            elseif ($model->application_status === common\models\StudentEservice::STATUS_FINALVERIFIED) {
                                               return '<div class="check-status orange__color">Final Verified</div>';
                                            }
                                             elseif ($model->application_status === common\models\StudentEservice::STATUS_REJECTED) {
                                                 return '<div class="check-status red__color">Rejected</div>';
                                             }
                                             elseif ($model->application_status === common\models\StudentEservice::IS_NOT_PROCESS) {
                                                 return '<div class="check-status red__color">Pending</div>';
                                             }

                                             return '-';
                                         },
                                    ],
                                    [
                                        'attribute' => 'comments',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                    ],             
                                    [
                                        'attribute' => 'user_by',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
//                                            if ($model->application_status === common\models\StudentEservice::STATUS_APPROVED) {
//                                                 return 'esapprover_director_sss';
//                                             }else{
                                            return $model->userBy->username; 
//                                        }
                                        }
                                    ],
                                    [
                                        'attribute' => 'user_by',
                                        'filter' => false,
                                        'label' => 'Role',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
//                                            if ($model->application_status === common\models\StudentEservice::STATUS_APPROVED) {
//                                                 return 'Director SSS';
//                                             }else{
                                                 return $model->userBy->role->name; 
//                                             }
                                            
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
    </section>
</div>