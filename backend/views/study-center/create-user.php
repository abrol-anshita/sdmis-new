<?php

use yii\helpers\Url;
$this->title = "Create Study Center Users";
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Study Center Manager', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];

?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
                <?= $this->render('/layouts/partials/flash-message.php') ?>
                <section class="widget__wrapper">
                    <?= $this->render('partials/_user-form.php',['model' => $model, 'results' => isset($results) ? $results: []]) ?>
                </section>
    </div>
</div>

