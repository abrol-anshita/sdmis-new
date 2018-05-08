<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'Country Manager';
$this->params['breadcrumbs'][] = ['label' => 'Country'];
?>
<div class="page__bar">
<div class="container">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="section">
                <h2 class="section__heading"><?= $this->title ?></h2>
            </div>
        </div>
    </div>
</div>
</div>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <section class="widget__wrapper">
                        <div class="table__structure ">
                            
                            <?php
                            $delAllUrl = Yii::$app->urlManager->createUrl(['beanstalkd/delete-all', 'returl' => urlencode(Url::current())]);
                            $reqAllUrl = Yii::$app->urlManager->createUrl(['beanstalkd/requeue-all', 'returl' => urlencode(Url::current())]);
                            $btns = <<<HTML
                                            <button class="button red small pull-right  has-margin-left-10 deleteAllBtn" name="deleteAllBtn" data-url="{$delAllUrl}"><i class="fa fa-remove"></i> Delete All</button>
                                            <button class="button  blue small pull-right requeueAllBtn" name="requeueAllBtn" data-url="{$reqAllUrl}"><i class="fa fa-refresh"></i> Requeue All</button>
HTML;
                            ?>
                            <?php Pjax::begin(['id' => 'countryDataList']);?>
                            <?=GridView::widget([
                                'options' => [
                                    'class' => 'table-responsive'
                                ],
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'filterModel' => $searchModel,
                                'layout' => "{items}\n <table class='table'><tr><td>{summary}\n{pager}</td> <td>{$btns}</td></tr>",
                                'columns' => [
                                    [
                                        'attribute' => 'id',
                                        'filter' => true,
                                        'enableSorting' => true,
                                        'headerOptions' => array(
                                            'width' => '10%'
                                        ),
                                        'contentOptions' => array(
                                            'align' => 'center'
                                        ),
                                    ],
                                    [
                                        'attribute' => 'name',
                                        'filter' => true,
                                        'enableSorting' => true,
                                        'headerOptions' => array(
                                            'width' => '10%'
                                        )
                                    ],
                                    
                                    [
                                        'class' => 'yii\grid\ActionColumn',
                                        'header' => 'Data',
                                        'template' => '{data}',
                                        'buttons' => [
                                            'data' => function ($url, $model, $key) {
                                                return Html::a('<i class="fa fa-database" style="font-size:18px"></i>', '#', [
                                                            'title' => Yii::t('yii', 'View Data'),
                                                            'data-pjax' => '0',
                                                            'class' => 'btn loadDataBtn',
                                                            'data-id' => $model->id
                                                ]);
                                            },
                                        ],
                                        'headerOptions' => array(
                                            'width' => '5%',
                                        ),
                                        'contentOptions' => array(
                                            'align' => 'center'
                                        ),
                                    ],
                                    
                                    [
                                        'class' => 'yii\grid\ActionColumn',
                                        'header' => 'Delete',
                                        'template' => '{delete}',
                                        'buttons' => [
                                            'delete' => function ($url, $model, $key) {
                                                $url = '/beanstalkd/delete?id=' . $model->id . '&returl=' . urlencode(Url::current());
                                                return Html::a('<i class="fa fa-remove text-red" style="font-size:18px"></i>', $url, [
                                                            'title' => Yii::t('yii', 'Delete Job'),
                                                            'data-pjax' => '0',
                                                            'class' => "btn deleteBtn"
                                                ]);
                                            }
                                        ],
                                        'headerOptions' => array(
                                            'width' => '5%',
                                        ),
                                        'contentOptions' => array(
                                            'align' => 'center'
                                        ),
                                    ],
                                    [
                                        'class' => 'yii\grid\CheckboxColumn',
                                        'name' => 'id',
                                        'headerOptions' => array(
                                            'width' => '5%',
                                        ),
                                    ],
                                ],
                            ]);
                            
                            ?>
                            <?php Pjax::end() ?>
 
                        </div>

                    </section>
                </div> 
            </div>
        </div>
    </section>
</div>

<!-- New class Modal -->
<div id="newCountryModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="newCountryModal">
    <?php //$this->render('partials/_country-form.php', ['model' => $model, 'url' => Url::toRoute(['location/add-country'])]) ?>
</div>

<!-- Update class Modal -->
<div id="editCountryModal"  class="modal modal__wrapper fade" tabindex="-1" role="dialog"  aria-labelledby="editCountryModal"></div>