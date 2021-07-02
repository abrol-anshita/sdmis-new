<?php

use yii\helpers\Html;
use common\models\OtherTransaction;
use common\models\Student;

$this->title = 'View Transaction Details';

?>
   
<?= $this->render('/layouts/partials/_breadcrumb.php') ?>

<div class="page-main-content">

    <section class="container" >
        <div class="content-wrap">
        <?php if (!empty(\Yii::$app->session->has('backUrl'))): ?> 
         
                <a class="button blue pull-right small" href="<?= \Yii::$app->session->get('backUrl') ?>"> <i class="fa fa-arrow-left" aria-hidden="true"></i> Back </a>
        
        <?php endif; ?>
            
            <?= $this->render('partials/_view-payment-history-details.php',['model' => $model]) ?>
        </div>
    </section>
</div>