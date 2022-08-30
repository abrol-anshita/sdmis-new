<?php
use yii\helpers\Url;

$this->title = "Add Short Fee";
$this->params['breadcrumb'][] = ['label' => 'Dashboard / Study Center / Add Short Fee', 'url' => Url::toRoute(['home/index'])];
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<!-- Main container -->
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>
<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
        <?= $this->render('/layouts/partials/flash-message.php') ?>
       <div class="col-md-12 col-sm-12 col-xs12 cmt-20">
        <div class="adm-basicBlock white adm-u-pad20_25">
                    <?=  $this->render('partials/_short-fee-form.php', [
                        'model' => $model,
                        ]);
                    ?>
                </div>
            </div>  
    </div>
</div>

