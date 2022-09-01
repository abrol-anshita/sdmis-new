<?php
use yii\helpers\Url;
$this->title = 'Student Attendance';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';

$this->params['breadcrumb'][] = ['label' => 'Dashboard ', 'url' => Url::toRoute(['modules/maker/attendance'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<section class="adm-c-tableGrid  adm-c-tableGrid-xs design2" >
        <div class="adm-c-tableGrid__wrapper">  
            <div class="adm-c-tableGrid__wrapper__head">
                <?=
                $this->render('/common/student/attendance.php', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'title' => $this->title,
                    'url' => 'modules/maker',
                    'actionUrl' => 'maker/view-details'
                ]);
                ?>
            </div>
        </div>
</section>
