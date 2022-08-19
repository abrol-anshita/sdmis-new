<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'On Demand Award Entry';
$url =  Url::toRoute(['/award-entry/save']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$actionUrl = 'award-entry/index';
$this->registerJs('AwardEntryController.addMarks()');
$this->registerJs('AwardEntryController.getSubjectCode()');
$this->registerJs('AwardEntryController.getSerialCode()');

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()){
$this->params['breadcrumbMenu'][] = ['label' => 'New', 'icon' => 'fa fa-plus', 'url' => $url];
}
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
                
                <?= $this->render('partials/_search-form.php', [
                    'model' => $searchModel, 
                    'url' => isset($searchUrl) ? $searchUrl : '',
                    'regionalCode' => $regionalCode
                ]) ?>
            </div>
                
            <div class="adm-c-tableGrid__container">
                <div class="table__structure table__structure-scrollable">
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
                                    'class' => 'yii\grid\SerialColumn',
                                    'contentOptions' => function($model) {
                                       return [
                                            //'class' => $model->course_code == \common\models\Course::SECONDARY ? 'course-secondary' : 'course-senior-secondary',
                                        ];
                                     }
                                ],

//                                            [
//                                                'attribute' => 'academic_year_code',
//                                                'label' => 'Academic Year', 
//                                                'filter' => false,
//                                                'sortLinkOptions' => ['class' => 'sort'],
//                                                'value' => function($model){
//                                                    return !empty($model->academicYearCode) ? $model->academicYearCode->name : '';
//                                                }
//                                                
//                                            ], 
//                                            [
//                                                'attribute' => 'block_code',
//                                                'label' => 'Block', 
//                                                'filter' => false,
//                                                'format' => 'raw', 
//                                                'sortLinkOptions' => ['class' => 'sort'],
//                                                'value' => function($model) {
//                                                 return !empty($model->blockCode) ? 'Stream '. $model->blockCode->stream_code. ' ' . $model->blockCode->name : '';
//                                                }
//                                            ],
                                [
                                    'attribute' => 'regional_code',
                                    'label' => 'Regional code',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model){
                                        return !empty($model->regionalCode) ? $model->regional_code.'-'.$model->regionalCode->name : '';
                                    }
                                ],
                                [
                                    'attribute' => 'subject_code',
                                    'label' => 'Subject',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return !empty($model->subjectCode) ? $model->subject_code.'-'.$model->subjectCode->name : ''    ;
                                    }
                                ],

                                // [
                                //     'attribute' => 'exam_date',
                                //     'label' => 'Exam Date',
                                //     'filter' => false,
                                //     'sortLinkOptions' => ['class' => 'sort'],
                                //     'value' => function ($model) {
                                //         return $model->exam_date;
                                //     }
                                // ],

                                [
                                    'attribute' => 'sheet_serial_no',
                                    'label' => 'Sheet serial No',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    
                                ],
                                [
                                    'attribute' => 'fictitious_rollno',
                                    'label' => 'Fictitious Roll No',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                   
                                ],
                                [
                                    'attribute' => 'marks',
                                    'label' => 'Theory Marks',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasVerifierRole()){
                                            return Html::textInput('marks', $model->marks, [
                                                'class' =>  'add_marks', 
                                                'guid' => $model->guid, 
                                                'id' => $model->guid.'mr',
                                                'prevMarks' => $model->marks
                                            ]);
                                        }
                                        return $model->marks;
                                    },
                                    'format' => 'raw',
                                ],
    //                             [
    //                                 'attribute' => 'practical_marks',
    //                                 'label' => 'Practical Marks',
    //                                 'filter' => false,
    //                                 'sortLinkOptions' => ['class' => 'sort'],
    //                                 'value' => function ($model) {
    //                                     if(Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasVerifierRole()){
    //                                         return Html::textInput('practical_marks', $model->practical_marks, ['class' =>  'add_marks', 'guid' => $model->guid, 'id' => $model->guid.'pr']);
    //                                     }
    //                                     return $model->practical_marks;
    //                                 },
    //                                 'format' => 'raw',
    //                             ],
                    
    //                             [
    //                                 'header' => 'Action',
    //                                 'class' => 'yii\grid\ActionColumn',
    // //                                                'visibleButtons'=>[
    // //                                                    'view' => !Yii::$app->user->hasAccountantRole(),
    // //                                                    'delete' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
    // //                                                    'hall-ticket' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()),
    // //                                                    'id-card' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole(),
    // //                                                    'print' => Yii::$app->user->hasSuperAdminRole() || Yii::$app->user->hasAdminRole() ||
    // //                                                                Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasNepiaMakerRole() || Yii::$app->user->hasOnDemandCheckerRole(),
    // //                                                    'transaction' => Yii::$app->user->hasAccountantRole(),
    // //                                                    'login' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
    // //                                                    'processPayment' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole()),
    // //                                                    'processReference' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasMakerRole() ||  Yii::$app->user->hasOnDemandMakerRole()),
    // //                                                     'result_entry' => (Yii::$app->user->hasAdminRole() ||Yii::$app->user->hasStudyCenterRole()) ,
    // //                                                ],
    //                                 'template' => '<div class="dropdown scrolling__element--dropdown">'
    //                                 . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>'
    //                                 . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
    //                                 . '{view}{bookStatus}{hall-ticket}{id-card}{transaction}{print}{login}{processPayment}{processReference}{delete}{result_entry}'
    //                                 . '</ul>'
    //                                 . '</div>',
    //                                 'buttons' => [
    //                                     'view' => function  ($url, $model, $key) use($actionUrl) {
    //                                         return '<li  id = "'. $model->id .'" ><input type="text" class="add_marks"></li>';
    //                                     },
    //                                 ],
    //                                 'headerOptions' => [
    //                                     'width' => '15%',
    //                                     'class' => 'scrolling__element head'
    //                                 ],
    //                                 'contentOptions' => [
    //                                     'class' => 'scrolling__element no-padding'
    //                                 ]
    //                             ],
                            ],
                        ]);

                        $gridView->end();
                    ?>
                </div>
            </div>   
        </div>
    </section>
</div>
