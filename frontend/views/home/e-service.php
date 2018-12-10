<?php
use common\models\Student;
use common\models\StudentFee;
use common\models\StudentExamSubject;
use yii\helpers\Url;

$this->title = 'Dashboard'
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
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-leanpub"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Basic Details Change
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="">Name Change</a></li> 
                                                <li><a class="counters__wrapper__main--tile__action--item" href="">Father Name Change - Rs <?php echo 200; ?></a></li> 
                                                <li><a class="counters__wrapper__main--tile__action--item" href="">Mother Name Change - Rs <?php echo 200; ?></a></li> 
                                                <li><a class="counters__wrapper__main--tile__action--item" href="">Guardian Name Change - Rs <?php echo 200; ?></a></li> 
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr2">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-leanpub"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Basic Details Correction
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="">Name Correction</a></li> 
                                                <li><a class="counters__wrapper__main--tile__action--item" href="">Father Name Correction - Rs <?php echo 100; ?></a></li> 
                                                <li><a class="counters__wrapper__main--tile__action--item" href="">Mother Name Correction - Rs <?php echo 100; ?></a></li> 
                                                <li><a class="counters__wrapper__main--tile__action--item" href="">Guardian Name Correction - Rs <?php echo 100; ?></a></li> 
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr2"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-rupee"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Payment Status
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <?php if(StudentFee::checkShortFee(Yii::$app->student->identity->id)): ?>
                                                    <li><a href="<?= Url::toRoute(['/registration/short-fee'])?>"><strong>Pay Short Fee<span class="new--highlighterV2">New</span></strong></a></li>
                                                <?php endif; ?>
                                                <?php if(StudentExamSubject::hasPaymentAccess(Yii::$app->student->identity->id)): ?>
                                                    <li><a href="<?= Url::toRoute(['/home/view-exam-fee', 'guid' => Yii::$app->student->identity->guid])?>"><strong>Pay Exam Fee<span class="new--highlighterV2">New</span></strong></a></li>
                                                <?php endif; ?>
                                                <li><?= Student::getPaymentStatus(Yii::$app->student->identity->pay_status) ?></li>
                                            </ul>
                                            <?php if(Yii::$app->student->identity->pay_status === 1): ?>
                                                <a class="counters__wrapper__main--tile__action--item" href="<?= \yii\helpers\Url::toRoute(['/home/payment-history']); ?>" target="_blank"><span class="fa fa-download"></span>Payment History</a>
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
                                            Study Material
                                        </div> 
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <!--                                                <li>Dispatched</li> -->
                                                <li><a class="counters__wrapper__main--tile__action--item" href="https://nios.ac.in/student-information-section/question-paper-of-previous-year-examination-academic.aspx" target="_blank">Sample Question Papers</a></li>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/price-listV2.pdf" target="_blank">Book Price List</a></li> 
                                            </ul>
<!--                                            <a class="counters__wrapper__main--tile__action--item" href="http://nios.ac.in/online-course-material/secondary-courses.aspx" target="_blank"><span class="fa fa-download"></span>Download Online</a>-->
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
                                                <?php if(in_array(Yii::$app->student->identity->application_status, [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]) && Yii::$app->student->identity->existing_learner == 0 && \common\models\Student::checkUnpaidShortFee(Yii::$app->student->identity->id)): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/registration/id-card'])?>" target="_blank">I Card</a></li>
                                                <?php endif;  ?>
                                                <?php if(Yii::$app->student->identity->stream_code >= \common\models\Stream::STREAM_3CODE && Yii::$app->student->identity->application_status === \common\models\Student::APPLICATION_STATUS_APPROVED ): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/registration/hall-ticket'])?>" target="_blank">Hall Ticket</a></li>
                                                <?php endif;  ?>
<!--                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/home/student-eservices'])?>">My E-Service Requests</a></li>-->
                                            </ul>
<!--                                            <a class="counters__wrapper__main--tile__action--item" href="javascript:;"><span class="fa fa-eye"></span>View All</a>-->
                                        </div>
                                    </div>
                                    <?php if(Yii::$app->student->identity->pay_status === 1 && Yii::$app->student->identity->existing_learner == 0): ?>
                                    <div class="counters__wrapper__main--tile clr6">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            E-Service
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/home/e-services'])?>">Apply</a></li> 
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/home/student-eservices'])?>">My Request</a></li> 
                                            </ul> 
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    <?php if(Yii::$app->student->identity->pay_status && 
                                            \yii\helpers\ArrayHelper::isIn(Yii::$app->student->identity->stream_code, [\common\models\Stream::STREAM_3CODE, \common\models\Stream::STREAM_4CODE])): ?>
                                    <div class="counters__wrapper__main--tile clr7"> 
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
                                    <div class="counters__wrapper__main--tile clr8">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-slideshare"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Personal Contract Programme (PCP) Schedule
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                              
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr9">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-leanpub"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Tutor Mark Assignment
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li class="secondary_course"><a class="counters__wrapper__main--tile__action--item" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/tma/Tutor_Marked_Assignment_(TMA)_Secondary_Course_2018_19.pdf"><span class="fa fa-book"></span>TMA for Secondary Course</a></li> 
                                                <li class="sr_secondary_course"><a class="counters__wrapper__main--tile__action--item" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/tma/Tutor_Marked_Assignment_(TMA)_SR_Secondary_2018_19.pdf"><span class="fa fa-book"></span>TMA for Sr. Secondary Course</a></li> 
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile swayam">  
                                        <div class="counters__wrapper__main--tile--title">
                                            Swayam
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" target="_blank" href="https://swayam.gov.in/">Free Online Education</a></li> 
                                            </ul> 
                                        </div>
                                        <div class="swyam--icon">
                                            <figure><img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/swayam.png" class="img-fluid"></figure>
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile digilocker">  
                                        <div class="counters__wrapper__main--tile--title">
                                            Link Digilocker
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="javascript:;">Link Digilocker</a></li> 
                                            </ul> 
                                        </div>
                                    </div> 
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
<!--                                            <a href="#">View All</a>-->
                                        </div>
                                        <div class="portal__wrapper__main--tile--content">
                                            <ul class="newsSlide list__card">
                                                <li class="news-item"><a href="#">On DD-DTH Swayam Prabha CHANNEL-30 inauguration by Sh. Prakash Javadekar, Hon'ble Minister, MHRD, Govt. of India.<span class="meta--info">Tue, 02 Oct , 10:00AM</span></a></li>
                                                <li class="news-item"><a href="#">Stream 1 Block-II Online Admissions 2018-19 Secondary and Senior Secondary Courses</a></li>
                                                <li class="news-item"><a href="#">Stream II Hall Ticket October 2018 Examination (Theory & Practical)</a></li>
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