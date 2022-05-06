<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $searchModel common\models\search\BlockSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */


$this->title = ' Student Result Manager';
$url =  Url::toRoute(['/block-date/save']);
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data': '';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Student Manager', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];


?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
<div class="adm-c-alert__customized">
<?= $this->render('/layouts/partials/flash-message.php') ?>
</div>
    <section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">
            <div class="adm-c-tableGrid__wrapper__head">
            <?=
            $this->render('/common/student/result-summary.php', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'title' => $this->title,
                'url' => 'student',
                'actionUrl' => 'student/view-details'
            ]);
            ?>
        </div>
        </div>
    </section>
</div>