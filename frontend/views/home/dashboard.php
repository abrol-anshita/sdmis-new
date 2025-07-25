<?php
use common\models\Student;
use common\models\StudentFee;
use common\models\StudentExamSubject;
use yii\helpers\Url;
use common\models\ExamOnDemand;
use common\models\Stream;
use common\models\BlockDate;
use common\models\Block;
use common\models\Eservice;
use common\models\StudentEservice;
use common\models\MstEvent;
use common\models\AcademicYear;
use common\models\Course;
use \common\models\StudentSubject;
use yii\helpers\Html;
use common\models\StudentParentChild;
use common\models\caching\ModelCache;

$icardFlag = true;
$studentModel = Yii::$app->student->identity;
$studentProfile = \common\models\StudentProfile::findByStudentId($studentModel->id);
$blockDateModel = BlockDate::findByStreamCode($studentModel->stream_code, [
    'academicYearCode' => $studentModel->academic_year_code,
    'blockCode' => $studentModel->block_code
]);
if(!empty($studentModel->existing_learner)) {
    $studentEserviceModel = \common\models\StudentEservice::findByStudentId($studentModel->id, [
        'requestStatus' => \common\models\StudentEservice::STATUS_APPROVED,
        'eserviceId' => \common\models\Eservice::IDENTITY_CARD
    ]);
    
    $document = [];
    $option['type'] = \common\models\StudentDocument::PHOTO;
    $document['photo'] = \common\models\StudentDocument::getStudentPhotoForAttendance($studentModel->id, $option);
    
    if(empty($studentEserviceModel) || ($document['photo'] == \Yii::$app->params['student.default.photo'])) {
        $icardFlag = false;
    }
}
$result = Student::isChangeAllowed($studentModel->id);
$resultChangeStream = Student::isStreamChangeAllowed($studentModel->id);
$reRegister = Student::isReRegisterAllowed($studentModel->id);
$trackingNo = common\models\StudentBookTrack::getTrackingNo($studentModel->id);

$changeExamCentreFeeEligible = StudentEservice::findByStudentId($studentModel->id, [
    'eserviceId' => Eservice::CHANGE_EXAM_CENTER,
    'studentFeeIdIsNull' => true,
    'createdOn' => strtotime(Student::CHANGE_EXAM_CENTER_START_DATE),
    'existOnly' => true
]);

$this->registerJs("RegistrationController.changeDetails()");
$this->registerJs("RegistrationController.studentResponse()");

//if($studentModel->stream_code == Stream::STREAM_1CODE && $studentModel->block_code == Block::BLOCK_1CODE  && $studentModel->pay_status == Student::PAY_STATUS_PAID){
//    if( Yii::$app->session->has('student_logged_in_dashboard_notification') && (Yii::$app->session['student_logged_in_dashboard_notification'])){
//    $js =<<<JS
//        $(document).ready(function(){
//            $('#dashboardImageModal').modal('show');
//    });
//    JS;
//    $this->registerJs($js, $this::POS_END);
//    Yii::$app->session->remove('student_logged_in_dashboard_notification');
//    }
//}else{
//    if( Yii::$app->session->has('student_logged_in_dashboard_notification') && (Yii::$app->session['student_logged_in_dashboard_notification'])){
//        $js =<<<JS
//            $(document).ready(function(){
//                $('#dashboardImageModal1').modal('show');
//        });
//        JS;
//        $this->registerJs($js, $this::POS_END);
//        Yii::$app->session->remove('student_logged_in_dashboard_notification');
//        }
//}

// Dasboard popup start
// if( Yii::$app->session->has('student_logged_in_dashboard_notification') 
//         && Yii::$app->session['student_logged_in_dashboard_notification']
//         && $studentModel->stream_code == Stream::STREAM_1CODE 
//         && $studentModel->block_code == Block::BLOCK_1CODE 
//         && $studentModel->pay_status == Student::PAY_STATUS_PAID
//         && $studentModel->application_status == Student::APPLICATION_STATUS_APPROVED
//         && $studentModel->academic_year_code == 2021
//         ){
// $js =<<<JS
//     $(document).ready(function(){
//         $('#dashboardImageModal1').modal('show');
//    });
// JS;
// $this->registerJs($js, $this::POS_END);
// Yii::$app->session->remove('student_logged_in_dashboard_notification');
// }

// if( Yii::$app->session->has('student_logged_in_dashboard_notification') && Yii::$app->session['student_logged_in_dashboard_notification']){
// $js =<<<JS
//     $(document).ready(function(){
//         $('#dashboardImageModal').modal('show');
//    });
// JS;
// $this->registerJs($js, $this::POS_END);
// Yii::$app->session->remove('student_logged_in_dashboard_notification');
// }
// Dasboard popup end

//Dashboard Popup shown to all students start
//if( Yii::$app->session->has('student_logged_in_dashboard_notification') && (Yii::$app->session['student_logged_in_dashboard_notification'])){
//    $js =<<<JS
//        $(document).ready(function(){
//            $('#dashboardImageModalForAll').modal('show');
//    });
//    JS;
//    $this->registerJs($js, $this::POS_END);
//    Yii::$app->session->remove('student_logged_in_dashboard_notification');
//}
//Dashboard Popup shown to all students end

// Dashboard APAAR/ABC Popup shown to all students start
// if(empty($studentModel->abc_apar_id)){
//     if (!Yii::$app->session->has('student_logged_in_apaar_notification')) {
//         Yii::$app->session->set('student_logged_in_apaar_notification', 1);
//     }
//     $popupDispCount = Yii::$app->session->get('student_logged_in_apaar_notification');
    
//     if ($popupDispCount <= 3) {
//         $popupDispCount++;
//         Yii::$app->session->set('student_logged_in_apaar_notification', $popupDispCount);
//         $js =<<<JS
//             $(document).ready(function(){
//                 $('#ApaarRegistrationModal').modal('show');
//         });
//         JS;
//         $this->registerJs($js, $this::POS_END);
//     }
// }
// Dashboard APAAR/ABC Popup shown to all students end
//Dashboard Leaflet Popup shown to all students start
// if( Yii::$app->session->has('leaflet_notification') && (Yii::$app->session['leaflet_notification'])){
//     $js =<<<JS
//         $(document).ready(function(){
//             $('#LeafletModalForAll').modal('show');
//     });
//     JS;
//     $this->registerJs($js, $this::POS_END);
//     Yii::$app->session->remove('leaflet_notification');
//  }
 //Dashboard Leaflet Popup shown to all students end
$this->title = 'Dashboard';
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
                                        <span class="stream-for">
                                            Stream <?= $studentModel->stream_code ?>
                                            <?= !empty($studentModel->block_code) ? \common\models\Block::getNameByCode($studentModel->block_code) : '' ?>
                                        </span>
                                        <span class="course-for"><?= common\models\Course::getNameByCode($studentModel->course_code) ?></span>
                                    </div>
                                    <div>
                                        <a href="https://sdmis.nios.ac.in/registration/home-notifications" target="_blank"><strong><span class="new--highlighterV2">Notifications</span></strong></a>
                                    </div>&emsp;&emsp;&emsp;&emsp;
                                    
                                    <div class="page__head-details">
                                        <?php if(!empty($studentModel->reference_no)): ?>
                                            <span class="ref-no">Ref No: <?= $studentModel->reference_no ?></span>
                                        <?php endif;?>
                                        <?php if(!empty($studentModel->enrollment_no)): ?>
                                            <span class="enroll-no">Enroll No: <?= $studentModel->enrollment_no ?></span>
                                        <?php endif;?>
                                    </div>
                                    <?php if ($studentModel->pay_status == Student::PAY_STATUS_PAID && !empty($studentModel->reference_no) && in_array($studentModel->course_code,[\common\models\Course::SECONDARY, \common\models\Course::SENIOR_SECONDARY])): ?>
                                    <!-- </?php if ($studentModel->vos_pay_status == Student::VOS_PAY_STATUS_PAID): ?>                            
                                        <a style="margin-right:20%" class="btn btn-danger white--color btn-sm" href=" https://www.bleap.app?refId=</?=$studentModel->reference_no?>" target="_blank">Visit Virtual Open School</a>
                                    </?php else: ?>
                                        <button style="margin-right:20%" type="button" class="btn btn-danger white--color btn-sm" onclick="$('#checkStudentModal').modal('show');"> Visit Virtual Open School </button>
                                    </?php endif; ?> -->
                                    <?php endif; ?>
                                    <div class="page__head-action">
                                        <?php if (($result['status'] === true && empty($result['message'])) || (($resultChangeStream['status'] === true && empty($resultChangeStream['message'])))): ?>
                                            <a class="btn btn-info white--color btn-sm changeDetails" href="<?= \yii\helpers\Url::toRoute(['/home/change-details']) ?>">Change Details</a>
                                        <?php endif; ?>
                                        <?php
                                            //Check for already re-registerd or not
                                            $studentParentChild = StudentParentChild::findByStudentId($studentModel->id,[
                                                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                                                'type' => StudentParentChild::TYPE_RE_REGISTER_STUDENT,
                                            ]);
                                        ?>
                                        <?php if (($reRegister['status'] === true && empty($reRegister['message']) && empty($studentParentChild))): ?>
                                            <a class="btn btn-info white--color btn-sm" href="<?= \yii\helpers\Url::toRoute(['/home/re-register']) ?>">Re-Register</a>
                                        <?php endif; ?>
                                        <?php if ($reRegister['status'] === true && empty($reRegister['message']) && !empty($studentParentChild) && !empty($studentParentChild['child_id'])): ?>
                                            <a class="btn btn-info white--color btn-sm" href="<?= \yii\helpers\Url::toRoute(['/home/migrate-student-login','isChild' => true]) ?>">Go To New Account</a>
                                        <?php endif; ?>
                                        
                                        <a href="javascript:;" class="btn btn-danger white--color btn-sm" data-toggle="modal" data-target="#myDetail">My Details</a>
                                    </div>
                                    <div class="modal__wrapper">
                                        <!-- The Modal -->
                                        <div class="modal" id="myDetail">
                                            <div class="modal-dialog">
                                                <div class="modal-content"> 
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button> 
                                    
                                                    <!-- Modal body -->
                                                    <div class="modal-body">
                                                        <div class="centre__content"> 
                                                            <h2 class="title">My Details</h2> 
                                                            <p><strong>Stream </strong> <?= $studentModel->stream_code ?> <?= !empty($studentModel->block_code) ? \common\models\Block::getNameByCode($studentModel->block_code) : '' ?></p>
                                                            <p><strong>Reference No:</strong> <?= $studentModel->reference_no ?></p>
                                                            <p><strong>Enrollment No:</strong> <?= $studentModel->enrollment_no ?></p>
                                                            <?php if(!empty($studentModel->study_center_id)): ?>
                                                                <?php $studyCenterModel = \common\models\StudyCenter::findById($studentModel->study_center_id) ?>
                                                                <?php if(in_array($studentModel->application_status, [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]) 
                                                                        && in_array($studentModel->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE])
                                                                        && !empty($studyCenterModel)): ?>
                                                                    <p><strong>Study Centre Name:</strong> <?= $studyCenterModel['code'].'-'.$studyCenterModel['name'];?></p>
                                                                    <p>
                                                                        <strong>Address:</strong> <?= $studyCenterModel['address1'] ?> <?= ' '.$studyCenterModel['address2'] ?> <?= ' '.$studyCenterModel['address3'] ?>
                                                                            <?= common\models\location\State::getName($studyCenterModel['state_code'])?> 
                                                                            <?= ' '.common\models\location\District::getName($studyCenterModel['district_code'])?>
                                                                            <?= ' - '.$studyCenterModel['pincode']?>
                                                                    </p>
                                                                    <p><strong>Phone No:</strong> <?= \components\Helper::mask($studyCenterModel['phone_no'],0,7) ?> <?= \components\Helper::mask($studyCenterModel['mobile_no'],0,7); ?></p>
                                                                    <p><strong>Email:</strong> <?= $studyCenterModel['email'] ?></p>
                                                                    <?php if(!empty($studentProfile['tracking_no'])): ?>
                                                                        <p><strong>Study Material Tracking Id:</strong> <?= $studentProfile['tracking_no']; ?></p>
                                                                    <?php endif; ?>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="counters__wrapper__main">
                                    <div class="counters__wrapper__main--tile clr9"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-sticky-note"></span></div>
                                        <div class="counters__wrapper__main--tile--title" style="font-size:1.2rem">
                                            Informative Video about Admission, Fee, TMA, PCP,<br> ToC, Exams and Results
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                             <a class="counters__wrapper__main--tile__action--item" href="javascript:;" data-toggle="modal" data-target="#informativeLinks"><span class="fa fa-book"></span> Click here to view links</a>
                                        </div>
                                    </div> 
                                    <div class="counters__wrapper__main--tile clr1"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-sticky-note"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Application Status
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li>Status : <?= \common\models\Student::getApplicationStatusNameById($studentModel->application_status); ?></li>
                                            </ul>
                                            <?php if($studentModel->stream_code == Stream::STREAM_5CODE): ?>
                                                <a class="counters__wrapper__main--tile__action--item" href="<?= \yii\helpers\Url::toRoute(['/modules/obe-registration/review']) ?>"><span class="fa fa-eye"></span>Review Form</a>
                                            <?php else: ?>
                                                <a class="counters__wrapper__main--tile__action--item" href="<?= \yii\helpers\Url::toRoute(['/registration/review']) ?>"><span class="fa fa-eye"></span>Review Form</a>
                                            <?php endif; ?>
                                            
                                        </div>
                                    </div> 
                                    <div class="counters__wrapper__main--tile clr2"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-rupee"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Payment Status
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <?php if(StudentFee::checkShortFee($studentModel->id)): ?>
                                                    <li><a href="<?= Url::toRoute(['/registration/short-fee'])?>"><strong>Pay Short Fee<span class="new--highlighterV2">New</span></strong></a></li>
                                                <?php endif; ?>
                                                <?php if($studentModel->is_toc_fee_due == Student::TOC_FEE_DUE):
                                                        $eserviceModel = common\models\Eservice::findById(common\models\Eservice::TOC_LATE_FEE);
                                                        $tocGuid = $eserviceModel['guid'];?>
                                                    <li><a href="<?= Url::toRoute(['eservice/toc-late-fee?guid='.$tocGuid])?>"><strong>Pay TOC Late Fee<span class="new--highlighterV2">New</span></strong></a></li>
                                                <?php endif; ?>
                                                <li><?= Student::getPaymentStatus($studentModel->pay_status) ?></li>
                                            </ul>
                                            
                                            <?php if($studentModel->pay_status === 1): ?>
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
                                                <li><span class="pending--document"><?= !in_array(Yii::$app->student->identity->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE]) && !empty($blockDateModel) && !empty($blockDateModel['last_verification_date']) ? 'Last Date: '.date('d-m-Y', strtotime($blockDateModel['last_document_upload_date'])) : '';?></li>
                                                <li><span class="pending--document"><?= \common\models\StudentDocument::getDocumentCount($studentModel->id);?></span>Documents Uploaded</li>
                                                <li><span class="pending--document"><a class="counters__wrapper__main--tile__action--item" href="<?= \yii\helpers\Url::toRoute(['/registration/document-upload']) ?>"><span class="fa fa-eye"></span>View Documents</a></li>
                                            </ul>
                                            
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr4"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-print"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                           Print
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <?php if($studentModel->pay_status === \common\models\Student::PAY_STATUS_PAID && $studentModel->application_status === \common\models\Student::APPLICATION_STATUS_APPROVED && \common\models\StudentPreviousSubject::checkTocSubject()): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/home/print-form'])?>" target="_blank">Admission Form</a></li>
                                                <?php endif;  ?>
                                                <?php if(in_array($studentModel->application_status, [Student::APPLICATION_STATUS_APPROVED, Student::APPLICATION_STATUS_PROVISIONAL_APPROVED]) && \common\models\Student::checkUnpaidShortFee($studentModel->id) && !empty($icardFlag)): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/registration/id-card'])?>" target="_blank">I Card</a></li>
                                                <?php endif;  ?>
                                                
<!--                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/home/student-eservices'])?>">My E-Service Requests</a></li>-->
                                            </ul>
<!--                                            <a class="counters__wrapper__main--tile__action--item" href="javascript:;"><span class="fa fa-eye"></span>View All</a>-->
                                        </div>
                                    </div>
                                    <?php if($studentModel->existing_learner == Student::IS_EXISTING_LEARNER_YES 
                                            || in_array($studentModel->stream_code, [common\models\Stream::STREAM_1CODE, common\models\Stream::STREAM_2CODE])): ?>
                                        <div class="counters__wrapper__main--tile clr5"> 
                                            <div class="counters__wrapper__main--tile--icon"><span class="fa fa-book"></span></div>
                                            <div class="counters__wrapper__main--tile--title">
                                                Public Exam
                                            </div>
                                            <div class="counters__wrapper__main--tile__action">
                                                <ul>
                                              		<?php
//                                                        $studentExamSubjects = \common\models\StudentExamSubjectApril20::findByStudentId($studentModel->id, [
//                                                            'existOnly' => true
//                                                        ])
                                                    ?>
                                                    <?php  //if($studentExamSubjects): ?>
                                                        <?php
                                                            // $isConsent = \common\models\StudentExamSubjectApril20::findByStudentId($studentModel->id, [
                                                            //     'isConsent' => \common\models\StudentExamSubjectApril20::IS_CONSENT_YES,
                                                            //     'existOnly' => true
                                                            // ])
                                                        ?>
                                                        <!-- <li><a href="< Url::toRoute(['home/ode-consent-instructions']) ?>" ><strong>ODE Consent < $isConsent ? ' (Submitted)' : '';?><span class="new--highlighterV2">New</span></strong></a></li> -->
                                                    <?php //endif;?>
                                                    
                                                    
                                                    <?php 
                                                    //------- Process for showing hall ticket to exam fee paid students only and not to active block students------------//

                                                    //get active exam block
                                                    $activeExamBlockModal = \common\models\BlockDate::getActiveExamBlock(Stream::STREAM_1CODE);
                                                    
                                                    //get active block
                                                    $activeBlock = \common\models\Block::getActiveBlockDate(Stream::STREAM_1CODE);
                                                    
                                                    //check for exam fee paid for active exam block
                                                    $examFeePaid = StudentFee::checkStudentFeeStatus([
                                                        'studentId' => $studentModel->id,
                                                        'module' => StudentFee::MODULE_EXAM_FEE,
                                                        'accountHead' =>\common\models\AccountHead::TYPE_PUBLIC_EXAMINATION,
                                                        'accountSubHead'=>\common\models\AccountHead::PUBLIC_EXAM_ACCOUNT_HEAD_APRIL,
                                                        'academicYearCode' => $activeBlock['academic_year_code'],
                                                    ]); 
                                                    
                                                    //Check for exam fee paid and student is not of active block
                                                    if(!empty($examFeePaid) && ($studentModel->block_code != $activeBlock['block_code'])):
                                                    ?>
                                                    <!-- <li>
                                                        <a href="</?= Url::toRoute(['/search/hall-ticket']) ?>" target="_blank"><strong>Hall Ticket<span class="new--highlighterV2">New</span></strong></a>  
                                                    </li> -->
                                                    <?php endif; ?>

                                                    <?php 
                                                    $examFeeStatusPaid = StudentFee::checkStudentFeeStatus([
                                                                'studentId' => $studentModel->id,
                                                                'module' => StudentFee::MODULE_EXAM_FEE
                                                    ]); 
                                                    ?>
                                                    <?php if($examFeeStatusPaid): ?>
                                                      <!--  <li><a href="<?php // \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/Date sheet Jan2021_India.pdf" target="_blank"><strong>Date Sheet (India)<span class="new--highlighterV2">New</span></strong></a></li>
                                                        <li><a href="<?php // \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/Date sheet Jan 2021_Overseas.pdf" target="_blank"><strong>Date Sheet (Overseas)<span class="new--highlighterV2">New</span></strong></a></li>-->
                                                    <?php endif;?>
                                                    <?php if(StudentExamSubject::hasPaymentAccess($studentModel->id) 
                                                            && StudentExamSubject::checkExamSubjects($studentModel->id)):  ?>
                                                        <li><a href="<?= Url::toRoute(['/home/pay-exam-fee', 'guid' => $studentModel->guid])?>"><strong>Pay Public Exam Fee <?= Yii::$app->params['public.exam.label'] ?> <span class="new--highlighterV2">New</span></strong></a></li>
                                                    <?php endif; ?>
                                                    <?php if(StudentExamSubject::hasPaymentAccess($studentModel->id) 
                                                            && StudentExamSubject::checkExamSubjects($studentModel->id, 1)):  ?>
                                                        <li><a href="<?= Url::toRoute(['/home/pay-exam-fee', 'guid' => $studentModel->guid, 'isFaExam' => 1])?>"><strong>Pay FA Exam Fee <?= Yii::$app->params['public.exam.label'] ?> <span class="new--highlighterV2">New</span></strong></a></li>
                                                    <?php endif; ?>
                                                    <?php //if(common\models\StudentSubjectRecheck::checkResult($studentModel->enrollment_no, true, false)): ?>
                                                        <!--<li><a href="<?= Url::toRoute(['/home/view-public-exam-recheck', 'guid' => $studentModel->guid])?>"><strong>Recheck/Revaluation Oct-Nov 2019<span class="new--highlighterV2">New</span></strong></a></li>-->
                                                    <?php //endif; ?>
                                                    <?php //if(common\models\StudentSubjectRecheck::checkResult($studentModel->enrollment_no) && Student::isTmaEligible($studentModel->id)): ?>
                                                        <!--<li><a href="<?php echo Url::toRoute(['/home/pay-tma-fee', 'guid' => $studentModel->guid])?>"><strong>Apply for TMA<span class="new--highlighterV2">New</span></strong></a></li>-->
                                                    <?php //endif; ?>
                                                </ul>
                                            </div>
                                        </div>
                                    <?php endif; ?> 
                                    <?php if(Student::isOndemandEligible($studentModel->id) 
                                            && $studentModel->pay_status == Student::PAY_STATUS_PAID): ?>
                                    <div class="counters__wrapper__main--tile clr6"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-book"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            On Demand Exam Dates
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <?php
                                                        $studentExamSubjects = \common\models\StudentExamSubjectApril20::findByStudentId($studentModel->id, [
                                                            'existOnly' => true
                                                        ])
                                                ?>
                                                <!-- <?php if($studentExamSubjects): ?>
                                                    <?php
                                                        // $isConsent = \common\models\StudentExamSubjectApril20::findByStudentId($studentModel->id, [
                                                        //     'isConsent' => \common\models\StudentExamSubjectApril20::IS_CONSENT_YES,
                                                        //     'existOnly' => true
                                                        // ])
                                                    ?>
                                                    <li><a href="<?php // Url::toRoute(['home/ode-consent-instructions']) ?>" ><strong>ODE Consent <?php // $isConsent ? ' (Submitted)' : '';?><span class="new--highlighterV2">New</span></strong></a></li>
                                                <?php endif;?> -->
                                                <!--Uncomment for normal ODE EXAM-->
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?= \yii\helpers\Url::toRoute(['/registration/exam-dates']) ?>"><span class="fa fa-link"></span>Confirm Dates / Re-Book Seats</a></li> 
                                                <?php if(Student::isHallTicketEligible($studentModel->id)): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/registration/hall-ticket'])?>" target="_blank"><span class="fa fa-link"></span>Hall Ticket (On Demand)</a></li>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/registration/practical-hall-ticket'])?>" target="_blank"><span class="fa fa-link"></span>Practical Hall Ticket (On Demand)</a></li>
                                                <?php endif;  ?>
                                            </ul>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    <div class="counters__wrapper__main--tile clr7">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Results
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="https://results.nios.ac.in/" target="_blank">Public Exam Results</a></li> 
                                                <li><a class="counters__wrapper__main--tile__action--item" href="https://results.nios.ac.in/" target="_blank">On Demand Exam Results</a></li> 
                                            </ul>
                                            <a class="counters__wrapper__main--tile__action--item" href="https://www.indiapost.gov.in/_layouts/15/dop.portal.tracking/trackconsignment.aspx" target="_blank"><span class="fa fa-link"></span>Track Marksheet</a>
                                        </div>
                                    </div>
                                  <?php //print_r($studentModel);exit; ?>
                                    <?php  if($studentModel->pay_status === 1 && $studentModel->application_status != Student::APPLICATION_STATUS_REJECTED && $studentModel->application_status != Student::APPLICATION_PERMANENTLY_REJECTED): ?>
                                    <div class="counters__wrapper__main--tile clr8">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            E-Service
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <?php if($changeExamCentreFeeEligible): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/home/pay-change-exam-center-fee'])?>">Pay Change Exam Centre Fee <span class="new--highlighterV2">New</span></a></li>
                                                <?php endif; ?>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/home/e-services'])?>">Apply <span class="new--highlighterV2">New</span></a></li> 
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/home/student-eservices'])?>">My Request <span class="new--highlighterV2">New</span></a></li> 
                                            </ul> 
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php  if($studentModel->is_appear == common\models\Student::IS_APPEAR_YES): ?>
                                   <div class="counters__wrapper__main--tile clr8">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Result Correction
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/result-correction'])?>">Apply <span class="new--highlighterV2">New</span></a></li> 
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?= yii\helpers\Url::toRoute(['/home/student-result-correction'])?>">My Request <span class="new--highlighterV2">New</span></a></li> 
                                            </ul> 
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                     <div class="counters__wrapper__main--tile clr11">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Grievances
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" target='_blank' href="http://grs.nios.ac.in">Submit <span class="new--highlighterV2">New</span></a></li> 
                                                <li><a class="counters__wrapper__main--tile__action--item" target='_blank' href="http://grs.nios.ac.in">My Grievances <span class="new--highlighterV2">New</span></a></li> 
                                            </ul> 
                                        </div>
                                    </div>
                                    <?php if($studentModel->regional_code == common\models\Regional::REGION_CODE_107 
                                            && $studentModel->stream_code == common\models\Stream::STREAM_1CODE
                                            && $studentModel->pay_status == common\models\Student::PAY_STATUS_PAID): ?>
                                        <div class="counters__wrapper__main--tile new--highlighterV3"> 
                                            <div class="counters__wrapper__main--tile--icon"><span class="fa fa-bank"></span></div>
                                            <div class="counters__wrapper__main--tile--title">
                                                Nodal Centre
                                            </div> 
                                            <div class="counters__wrapper__main--tile__action"> 
                                                <a class="counters__wrapper__main--tile__action--item" href="javascript:;" data-toggle="modal" data-target="#nodalCentre">Get your books from here </a>
                                            </div>
                                        </div>
                                        <div class="modal__wrapper">
                                            <!-- The Modal -->
                                            <div class="modal" id="nodalCentre">
                                                <div class="modal-dialog">
                                                    <div class="modal-content"> 
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button> 

                                                        <!-- Modal body -->
                                                        <div class="modal-body">
                                                            <div class="centre__content">
                                                                <?php 
                                                                    $nodelStudyCenter = common\models\StudyCenter::getNodalCenterAddress($studentModel->id); 
                                                                ?>
                                                                <?php if(!empty($nodelStudyCenter)): ?>
                                                                <h2 class="title"><?= $nodelStudyCenter['name'];?></h2>
                                                                
                                                                    <p><?= $nodelStudyCenter['address1'] ?> <?= ' '.$nodelStudyCenter['address2'] ?> <?= ' '.$nodelStudyCenter['address3'] ?></p>
                                                                    <p>
                                                                        <?= common\models\location\State::getName($nodelStudyCenter['state_code'])?> 
                                                                        <?= ' '.common\models\location\District::getName($nodelStudyCenter['district_code'])?>
                                                                        <?= ' - '.$nodelStudyCenter['pincode']?>
                                                                    </p>
                                                                    <p><strong>Phone</strong>: <?= $nodelStudyCenter['phone_no'] ?></p>
                                                                    <?php if(!empty($nodelStudyCenter['mobile_no'])): ?>
                                                                        <p><strong>Mobile No</strong>: <?= $nodelStudyCenter['mobile_no'] ?></p>
                                                                    <?php endif; ?>
                                                                    <p><strong>Email</strong>: <a href="javascript:;"><?= $nodelStudyCenter['email'] ?></a></p>
                                                                <?php endif; ?>
                                                            </div>

                                                        </div> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif;?>
                                    <div class="counters__wrapper__main--tile clr9">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-slideshare"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Personal Contact Programme (PCP) Schedule
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <?php if(!empty($studentModel->pcp_centre_id)): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" href="<?= Url::toRoute(['/search/pcp-hall-ticket']) ?>" target="_blank"><span class="fa fa-eye"></span>Hall Ticket(PCP Batch)<span class="new--highlighterV2">New</span></a></li>
                                                <?php endif; ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" target="_blank" href="<?= yii\helpers\Url::toRoute(['/home/view-pcp-detail'])?>"><span class="fa fa-eye"></span>View</a></li> 
                                            </ul> 
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr10"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-book"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Study Material
                                        </div> 
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <!--                                                <li>Dispatched</li> -->
                                                <?php if(!empty($studentProfile['tracking_no'])): ?>
                                                    <li>Tracking Id- <?= $studentProfile['tracking_no']; ?></li>
                                                <?php endif; ?>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="https://www.nios.ac.in/online-course-material.aspx" target="_blank">Download Study Material</a></li>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="https://nios.ac.in/student-information-section/question-paper-of-previous-year-examination-academic.aspx" target="_blank">Sample Question Papers</a></li>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/price-listV2.pdf" target="_blank">Book Price List</a></li> 
                                                <?php if(($studentModel->stream_code == Stream::STREAM_1CODE) && ($studentProfile['is_books_received'] != Student::IS_BOOKS_RECEIVED_YES)): ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item js-studentResponse" href="javascript:;"  data-toggle="modal" data-target="#myResponse">Submit Book Received Response</a></li> 
                                                <?php endif; ?> 
                                                
                                            </ul>
                                            <?php if($studentModel->stream_code == Stream::STREAM_1CODE): ?>
                                                <a class="counters__wrapper__main--tile__action--item" href="https://www.indiapost.gov.in/_layouts/15/dop.portal.tracking/trackconsignment.aspx" target="_blank"><span class="fa fa-link"></span>Track Here</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="modal__wrapper">
                                        <!-- The Modal -->
                                        <div class="modal" id="myResponse">
                                            <div class="modal-dialog">
                                                <div class="modal-content"> 
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button> 
                                                    <!-- Modal body -->
                                                    <!-- <h2 class="title">Submit Your Response</h2> -->
                                                    <div class="modal-body">
                                        
                                                        <div class="centre__content js-content"> 
                                                        
                                                            
                                                        </div>
                                                    </div> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if($studentModel->stream_code == Stream::STREAM_1CODE): ?>
                                        <div class="counters__wrapper__main--tile clr9">
                                            <div class="counters__wrapper__main--tile--icon"><span class="fa fa-leanpub"></span></div>
                                            <div class="counters__wrapper__main--tile--title">
                                                Tutor Mark Assignment
                                            </div>
                                            <div class="counters__wrapper__main--tile__action">
                                                <ul>
                                                    <li class="secondary_course"><a class="counters__wrapper__main--tile__action--item" href="/tma/download" ><span class="fa fa-book"></span>Download TMA<span class="new--highlighterV2">New</span></a></li>
                                                    <li class="secondary_course"><a class="counters__wrapper__main--tile__action--item" href="/tma/index" ><span class="fa fa-book"></span>Upload TMA<span class="new--highlighterV2">New</span></a></li>  
                                                    <li class="secondary_course"><a class="counters__wrapper__main--tile__action--item" href="javascript:;" data-toggle="modal" data-target="#tmaStatus"><span class="fa fa-book"></span>TMA Status</a></li>
<!--                                                    <li class="secondary_course">
                                                        <form id="viewMyFaForm" action="<?=Yii::$app->params['examPortalDomain']?>/auth/view-student-formative-assessment" method="post" target="_blank">
                                                            <input type="hidden" name="enrollment_no" value="<?=$studentModel->enrollment_no?>">
                                                        </form>
                                                        <a class="counters__wrapper__main--tile__action--item" href="javascript:;" onclick="document.getElementById('viewMyFaForm').submit();"><span class="fa fa-book"></span>View My Fomative Assessment</a>
                                                    </li> -->
                                                </ul>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <div class="counters__wrapper__main--tile swayam">  
                                        <div class="counters__wrapper__main--tile--title">
                                            Swayam
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" target="_blank" href="https://swayam.gov.in/NIOS">Free Online Education</a></li> 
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
                                                <li><a class="counters__wrapper__main--tile__action--item" href="https://digilocker.gov.in">Link Digilocker</a></li> 
                                            </ul> 
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile clr11">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-graduation-cap"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                        ACADEMIC BANK OF CREDITS
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <?php if (!empty($studentModel->abc_apar_id)): ?>
                                                    <li>
                                                        <a class="counters__wrapper__main--tile__action--item" href="javascript:void(0)">APAAR/ABC ID</a>
                                                    </li>
                                                    <li>
                                                        <h3 style='font-size: 20px'><?=rtrim(chunk_split($studentModel->abc_apar_id, 4, '-'), '-')?></h3>
                                                    </li> 
                                                <?php else: ?>
                                                    <li><a class="counters__wrapper__main--tile__action--item" target='_blank' href="<?= yii\helpers\Url::toRoute(['/home/create-abc-apar-id', 'guid' => $studentModel->guid])?>">Create APAAR/ABC ID <span class="new--highlighterV2">New</span></a></li> 
                                                <?php endif; ?>
                                            </ul> 
                                        </div>
                                    </div>
                                    <div class="counters__wrapper__main--tile swayam">  
                                        <div class="counters__wrapper__main--tile--title">
                                            E-Library/E-Resources
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" target="_blank" href="https://nios.lsremote.in/">Click Here</a></li> 
                                            </ul> 
                                        </div>
                                    </div>
                                    <!-- <div class="counters__wrapper__main--tile clr11">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-edit"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            TMA Download
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li>
                                                    <a class="counters__wrapper__main--tile__action--item" href="</?= \yii\helpers\Url::toRoute(['/tma/index' ]) ?>">
                                                    Click Here To Download Your TMA(Tutor Marked Assignments)
                                                    </a>
                                                </li> 
                                                
                                            </ul> 
                                        </div>
                                    </div> -->
                                    <div class="counters__wrapper__main--tile clr10">  
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-download"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Mobile App
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item " href="javascript:;"  data-toggle="modal" data-target="#appDownloadAkam">AKAM (Azadi Ka Amrit Mahotsav) <span class="new--highlighterV2">New</span></a></li> 
                                                <!-- <li><a class="counters__wrapper__main--tile__action--item " href="javascript:;"  data-toggle="modal" data-target="#appDownloadNios">Nios Mobile App <span class="new--highlighterV2">New</span></a></li>  -->
                                            </ul> 
                                        </div>
                                    </div>
                                    <?php if(($studentModel->course_code == \common\models\Course::SECONDARY || $studentModel->course_code == \common\models\Course::SENIOR_SECONDARY) && $studentModel->application_status == \common\models\Student::APPLICATION_STATUS_APPROVED): ?>
                                        <div class="counters__wrapper__main--tile clr3">  
                                            <div class="counters__wrapper__main--tile--title">
                                                Virtual Interactive Open School 
                                            </div>
                                            <div class="counters__wrapper__main--tile__action">
                                                <ul>
                                                    <li><a class="counters__wrapper__main--tile__action--item" target="_blank" href="<?=yii\helpers\Url::toRoute(['/auth/edmingle-sso-login', 'redirect_url' => \Yii::$app->params['edmingle.redirectUrl']])?>">Click Here</a></li> 
                                                </ul> 
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <div class="counters__wrapper__main--tile clr10">  
                                    <div class="counters__wrapper__main--tile--icon"><span class="fa fa-link"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                            Social Media Links
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item " href="https://twitter.com/niostweet1"><span class="fa fa-twitter"></span>Twitter</a></li> 
                                                <li><a class="counters__wrapper__main--tile__action--item " href="https://www.facebook.com/NIOSHQ/"><span class="fa fa-facebook"></span>Facebook</a></li>
                                                <li><a class="counters__wrapper__main--tile__action--item " href="https://www.instagram.com/nioshq/"><span class="fa fa-instagram"></span>Instagram</a></li>
                                                <li><a class="counters__wrapper__main--tile__action--item " href="https://www.kooapp.com/profile/NIOSHQ"><span class="fa fa-link"></span>KOO</a></li>
                                            </ul> 
                                        </div>
                                    </div>
                                    <?php if ($studentModel->application_status === \common\models\Student::APPLICATION_STATUS_APPROVED && $studentModel->stream_code == Stream::STREAM_5CODE && $studentModel->block_code == Block::STREAM_5BLOCK_1_CODE): 
                                        echo $this->render('./partials/_view_datesheet_modal.php', ['studentModel' => $studentModel]);
                                    ?>
                                    <div class="counters__wrapper__main--tile clr4"> 
                                        <div class="counters__wrapper__main--tile--icon"><span class="fa fa-print"></span></div>
                                        <div class="counters__wrapper__main--tile--title">
                                           Datesheet
                                        </div>
                                        <div class="counters__wrapper__main--tile__action">
                                            <ul>
                                                <li><a class="counters__wrapper__main--tile__action--item" href="javascript:void(0)" onclick="$('#viewPdfModal').modal('show');"><span class="fa fa-eye"></span> View</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    <!-- The Modal for AKAM Mobile App -->
                                    <div class="modal__wrapper">
                                        <!-- The Modal -->
                                        <div class="modal" id="appDownloadAkam">
                                            <div class="modal-dialog">
                                                <div class="modal-content"> 
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button> 
                                                    <!-- Modal body -->
                                                    <div class="modal-body">
                                        
                                                        <div class="centre__content"> 
                                                            <div class="row">
                                                                <div class="col-12">

                                                                    <div class="is__accordion">
                                                                        <div id="accordion">
                                                                            <div class="card">
                                                                                <div class="card-header is__accordion__header" id="headingOne">
                                                                                    <h5 class="pt-3 pb-3">
                                                                                        Azadi Ka Amrit Mahotsav - NIOS Mobile App
                                                                                    </h5>
                                                                                </div>

                                                                                <div aria-labelledby="headingOne" data-parent="#accordion">
                                                                                    <div class="card-body">
                                                                                        <div class="is__form white--bg">
                                                                                            <div class="row">
                                                                                                <p>This mobile app will be used by the learners of NIOS to upload activities
                                                                                                     related with Azadi Ka Amrit Mahotsav celebrations like
                                                                                                     patriotic songs/Mono act/solo dance/Instrumental Music/Speech/story telling etc.</p>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="is__accordion__paging white--bg ">
                                                                                <a href="https://sdmis-static.s3.ap-south-1.amazonaws.com/akam.apk" class="btn btn-danger white--color btn-sm">Download</a>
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
                                    </div>
                                    <!-- The Modal for AKAM Mobile App End -->
                                    
                                    <!-- The Modal for NIOS Mobile App -->
                                    <div class="modal__wrapper">
                                        <!-- The Modal -->
                                        <div class="modal" id="appDownloadNios">
                                            <div class="modal-dialog">
                                                <div class="modal-content"> 
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button> 
                                                    <!-- Modal body -->
                                                    <div class="modal-body">
                                        
                                                        <div class="centre__content"> 
                                                            <div class="row">
                                                                <div class="col-12">

                                                                    <div class="is__accordion">
                                                                        <div id="accordion">
                                                                            <div class="card">
                                                                                <div class="card-header is__accordion__header" id="headingOne">
                                                                                    <h5 class="pt-3 pb-3">
                                                                                    Nios Mobile App
                                                                                    </h5>
                                                                                </div>

                                                                                <div aria-labelledby="headingOne" data-parent="#accordion">
                                                                                    <div class="card-body">
                                                                                        <div class="is__form white--bg">
                                                                                            <div class="row">
                                                                                                <!-- <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 
                                                                                                    1500s, when an unknown printer took a galley of type and scrambled 
                                                                                                    it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of
                                                                                                     Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p> -->
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="is__accordion__paging white--bg ">
                                                                                <a href="javascript:;" class="btn btn-danger white--color btn-sm">Download</a>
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
                                    </div>
                                    <!-- The Modal for NIOS Mobile App End-->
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
                                        <div class="portal__wrapper__main--tile--content withImages">
                                            <ul class="newsSlide list__card">
                                            <?php 
                                                    $newsEvent = MstEvent::findCurrentNews(MstEvent::STUDENT_NOTIFICATION); 
                                                   //print_r($newsEvent); die();
                                                    foreach($newsEvent as $news):
                                                        
                                            ?>
                                                <li class="news-item">
                                                    <a href="<?=$news['external_link']?>" target="_blank">
                                                <?php 
                                                    if(!empty($news['cdn_path'])):
                                                        $mediaUrl = Yii::$app->amazons3->getPrivateMediaUrl($news['cdn_path']);
                                                        ?>
                                                    <figure class="imagewrap">
                                                        <img src="<?=$mediaUrl?>"/>
                                                    </figure>
                                                <?php endif; ?>
                                                <?php
                                                $date = date("d-m-Y", strtotime($news['start_date']));?>
                                                    <?=$news['name']?><span class="meta--info"><?=$date?></span></a></li> 
                                            <?php endforeach;?>
                                                
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- <div class="portal__wrapper__main--tile">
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
                                    </div> -->
                                </div>
                            </div> 
                        </div>
                    </div>
                </div>   
            </div>
        </div>
    </div>
</div>
<div class="modal__wrapper">
    <!-- The Modal -->
    <div class="modal" id="tmaStatus">
        <div class="modal-dialog" style="max-width: 1050px;">
            <div class="modal-content"> 
                <button type="button" class="close" data-dismiss="modal">&times;</button> 

                <!-- Modal body -->
                <div class="modal-body">
                    <div class="centre__content">
                        <h1 class="title">TMA Status</h1>
                        <table class="table">
                            <h3 style="color: #d31515;">REMARK: TMA carries 20% weightage of Maximum Theory marks for each Academic subject. TMA marks are proportionately reflected in the marksheet based on the formula (20% weightage of Maximum Theory marks). Kindly see the prospectus for details.</h3>
                            <?php $subjects = \common\models\StudentSubject::findByStudentId(Yii::$app->student->identity->id, [
                                'selectCols' => ['student_subject.*', 'subject.code', 'subject.is_vocational'],
                                'joinSubject' => 'innerJoin',
                                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
                                'notToc' => 1
                            ]); 
                            ?>
                            <thead>
                              <tr>
                                <th scope="col">#</th>
                                <th scope="col">Subject Name</th>
                                <th scope="col">TMA Submission Status</th>
                                <th scope="col">Allocation Status</th>
                                <th scope="col">Evaluation Status</th>
                                <th scope="col">TMA Status</th>
                                <th scope="col">Marks</th>
                                <!-- <th scope="col">Weightage Marks</th> -->
                                <th scope="col">View Tma</th>
                                <th scope="col">Evaluator's feedback about TMA</th>
                              </tr>
                            </thead>
                            
                            <tbody>
                            <?php if(!empty($subjects)): ?>
                                 <?php foreach($subjects as $key => $subject): ?>
                                    <tr>
                                        <th scope="row"><?= ++$key; ?></th>
                                        <td><?= $subject['subject_code'].'-'. \common\models\Subject::getName($subject['subject_code']); ?></td>
                                        <td>
                                            <?php
                                                if($subject['is_vocational'] == 1){
                                                    $tmaReceivedStatus = 'TMA Not Applicable';
                                                }else{
                                                    if(isset($subject['tma_received'])){
                                                    $tmaReceivedStatus = StudentSubject::getTmsStatus()[$subject['tma_received']] ;
                                                    }
                                                }
                                                
                                                echo $subject['result'] != StudentSubject::IS_RESULT_PASS && !empty(StudentSubject::getTmsStatus()[$subject['tma_received']]) ? 
                                                $tmaReceivedStatus : '-';
                                            
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                            
                                            $status = ($subject['tma_allocation_status'] == common\models\StudentSubject::TMA_ALLOCATION_STATUS_ALLOCATED) ? 'Tma Allocated' : 'Tma Allocation Pending';
                                            if($subject['tma_received'] == common\models\StudentSubject::TMA_UPLOADED_ONLINE || $subject['tma_received'] == common\models\StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE){
                                                echo $status;
                                            }else{
                                                echo '-';
                                            } ?>
                                        </td>
                                        <td>
                                            <?php 
                                            
                                            $status = ($subject['tma_evaluation_status'] == common\models\StudentSubject::TMA_EVALUATION_STATUS_COMPLETED) ? 'Tma Evaluated' : 'Evaluation in Progress';
                                            if($subject['tma_received'] == common\models\StudentSubject::TMA_UPLOADED_ONLINE || $subject['tma_received'] == common\models\StudentSubject::TMA_UPLOADED_ONLINE_WITH_LATE_FEE){
                                                echo $status;
                                            }else{
                                                echo '-';
                                            } ?>
                                        </td>
                                        <td>
                                            <?php 
                                        if(empty($subject['tma_upload_date']) && empty($subject['tma_reupload_date']))
                                        {
                                           echo "-";
                                            }
                                        elseif(!empty($subject['tma_reupload_date'])){
                                                echo $subject['tma_reupload_date'];
                                        }else{
                                                echo $subject['tma_upload_date'];
                                        }
                                   ?>
                                        </td>
                                        <td>
                                            <?php 
                                            
                                            echo !empty($subject['tma_marks']) ? $subject['tma_marks'] :'-';  ?>
                                        </td>
                                        <!-- <td>
                                            </?php 
                                            
                                            echo !empty($subject['tma_weightage_marks']) ? round($subject['tma_weightage_marks'], 1) :'-';  ?>
                                        </td> -->
                                        <?php
                                            $urlTma = Html::a('<i class="fa fa-eye"></i>', yii\helpers\Url::toRoute(['/home/tma-marks', 'studentId' => Yii::$app->student->identity->id, 'subjectCode' => $subject['subject_code']]),['class' => 'media',
                                        ]);
                                        ?>
                                        <?php if(!empty($subject['tma_media_id'])) :?>
                                            <td><?= $urlTma ;?></td>
                                        <?php endif; ?>
                                        <td><?= $subject['tma_comments'] ;?></td>
                                        <!--<td></?= empty($subject['tma_marks']) ? 'Not Submitted' : 'Submitted';?></td>-->
                                    </tr>
                                    
                                 <?php endforeach;?>   
                            <?php endif;?>
                            </tbody>
                        </table>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</div>
<!--End TMA Status model-->
<div class="modal__wrapper">
    <!-- The Modal -->
    <div class="modal" id="informativeLinks">
        <div class="modal-dialog" style="max-width: 1050px;">
            <div class="modal-content"> 
                <button type="button" class="close" data-dismiss="modal">&times;</button> 

                <!-- Modal body -->
                <div class="modal-body">
                    <div class="centre__content">
                        <h1 class="title">NIOS Informative Videos</h1>
                        <table class="table">
                           
                              <tr>
                                  <th scope="col">
                                      Given below are some of the links for NIOS Informative Videos related with NIOS courses, scheme of admissions, admission sessions, admission fee for stream 1, 2, 3 and 4 (on-demand exams) and admission eligibility etc. 
                                  </th>
                                  
                              </tr>
                              <tr>
                                 <td> 
                                    <ul>
                                        <li>NIOS - Courses and Official Websites</li>
                                        <li>Duration 08:33 Minutes</li>
                                        <li class="secondary_course"><a target="_blank" href ="https://youtu.be/4sXRDxXwhJA" style="color:blue">https://youtu.be/4sXRDxXwhJA</a></li>
                                    </ul>
                                </td>
                            </tr>
                           <tr>
                                 <td> 
                                    <ul>
                                        <li>NIOS - Admission Sessions </li>
                                        <li>Duration 04:59 Minutes</li>
                                        <li class="secondary_course"><a target="_blank" href ="https://youtu.be/UyQC-SweW0E" style="color:blue">https://youtu.be/UyQC-SweW0E</a></li>
                                    </ul>
                                </td>
                            </tr>
                            <tr>
                                 <td> 
                                    <ul>
                                        <li>NIOS - Scheme of Admission </li>
                                        <li>Duration 19:14 Minutes</li>
                                        <li class="secondary_course"><a target="_blank" href ="https://youtu.be/NpNZ-BbiLag" style="color:blue">https://youtu.be/NpNZ-BbiLag</a></li>
                                    </ul>
                                </td>
                            </tr>
                            
                            <tr>
                                 <td> 
                                    <ul>
                                        <li>NIOS - Admisison Eligibility for Sec. and Sr. Sec. courses</li>
                                        <li>Duration 05:55 Minutes</li>
                                        <li class="secondary_course"><a target="_blank" href ="https://youtu.be/t-zPWbChjuQ" style="color:blue">https://youtu.be/t-zPWbChjuQ</a></li>
                                    </ul>
                                </td>
                            </tr>
                            <tr>
                                 <td> 
                                    <ul>
                                        <li>NIOS - Admission Fee - Stream 1 </li>
                                        <li>Duration 05:09 Minutes</li>
                                        <li class="secondary_course"><a target="_blank" href ="https://youtu.be/kGd-2OBcdH4" style="color:blue">https://youtu.be/kGd-2OBcdH4</a></li>
                                   </ul>
                                </td>
                            </tr>
                            <tr>
                                 <td> 
                                    <ul>
                                        <li>NIOS - Admission Fee - Stream 2, 3 and 4 </li>
                                        <li>Duration 10:48 Minutes</li>
                                        <li class="secondary_course"><a target="_blank" href ="https://youtu.be/76a6J32Rlks" style="color:blue">https://youtu.be/76a6J32Rlks</a></li>
                                    </ul>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</div>
<?= $this->render('partials/image_modal.php', ['studentModel' => $studentModel]) ?>
<?= $this->render('partials/_vos-consent-modal.php') ?>