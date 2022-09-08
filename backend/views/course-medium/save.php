<?php
use yii\helpers\Html;
use \yii\helpers\Url;

$label = "Course Medium";
$url =  Url::toRoute(['/course-medium/index']);

$this->title = (isset($model->course_code) && $model->course_code > 0) ? "Update Course Group" : "Create Course Medium";
$this->title = $title;

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['/home/index'])];
$this->params['breadcrumb'][] = ['label' => $label, 'url' =>$url];
$this->params['breadcrumb'][] = ['label' => $title, 'class' => 'active'];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized"></div>
    <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
        <div class="adm-basicBlock white adm-u-pad20_25">
            <?= $this->render('/layouts/partials/flash-message.php') ?>
            <?= $this->render('partials/_form.php',['model' => $model]) ?>
        </div>
    </div>
</div>