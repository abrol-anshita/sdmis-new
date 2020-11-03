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
if(Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasStudyCenterRole()){
$role = '';
$actionDropdown = "<div class='cog-select'>"
        . "<select class='chzn-select selectAction' data-role='$role'>"
        . "<option value='received_entry'>TMA Received Entry</option>"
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
                                    <div class="section-head--title">
                                       <?php echo $entryOpen ? " Note: Mark TMA received Entry": "Note: TMA Marks entry have been stopped"; ?>
                                    </div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter" style="flex:none;"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_tma-search-form.php', ['model' => $searchModel, 'type' => $type, 'export' => FALSE]) ?>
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
                                        'visible' => (Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasStudyCenterRole()),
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

