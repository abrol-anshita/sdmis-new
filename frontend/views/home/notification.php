<?php

use yii\helpers\Html;
use yii\helpers\Url;
$eserviceList = \common\models\Eservice::getList();
?>
<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">
                    <?= $this->render('partials/_dashboard-header.php'); ?>
                    <div class="inner__wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="inner__wrapper__head">
                                    Notification
                                    <a href="<?= Yii::$app->homeUrl; ?>" class="button--right-res button--small button--radius button--theme">Back</a>
                                </div>
                                <div class="inner__wrapper__main">
                                    <ul class="list__view">
                                        <?php if(!empty($comments)): ?>
                                            <?php foreach ($comments as $key => $comment) { 
                                                 $eservice = '';
                                                if(!empty($comment['student_eservice_id'])){
                                                    $eservice = common\models\StudentEservice::findById($comment['student_eservice_id']);
                                                }
                                                ?>
                                                <li class="list__view__card">
                                                    <div class="list__view__card--content">
                                                        <?= !empty($eservice) ? $eserviceList[$eservice['eservice_id']]. "-":'' ; ?> 
                                                        <?= !empty($comment['message']) ? $comment['message']: $comment['type'] ; ?> 
                                                        <span class="meta--info"><?= date('D M d Y H:i:s', $comment['created_on']);?></span>
                                                    </div>
                                                </li>
                                            <?php }?>
                                        <?php endif; ?>
                                    </ul>       
                                </div>
                            </div>
                        </div>
                    </div>
                    </div> 
                </div>   
            </div>
        </div>
    </div>
</div> 