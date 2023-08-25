<?php

use common\models\Student;
use common\models\StudentFee;
use common\models\StudentExamSubject;
use common\models\caching\ModelCache;
use yii\helpers\Url;

$this->title = 'E-Services';
$urls = common\models\Eservice::getURL();
$studentModel = Yii::$app->student->identity;
$sign = Student::currencySign($studentModel->admission_type);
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
                                        <span class="stream-for">Stream <?= $studentModel->stream_code ?></span>
                                        <span class="course-for"><?= common\models\Course::getNameByCode($studentModel->course_code) ?></span>
                                    </div>
                                </div>
                                <div class="counters__wrapper__main">
                                    <div class="counters__wrapper__main--tile clr1">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                                E-Service Guidelines
                                        </div>

                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                
                                                <li>
                                                    <a class="counters__wrapper__main--tile__action--item" href="<?php \Yii::$app->params['staticHttpPath'] ?>/static/dist/pdf/SSS_NOTIFICATION-23-2022.pdf">
                                                    Norms for Basic details correction
                                                    </a>
                                                </li>
                                                        
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr1">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Basic Details Change
                                        </div>

                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <?php $relatedEservices = common\models\Eservice::getBasicDetailChange() ?>
                                                <?php foreach ($relatedEservices as $eservice): ?>
                                                    <?php if ($eservices[$eservice]['is_active'] == ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == ModelCache::IS_DELETED_NO) { ?>
                                                        <?php $fee = $studentModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC ? $eservices[$eservice]['fee'] : $eservices[$eservice]['international_fee'] ?>
                                                        <?php if (!empty($fee)): ?>
                                                            <li>
                                                                <a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']] . $eservices[$eservice]['guid'] ?>">
                                                                    <?php echo $eservices[$eservice]['title'] . " $sign" . $fee; ?>
                                                                </a>
                                                            </li>
                                                        <?php endif; ?>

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
                                                <?php $relatedEservices = common\models\Eservice::getBasicDetailCorrection() ?>
                                                <?php foreach ($relatedEservices as $eservice): ?>
                                                    <?php if ($eservices[$eservice]['is_active'] == ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == ModelCache::IS_DELETED_NO) { ?>
                                                        <?php $fee = $studentModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC ? $eservices[$eservice]['fee'] : $eservices[$eservice]['international_fee'] ?>
                                                        <?php if (!empty($fee)): ?>
                                                            <li>
                                                                <a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']] . $eservices[$eservice]['guid'] ?>">
                                                                    <?php echo $eservices[$eservice]['title'] . " $sign" . $fee; ?>
                                                                </a>
                                                            </li>
                                                        <?php endif; ?> 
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
                                                <?php $relatedEservices = common\models\Eservice::getOtherDetailsChange() ?>
                                                <?php foreach ($relatedEservices as $eservice): ?>
                                                    <?php if ($eservices[$eservice]['is_active'] == ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == ModelCache::IS_DELETED_NO) { ?>
                                                        <?php $fee = $studentModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC ? $eservices[$eservice]['fee'] : $eservices[$eservice]['international_fee'] ?>
                                                        <?php if(!empty($fee)): ?>
                                                            <li>
                                                                <a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']] . $eservices[$eservice]['guid'] ?>">
                                                                    <?php echo $eservices[$eservice]['title'] . " $sign" . $fee; ?>
                                                                </a>
                                                            </li>
                                                        <?php endif;?> 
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
                                                <?php $relatedEservices = common\models\Eservice::getOtherDetailsChange2() ?>
                                                <?php foreach ($relatedEservices as $eservice): ?>
                                                    <?php if ($eservices[$eservice]['is_active'] == ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == ModelCache::IS_DELETED_NO && $eservices[$eservice]['id'] != common\models\Eservice::DIVYANG) { ?>
                                                        <?php $fee = $studentModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC ? $eservices[$eservice]['fee'] : $eservices[$eservice]['international_fee'] ?>
                                                        <?php if(!empty($fee)): ?>
                                                            <li>
                                                                <a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']] . $eservices[$eservice]['guid'] ?>">
                                                                    <?php echo $eservices[$eservice]['title'] . " $sign" . $fee; ?>
                                                                </a>
                                                            </li>
                                                        <?php endif;?>
                                                         
                                                    <?php } ?>
                                                    <?php if ($eservices[$eservice]['is_active'] == ModelCache::IS_ACTIVE_YES 
                                                            && $eservices[$eservice]['is_deleted'] == ModelCache::IS_DELETED_NO 
                                                            && $eservices[$eservice]['id'] == common\models\Eservice::DIVYANG 
                                                            && in_array($studentModel->disability_id, common\models\Eservice::validDisabilities()) 
                                                            && $studentModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC) { ?>
                                                        <li>
                                                            <a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']] . $eservices[$eservice]['guid'] ?>">
                                                                <?php echo $eservices[$eservice]['title'] . " - Free " ?>
                                                            </a> 
                                                            <span class="new--highlighterV2">New</span>
                                                        </li>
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
                                                <?php $relatedEservices = common\models\Eservice::getSubjectChange() ?>
                                                <?php foreach ($relatedEservices as $eservice):     
                                                    ?>
                                                    <?php if (isset($eservices[$eservice]) && $eservices[$eservice]['is_active'] == ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == ModelCache::IS_DELETED_NO) { ?>
                                                        <?php $fee = $studentModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC ? $eservices[$eservice]['fee'] : $eservices[$eservice]['international_fee'] ?>
                                                        <?php if(!empty($fee)): ?>
                                                            <li>
                                                                <a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']] . $eservices[$eservice]['guid'] ?>">
                                                                    <?php echo $eservices[$eservice]['title'] . " $sign" . $fee; ?>
                                                                </a>
                                                            </li>
                                                        <?php endif;?> 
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
                                                <?php $relatedEservices = common\models\Eservice::getDocumentChange(); ?>
                                                <?php foreach ($relatedEservices as $eservice): ?>
                                                    <?php if (isset($eservices[$eservice]) && $eservices[$eservice]['is_active'] == ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == ModelCache::IS_DELETED_NO) { ?>
                                                        <?php $fee = $studentModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC ? $eservices[$eservice]['fee'] : $eservices[$eservice]['international_fee'] ?>
                                                        <?php if(!empty($fee)): ?>
                                                            <li>
                                                                <a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']] . $eservices[$eservice]['guid'] ?>">
                                                                    <?php echo $eservices[$eservice]['title'] . " $sign" . $fee; ?>
                                                                </a>
                                                            </li>
                                                        <?php endif;?> 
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
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="javascript;:" data-toggle="modal" data-target="#exampleModal">Change Exam centre</a></li> 
                                            </ul>
                                        </div>
                                    </div> 
                                    <div class="counters__wrapper__main--tile clr3"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            TMA
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <?php $relatedEservices = common\models\Eservice::getTmaChange(); ?>
                                                <?php foreach ($relatedEservices as $eservice): ?>
                                                    <?php if (isset($eservices[$eservice]) && $eservices[$eservice]['is_active'] == ModelCache::IS_ACTIVE_YES && $eservices[$eservice]['is_deleted'] == ModelCache::IS_DELETED_NO) { ?>
                                                        <?php $fee = $studentModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC ? $eservices[$eservice]['fee'] : $eservices[$eservice]['international_fee'] ?>
                                                        <?php if(!empty($fee)): ?>
                                                            <li>
                                                                <a class="counters__wrapper__main--tile__action--item" href="<?php echo $urls[$eservices[$eservice]['id']] . $eservices[$eservice]['guid'] ?>">
                                                                    <?php echo $eservices[$eservice]['title'] . " $sign" . $fee; ?>
                                                                </a>
                                                            </li>
                                                        <?php endif;?> 
                                                    <?Php } ?>
                                                <?php endforeach; ?>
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
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Change Exam Centre</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Change of exam centre request will be accepted on the basis of the following mandatory requirements:</p>
                <ul>
                    <li>1. Availability of seats in the selected exam centre.</li>
                    <li>2. Availability of Question Papers in the selected exam centre for the subjects opted by the examinee.</li>
                    <li>3. Supporting documents for the reason of change of exam centre.</li>
                    <li>4. Verification and recommendation by the concerned Regional Centre.</li>
                    <li>5. On payment of the required fee (Rs. 1500/-) for Change of Examination Centre for Public Examination.</li>
                </ul>
                <p>
                    <strong>NOTE:</strong> 
                    The provision of change of exam centre is available through the examinees dashboard only.
                    In extreme circumstances and due to unavoidable reasons of the learner, if need be, the change of examination centre within the region as well as outside the region before the commencement of Public/Practical Examination of NIOS, has to be recommended to the Department of Evaluation, NIOS for approval of the Director (Evaluation), NIOS.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <a href="<?= Url::toRoute(['home/change-exam-center']) ?>" class="btn btn-primary">Proceed</a>
            </div>
        </div>
    </div>
</div>