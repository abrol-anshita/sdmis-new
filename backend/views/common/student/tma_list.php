<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
$this->registerJs('TmaController.createUpdate()');
$this->registerJs('TmaController.listing();');
$this->title = 'Student TMA Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$params['selectCols'] = array('id', 'guid');
$tmaStatusList = common\models\StudentSubject::getTmaStatusList();
$actionUrl = '';
Yii::$app->session->set('summaryUrl', Url::current([], TRUE));
Yii::$app->session->set('backUrl', Url::current([], TRUE));
$actionDropdown = '';
$mappedDropdown ='';
if(Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasProjectManagerRole()){
$role = '';
$actionDropdown = "<div class='cog-select'>"
        . "<select class='chzn-select selectAction' data-role='$role'>"
        . "<option value='freeze'>Freeze Marks</option>"
        . "</select>"
        . "</div>"
        . "<a href='javascript:;' class='button small grey triggerAction'>Apply</a>";

$mappedButtonText = $searchModel->is_pcp_student == 1 ? 'Self Student': 'Mapped Student';
$mappedDropdown = "<a href='javascript:;' class='button js-mappedStudents' style= 'background:#23c3bb; color: #fff;'>$mappedButtonText</a>";
}
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
        <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
            <div class="adm-c-tableGrid__wrapper">  
                <div class="adm-c-tableGrid__wrapper__head flash_message-ajax">
                    
                <section class="adm-c-tableGrid__container adm-c-tableGrid__container--scrolling">
                        <div class="adm-c-tableGrid__wrapper">
                            <div class="table__structure__head">
                                <?php echo $entryOpen ? " Note: TMA Marks will be added on Entry itself.": "Note: TMA Marks entry have been stopped"; ?>
                    <?= $this->render('partials/_tma-search-form.php', ['model' => $searchModel, 'type' => $type,'export' => TRUE]) ?>
                </div>
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class=''>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                                'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                                'filterSelector' => "input[name='ListTypeSearch[name]'],input[name='ListTypeSearch[type]']",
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
                                        'visible' => (Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasProjectManagerRole()),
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
                                            return (isset($data->student->courseCode->name)) ? $data->student->courseCode->name : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'enrollment_no',
                                        'label' => 'Enrollment No', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) {
                                            return (isset($data->student->enrollment_no)) ? $data->student->enrollment_no : '';
                                        }
                                    ], 
                                    [
                                        'attribute' => 'name',
                                        'label' => 'Student Name', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) {
                                            return (isset($data->student->name)) ? $data->student->name : '';
                                        }
                                    ], 
                                    [
                                        'attribute' => 'subject_code',
                                        'label' => 'Subject', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) {
                                            return (isset($data->subject_code)) ? $data->subject_code . "-". $data->subjectCode->name : '';
                                        }
                                    ],
                                    [
                                        'attribute' => 'tma_media_id',
                                        'label' => 'TMA File',
                                        'format' => 'raw',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($model) {
                                            if ($model->tma_media_id && !empty($model->tmaMedia)) {
                                                    return Html::a('<i class="fa fa-file-pdf-o"></i>', yii\helpers\Url::toRoute(['/student/tma-marks', 'guid' => $model->studentGuid, 'subjectCode' => $model->subject_code]),['class' => 'media', 'title' => $model->tmaMedia->filename, 
                                                ]);
                                                // return Html::a("<span class='fa fa-file-pdf-o'><span class='title'></span>", Yii::$app->amazons3->getPrivateMediaUrl($model->media->cdn_path), ['class' => 'media', 'title' => $model->media->filename, 'data-fancybox' => '']);
                                            }
                                        },
                                    ],
                                    [
                                        'attribute' => 'marks',
                                        'format' => 'raw',
                                        'visible' => Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasRcExaminationRole() || 
                                        Yii::$app->user->hasProjectManagerRole(),
                                        'value' => function ($data)use($entryOpen) {
                                            $disabled = '';
                                            if(Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRcExaminationRole()){
                                                $marks = $data->tma_revised_marks;
                                                if($data->tma_status == common\models\StudentSubject::TMA_STATUS_RC_FREEZE){
                                                    $disabled = "readOnly = 'true'";
                                                }
                                                if($data->tma_received == common\models\StudentSubject::TMA_RECEIVE_AI){
                                                    $disabled = "readOnly = 'true'";
                                                }

                                            }
                                            if(Yii::$app->user->hasStudyCenterRole() || Yii::$app->user->hasProjectManagerRole()){
                                                if(isset($data->tma_revised_marks) && !empty($data->tma_revised_marks)){
                                                    $disabled = "readOnly = 'true'";
                                                }
                                                if($data->tma_status != common\models\StudentSubject::TMA_STATUS_PENDING){
                                                    $disabled = "readOnly = 'true'";
                                                }

                                                if($data->tma_received == common\models\StudentSubject::TMA_RECEIVE_RC){
                                                    $disabled = "readOnly = 'true'";
                                                }
                                                $marks = $data->tma_marks;
                                            }
                                            if(!$entryOpen){
                                                $disabled = "readOnly = 'true'";
                                            }
                                            return '<div class="form-group  field-registrationform-name required"> 
                                                        <input type="text"  maxlength = 2 style ="width:100px" class="tmaMarks form-control is__form__field text-uppercase"  
                                                        value="' . $marks . '" name="" data-subject-code="' . $data->subject_code . '" 
                                                        data-student-id="' . $data->student_id . '" data-max-marks="' . $data->subjectCode->tma_max_marks .'" placeholder="Marks" aria-required="true"'.$disabled .'"> 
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
                                    // [
                                    //     'attribute' => 'tma_revised_marks',
                                    //     'label' => 'Revised Marks', 
                                    //     'filter' => false,
                                    //     'sortLinkOptions' => ['class' => 'sort'],
                                    //     'value' => function ($data) {
                                    //         return (isset($data->tma_revised_marks)) ? $data->tma_revised_marks : '-';
                                    //     }
                                    // ],
                                    // [
                                    //     'attribute' => 'tma_media_id',
                                    //     'label' => 'TMA File',
                                    //     'format' => 'raw',
                                    //     'filter' => false,
                                    //     'sortLinkOptions' => ['class' => 'sort'],
                                    //     'value' => function ($data) {

                                    //         if ($data->tma_media_id && !empty($data->tmaMedia)) {

                                    //             return Html::a("<span class='fa fa-file-pdf-o'><span class='title'></span>", Yii::$app->amazons3->getPrivateMediaUrl($data->tmaMedia->cdn_path), ['class' => 'media', 'title' => $data->tmaMedia->filename, 'data-fancybox' => '']);
                                    //         }
                                    //         return "-";
                                    //     },
                                    // ],
                                    // [
                                    //     'attribute' => 'is_tma_checked',
                                    //     'label' => 'Is Tma Checked', 
                                    //     'format' => 'raw',
                                    //     'filter' => false,
                                    //     'sortLinkOptions' => ['class' => 'sort'],
                                    //     'value' => function ($data) {
                                    //         if ($data->is_tma_checked) {
                                    //             return Html::a("<span class='badge badge-success'><span class='title'>TMA Checked</span></span>", "javascript:;", ['title' => 'Verified']);
                                    //         }
                                    //         else {
                                    //             return Html::a("<span class='badge badge-danger'><span class='title'>Tma Not Checked</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', [
                                    //                 'class' => 'checkTma', 
                                    //                 'title' => 'Pending', 
                                    //                 'data-guid' => $data->student->guid,
                                    //                 'data-subject-code' => $data->subject_code,
                                    //                 'data-url' => yii\helpers\Url::toRoute(['/student/is-tma-checked'])
                                    //             ]);
                                    //         }
                                    //     },
                                    // ], 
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
                                        'attribute' => 'tma_evaluation_status',
                                        'label' => 'TMA Evaluation Status', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data )use($tmaStatusList) {
                                            return $data->tma_evaluation_status == common\models\StudentSubject::TMA_EVALUATION_STATUS_COMPLETED ? 'Tma Evaluated' : 'Tma Evaluation Pending';
                                        }
                                    ], 
                                    [
                                        'attribute' => 'reference_no',
                                        'label' => 'Reference No', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) {
                                            return (isset($data->student->reference_no)) ? $data->student->reference_no : '';
                                        }
                                    ], 
                                    [
                                        'attribute' => 'father_name',
                                        'label' => 'Father Name', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) {
                                            return (isset($data->student->father_name)) ? $data->student->father_name : '';
                                        }
                                    ], 

                                    [
                                        'attribute' => 'mother_name',
                                        'label' => 'Mother Name', 
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
                                        'value' => function ($data) {
                                            return (isset($data->student->mother_name)) ? $data->student->mother_name : '';
                                        }
                                    ], 

                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'visibleButtons'=>[
                                            'un-allocate-student' => function($model) {
                                                return !$model->tma_evaluation_status == common\models\StudentSubject::TMA_EVALUATION_STATUS_COMPLETED;
                                            }

                                        ],
                                        'template' => '<div class="action-bars dropdown show">'
                                                .'<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><div class="action-bars__label"> <span class="icon fa fa-cog"></span> Action</div></a>'
                                                . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
                                        . '{un-allocate-student}'
                                        . '</ul>'
                                        . '</div>',
                                        'buttons' => [
                                            'un-allocate-student' => function ($url, $model, $key) {
                                                $Url = Url::toRoute(['un-allocate-student-tma']);
                                                return '<li><a data-url='.$Url.' href="javascript:;" '
                                                        . 'class="dropdown-item js-unallocate_student" data-enrollment-no='.$model->student->enrollment_no.' '
                                                        . 'data-subject-code='.$model->subject_code.' > Un-Allocate Student</a></li>';

                                            },
                                        ],
                                        'headerOptions' => [
                                            'width' => '15%',
                                            'class' => 'action__column'
                                        ],
                                        'contentOptions' => [
                                            'class' => 'action__column'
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
    </section>
</d iv>    
                      