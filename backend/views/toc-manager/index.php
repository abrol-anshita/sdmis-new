<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\StudentSubject;
use common\models\Student;
use common\models\Board;
use frontend\models\RegistrationForm;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;

$this->title = 'TOC Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$actionUrl = 'award-entry/index';
$this->registerJs('TocController.summary()');
$this->registerJs('CommonStudentController.getSubject()');
$statusList = StudentSubject::getTocStatus();
if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole()) {
    $statusList = StudentSubject::getMakerTocStatus();
}
if (Yii::$app->user->hasJDSSSRole()) {
    $statusList = StudentSubject::getJDSSSTocStatus();
}
$this->params['breadcrumb'][] = ['label' => 'Dashboard', 'url' => Url::toRoute(['toc-manager/index'])];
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
            <div class="adm-c-tableGrid__wrapper__head">                    
                <?=
                    $this->render('partials/_search-form.php', [
                        'model' => $searchModel,
                        'url' => isset($searchUrl) ? $searchUrl : '',
                        'regionalCode' => $regionalCode,
                        'statusList' => $statusList
                        ])
                ?>
            </div>
            <div class="adm-c-tableGrid__container">
                <div class="table__structure table__structure-scrollable">
                    <div class="table__structure__head">
                    </div>
                <?php
                            $actionDropdown = 0; //to be made change
                            $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'dataProvider' => $dataProvider,
                                        'summary' => "<div class='summary'>Showing <strong>{begin} - {end}</strong> of <strong>{totalCount}</strong> items.</div>",
                                        'layout' => "<div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div><div class='adm-c-tableGrid__box table-responsive withScroll $noDataClass'>{items}</div><div class='summary adm-u-flexed adm-u-align-center adm-u-justify-btw cmb-15'><div class='grid__results-summary'>{summary}</div><div class='summary-actions'>{pager}</div></div>",
                                        'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'options' => ['class' =>  'pagination  cmr-10'],
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                            'linkOptions' => ['class' => 'page-link'],
                                            'linkContainerOptions' => ['class' => 'page-item']
                                        ],
                                        'columns' => [
                                            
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
                                                'attribute' => 'regional_code',
                                                'label' => 'RC',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function($model) {
                                                    return !empty($model->student->regionalCode) ? $model->student->regional_code : '';
                                                }
                                            ],
                                            [
                                                'attribute' => 'reference_no',
                                                'label' => 'Reference No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort']
                                            ],
                                            [
                                                'attribute' => 'enrollment_no',
                                                'label' => 'Enrollment No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort']
                                            ],
                                            [
                                                'attribute' => 'prev_board',
                                                'label' => 'Prev. Board',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'headerOptions' => [
                                                    'width' => '18%'
                                                ],
                                                'value' => function ($model) {
                                                    if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole()) {
                                                        if ($model->transfer_of_credit_status == StudentSubject::TOC_STATUS_APPLIED) {
                                                            return Html::dropDownList('prev_board', $model->student->previous_board, Board::getBoardDropdown(), [
                                                                        'class' => 'prev-board form-control',
                                                                        'studentId' => $model->student_id,
                                                                        'disabled' => true,
                                                                        'id' => $model->student_id . $model->subject_code . '_board'
                                                            ]);
                                                        }
                                                        else {
                                                            return !empty(Board::getBoardDropdown()[$model->student->previous_board]) ? Board::getBoardDropdown()[$model->student->previous_board] : '';
                                                        }
                                                    }
                                                    else {
                                                        return Html::dropDownList('prev_board', $model->student->previous_board, Board::getBoardDropdown(), [
                                                                    'class' => 'prev-board form-control',
                                                                    'studentId' => $model->student_id,
                                                                    'disabled' => true,
                                                                    'id' => $model->student_id . $model->subject_code . '_board'
                                                        ]);
                                                    }
                                                }
                                            ],
                                            [
                                                'attribute' => 'prev_year',
                                                'label' => 'Prev. Year',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole()) {
                                                        if ($model->transfer_of_credit_status == StudentSubject::TOC_STATUS_APPLIED) {
                                                            return Html::dropDownList('prev_year', $model->student->previous_year_of_passing, RegistrationForm::getYear(), [
                                                                        'class' => 'prev-year form-control',
                                                                        'studentId' => $model->student_id,
                                                                        'disabled' => true,
                                                                        'id' => $model->student_id . $model->subject_code . '_year'
                                                            ]);
                                                        }
                                                        else {
                                                            return !empty(RegistrationForm::getYear()[$model->student->previous_year_of_passing]) ? RegistrationForm::getYear()[$model->student->previous_year_of_passing] : '';
                                                        }
                                                    }
                                                    else {
                                                        return Html::dropDownList('prev_year', $model->student->previous_year_of_passing, RegistrationForm::getYear(), [
                                                                    'class' => 'prev-year form-control',
                                                                    'studentId' => $model->student_id,
                                                                    'disabled' => true,
                                                                    'id' => $model->student_id . $model->subject_code . '_year'
                                                        ]);
                                                    }
                                                }
                                            ],
                                            [
                                                'attribute' => 'prev_roll',
                                                'label' => 'Prev. Roll No',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole()) {
                                                        if ($model->transfer_of_credit_status == StudentSubject::TOC_STATUS_APPLIED) {
                                                            return Html::textInput('prev_roll', $model->student->previous_roll_number, [
                                                                        'class' => 'prev-roll form-control',
                                                                        'studentId' => $model->student_id,
                                                                        'prevRoll' => $model->student->previous_roll_number,
                                                                        'disabled' => true,
                                                                        'id' => $model->student_id . $model->subject_code . '_roll_no',
                                                                        'maxlength' => true,
                                                            ]);
                                                        }
                                                        else {
                                                            return $model->student->previous_roll_number;
                                                        }
                                                    }
                                                    else {
                                                        return Html::textInput('prev_roll', $model->student->previous_roll_number, [
                                                                    'class' => 'prev-roll form-control',
                                                                    'studentId' => $model->student_id,
                                                                    'prevRoll' => $model->student->previous_roll_number,
                                                                    'disabled' => true,
                                                                    'id' => $model->student_id . $model->subject_code . '_roll_no',
                                                                    'maxlength' => true,
                                                        ]);
                                                    }
                                                }
                                            ],
                                            [
                                                'attribute' => 'subject_code',
                                                'label' => 'Subject',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    return !empty($model->subjectCode) ? '<span title="' . $model->subjectCode->name . '">' . $model->subject_code . '</span>' : '';
                                                }
                                            ],
                                            [
                                                'attribute' => 'transfer_of_credit_thory_mark',
                                                'label' => 'Theory',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole()) {
                                                        if ($model->transfer_of_credit_status == StudentSubject::TOC_STATUS_APPLIED) {
                                                            return Html::textInput('marks', $model->transfer_of_credit_thory_mark, [
                                                                        'class' => 'add_marks form-control',
                                                                        'disabled' => true,
                                                                        'prevMarks' => $model->transfer_of_credit_thory_mark,
                                                                        'studentId' => $model->student_id,
                                                                        'subjectCode' => $model->subject_code,
                                                                        'type' => StudentSubject::TYPE_THEORY,
                                                                        'id' => $model->student_id . $model->subject_code . '_th',
                                                                        'maxlength' => true,
                                                            ]);
                                                        }
                                                        else {
                                                            return $model->transfer_of_credit_thory_mark;
                                                        }
                                                    }
                                                    else {
                                                        return Html::textInput('marks', $model->transfer_of_credit_thory_mark, [
                                                                    'class' => 'add_marks form-control',
                                                                    'disabled' => true,
                                                                    'prevMarks' => $model->transfer_of_credit_thory_mark,
                                                                    'studentId' => $model->student_id,
                                                                    'subjectCode' => $model->subject_code,
                                                                    'type' => StudentSubject::TYPE_THEORY,
                                                                    'id' => $model->student_id . $model->subject_code . '_th',
                                                                    'maxlength' => true,
                                                        ]);
                                                    }
                                                }
                                            ],
                                            [
                                                'attribute' => 'transfer_of_credit_practical_mark',
                                                'label' => 'Practical',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole()) {
                                                        if ($model->transfer_of_credit_status == StudentSubject::TOC_STATUS_APPLIED) {
                                                            return Html::textInput('practical_marks', $model->transfer_of_credit_practical_mark, [
                                                                        'class' => 'add_marks form-control',
                                                                        'disabled' => true,
                                                                        'prevMarks' => $model->transfer_of_credit_practical_mark,
                                                                        'studentId' => $model->student_id,
                                                                        'subjectCode' => $model->subject_code,
                                                                        'type' => StudentSubject::TYPE_PRACTICAL,
                                                                        'id' => $model->student_id . $model->subject_code . '_pr',
                                                                        'maxlength' => true,
                                                            ]);
                                                        }
                                                        else {
                                                            return $model->transfer_of_credit_practical_mark;
                                                        }
                                                    }
                                                    else {
                                                        return Html::textInput('practical_marks', $model->transfer_of_credit_practical_mark, [
                                                                    'class' => 'add_marks form-control',
                                                                    'disabled' => true,
                                                                    'prevMarks' => $model->transfer_of_credit_practical_mark,
                                                                    'studentId' => $model->student_id,
                                                                    'subjectCode' => $model->subject_code,
                                                                    'type' => StudentSubject::TYPE_PRACTICAL,
                                                                    'id' => $model->student_id . $model->subject_code . '_pr',
                                                                    'maxlength' => true,
                                                        ]);
                                                    }
                                                }
                                            ],
                                            [
                                                'attribute' => 'total_marks',
                                                'label' => 'TOT',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) {
                                                    $string = $model->student_id . $model->subject_code . '_tot';
                                                    return "<span id= $string >" . ($model->transfer_of_credit_thory_mark + $model->transfer_of_credit_practical_mark) . "</span>";
                                                }
                                            ],
                                            [
                                                'attribute' => 'marksheet_received',
                                                'label' => 'Mrksht. Stat.',
                                                'format' => 'raw',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    if ($model->marksheet_received) {
                                                        return Html::a("<span class='badge badge-success'><span class='title'>Yes</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", "javascript:;", ['class' => 'updateMarksheetStatus', 'title' => 'Yes', 'data-url' => yii\helpers\Url::toRoute(['toc-manager/marksheet-status', 'studentId' => $model->student_id])]);
                                                    }
                                                    else {
                                                        return Html::a("<span class='badge badge-danger'><span class='title'>No</span> <i class='fa fa-spin fa-spinner spinner'></i></span>", 'javascript:;', ['class' => 'updateMarksheetStatus', 'title' => 'No', 'data-url' => yii\helpers\Url::toRoute(['toc-manager/marksheet-status', 'studentId' => $model->student_id])]);
                                                    }
                                                },
                                            ],
                                            [
                                                'attribute' => 'status',
                                                'label' => 'TOC Status',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'format' => 'raw',
                                                'value' => function ($model) use($statusList) {
                                                    if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasOnDemandMakerRole()) {
                                                        if ($model->transfer_of_credit_status == StudentSubject::TOC_STATUS_APPLIED) {
                                                            return Html::dropDownList('status', $model->transfer_of_credit_status, $statusList, [
                                                                        'class' => 'toc-status form-control',
                                                                        'disabled' => true,
                                                                        'studentId' => $model->student_id,
                                                                        'subjectCode' => $model->subject_code,
                                                                        'id' => $model->student_id . $model->subject_code . 'status'
                                                            ]);
                                                        }
                                                        else {
                                                            return !empty($statusList[$model->transfer_of_credit_status]) ?
                                                                    $statusList[$model->transfer_of_credit_status] :
                                                                    '';
                                                        }
                                                    }
                                                    else {
                                                        return Html::dropDownList('status', $model->transfer_of_credit_status, $statusList, [
                                                                    'class' => 'toc-status form-control',
                                                                    'disabled' => true,
                                                                    'studentId' => $model->student_id,
                                                                    'subjectCode' => $model->subject_code,
                                                                    'id' => $model->student_id . $model->subject_code . 'status'
                                                        ]);
                                                    }
                                                }
                                            ],
//                                            [
//                                                'header' => 'Action',
//                                                'class' => 'yii\grid\ActionColumn',
//                                                'template' => '<div class="dropdown scrolling__element--dropdown">'
//                                                . '<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;" aria-expanded="false"><span class="icon fa fa-cog"></span>Action</a>'
//                                                . '<ul class="dropdown-menu dropdown-withArrow dropdown-menu-right">'
//                                                . '{editRow}{saveRow}{upload}{view}{comment}'
//                                                . '</ul>'
//                                                . '</div>',
//                                                'buttons' => [
//                                                    'editRow' => function ($url, $model, $key) {
//                                                        return '<li><a href="javascript:void(0);" class="edit-row" title="Edit Row" id="' . $model->student_id . $model->subject_code . '_edit" subjectCode="' . $model->subject_code . '" studentId="' . $model->student_id . '"><i class="icon fa fa-edit"></i> Edit Row</a></li>';
//                                                    },
//                                                    'saveRow' => function ($url, $model, $key) {
//                                                        return '<li><a href="javascript:void(0);" class="save-row hide" title="Save Row" id="' . $model->student_id . $model->subject_code . '_save" subjectCode="' . $model->subject_code . '" studentId="' . $model->student_id . '"><i class="icon fa fa-save"></i> Save Row</a></li>';
//                                                    },
//                                                    'upload' => function ($url, $model, $key) {
//                                                        if ($model->student->marksheet_received == Student::MARSHEET_RECEIVED_NO) {
//                                                            return '<li><a href="javascript:void(0);" class="upload" title="Marksheet Status" studentId="' . $model->student_id . '"><i class="icon fa fa-upload"></i> Marksheet Status</a></li>';
//                                                        }
//                                                    },
//                                                    'view' => function ($url, $model, $key) {
//                                                        return '<li><a href="' . $model->cdn_path . '" class="view" title="View Marksheet" data-fancybox><i class="icon fa fa-eye"></i> View Marksheet</a></li>';
//                                                    },
//                                                    'comment' => function ($url, $model, $key) {
//                                                        return '<li><a href="javascript:void(0);" class="add-comment" title="Add Comment" studentId="' . $model->student_id . '"><i class="icon fa fa-list"></i> Add Comment</a></li>';
//                                                    },
//                                                ],
//                                                'headerOptions' => [
//                                                    'width' => '15%',
//                                                    'class' => 'scrolling__element head'
//                                                ],
//                                                'contentOptions' => [
//                                                    'class' => 'scrolling__element no-padding'
//                                                ]
//                                            ],
                                            [
                                                'header' => 'Action',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => '{editRow}{saveRow}{upload}{view}{comment}',
                                                'buttons' => [
                                                    'editRow' => function ($url, $model, $key) {
                                                        return '<a href="javascript:void(0);" class="edit-row update" title="Edit Row" id="' . $model->student_id . $model->subject_code . '_edit" subjectCode="' . $model->subject_code . '" studentId="' . $model->student_id . '"><i class="icon fa fa-edit"></i></a>';
                                                    },
                                                    'saveRow' => function ($url, $model, $key) {
                                                        return '<a href="javascript:void(0);" class="save-row update hide" title="Save Row" id="' . $model->student_id . $model->subject_code . '_save" subjectCode="' . $model->subject_code . '" studentId="' . $model->student_id . '"><i class="icon fa fa-save"></i></a>';
                                                    },
                                                    'view' => function ($url, $model, $key) {
                                                        return '<a href="' . Yii::$app->amazons3->getPrivateMediaUrl($model->cdn_path) . '" class="view" title="View Marksheet" data-fancybox><i class="icon fa fa-eye"></i></a>';
                                                    },
                                                    'comment' => function ($url, $model, $key) {
                                                        return '<a href="javascript:void(0);" class="add-comment delete" title="Add Comment" studentId="' . $model->student_id . '"><i class="icon fa fa-list"></i></a>';
                                                    },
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
<?=
$this->render('partials/_upload-file-modal.php', [
    'model' => $model
]);
?>
<?=
$this->render('partials/_comment-modal.php', [
    'model' => $commentModel
]);
?>
<?php
$form = ActiveForm::begin([
            'id' => 'exportForm',
            'action' => ['/toc-manager/export-list'],
            'options' => [
                'autocomplete' => 'off'
            ],
        ]);
?>
<?= Html::hiddenInput('studentIds', '', ['id' => 'selectedStudents']) ?>
<?php ActiveForm::end(); ?>
