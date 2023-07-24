<?php
use common\models\Student;
use common\models\Stream;
use common\models\Course;
use common\models\caching\ModelCache;

$controller  = Yii::$app->controller->id;
$action = Yii::$app->controller->action->id;

$dashboardCls = $resultsCls = $eservicesCls = $notificationCols = '';
if($controller === 'home' && $action === 'dashboard') {
    $dashboardCls = 'active';
}

if($controller === 'home' && $action === 'dashboard-notifications') {
    $notificationCols = 'active';
}

if($controller === 'result') {
    $resultsCls = 'active';
}
if($controller === 'home' && $action === 'e-services') {
    $eservicesCls = 'active';
}

$studentData = Yii::$app->student->identity;
?>
<div class="student-dashboard__content__header">
    <ul class="menu-section">
        <li class="<?= $dashboardCls?>">
            <a href="<?= \yii\helpers\Url::toRoute(['/home/dashboard']) ?>"><span class="fa fa-clipboard"></span> Admission</a>
        </li>
        <li class="<?= $notificationCols?>">
            <a href="<?= \yii\helpers\Url::toRoute(['/home/dashboard-notifications']) ?>">
                <span class="fa fa-bell"></span>  Notifications</a>
        </li>
        <li class="<?= $resultsCls ?> hide">
            <a href="javascript:;"><span class="fa fa-bullhorn"></span> Exam &amp; Results</a>
        </li>
        <?php if ($studentData->pay_status == 1): ?>
            <li class="<?= $eservicesCls ?>">
                <a href="<?= \yii\helpers\Url::toRoute(['/home/e-services']) ?>"><span class="fa fa-tasks"></span> E-Services</a>
            </li>
        <?php endif; ?>
        <?php if($studentData->stream_code != Stream::STREAM_5CODE): ?>
            <?php $isEligibleForSrSecondary = Student::isEligibleForSrSecondary($studentData->id); ?>
            <?php if ($isEligibleForSrSecondary['status'] == true): ?>
                <li>
                    <a href="<?= \yii\helpers\Url::toRoute(['/home/migrate-student']) ?>"><span class="fa fa-book"></span> Apply for Sr. Secondary</a>
                </li>
            <?php endif; ?>
            <?php 
            $studentParentChild = \common\models\StudentParentChild::findByStudentId($studentData->id,[
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            ]);
            if (!empty($studentParentChild['parent_id'])): 
            ?>
                <li>
                    <a href="<?= \yii\helpers\Url::toRoute(['/home/migrate-student-login','isParent' => true]) ?>"><span class="fa fa-link"></span> Go to <?= $studentParentChild->parent->courseCode->name; ?></a>
                </li>
            <?php endif; ?>
            <?php 
            $studentParentChild = \common\models\StudentParentChild::findByStudentId($studentData->id,[
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            ]);
            
            if (!empty($studentParentChild['child_id'])): 
            ?>
                <li>
                    <a href="<?= \yii\helpers\Url::toRoute(['/home/migrate-student-login','isChild' => true]) ?>"><span class="fa fa-link"></span> Go to <?= $studentParentChild->child->courseCode->name; ?></a>
                </li>
            <?php endif; ?>
        <?php endif; ?>
                
        <!--Level change for OBE.-->
        <?php if($studentData->stream_code == Stream::STREAM_5CODE): ?>
            <?php $isEligibleForLevelChange = Student::isEligibleForLevelChange($studentData->id); ?>
                <?php 
                    if ($isEligibleForLevelChange['status'] == true): 
                    $nextCourse = Student::checkForNextLevelCourseName($studentData->id);    
                ?>
                    <li>
                        <a href="<?= \yii\helpers\Url::toRoute(['/home/migrate-student']) ?>"><span class="fa fa-book"></span> Apply for <?= Course::getNameByCode($nextCourse); ?></a>
                    </li>
                <?php endif; ?>
                <?php 
                    $studentParentChild = \common\models\StudentParentChild::findByStudentId($studentData->id,[
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    ]);
                    if (!empty($studentParentChild['parent_id'])): 
                    ?>
                        <li>
                            <a href="<?= \yii\helpers\Url::toRoute(['/home/migrate-student-login','isParent' => true]) ?>"><span class="fa fa-link"></span> Go to <?= $studentParentChild->parent->courseCode->name; ?></a>
                        </li>
                <?php endif; ?>
                <?php 
                    $studentParentChild = \common\models\StudentParentChild::findByStudentId($studentData->id,[
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    ]);
                    
                    if (!empty($studentParentChild['child_id'])): 
                    ?>
                        <li>
                            <a href="<?= \yii\helpers\Url::toRoute(['/home/migrate-student-login','isChild' => true]) ?>"><span class="fa fa-link"></span> Go to <?= $studentParentChild->child->courseCode->name; ?></a>
                        </li>
                <?php endif; ?>
        <?php endif; ?>
        
        
        <li class="menu-icon">
            <a href="javascript:;"><span class="fa fa-bars"></span> Menu</a>
        </li>
        <li class="dropdown notify">
            <?php $comments = \common\models\Notification::getStudentAllOtherComments(Yii::$app->student->id) ?>
            <a class="dropdown-toggle" data-toggle="dropdown">
                <div class="icon">
                    <span class="fa fa-bell"></span>
                    <span class="notify--counter"><?= count($comments); ?></span>
                </div> 
                Notifications
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <?php if (count($comments) > 0): ?>
                    <h5 class="dropdown-header">Notifications</h5>
                    <?php foreach (array_slice($comments, 0, 3) as $key => $comment) { ?>
                        <a class="dropdown-item" href="javascript:;"><?= components\Helper::shortStr($comment['message'], $len = 80, FALSE, TRUE) ?><span class="date"><?= date('D M d Y H:i A', $comment['created_on']); ?></span></a>
                    <?php } ?>
                    <a class="dropdown-item all--notify" href="<?= \yii\helpers\Url::toRoute(['/home/notification']) ?>">View All</a>    
                <?php endif; ?>
            </div> 
        </li>
    </ul>
</div>
