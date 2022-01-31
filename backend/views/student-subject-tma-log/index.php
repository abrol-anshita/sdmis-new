<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;

$this->title = 'TMA Upload By Student Activity';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

Yii::$app->session->set('backUrl', Url::current([], TRUE));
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
                                    <div class="section-head--title"><?= $this->title ?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex: none;">Search <i class="icon fa fa-angle-down"></i></div>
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
                                        'attribute' => 'student_id',
                                        'filter' => false,
                                        'label' => 'Student Name',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return (!empty($model->student_id)) ? $model->student->name : ''; 
                                        }
                                    ],
                                    [
                                        'attribute' => 'subject_code',
                                        'filter' => false,
                                        'label' => 'Subject Code',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return (!empty($model->subject_code)) ?  $model->subject_code.'-'.$model->subjectCode->name : ''; 
                                        }
                                    ],
                                    [
                                        'attribute' => 'media_id',
                                        'label' => 'TMA File',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->media_id && !empty($model->media)) {
                                                return Html::a('<i class="fa fa-file-pdf-o"></i>', yii\helpers\Url::toRoute(['/student/tma-marks', 'studentId' => $model->student_id, 'subjectCode' => $model->subject_code]),['class' => 'media', 'title' => $model->media->filename, 
                                                ]);
                                                // return Html::a("<span class='fa fa-file-pdf-o'><span class='title'></span>", Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path), ['class' => 'media', 'title' => $model->media->filename, 'data-fancybox' => '']);
                                            }
                                        },
                                    ],
                                    [
                                        'attribute' => 'media_id',
                                        'label' => 'Filename', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return (!empty($model->media_id)) ?  $model->media->filename : '-'; 
                                            return $model->media->filename;
                                        }
                                        
                                    ],
                                    [
                                        'attribute' => 'status',
                                        'label' => 'Status',
                                        'format' => 'raw',
                                        // 'filter' => false,
                                        // 'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            
                                            if ($model->status  == common\models\StudentSubjectTmaLog::TMA_UPLOAD) {
                                                return '<div class="check-status green__color ">Uploaded By Student</div>';
                                            }
    
                                        return '-';
                                        },
                                    ],
                                    [
                                        'attribute' => 'created_on',
                                        'filter' => false,
                                        'label' => 'Date',
                                        'value' => function($model){
                                            return date('d-m-Y H:i:s', $model->created_on); 
                                        }
                                    ],
                                    [
                                        'attribute' => 'device_type',
                                        'filter' => false,
                                        'label' => 'Device Type',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->device_type; 
                                        }
                                    ],
                                    [
                                        'attribute' => 'ip_address',
                                        'filter' => false,
                                        'label' => 'Ip Address',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->ip_address; 
                                        }
                                    ],
                                    [
                                        'attribute' => 'useragent',
                                        'filter' => false,
                                        'label' => 'Useragent',
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function($model){
                                            return $model->useragent; 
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