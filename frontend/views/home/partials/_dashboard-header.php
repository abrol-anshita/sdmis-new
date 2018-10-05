<?php

use yii\helpers\Html;
?>

<div class="student-dashboard__content__header">
    <ul class="menu-section">
        <li class="active">
            <a href="<?= \yii\helpers\Url::toRoute(['/home/dashboard'])?>"><span class="fa fa-clipboard"></span> Admission</a>
        </li>
        <li>
            <a href="#"><span class="fa fa-bullhorn"></span> Exam &amp; Results</a>
        </li>
        <li>
            <?php if (Yii::$app->student->identity->existing_learner == 0) { ?>
                <a href="<?= \yii\helpers\Url::toRoute(['/home/e-services'])?>"><span class="fa fa-tasks"></span> E-Services</a>
            <?php } else{ ?>
                        <a href="#"><span class="fa fa-tasks"></span> E-Services</a> 
            <?php } ?>
            
        </li>
        <li class="menu-icon">
            <a href="javascript:;"><span class="fa fa-bars"></span> Menu</a>
        </li>
        <li class="dropdown notify">
            <?php $comments = \common\models\Notification::getStudentOtherComments(Yii::$app->student->identity->id) ?>
            <a class="dropdown-toggle" data-toggle="dropdown">
                <div class="icon">
                    <span class="fa fa-bell"></span>
                    <span class="notify--counter"><?= count($comments); ?></span>
                </div> 
                Notifications
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <?php if(count($comments) > 0): ?>
                    <h5 class="dropdown-header">Notifications</h5>
                    <?php foreach (array_slice($comments, 0, 3) as $key => $comment) { ?>
                        <a class="dropdown-item" href="#"><?= $comment['message']?><span class="date"><?= date('D M d Y H:i:s', $comment['created_on']);?></span></a>
                    <?php }?>
                        <a class="dropdown-item all--notify" href="<?= \yii\helpers\Url::toRoute(['/home/notification']) ?>">View All</a>    
                <?php endif; ?>
            </div> 
        </li>
    </ul>
</div>
