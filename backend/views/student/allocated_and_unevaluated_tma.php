<?php
use yii\helpers\Url;
$this->title = 'Unallocated and Evaluation Pending TMA List';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Student / Un-Allocate TMA ', 'url' => Url::toRoute(['student/allocated-and-un-evaluated-tma'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized" >
                    <?= $this->render('/layouts/partials/flash-message.php') ?>
                    <?=
                    $this->render('/common/student/allocated_and_unevaluated_tma.php', [
                        'searchModel' => $searchModel,
                        'dataProvider' => $dataProvider,
                        'regionalCenterCode' => $regionalCenterCode,
                        'title' => $this->title,
                    ]);
                    ?>
                </div>
            </div>