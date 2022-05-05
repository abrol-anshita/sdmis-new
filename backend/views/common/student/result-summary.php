<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\Student;
use common\models\StudentResult;
use yii\bootstrap\ActiveForm;

$studyCenterIsNodal = (isset($isNodal)) ? true : false;
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$queryString = '';
if(!empty(\Yii::$app->request->queryParams)) {
    $queryString = '?'.http_build_query(\Yii::$app->request->queryParams);
}




$this->registerJs('CommonStudentController.listing();');
$this->registerJs('ObeResultController.createUpdate();');
?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
</div>
        <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
                <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_result-search-form.php', ['model' => $searchModel, 'url' => isset($searchUrl) ? $searchUrl : '']) ?>
                   
                <!-- <div class="section-head">
                        <div class="section-head--title"><?= $title ?></div>
                        <div class="section-head__optionSets">
                            <div class="section-head__optionSets--filter"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                            
                        </div>
                    </div>
                  -->
                </div>
                <?php
                $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                            'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                            'emptyTextOptions' => ['class' => 'empty text-center'],
                            'pager' => [
                                'prevPageLabel' => 'Previous',
                                'nextPageLabel' => 'Next',
                                'firstPageLabel' => '<<',
                                'lastPageLabel' => '>>',
                            ],
                          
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
                                    'value' => function($model) use($actionUrl){
                                     return '<a href="'.(isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ).'" class="link-blue">'.strtoupper($model->name).'</a>'; 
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
//                                 [
//                                    'attribute' => 'is_result',
//                                     'label' => 'Result',
//                                    'filter' => false,
//                                    'sortLinkOptions' => ['class' => 'sort'],
//                                    'value' => function ($model) {
//                                        return StudentResult::getResultDropDown()[$model->is_result];
//                                    },
//                                ],            
                             
                                [
                                    'attribute' => 'result_details',
                                    'filter' => false,
                                    'format' => 'raw',
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($model) {
                                        return Html::a("<span class='badge badge-info'><span class='title'>Details</span></span>", [yii\helpers\Url::toRoute(['result-details', 'guid' => $model->guid])], ['class' => 'FeeDetail', 'title' => 'View Detail', 'target' => '_blank']);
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
<?php
    $form = ActiveForm::begin([
        'id' => 'indexForm',
        'action' => ['/student/download-address'],
        'options' => [
            'autocomplete' => 'off'
        ],
    ]);
?>
<?= Html::hiddenInput('studentIds', '', ['id' => 'selectedStudents'])?>
<?php ActiveForm::end(); ?>