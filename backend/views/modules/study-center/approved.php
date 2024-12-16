<?php

use yii\helpers\Url;

$this->title = 'Approved Student Manager';
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Study Center Manager', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
$this->params['breadcrumbMenu'][] = ['label' => 'Search', 'icon' => 'fa fa-search', 'url' => "javascript:;", 'class' => 'js-searchBreadcrumb'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
        <div class="adm-c-tableGrid__wrapper">
        <?=
            $this->render('/common/student/index.php', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'title' => $this->title,
                'url' => 'modules/study-center',
                'showBulkExamReg' => ( Yii::$app->user->can(\common\models\AuthItem::STUDY_CENTER_APPROVED_STUDENT_REGISTER_FOR_EXAM) && !empty($searchModel['academic_year_code']) && $searchModel['stream_code'] == \common\models\Stream::STREAM_5CODE),
                'actionUrl' => 'modules/study-center/view-details',
                'searchUrl' => 'modules/study-center/approved',
            ]);
        ?>
        </div>
    </div>
</div>
