<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Course Group Subject Manager';
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="table__structure table__structure-scrollable">
                            <div class="table__structure__head">
                                <div class="section-head">
                                    <div class="section-head--title"><?= $this->title?></div>
                                    <div class="section-head__optionSets">
                                        <div class="section-head__optionSets--filter">Advance Search <i class="icon fa fa-angle-down"></i></div>
                                        <div class="section-head__optionSets--addButton">
                                            <a class="" href="<?= yii\helpers\Url::toRoute(['course-group-subject/save']) ?>"><i class="fa fa-plus"></i> New</a>
                                        </div>
                                    </div>
                                </div>
                                <?= $this->render('partials/_search-form.php', ['model' => $searchModel]) ?>
                            </div>
                            <?php
                            $gridView = GridView::begin([
                                'options' => [
                                    'class' => 'table-responsive scrolling'
                                ],
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                'layout' => "{items}\n{summary}\n<div class='pull-right'>{pager}</div>",
                                'dataProvider' => $dataProvider,
                                //'filterModel' => $searchModel,
                                'filterSelector' => "input[name='CourseSearch[search]']",
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                'columns' => [
                                    [
                                        'attribute' => 'course_group_id',
                                        'label' => 'Course Group',
                                        'value' => function ($data) {
                                            return (isset($data->courseGroup->name)) ? $data->courseGroup->name : NULL;
                                        },
                                        'filter' => false,
                                    ],
                                    [
                                        'attribute' => 'course_id',
                                        'label' => 'Course',
                                        'value' => function ($data) {
                                            return (isset($data->course->name)) ? $data->course->name : NULL;
                                        }
                                    ],
                                    [
                                        'attribute' => 'subject_id',
                                        'label' => 'Subject',
                                        'value' => function ($data) {
                                            return (isset($data->subject->name)) ? $data->subject->name : NULL;
                                        }
                                    ],
                                    [
                                        'header' => 'Action',
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '{update} {delete}',
                                        'buttons' => [
                                            'update' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-pencil"></i>', yii\helpers\Url::toRoute(['course-group-subject/save', 'id' => $model->id]), [
                                                    'title' => Yii::t('yii', 'Update'),
                                                    'class' => 'update'
                                                ]);
                                            },
                                            'delete' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-trash"></i>', yii\helpers\Url::toRoute(['course-group-subject/delete', 'id' => $model->id]), [
                                                    'title' => Yii::t('yii', 'Delete'),
                                                    'data-confirm' => Yii::t('yii', 'Are you sure to delete this record?'),
                                                    'data-method' => 'post',
                                                    'data-pjax' => '0',
                                                    'class' => 'delete',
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
                        </div>
                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>