<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'View Remark';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Study Center / Summary', 'url' => Url::toRoute(['study-center/add-remark'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
                   <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
                        <div class="adm-c-tableGrid__wrapper">
                            <div class="adm-c-tableGrid__container">
                                <div class="table__structure table__structure-scrollable">
                                    <div class="table__structure__head"></div>
                            <?php
                            $gridView = GridView::begin([
                                'tableOptions' => [
                                    'class' => 'table'
                                ],
                                'dataProvider' => $dataProvider,
                                'summary' => "<div class='summary'>Showing <b>{begin} - {end}</b> of <b>{totalCount}</b> items.</div>",
                                
                                'emptyTextOptions' => ['class' => 'empty text-center'],
                                'formatter' => ['class' => 'yii\i18n\Formatter', 'nullDisplay' => ''],
                                'pager' => [
                                    'prevPageLabel' => 'Previous',
                                    'nextPageLabel' => 'Next',
                                ],
                                'columns' => [
                                    [
                                        'class' => 'yii\grid\SerialColumn'
                                    ],
                                    [
                                        'label' => 'Remarks',
                                        'attribute' => 'message',
                                        'filter' => false,
                                        'sortLinkOptions' => ['class' => 'sort'],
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