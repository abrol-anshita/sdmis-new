<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
$this->title = 'Update Student';
$this->params['breadcrumb'][] = ['label' => $this->title,  'class' => 'active'];
?>
<?= \backend\widgets\breadcrumb\BreadcrumbWidget::widget() ?>

<div class="adm-c-mainContainer">
    <div class="adm-c-alert__customized">
      <?= $this->render('/layouts/partials/flash-message.php') ?>
    </div>

        <div class="adm-c-tableGrid  adm-c-tableGrid-xs design2">
            <div class="adm-c-tableGrid__wrapper">
               
                <section class="adm-c-tableGrid__wrapper__head">
                    <div class="adm-basicBlock white adm-u-pad20_25">
                        <?=  $this->render('partials/_edit-basic-detail.php', [
                        'model' => $model,
                        'studentModel' => $studentModel
                        ]); 
                        ?>
                        </div>
                </section>
            </div>
        </div>
    </div>
