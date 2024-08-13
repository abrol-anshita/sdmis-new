<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
?>
<div class="modal-dialog" role="document">

    <div class="modal-content">
        <?php
        $form = ActiveForm::begin([
                    'id' => 'createBatchForm',
                    'action' => (isset($url)) ? $url : '',
                    'enableAjaxValidation' => false,
                    'enableClientValidation' => true,
                    'options' => [
                        'class' => 'horizontal-form',
                        'autocomplete' => 'off'
                    ],
        ]);
        ?>
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title"><i class="fa fa-book"> </i> Create Batch</h4>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12 col-xs-12">
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <?=
                            $form->field($model, 'no_of_batches')->textInput([
                                'autofocus' => false,
                                'type' => 'number',
                                'class' => 'form-control only-number',
                                'placeholder' => 'No. of Batches',
                                'maxlength' => true,
                            ])->label(false)
                            ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="modal-footer">
            <?= Html::submitButton('Save', ['class' => 'button blue small classSubmitBtn', 'name' => 'class-button']) ?>
            <?= Html::resetButton('Reset', ['class' => 'button grey small', 'name' => 'class-button']) ?>
            <button type="button" class="button grey small has-margin-left-10" data-dismiss="modal" aria-label="Close">
                Close
            </button>
        </div>
        <?php ActiveForm::end(); ?>
        <!-- /.modal-content -->

        <div class="page-main-content">
            <section class="container" >
                <div class="content-wrap">
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <section class="widget__wrapper">
                                <div class="table__structure table__structure-scrollable">
                                    <?php Pjax::begin(['id' => 'pcpBatchList']); ?>
                                    <?php
                                    $gridView = GridView::begin([
                                        'tableOptions' => [
                                            'class' => 'table'
                                        ],
                                        'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                        'layout' => "<div class='table__bottom-section table__bottom-section--border-bottom'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>\n<div class='table-responsive scrolling $noDataClass'>{items}</div>\n<div class='table__bottom-section'><div class='summary'>{summary}</div>\n<div class='table__bottom-section--pagination'>{pager}</div></div>",
                                        'dataProvider' => $dataProvider,
                                        'emptyTextOptions' => ['class' => 'empty text-center'],
                                        'pager' => [
                                            'options' => ['class' =>  'pagination  cmr-10'],
                                            'prevPageLabel' => 'Previous',
                                            'nextPageLabel' => 'Next',
                                            'firstPageLabel' => '<<',
                                            'lastPageLabel' => '>>',
                                            'linkOptions' => ['class' => 'page-link'],
                                            'linkContainerOptions' => ['class' => 'page-item']
                                        ],
                                        'columns' => [
                                            [
                                                'class' => 'yii\grid\SerialColumn'
                                            ],
                                            [
                                                'attribute' => 'name',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->name;
                                                },
                                            ],
                                            [
                                                'attribute' => 'medium_code',
                                                'label' => 'Medium',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->mediumCode->name;
                                                },
                                            ],
                                            [
                                                'attribute' => 'subject_code',
                                                'label' => 'Subject',
                                                'filter' => false,
                                                'sortLinkOptions' => ['class' => 'sort'],
                                                'value' => function ($model) {
                                                    return $model->subjectCode->name;
                                                },
                                            ],
                                            [
                                                'header' => 'ACTION',
                                                'class' => 'yii\grid\ActionColumn',
                                                'template' => '{delete}',
                                                'buttons' => [
                                                    'delete' => function ($url, $model, $key) {
                                                        return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['modules/study-center/pcp-batch-delete', 'guid' => $model->guid]), [
                                                            'title' => Yii::t('yii', 'Delete'),
                                                            'class' => 'delete deleteRecord'
                                                        ]);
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
                                    <?php Pjax::end() ?>
                                </div>
                            </section>
                        </div> 
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
<!-- /.modal-dialog -->