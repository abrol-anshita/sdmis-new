<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;
use yii\bootstrap\ActiveForm;

$this->title = 'Allocated and Evaluation Pending TMA List';
$this->params['breadcrumbs'][] = ['label' => $this->title];
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$params['selectCols'] = array('id', 'subjectCode');
$this->registerJs('TmaController.createUpdate()');



$actionDropdown = "<div class='cog-select'>"
            . "<select class='chzn-select selectAction'"
            . "<option value=''>Select Action</option>"
            . "<option value='bulkTmaUnallocate'>Un-Allocate Tma</option>";
            $actionDropdown .= "</select>"
            . "</div>"
            . "<a href='javascript:;' class='button small grey js-bulk_unallocate_student_tma'>Apply</a>";
?>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
        <section class="widget__wrapper">
            <div class="table__structure table__structure-scrollable">
                <div class="table__structure__head">
                    <div class="section-head">
                        <div class="section-head--title"><?= $this->title ?></div>
                        <div class="section-head__optionSets">
                            <div class="section-head__optionSets--filter"><i class="fa fa-search"></i>&nbsp;&nbsp;Search <i class="icon fa fa-angle-down"></i></div>
                             
                        </div>
                    </div>
                    <?= $this->render('partials/_tma-allocated-and-unevaluated-search-form.php', ['model' => $searchModel]) ?>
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
                            'layout' => "<div class='table--additionalOptions'><div class='select-section'>$actionDropdown</div><div class='badges'></div></div><div class='table__bottom-section table__bottom-section--border-bottom'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>\n<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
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
                                    'header' => 'Regional Code',
                                    'filter' => false,
                                    'visible' => (\Yii::$app->user->hasAdminRole()),
                                    'value'=>function($model){
                                       
                                        return !empty($model->RCName)? $model->RCCode.'-'.$model->RCName : '';
                                    
                                    }
                                ],
                                [
                                    'attribute' => 'AiCode',
                                    'header' => 'Study Center',
                                    'filter' => false,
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
                                    'label'=>'subjectCode',
                                    'sortLinkOptions' => ['class' => 'sort'],
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        return !empty($model->subjectCode) ? $model->subjectCode ."-". $model->subjectName: '';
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
        'action' => ['/student/allocated-and-un-evaluated-tma'],
        'options' => [
            'autocomplete' => 'off'
        ],
    ]);
?>
<?= Html::hiddenInput('studentIds', '', ['id' => 'selectedStudents'])?>
<?= Html::hiddenInput('subjectCode', '', ['subjectCode' => 'selectedSubjectStudents'])?>
<?php ActiveForm::end(); ?>