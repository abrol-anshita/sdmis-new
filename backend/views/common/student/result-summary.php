<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\Student;
use common\models\StudentResult;
use yii\bootstrap\ActiveForm;

$this->title = ' Student Result Manager';

$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Student', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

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

<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>


<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_result-search-form.php', ['model' => $searchModel, 'url' => isset($searchUrl) ? $searchUrl : '']) ?>
            </div>
            <div class="adm-c-tableGrid__container">
                <div class="table__structure table__structure-scrollable">
                    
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
            </div> 
        </div>
    </section>
</div>