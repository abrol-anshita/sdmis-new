<?php
use yii\helpers\Html;
use \yii\helpers\Url;

$label = "Video Gallery";
$url =  Url::toRoute(['/video-gallery/index']);

$this->title = (isset($model->code) && $model->code > 0) ? "Update Course" : "Create Course";
$this->title = $title;

$this->params['breadcrumb'][] = ['label' => 'Dashboard / Masters', 'url' => Url::toRoute(['/home/index'])];
$this->params['breadcrumb'][] = ['label' => $label, 'url' =>$url];
$this->params['breadcrumb'][] = ['label' => $title, 'class' => 'active'];
?>
<!-- Header Title -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
    <!-- Header title End -->

<?php
$this->title = (isset($model->guid) && $model->id > 0) ? "Update Video Gallery" : "Add Video Gallery";
?>

<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
    </div>

    <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
        <div class="adm-basicBlock white adm-u-pad20_25">
            <?= $this->render('/layouts/partials/flash-message.php') ?>
            <?= $this->render('partials/_form.php',['model' => $model]) ?>
        </div>
    </div>
</div>