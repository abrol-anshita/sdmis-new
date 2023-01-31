<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\StudentResultCorrection;

$typeArr = \common\models\ResultCorrection::getList();
$params['selectCols'] = array('id', 'guid');
Yii::$app->session->set('summaryUrl', Url::current([], TRUE));
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$actionDropdown = '';
$role = '';
$actionDropdown = "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2'><div class='form-grider cop-form design1 mb-0'><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48 '>"
. "<select class='chzn-select selectAction' data-role='$role'>"
. "<option value='sendMessage'>Send Message</option>"
. "<option value='sendEmail'>Send Email</option>"
. "</select>"
. "</div></div></div>"
. "<div class='filters-wrapper__action mb-0'><div class='adm-c-button ml-5'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1 triggerAction'>Apply</a></div></div></div>";

$this->registerJs('StudentResultCorrectionController.callStudent();');
$this->registerJs('StudentResultCorrectionController.bulkApprove();');
$this->title = 'Student Result Correction Manager';

$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard ', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
//$mappedCode = $searchModel->mapped_code;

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
                    <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                </div>
                <div class="adm-c-tableGrid__container adm-c-tableGrid__container--scrolling">
                    <div class="table__structure table__structure-scrollable">
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "<div class='table--additionalOptions'><div class='select-section'>$actionDropdown</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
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
                                    ],
                                    [
                                        'class' => 'yii\grid\CheckboxColumn',
                                        'name' => 'id',
                                        'checkboxOptions' => ['class' => 'checkboxMessages', 'label' => '<span></span>', 'labelOptions' => ['class' => 'custom-checkbox']],
                                        'header' => Html::checkBox('id_all', false, [
                                            'class' => 'select-on-check-all',
                                            'label' => '<span></span>',
                                            'labelOptions' => ['class' => 'custom-checkbox']
                                        ]),
                                    ], 
                                    [
                                        'attribute' => 'result_correction_id',
                                        'label' => 'Result Correction', 
                                        'format' => 'html',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) use($typeArr) {
                                            return isset($typeArr[$data->result_correction_id]) ? $typeArr[$data->result_correction_id] : $data->result_correction_id;
                                        },
                                    ],
                                    [
                                        'attribute' => 'subject_code',
                                        'label' => 'Subject Code', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return $model->subject_code.'-'.$model->subjectCode->name;
                                        }
                                    ],             
                                    [
                                        'attribute' => 'academic_year_code',
                                        'label' => 'Academic Year', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return (isset($model->student->academic_year_code)) ? $model->student->academic_year_code : '';
                                        }
                                    ], 
                                    [
                                        'attribute' => 'course_code',
                                        'label' => 'Course Code', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return (isset($model->student->courseCode->name)) ? $model->student->courseCode->name : '';
                                        }
                                    ],
                                    [
                                    'attribute' => 'name',
                                    'label' => 'Student Name', 
                                    'filter' => false,
                                    'format' => 'raw', 
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function($model) use($actionUrl){
                                       
                                     return '<a href="'.(isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ).'" class="link-blue">'.strtoupper( $model->student->name ).'</a>'; 
                                    }
                                    ],
                                    
                                    [
                                        'attribute' => 'reference_no',
                                        'label' => 'Reference No', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return (isset($model->student->reference_no)) ? $model->student->reference_no : '';
                                        }
                                    ], 
                                    [
                                        'attribute' => 'enrollment_no',
                                        'label' => 'Enrollment No', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return (isset($model->student->enrollment_no)) ? $model->student->enrollment_no : '';
                                        }
                                    ], 
                                    ['attribute' => 'request_id','sortLinkOptions' => ['class' => 'sort'],],
                                        [
                                        'attribute' => 'status',
                                        'label' => 'Request Status',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                           if ($model->status === common\models\StudentResultCorrection::STATUS_VERIFIED) {
                                                return '<div class="check-status green__color">Verified</div>';
                                            }
                                            else if($model->status === common\models\StudentResultCorrection::IS_FORWARD){
                                                return '<div class="check-status green__color">Forward TO SE</div>';
                                            }
                                            else if($model->status === common\models\StudentResultCorrection::IS_NOT_PROCESS){
                                                return '<div class="check-status green__color">Pending</div>';
                                            }
                                            else if($model->status === common\models\StudentResultCorrection::STATUS_VERIFIED_BY_SE){
                                                return '<div class="check-status green__color">Verified by SE</div>';
                                            }              
                                            else if($model->status === common\models\StudentResultCorrection::STATUS_ASSIGNED){
                                                return '<div class="check-status green__color">Assigned</div>';
                                            }
                                            else if($model->status === common\models\StudentResultCorrection::STATUS_REJECTED){
                                                return '<div class="check-status red__color">Rejected</div>';
                                            }
                                            else if($model->status === common\models\StudentResultCorrection::DOC_REQUIRED){
                                                return '<div class="check-status red__color">Doc Required</div>';
                                            }
                                            else if($model->status === common\models\StudentResultCorrection::STATUS_CLOSED){
                                                return '<div class="check-status green__color">Approved</div>';
                                            }
                                            

                                            return '-';
                                        },
                                    ],
                                    [
                                        'attribute' => 'created_on',
                                        'label' => 'Request Date',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            return \components\Helper::convertNetworkTimeZone($model->created_on, 'd-m-Y', Yii::$app->timeZone, 'UTC');
                                        }
                                    ],
                                    [
                                    'header' => 'Action',
                                    'class' => 'yii\grid\ActionColumn',
                                    'visibleButtons'=>[
                                        'approveRequest' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudentEserviceApproverRole()),
                                        'rejectRequest' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudentEserviceApproverRole() ),
                                    ],
                                    'template' => '<div class="action-bars dropdown show">'
                               . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a>'
                               . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                               . '{view}{print}{call}'
                               . '</ul>'
                               . '</div>',
                                    'buttons' => [
                                        'view' => function ($url, $model, $key) use($actionUrl) {
                                            return '<li><a  class="dropdown-item" href="'.(isset($actionUrl) ? yii\helpers\Url::toRoute([$actionUrl, 'guid' => $model->guid]) : 'javascript:void(0);' ).'"><i class="icon fa fa-eye"></i> View Details</a></li>';
                                        },

                                        'print' => function ($url, $model, $key) use($printUrl) {
                                            return '<li><a  class="dropdown-item" href="'.(isset($printUrl)? yii\helpers\Url::toRoute(['print-form', 'guid' => $model->guid]): 'javascript:void(0);') . '" target ="_blank"><i class="icon fa fa-print"></i> Print</a></li>';
                                        },
                                        'call' => function ($url, $model, $key) {
                                            return '<li><a class="dropdown-item callStudent"  href="javascript:;"  data-guid="'.$model->guid.'"><i class="icon fa fa-phone"></i>Call Student</a></li>';
                                        }
                                     
                                    ],
                                    'headerOptions' => [
                                        'class' => 'action__column border-bottom-0 pt-3 '
                                        
                                    ],
                                    'contentOptions' => [
                                        'class' => 'action__column border-bottom-0 pt-3'
                                    ]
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

<?= $this->render('partials/_result-correction-modal') ?>