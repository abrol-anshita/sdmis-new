<?php
use common\models\Student;
$duplicateDocumentRequests = common\models\StudentEservice::getDuplicateDocumentReceipt(Yii::$app->student->identity->id);
$duplicateDocumentsList = \common\models\Eservice::getDuplicateDocuments();
?>


<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">
                    <?= $this->render('partials/_dashboard-header.php'); ?>
                    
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
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-sticky-note"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Application Status
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li>Status : <?= \common\models\Student::getApplicationStatusNameById(Yii::$app->student->identity->application_status); ?></li>
                                            </ul>
                                            <a class="counters__wrapper__main--tile__action--item" href="<?= \yii\helpers\Url::toRoute(['/registration/review']) ?>"><span class="fa fa-eye"></span>Review Form</a>
                                        </div>
                                    </div> 
                                    <div class="counters__wrapper__main--tile clr2"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-rupee"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Payment Status
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <?php if(\common\models\StudentFee::checkShortFee(Yii::$app->student->identity->id)): ?>
                                                <ul> 
                                                    <a href="<?= \yii\helpers\Url::toRoute(['/registration/short-fee'])?>"><li><strong>Pay Short Fee</strong></li></a>
                                                </ul>
                                            <?php endif; ?>
                                            <ul> 
                                                <li><?= \common\models\Student::getPaymentStatus(Yii::$app->student->identity->pay_status) ?></li>
                                            </ul>
                                            <?php if(Yii::$app->student->identity->pay_status === 1): ?>
                                            <a class="counters__wrapper__main--tile__action--item" href="<?= \yii\helpers\Url::toRoute(['/home/payment-receipt']); ?>" target="_blank"><span class="fa fa-download"></span>Download Recipt</a>
                                            <?php endif; ?>
                                        </div>
                                    </div> 
                                    <div class="counters__wrapper__main--tile clr3"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-paperclip"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            My Documents
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul> 
                                                <li><span class="pending--document"><?= \common\models\StudentDocument::getDocumentCount(Yii::$app->student->identity->id);?></span>Documents Uploaded</li>
                                            </ul>
                                            <a class="counters__wrapper__main--tile__action--item" href="<?= \yii\helpers\Url::toRoute(['/registration/document-upload']) ?>"><span class="fa fa-eye"></span>View Documents</a>
                                        </div>
                                    </div> 
                                    <div class="counters__wrapper__main--tile clr4"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-book"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Study Material Status
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
<!--                                                <li>Dispatched</li> -->
                                            </ul>
                                            <a class="counters__wrapper__main--tile__action--item" href="http://nios.ac.in/online-course-material/secondary-courses.aspx" target="_blank"><span class="fa fa-download"></span>Download Online</a>
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr5"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-print"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                           Print
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <?php if(Yii::$app->student->identity->pay_status === \common\models\Student::PAY_STATUS_PAID && Yii::$app->student->identity->application_status === \common\models\Student::APPLICATION_STATUS_APPROVED && \common\models\StudentPreviousSubject::checkTocSubject()): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/home/print-form'])?>" target="_blank">Admission Form</a></li>
                                                <?php endif;  ?>
                                                <?php if(in_array(Yii::$app->student->identity->application_status, [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]) && Yii::$app->student->identity->existing_learner == 0): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/registration/id-card'])?>" target="_blank">I Card</a></li>
                                                <?php endif;  ?>
                                                <?php if(Yii::$app->student->identity->stream_code >= \common\models\Stream::STREAM_3CODE && Yii::$app->student->identity->application_status === \common\models\Student::APPLICATION_STATUS_APPROVED ): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/registration/hall-ticket'])?>" target="_blank">Hall Ticket</a></li>
                                                <?php endif;  ?>
                                                <?php if(isset($duplicateDocumentRequests) && !empty($duplicateDocumentRequests)){
                                                    foreach($duplicateDocumentRequests as $key => $val): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/eservice/duplicate-document-receipt',  'receipt' => $val['guid']])?>" target="_blank"><?php echo $duplicateDocumentsList[$val['updated_details']] . " Receipt"?></a></li>
                                               <?php endforeach; } ?>
                                            </ul>
<!--                                            <a class="counters__wrapper__main--tile__action--item" href="javascript:;"><span class="fa fa-eye"></span>View All</a>-->
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr6 digilocker">  
                                        <div class="counters__wrapper__main--tile--title">
                                            Link Digilocker
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="javascript:;">Link Digilocker</a></li> 
                                            </ul> 
                                        </div>
                                    </div>
                                    <?php if(Yii::$app->student->identity->pay_status && 
                                            \yii\helpers\ArrayHelper::isIn(Yii::$app->student->identity->stream_code, [\common\models\Stream::STREAM_3CODE, \common\models\Stream::STREAM_4CODE])): ?>
                                    <div class="counters__wrapper__main--tile clr5"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-book"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Exam Dates
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?= \yii\helpers\Url::toRoute(['/registration/exam-dates']) ?>"><span class="fa fa-link"></span>Confirm Dates / Re-Book Seats</a></li> 
                                            </ul>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div> 
                        </div> 
                    </div>
                    <div class="portal__wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="portal__wrapper__main">
                                    <div class="portal__wrapper__main--tile">
                                        <div class="portal__wrapper__main--tile--head">
                                            Latest News &amp; Events
                                            <a href="#">View All</a>
                                        </div>
                                        <div class="portal__wrapper__main--tile--content">
                                            <ul class="newsSlide list__card">
                                                <li class="news-item"><a href="#">Online Admission starting from 13 June 2018<span class="meta--info">Wed, 13 Jun , 4:30PM and more dates</span><span class="location-info">Bihar, India</span></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="portal__wrapper__main--tile">
                                        <div class="portal__wrapper__main--tile--content mobile__app">
                                            <a href="javascript:;">
                                                <div class="mobileapp--content">
                                                    <figure>
                                                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/mobileapp-download.png" class="img-fluid">
                                                    </figure>
                                                </div>
                                                <div class="mobileapp--content">
                                                    <figure>
                                                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/mobileapp-mockup.png" class="img-fluid">
                                                    </figure>
                                                </div>
                                            </a>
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