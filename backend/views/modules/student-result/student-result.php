<?php
$this->title = 'Student Result Manager';
$noDataClass = ($dataProvider->getTotalCount() <= 0) ? ' no-data' : '';
$searchUrl = Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;
?>
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>
<div class="page-main-content">
    <section class="container" >
        <div class="content-wrap">
            <?=
            $this->render('/student-result/student-result.php', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'title' => $this->title,
                'searchUrl' => $searchUrl,
            ]);
            ?>
        </div>
    </section>
</div>