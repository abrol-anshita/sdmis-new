<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use common\models\ExistingStudent;
use common\models\ExistingStudentSubject;

$this->registerJs('TmaController.createUpdate()');
$this->registerJs('TmaController.listing();');
$this->title = 'Existing Student TMA Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

$params['selectCols'] = array('id', 'guid');
$tmaStatusList = common\models\StudentSubject::getTmaStatusList();
$actionUrl = '';

Yii::$app->session->set('summaryUrl', Url::current([], TRUE));
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$actionDropdown = '';
if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasStudyCenterRole()) {
    $role = '';
    $actionDropdown = "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col2 col2--withButton p-2'><div class='form-grider cop-form design1 mb-0'><div class='cop-form--container'><div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48 '>"
                        . "<select class='chzn-select selectAction' data-existing='1' data-role='$role'>"
                        . "<option value='freeze'>Freeze Marks</option>"
                        . "</select>"
                        . "</div></div></div>"
                        . "<div class='filters-wrapper__action mb-0'><div class='adm-c-button ml-5'><a href='javascript:;' class='btn theme-button adm-u-pad15_22 text-light mb-1 triggerAction'>Apply</a></div></div></div>";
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
            <div class="section-head--title">Note: TMA Marks will be added on Entry itself. </div>
            <div class="adm-c-tableGrid__wrapper__head">
                <?= $this->render('partials/_tma-search-form.php', ['model' => $searchModel, 'type' => $type]) ?>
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
                            'layout' => "<div class='adm-u-flexed adm-u-align-center adm-u-justify-btw flex-column flex-md-row'><div class='w100p col-12 col-md-5'>$actionDropdown</div></div><div class='adm-u-flexed adm-u-align-center adm-u-justify-btw flex-column flex-md-row'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                            'emptyTextOptions' => ['class' => 'empty text-center'],
                            'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                            'filterSelector' => "input[name='ListTypeSearch[name]'],input[name='ListTypeSearch[type]']",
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
                                    'visible' => (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasStudyCenterRole()),
                                    'header' => Html::checkBox('id_all', false, [
                                        'class' => 'select-on-check-all',
                                        'label' => '<span></span>',
                                        'labelOptions' => ['class' => 'custom-checkbox']
                                    ]),
                                ],
                                [
                                    'attribute' => 'course_code',
                                    'label' => 'Course Code',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($data) {
                                        return (isset($data->course_code)) && $data->course_code == ExistingStudent::SECONDARY ? 'Secondary' : 'Senior Secondary';
                                    }
                                ],
                                [
                                    'attribute' => 'enrollment_no',
                                    'label' => 'Enrollment No',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($data) {
                                        return (isset($data->enrollment_no)) ? $data->enrollment_no : '';
                                    }
                                ],
                                [
                                    'attribute' => 'name',
                                    'label' => 'Student Name',
                                    'filter' => false,
                                    'format' => 'raw',
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($data) {
                                        return (isset($data->name)) ? 
                                            Html::a($data->name, ['/existing-student/view', 'enrollment' => $data->enrollment_no], ['class' => 'link-blue', 'target' => '_blank']) :     
                                            '';
                                    }
                                ],
                                [
                                    'attribute' => 'subject_code',
                                    'label' => 'Subject',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($data) {
                                        return (isset($data->subject_code)) ? $data->subject_code . "-" . $data->subjectCode->name : '';
                                    }
                                ],
                                [
                                    'attribute' => 'marks',
                                    'format' => 'raw',
                                    'visible' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasRcExaminationRole(),
                                    'value' => function ($data) {
                                        $marks = $data->tma_marks;
                                        $disabled = '';
                                        if (Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRcExaminationRole()) {
                                            $marks = $data->tma_revised_marks;
                                            if ($data->tma_status == common\models\StudentSubject::TMA_STATUS_RC_FREEZE) {
                                                $disabled = "readOnly = 'true'";
                                            }
                                        }
                                        if (Yii::$app->user->hasStudyCenterRole()) {
                                            if (isset($data->tma_revised_marks) && !empty($data->tma_revised_marks)) {
                                                $disabled = "readOnly = 'true'";
                                            }

                                            if ($data->tma_status != common\models\StudentSubject::TMA_STATUS_PENDING) {
                                                $disabled = "readOnly = 'true'";
                                            }
                                            $marks = $data->tma_marks;
                                        }
                                        return '<div class="form-group  field-registrationform-name required"> 
                                                        <input type="text"  maxlength = 2 style ="width:100px" class="tmaMarks form-control is__form__field text-uppercase"  
                                                        value="' . $marks . '" name="" data-subject-code="' . $data->subject_code . '"
                                                        isexisting = "1"
                                                        data-student-id="' . $data->existing_student_id . '" data-max-marks="' . $data->subjectCode->tma_max_marks . '" placeholder="Marks" aria-required="true"' . $disabled . '"> 
                                                    </div>';
                                    }
                                ],
                                [
                                    'attribute' => 'maximum_marks',
                                    'label' => 'Max Marks',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($data) {
                                        return (isset($data->subjectCode->tma_max_marks)) ? $data->subjectCode->tma_max_marks : '';
                                    }
                                ],
                                [
                                    'attribute' => 'tma_marks',
                                    'label' => 'Awarded Marks',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($data) {
                                        return (isset($data->tma_marks)) ? $data->tma_marks : '';
                                    }
                                ],
                                [
                                    'attribute' => 'tma_revised_marks',
                                    'label' => 'Revised Marks',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($data) {
                                        return (isset($data->tma_revised_marks)) ? $data->tma_revised_marks : '';
                                    }
                                ],
                                [
                                    'attribute' => 'tma_status',
                                    'label' => 'TMA Status',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($data )use($tmaStatusList) {
                                        return (isset($data->tma_status)) ? $tmaStatusList[$data->tma_status] : '';
                                    }
                                ],
                                [
                                    'attribute' => 'reference_no',
                                    'label' => 'Reference No',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($data) {
                                        return (isset($data->reference_no)) ? $data->reference_no : '';
                                    }
                                ],
                                [
                                    'attribute' => 'father_name',
                                    'label' => 'Father Name',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($data) {
                                        return (isset($data->father_name)) ? $data->father_name : '';
                                    }
                                ],
                                [
                                    'attribute' => 'mother_name',
                                    'label' => 'Mother Name',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'value' => function ($data) {
                                        return (isset($data->mother_name)) ? $data->mother_name : '';
                                    }
                                ],
                                [
                                    'header' => 'Action',
                                    'class' => 'yii\grid\ActionColumn',
                                    'template' => '',
                                    'buttons' => [
                                    ],
                                    'headerOptions' => [
                                        'width' => '15%',
                                        'class' => 'scrolling__element head'
                                    ],
                                    'contentOptions' => [
                                        'class' => 'scrolling__element'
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
