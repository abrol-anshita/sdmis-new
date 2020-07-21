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
$params['selectCols'] = array('id', 'guid');
$tmaStatusList = common\models\StudentSubject::getTmaStatusList();
$actionUrl = '';

Yii::$app->session->set('summaryUrl', Url::current([], TRUE));
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$actionDropdown = '';
if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasStudyCenterRole()) {
    $role = '';
    $actionDropdown = "<div class='cog-select'>"
            . "<select class='chzn-select selectAction' data-existing='1' data-role='$role'>"
            . "<option value='freeze'>Freeze Marks</option>"
            . "</select>"
            . "</div>"
            . "<a href='javascript:;' class='button small grey triggerAction'>Apply</a>";
}
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
        <section class="widget__wrapper">
            <div class="table__structure table__structure-scrollable">
                <div class="table__structure__head">
                    <div class="section-head">
                        <div class="section-head--title">Note: TMA Marks will be added on Entry itself. </div>
                        <div class="section-head__optionSets">
                            <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                        </div>
                    </div>
                    <?= $this->render('partials/_tma-search-form.php', ['model' => $searchModel, 'type' => $type]) ?>
                </div>
                <?php
                $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                            'layout' => "<div class='table--additionalOptions'><div class='select-section'>$actionDropdown</div></div><div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                            'filterSelector' => "input[name='ListTypeSearch[name]'],input[name='ListTypeSearch[type]']",
                            'emptyTextOptions' => ['class' => 'empty text-center'],
                            'pager' => [
                                'prevPageLabel' => 'Previous',
                                'nextPageLabel' => 'Next',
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
        </section>
    </div> 
</div>