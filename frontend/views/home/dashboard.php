<div class="student-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="student-dashboard__content">
                    <div class="student-dashboard__content__header">
                        <ul class="menu-section">
                            <li class="active">
                                <a href="<?= \yii\helpers\Url::toRoute(['/home/dashboard'])?>"><span class="fa fa-clipboard"></span> Admission</a>
                            </li>
                            <li>
                                <a href="#"><span class="fa fa-bullhorn"></span> Exam &amp; Results</a>
                            </li>
                            <li>
                                <a href="#"><span class="fa fa-tasks"></span> E-Services</a>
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
                                    <h5 class="dropdown-header">Notifications</h5>
                                    <?php if(!empty($comments)) { ?>
                                        <?php foreach (array_slice($comments, 0, 3) as $key => $comment) { ?>
                                            <a class="dropdown-item newnotify" href="#"><?= $comment['message']?><span class="date"><?= date('D M d Y H:i:s', $comment['created_on']);?></span></a>
                                        <?php }?>
                                    <?php } ?>
                                    
                                </div> 
                            </li>
                        </ul>
                    </div>
                    <div class="counters__wrapper">
                        <div class="row">
                            <div class="col-12">
                                <div class="page__head">
                                    Admission Form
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
                                                    <a href="<?= \yii\helpers\Url::toRoute(['/registration/short-fee'])?>"><li>Pay Short Fee</li></a>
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
                                                <li>Dispatched</li> 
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
                                                <?php if(Yii::$app->student->identity->pay_status === \common\models\Student::PAY_STATUS_PAID && \common\models\StudentPreviousSubject::checkTocSubject()): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/home/print-form'])?>" target="_blank">Admission Form</a></li>
                                                <?php endif;  ?>
                                                <?php if(Yii::$app->student->identity->application_status === \common\models\Student::APPLICATION_STATUS_APPROVED && Yii::$app->student->identity->existing_learner == 0): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/registration/id-card'])?>" target="_blank">I Card</a></li>
                                                <?php endif;  ?>
                                                <?php if(Yii::$app->student->identity->stream_code >= \common\models\Stream::STREAM_3CODE && Yii::$app->student->identity->application_status === \common\models\Student::APPLICATION_STATUS_APPROVED ): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/registration/hall-ticket'])?>" target="_blank">Hall Ticket</a></li>
                                                <?php endif;  ?>
                                            </ul>
                                            <a class="counters__wrapper__main--tile__action--item" href="javascript:;"><span class="fa fa-eye"></span>View All</a>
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