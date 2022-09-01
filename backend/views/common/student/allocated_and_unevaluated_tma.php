<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\bootstrap\ActiveForm;

$this->title = 'Allocated and Evaluation Pending TMA List';
$this->params['breadcrumbs'][] = ['label' => $this->title];
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$params['selectCols'] = array('id', 'subjectCode');
$this->registerJs('TmaController.createUpdate()');



$actionDropdown = "<div class='adm-c-form adm-c-form-xs adm-u-fieldRadius8 adm-u-fieldShadow adm-u-fieldBorderClr2 col4 col4--withButton'>"
            ."<div class='form-grider design1'>"
            . "<div class='cop-form--container'>"
            . "<div class='dropdowns-customized chosen fs14__regular adm-u-fieldHeight48'>"
            . "<select class='chzn-select selectAction'>"
            . "<option value=''>Select Action</option>"
            . "<option value='bulkTmaUnallocate'>Un-Allocate Tma</option>";
            $actionDropdown .= "</select>"
            . "</div></div></div></div>"
            . "<a href='javascript:;' class='btn  adm-u-pad10_30 ml-3 mb-3 btn-secondary js-bulk_unallocate_student_tma'>Apply</a>";
?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
         </div>
        <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
<!--                    <div class="section-head">
                        <div class="section-head--title"><?= $this->title ?></div>
                        <div class="section-head__optionSets">
                            <div class="section-head__optionSets--filter"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                             
                        </div>
                    </div>-->
                    <?= $this->render('partials/_tma-allocated-and-unevaluated-search-form.php', ['model' => $searchModel, 'regionalCenterCode' => $regionalCenterCode]) ?>
                </div>
             <div class="adm-c-tableGrid__container">
                <div class="table__structure table__structure-scrollable">
                    <div class="table__structure__head">
                    </div>
                <?php
                // echo "<pre>"; print_r($dataProvider);
                // die;
                $gridView = GridView::begin([
                            'tableOptions' => [
                                'class' => 'table'
                            ],
                            'dataProvider' => $dataProvider,
                            'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                            'layout' => "<div class='table--additionalOptions'><div class='select-section'>$actionDropdown </div></div><div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                            'filterSelector' => "input[name='ListTypeSearch[name]'],input[name='ListTypeSearch[type]']",
                            'emptyTextOptions' => ['class' => 'empty text-center'],
                            'pager' => [
                                'prevPageLabel' => 'Previous',
                                'nextPageLabel' => 'Next',
                                'firstPageLabel' => '<<',
                                'lastPageLabel' => '>>',
                            ],
                            
                            'columns' => [
                                [
                                    'class' => 'yii\grid\SerialColumn'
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
                                    'attribute' => 'RCCode',
                                    'label' => 'Regional Centre',
                                    // 'header' => 'Regional Centre',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'visible' => (\Yii::$app->user->hasAdminRole()),
                                    'value'=>function($model){
                                       
                                        return !empty($model->RCName)? $model->RCCode.'-'.$model->RCName : '';
                                    
                                    }
                                ],
                                [
                                    'attribute' => 'AiCode',
                                    'label' => 'Study Centre',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'visible' => ((\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasRegionalCenterRole()) && empty($searchModel->rc_level) ),
                                    'value'=>function($model){
                                        return !empty($model->AiCode)? $model->AiCode.'-'.$model->AiName : '';
                                    
                                    }
                                ],
                                [
                                    'attribute' => 'stuEnroll',
                                    'label' => 'Enrollment No',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'attribute' => 'name',
                                    'label' => 'Name',
                                    'filter' => false,
                                    'sortLinkOptions' => ['class' => 'sort'],
                                ],
                                [
                                    'label'=>'subject_code',
                                    'label' => 'Subject',
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        return !empty($model->subject_code) ? $model->subject_code ."-". $model->subjectName: '';
                                    },
                                ],
                                [
                                    'attribute' => 'mediumName',
                                    'label' => 'Medium',
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        return !empty($model->mediumName) ? $model->mediumName : '';
                                    },
                                ],

                                [
                                    'attribute' => 'tma_allocated_date',
                                    'label' => 'Allocation Date',
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'format' => 'raw',
                                    'filter' => false,
                                    'value' => function ($model) {
                                        return !empty($model->tma_allocated_date) ?  date('d-m-Y', strtotime($model->tma_allocated_date)) : '-';
                                    },
                                ],

                                [
                                    
                                    'label' => 'No. of Allocated Days',
                                    'format' => 'raw',
                                    'filter' => false,
                                    'value' => function ($model) {
                                        $currentDateTime = date_create(date('Y-m-d'));
                                        $tmaAllocatedDate = date_create($model->tma_allocated_date);
                                        $dateDiff = date_diff($currentDateTime,$tmaAllocatedDate);

                                        return !empty($model->tma_allocated_date) ? $dateDiff->format("%a days") : '-';
                                    },
                                ],

                                [
                                    'attribute' => 'subExpName',
                                    'label' => 'Subject Expert',
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                       
                                        $studyCenterName = "";
                                        if(!empty($model->subjectExpert->studyCenter->code)){
                                            $studyCenterName = ' - ('.$model->subjectExpert->studyCenter->code.'-'.$model->subjectExpert->studyCenter->name .')';
                                        }
                                        return !empty($model->subExpName) ? $model->subExpName.' - '.($model->subjectExpert->application_no) .'- ('.$model->subjectExpert->regional_code.'-'.$model->subjectExpert->regionalCode->name.')' . 
                                        $studyCenterName : '-';
                                    },
                                ],
                                
                                
                            ],
                        ]);

                $gridView->end();
                ?>
            </div>
        </section>
    



<?php
    $form = ActiveForm::begin([
        'id' => 'indexForm',
        'action' => ['/student/allocated-and-un-evaluated-tma'],
        'options' => [
            'autocomplete' => 'off'
        ],
    ]);
?>
<?= Html::hiddenInput('studentIds', '', ['id' => 'selectedStudents'])?>
<?= Html::hiddenInput('subjectCode', '', ['subjectCode' => 'selectedSubjectStudents'])?>
<?php ActiveForm::end(); ?>