<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\Student;

$studyCenterIsNodal = (isset($isNodal)) ? true : false;
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$queryString = '';
if(!empty(\Yii::$app->request->queryParams)) {
    $queryString = '?'.http_build_query(\Yii::$app->request->queryParams);
}

$actionDropdown = '';
if (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasOnDemandMakerRole()) {

    $role = Yii::$app->user->hasOnDemandMakerRole() ? 'maker' : '';

    $actionDropdown = "<div class='cog-select'>"
            . "<select class='chzn-select selectAction' data-role='$role'>"
//            . "<option value=''>Select Action</option>"
            . "<option value='shift'>Shift Students</option>"
            . "</select>"
            . "</div>"
            . "<a href='javascript:;' class='button small grey triggerAction'>Update</a>";
}

$this->registerJs('StudyCenterController.listing();');
?>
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
                        <div class="section-head--title"><?= "Shift Students" ?></div>
                        <div class="section-head__optionSets">
                            <div class="section-head__optionSets--filter"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                        </div>
                    </div>
                    <?= $this->render('partials/_shift_search-form.php', ['model' => $searchModel, 'url' => isset($searchUrl) ? $searchUrl : '']) ?>
                </div>
                <?php
                $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                            'layout' => "<div class='table--additionalOptions'><div class='select-section'>$actionDropdown</div></div><div class='table__bottom-section table__bottom-section--border-bottom'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>\n<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                            'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                            'emptyTextOptions' => ['class' => 'empty text-center'],
                            'pager' => [
                                'prevPageLabel' => 'Previous',
                                'nextPageLabel' => 'Next',
                                'firstPageLabel' => '<<',
                                'lastPageLabel' => '>>',
                            ],
                            'rowOptions' => function ($model) {
                    
//                                if($model->block_code == common\models\Block::STREAM_1BLOCK_1_CODE
//                                        && ! \common\models\StudentStudyCenter::findByStudentId($model->id, ['existOnly' => TRUE])) {
//                                    return ['class' => 'bg__grey'];
//                                }
                                
                            },
                            'columns' => [
                                [
                                    'class' => 'yii\grid\SerialColumn',
                                    'contentOptions' => function($model) {
                                       return [
                                            'class' => $model->course_code == common\models\Course::SECONDARY ? 'course-secondary' : 'course-senior-secondary',
                                        ];
                                     }
                                ],
                                [
                                    'class' => 'yii\grid\CheckboxColumn',
                                    'name' => 'id',
                                    'checkboxOptions' => ['class' => 'checkboxMessages', 'label' => '<span></span>', 'labelOptions' => ['class' => 'custom-checkbox']],
                                    'visible' => (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasMakerRole()),
                                    'header' => Html::checkBox('id_all', false, [
                                        'class' => 'select-on-check-all',
                                        'label' => '<span></span>',
                                        'labelOptions' => ['class' => 'custom-checkbox']
                                    ]),
                                ],
                                [
                                    'attribute' => 'application_status',
                                    'label' => 'Adm. Status',
                                    'format' => 'raw',
                                    'filter' => false,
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
                                        elseif ($model->application_status === common\models\Student::APPLICATION_PERMANENTLY_REJECTED) {
                                            return '<div class="check-status red__color">Permanently Rejected</div>';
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
                                    'attribute' => 'created_on',
                                    'label' => 'Date',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return \components\Helper::convertNetworkTimeZone($model->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC');
                                    }
                                ],
                                [
                                    'attribute' => 'reference_no',
                                    'label' => 'Reference No',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'attribute' => 'name',
                                    'filter' => false,
                                    'format' => 'raw', 
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    
                                    
                                ],
                                [
                                    'attribute' => 'stream_code',
                                    'label' => 'Stream',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return (isset($model->streamCode->name)) ? $model->streamCode->name : '';
                                    }
                                ],
                                [
                                    'attribute' => 'course_code',
                                    'label' => 'Course',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return isset($model->courseCode->name) ? $model->courseCode->name : '';
                                    }
                                ],
                                        
                                [
                                    'attribute' => 'state_code',
                                    'label' => 'State',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return  isset($model->stateCode->name) ? $model->stateCode->name : '';
                                    }
                                ],
                                
                                [
                                    'attribute' => 'medium_code',
                                    'label' => 'Medium',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return isset($model->mediumCode->name) ? $model->mediumCode->name: '';
                                    }
                                ],
                                [
                                    'attribute' => 'enrollment_no',
                                    'label' => 'Enrollment',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'attribute' => 'email',
                                    'filter' => false,
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                       return \components\Helper::emailMasking($model->email);
                                    },
                                ],
                                [
                                    'attribute' => 'mobile_no',
                                    'filter' => false,
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return $model->mobile_no;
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
