<?php
use common\models\Student;
use common\models\StudentFee;
use common\models\StudentExamSubject;
use yii\helpers\Url;

$this->title = 'E-Services';
$urls = common\models\Eservice::getURL();        
?>


<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">
                    <?= $this->render('partials/_dashboard-header.php', ['eservice']); ?>
                    
                    <div class="counters__wrapper">
                        <div class="row">  
                            <div class="col-12">
                                <?= $this->render('/layouts/partials/flash-message.php') ?> 
                                <div class="page__head">
                                    <div class="page__head-category">
                                        Admission
                                    </div>
                                    <div class="page__head-applied">
                                        <span class="stream-for">Stream <?= Yii::$app->student->identity->stream_code ?></span>
                                        <span class="course-for"><?= common\models\Course::getNameByCode(Yii::$app->student->identity->course_code) ?></span>
                                    </div>
                                </div>
                                <div class="counters__wrapper__main">
                                    <div class="counters__wrapper__main--tile clr1">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Basic Details Change
                                        </div>
                                         
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <?php $relatedEservices =  common\models\Eservice::getBasicDetailChange() ?>
                                                <?php foreach ($relatedEservices as $eservice): ?>
                                                <?php if($eservices[$eservice]['is_active'] == \common\models\caching\ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == \common\models\caching\ModelCache::IS_DELETED_NO){ ?>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']].$eservices[$eservice]['guid'] ?>"><?php echo $eservices[$eservice]['title'] . " - Rs " .  $eservices[$eservice]['fee']; ?></a></li> 
                                                <?php } ?>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr2">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Basic Details Correction
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                             <ul>
                                                <?php $relatedEservices =  common\models\Eservice::getBasicDetailCorrection() ?>
                                                <?php foreach ($relatedEservices as $eservice): ?>
                                                 <?php if($eservices[$eservice]['is_active'] == \common\models\caching\ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == \common\models\caching\ModelCache::IS_DELETED_NO){ ?>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']].$eservices[$eservice]['guid'] ?>"><?php echo $eservices[$eservice]['title'] . " - Rs " .  $eservices[$eservice]['fee']; ?></a></li> 
                                                 <?php } ?>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr3">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Other Details Change
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                             <ul>
                                                <?php $relatedEservices =  common\models\Eservice::getOtherDetailsChange() ?>
                                                <?php foreach ($relatedEservices as $eservice): ?>
                                                 <?php if($eservices[$eservice]['is_active'] == \common\models\caching\ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == \common\models\caching\ModelCache::IS_DELETED_NO){ ?>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']].$eservices[$eservice]['guid'] ?>"><?php echo $eservices[$eservice]['title'] . " - Rs" .  $eservices[$eservice]['fee']; ?></a></li> 
                                                 <?php } ?>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr4"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Other Details Change
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                             <ul>
                                                <?php $relatedEservices =  common\models\Eservice::getOtherDetailsChange2() ?>
                                                <?php foreach ($relatedEservices as $eservice): ?>
                                                 <?php if($eservices[$eservice]['is_active'] == \common\models\caching\ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == \common\models\caching\ModelCache::IS_DELETED_NO && $eservices[$eservice]['id'] != common\models\Eservice::DIVYANG){ ?>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']].$eservices[$eservice]['guid'] ?>"><?php echo $eservices[$eservice]['title'] . " - Rs " .  $eservices[$eservice]['fee']; ?></a></li> 
                                                 <?php } ?>
                                                <?php if($eservices[$eservice]['is_active'] == \common\models\caching\ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == \common\models\caching\ModelCache::IS_DELETED_NO && $eservices[$eservice]['id'] == common\models\Eservice::DIVYANG 
                                                        &&  in_array(Yii::$app->student->identity->disability_id, common\models\Eservice::validDisabilities())){ ?>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']].$eservices[$eservice]['guid'] ?>"><?php echo $eservices[$eservice]['title'] . " - Free "  ?></a> <span class="new--highlighterV2">New</span></li>
                                                 <?php } ?>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div> 
                                    <div class="counters__wrapper__main--tile clr5"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Subject / Study Center
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                             <ul>
                                                <?php $relatedEservices =  common\models\Eservice::getSubjectChange() ?>
                                                <?php foreach ($relatedEservices as $eservice): ?>
                                                 <?php if($eservices[$eservice]['is_active'] == \common\models\caching\ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == \common\models\caching\ModelCache::IS_DELETED_NO){ ?>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']].$eservices[$eservice]['guid'] ?>"><?php echo $eservices[$eservice]['title'] . " - Rs " .  $eservices[$eservice]['fee']; ?></a></li> 
                                                 <?php } ?>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div> 
                                    <div class="counters__wrapper__main--tile clr6"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Documents Change
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                             <ul>
                                                <?php $relatedEservices =  common\models\Eservice::getDocumentChange();?>
                                                <?php foreach ($relatedEservices as $eservice):?>
                                                 <?php if($eservices[$eservice]['is_active'] == \common\models\caching\ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == \common\models\caching\ModelCache::IS_DELETED_NO){ ?>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']].$eservices[$eservice]['guid'] ?>"><?php echo $eservices[$eservice]['title'] . " - Rs " .  $eservices[$eservice]['fee']; ?></a></li> 
                                                 <?Php } ?>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div> 
                                    <div class="counters__wrapper__main--tile clr6"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Exam Centre
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <?php if(Yii::$app->student->identity->enrollment_no == '100112183010'): ?>
                                                <ul>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= Url::toRoute(['home/change-exam-center'])?>">Change Exam centre</a></li> 
                                                </ul>
                                            <?php endif; ?>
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
</div> 