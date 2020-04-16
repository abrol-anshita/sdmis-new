<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use common\models\Stream;
use common\models\Block;
use common\models\StudentExamSubject;
use common\models\Student;

$this->registerJs('RegistrationController.createUpdate();');
$this->title = 'Home: The National Institute of Open Schooling (NIOS)';
?>
<div class="onload__wrapper d-none">
    <div class="onload__wrapper--content text-center">
        <span class="fa fa-close close"></span>
        <figure>
            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/home_popup_V1.jpg" class="img-fluid">
        </figure>
        <button type="submit" class="button blue button--small continue2home button--radius">Continue to home</button>
    </div>
</div>
<div class="streams__wrapper">
    <div class="container">
        <div class="row">
            <div class="col-12">
                
                <div class="marquee__wrapper">
                    <!--                    <div class="marquee__wrapper-content">
                        <marquee onMouseOver="this.stop()" onMouseOut="this.start()"><a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/all-india-datesheet-october-2018.pdf" target="_blank">Date Sheet for Secondary (Class-X)/Sr. Secondary (Class-XII) Examinations, October-November - 2018</a></marquee>
                                                            </div> 
                    <div class="marquee__wrapper-action">
                        <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/datesheet_oct_nov_2018_voc_28_08_18.pdf" target="_blank">Voc. Examination Date Sheet</a> 
                    </div>
                    <div class="marquee__wrapper-action">
                        <a href="http://voc.nios.ac.in/search" target="_blank">Voc. Hall Ticket</a>  
                    </div>-->

                    <!-- <div class="marquee__wrapper-action">
                        <a href="<?= Url::toRoute(['/search']) ?>" target="_blank">Public Exam Hall Ticket (Theory & Practical) March-May-2019</a> 
                    </div>
                    <div class="marquee__wrapper-action">
                        <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/DateSheet-2019(Aprtil-May)revised.pdf" target="_blank">Date Sheet for Secondary/SR.Secondary Examinations, March-May-2019</a> 
                    </div> -->
                    <?php if (Yii::$app->student->isGuest) : ?>
                        <div class="quick__links">
                            <div class="quick__links-items item--caption"> 
                                <span>Admissions open for</span>
                            </div>
                            <div class="quick__links-items item--main">
                                <?php $blockCode = \common\models\Block::getActiveBlock(Stream::STREAM_1CODE); ?>
                                <?php $blockName = !empty($blockCode) ? \common\models\Block::getNameByCode($blockCode) : '';  ?>
                                <a href="<?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_1CODE, 'block_code' => $blockCode]) ?>">Stream 1 <?= $blockName; ?> (APRIL 2021)</a>
                            </div>
<!--                            <div class="quick__links-items item--main">
                                <?php $blockCode2 = \common\models\Block::getActiveBlock(Stream::STREAM_2CODE); ?>
                                <?php $blockName2 = !empty($blockCode) ? \common\models\Block::getNameByCode($blockCode) : '';  ?>
                                <a href="<?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_2CODE, 'block_code' => $blockCode2]) ?>">Stream 2 (Oct. 2019 Closed)</a>
                            </div>-->
<!--                            <div class="quick__links-items item--main">
                                <?php $odeblockCode = \common\models\Block::getActiveBlock(Stream::STREAM_3CODE);?>
                                <a href="<?= Url::toRoute(['registration/index', 'stream_code' => Stream::STREAM_3CODE, 'block_code' => $odeblockCode]) ?>">On-Demand ( Dec 2019 to March 2020)</a>
                            </div>-->
<!--                            <div class="quick__links-items item--main">
                                <a href="<?= Url::toRoute(['/registration/exam']); ?>" target="_blank">Pay Exam Fee April-May 2020</a>
                            </div>-->
                            <div class="quick__links-items item--main">
                                <a href="<?= Url::toRoute(['/registration/tma']); ?>" target="_blank">TMA Late Fee Submission</a>
                            </div>
<!--                            <div class="quick__links-items item--main">
                                <a href="https://www.mygov.in/task/pariksha-pe-charcha-2020" target="_blank">Pariksha Pe Charcha 2.0</a>
                            </div>-->
<!--                            <div class="quick__links-items item--main">
                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/datesheetIndia.pdf" target="_blank">Datesheet April 2020(India)</a>
                            </div>
                            <div class="quick__links-items item--main">
                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/datesheetOverseas.pdf" target="_blank">Datesheet April 2020(Overseas)</a>
                            </div>-->
                            <div class="quick__links-items item--main">
                                <a href="<?= Url::toRoute(['/search']) ?>" target="_blank">Public Exam Hall Ticket (Theory & Practical) <?= \Yii::$app->params['public.exam.label'] ?></a>
                            </div>
                            <div class="quick__links-items item--main">
                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/Uninterrupted_teaching_learning_for_learners_CM.JPG" target="_blank">Uninterrupted Teaching</a>
                            </div>
                            <div class="quick__links-items item--main">
                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/Notification_Exam-2.jpg" target="_blank">Exam Notice 1</a>
                            </div>
                            <div class="quick__links-items item--main">
                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/ExamNotification13of2020.JPG" target="_blank">Exam Notice 2</a>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
<!--                <div class="marquee__wrapper">
                    <div class="marquee__wrapper-content full--width">
                        <marquee onMouseOver="this.stop()" onMouseOut="this.start()"><a href="/registration/exam">Pay Exam Fee for Oct-Nov 2019 Examination </a></marquee>
                    </div> 
                </div>-->
                <!-- Main Menu Begin -->
                <!-- Begin Navigation section -->
                <?= $this->render('partials/_navigation.php') ?>
                <!-- End Navigation section -->
                <!-- Main Menu end -->

                <div class="streams__wrapper-banner">
                    <div class="banner--item">
                        <figure> 
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/IMG-20200416-WA0000.jpg" class="img-fluid">
                        </figure>
                    </div>
                    <div class="banner--item">
                        <figure> 
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/IMG-20200414-WA0017.jpg" class="img-fluid">
                        </figure>
                    </div>
                    <div class="banner--item">
                        <figure> 
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/1585630717148.JPEG" class="img-fluid">
                        </figure>
                    </div>
                    <div class="banner--item">
                        <figure> 
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/NIOs_Covid.jpg" class="img-fluid">
                        </figure>
                    </div>
                    <div class="banner--item">
                        <figure> 
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/notification-banner.jpg" class="img-fluid">
                        </figure>
                    </div>
                    <div class="banner--item">
                        <figure>
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/banner-swayam.jpg" class="img-fluid">
                        </figure>
                    </div>
                    <div class="banner--item">
                        <figure>
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/pariksha-banner2020.jpg" class="img-fluid">
                        </figure>
                    </div>
                    <div class="banner--item">
                        <figure>
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/ExamFee_April2020.jpg" class="img-fluid">
                        </figure>
                    </div>
                    <div class="banner--item">
                        <figure>
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/swach-bharat.jpg" class="img-fluid">
                        </figure>
                    </div>
                    <div class="banner--item">
                        <a href="/home/fake-website-lists">
                            <figure>
                                <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/fake-website-banner.jpg" class="img-fluid">
                            </figure>
                        </a>

                    </div>
                    <div class="banner--item">
                        <figure>
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/banner-3.jpg" class="img-fluid">
                        </figure>
                    </div>
                    <div class="banner--item">
                        <figure>
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/banner-ondemand-exam.jpg" class="img-fluid">
                        </figure>
                    </div>
                    <div class="banner--item">
                        <figure>
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/banner-eservicesV2.jpg" class="img-fluid">
                        </figure>
                    </div>
                    <div class="banner--item">
                        <figure>
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/banner-our-priority.jpg" class="img-fluid">
                        </figure>
                    </div>
                    <div class="banner--item">
                        <figure>
                            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/banner-yoga-teacher.jpg" class="img-fluid">
                        </figure>
                    </div>

                </div>
                <?php $blockCode = \common\models\Block::getActiveBlock(Stream::STREAM_1CODE); ?>
                <?php $blockName = !empty($blockCode) ? \common\models\Block::getNameByCode($blockCode) : '';  ?>
                <div class="streams__wrapper-stream">
                    <ul class="nav nav-tabs main--tabs">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#tab1">Stream 1 (<?= $blockName; ?>) </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab2">On Demand</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab3">NEPIA(Army Only)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab5">Contact Us / Important Links</a>
                        </li>
                    </ul>
                    <div class="tab-content main--content">
                        <div class="tab-pane active p-0" id="tab1">
                            <div class="stream__content">
                                <!-- Begin Custom tabbing -->
                                <ul class="sub-tabs">
                                    <li>
                                        <?php if (Yii::$app->student->isGuest) : ?>
                                            <a class="sub-tabs--links selected" id="sub11" href="javascript:;">Register</a>
                                        <?php endif; ?>
                                        <a class="sub-tabs--links <?= !Yii::$app->student->isGuest ? 'selected' : '' ?>" id="sub12" href="javascript:;">Eligibility Criteria</a>
                                        <a class="sub-tabs--links" id="sub13" href="javascript:;">Important Dates</a>
                                        <a class="sub-tabs--links" id="sub14" href="javascript:;">Fee Details</a>
                                        <a class="sub-tabs--links" id="sub15" href="javascript:;">Document Required</a>
                                        <a class="sub-tabs--links" id="sub16" href="javascript:;">Transfer of Credit (TOC)</a>
                                        <a class="sub-tabs--links" id="sub17" href="javascript:;">Other Details</a>
                                    </li>
                                </ul>
                                <div class="sub-content">
                                    <?php if (Yii::$app->student->isGuest) : ?>

                                        <div class="sub-content--area first" id="sub11C">
                                            <h4 class="text-center">You are registering for Stream 1 (<?= $blockName; ?>)</h4>
                                            <div class="stream__data">
                                                <p>After reading the instructions click on the "Register" button in the Stream 1 <?= $blockName; ?> section. This will display some other important instructions and a declaration. Read the instructions/declaration and then click on Proceed. The learner can click on Cancel button if he/she does not want to continue the process.</p>
                                                <div class="is__button--left">
                                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/stream-1/block-1-nios-admission.pdf" target="_blank" class="button orange"><span>Click here for</span> Procedure For Filling Online Application Form</a>
                                                </div>
                                            </div>
                                            <?php //$form = ActiveForm::begin(['id' => 'SelectStreamForm']); ?>
<!--                                            <input hidden="true" name="stream" value="1" type="text" />
                                            <input hidden="true" name="block" value="<?php //echo $blockCode; ?>" type="text" />-->
                                            <?php //echo Yii::$app->student->isGuest ? Html::submitButton('Click here to Register', ['class' => 'button blue']) : '' ?>
                                            <?php //ActiveForm::end(); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="sub-content--area <?= !Yii::$app->student->isGuest ? 'first' : '' ?>" id="sub12C">
                                        <div class="stream__data">
                                            <h4>Eligibility Criteria</h4>
                                            <?php if ($blockCode == Block::STREAM_1BLOCK_1_CODE) : ?>
                                                <div class="data--table">
                                                    <table class="table table-bordered table-responsive">
                                                        <tbody>
                                                            <tr>
                                                                <td><strong>Secondary:</strong> The minimum age to take admission in the Secondary Course is 14 years as on 31st July 2019 (born on or before 31.07.2005)</td>
                                                            </tr>
                                                            <!--<tr>
                                                                        <td>A learner who has passed class VIII and has valid proof of attaining 14 years of age can apply for registration to the Secondary Course.</td> 
                                                                    </tr>-->
                                                            <tr>
                                                                <td>A learner giving a self-certificate "I have studied enough to be able to pursue secondary course" is also eligible for admission to the Secondary Course.</td>
                                                            </tr>
                                                            <tr>
                                                                <td>A learner who had studied at the secondary level can also seek admission in NIOS either to complete his course or to improve his performance.</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="data--table">
                                                    <table class="table table-bordered table-responsive">
                                                        <tbody>
                                                            <tr>
                                                                <td><strong>Sr. Secondary</strong>: The minimum age to take admission in the Senior Secondary Course is 15 years. As on 31st July, 2019 (born on or before 31.07.2004)</td>
                                                            </tr>
                                                            <tr>
                                                                <td>In order to take admission in the Senior Secondary course, the learner must have passed the Secondary course from a recognised Board.</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php endif; ?>
                                            <?php if ($blockCode == Block::STREAM_1BLOCK_2_CODE) : ?>
                                                <div class="data--table">
                                                    <table class="table table-bordered table-responsive">
                                                        <tbody>
                                                            <tr>
                                                                <td><strong>Secondary:</strong> The minimum age to take admission in the Secondary Course is 14 years as on 31st January 2019 (born on or before 31/01/2005)</td>
                                                            </tr>
                                                            <tr>
                                                                <td>A learner who has passed class VIII and has valid proof of attaining 14 years of age can apply for registration to the Secondary Course.</td>
                                                            </tr>
                                                            <tr>
                                                                <td>A learner giving a self-certificate "I have studied enough to be able to pursue secondary course" is also eligible for admission to the Secondary Course.</td>
                                                            </tr>
                                                            <tr>
                                                                <td>A learner who had studied at the secondary level can also seek admission in NIOS either to complete his course or to improve his performance.</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="data--table">
                                                    <table class="table table-bordered table-responsive">
                                                        <tbody>
                                                            <tr>
                                                                <td><strong>Sr. Secondary</strong>: The minimum age to take admission in the Senior Secondary Course is 15 years as on 31st January 2019 (born on or before 31/01/2004)</td>
                                                            </tr>
                                                            <tr>
                                                                <td>In order to take admission in the Senior Secondary course, the learner must have passed the Secondary course from a recognised Board.</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub13C">
                                        <div class="stream__data">
                                            <h4>Date of admission (Academic Year 2019-20)</h4>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>Block for Online Admission</strong></td>
                                                            <td><strong>Dates of Online Admission Stream-1</strong></td>
                                                            <td><strong>Fee</strong></td>
                                                            <td><strong>Examination in which the students can appear first time </strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td rowspan="4">Block-1 (April/May, 2020)</td>
                                                            <td>16th March - 31 July</td>
                                                            <td>Normal Fee</td>
                                                            <td rowspan="4">April/May, 2020</td>
                                                        </tr>
                                                        <tr>
                                                            <td>1 August - 15th August</td>
                                                            <td>with late fee of Rs. 200/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td>16th August to 31st August</td>
                                                            <td>with late fee of Rs. 400/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td>1st Sept. to 15th Sept</td>
                                                            <td>with late fee of Rs. 700/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td rowspan="4">Block-II (October/November, 2020)</td>
                                                            <td>16th Sept. to 31st January</td>
                                                            <td>Normal Fee</td>
                                                            <td rowspan="4">October/November, 2020</td>
                                                        </tr>
                                                        <tr>
                                                            <td>1st February to 15th February</td>
                                                            <td>with late fee of Rs. 200/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td>16th February to 28th February</td>
                                                            <td>with late fee of Rs. 400/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td>1st March. to 15th March</td>
                                                            <td>with late fee of Rs. 700/-</td>
                                                        </tr>


                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub14C">
                                        <div class="stream__data">
                                            <h4>Fee Structure for Online Admission of Stream-1</h4>
                                            <p>National Institute of Open Schooling (NIOS) will not entertain any online Chargeback.</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>Course</strong></td>
                                                            <td colspan="2"><strong>General Category</strong></td>
                                                            <td><strong>Exempted Category*</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>&nbsp;</td>
                                                            <td>Male</td>
                                                            <td>Female</td>
                                                            <td>SC/ST, Ex-Servicemen,<br> Persons with Disabilities(PWD)</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="4"><strong>Secondary Course</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>(i) for 5 subjects</td>
                                                            <td>Rs. 1800/-</td>
                                                            <td>Rs. 1450/-</td>
                                                            <td>Rs. 1200/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td>(ii) for each additional subject</td>
                                                            <td>Rs. 720/-</td>
                                                            <td>Rs. 720/-</td>
                                                            <td>Rs. 720/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="4"><strong>Senior Secondary Course</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>(i) for 5 Subjects</td>
                                                            <td>Rs. 2000/-</td>
                                                            <td>Rs. 1650/-</td>
                                                            <td>Rs. 1300/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td>(ii) for each additional subject</td>
                                                            <td>Rs. 720/-</td>
                                                            <td>Rs. 720/-</td>
                                                            <td>Rs. 720/-</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <p>Fee for Dual Enrolment / Part Admission / TOC (Stream -1)</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>S.No</strong></td>
                                                            <td><strong>Course</strong></td>
                                                            <td><strong>Fees (in rupees)</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Secondary and Sr. Secondary Registration fee (Per subject)</td>
                                                            <td>Rs. 480/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>Secondary, cost of Course Material for each Subject</td>
                                                            <td>Rs. 360/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td>3</td>
                                                            <td>Senior Secondary, cost of Course Material for each Subject</td>
                                                            <td>Rs. 400/-</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <p>Fee for Streams - 2, 3 and 4</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>Registration fee (Stream 2,3 and 4)</strong></td>
                                                            <td><strong>Fees (in rupees)</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Secondary and Sr. Secondary (per subject) Stream 2,3 and 4 for all categories</td>
                                                            <td>Rs. 480/- <strong>(per subject)</strong></td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                            <p>Transfer of Credit (TOC) Fee for all Streams</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>TOC Fee for</strong></td>
                                                            <td><strong>Fees (in rupees)</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Secondary and Sr. Secondary (per subject)</td>
                                                            <td>Rs. 180/- <strong>(per subject)</strong></td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                            <p>Change of subject / additional subject for All Streams</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>S.No</strong></td>
                                                            <td><strong>Fees for Change of subject / additional subject</strong></td>
                                                            <td><strong>Fees (in rupees)</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Secondary Courses (per subject)</td>
                                                            <td>Rs. 720/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Sr. Secondary Courses (per subject)</td>
                                                            <td>Rs. 720/-</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <h4>Fee payment mode for Online Admission</h4>
                                            <h5>There will be two options for the payment of fee</h5>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>(A)</strong> The fee can be deposited Online through Credit Card /Debit Card/Net Banking.</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>(B)</strong> In case admission is done through Common Services Centres, fee could be paid via Electronic Wallet of CSCs.</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <h4>Note:</h4>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td> In addition to above Fee, <strong>Rs. 50/- (Rs. Fifty Only)</strong> will be added as cost of online Application Form for all <strong>Streams (Stream 1, 2, 3 and 4).</strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>NOTE: Kindly note that the fee payment is to be made online only. No Bank Draft/Demand Draft/Cash/Cheque or any other mode of fee payment is acceptable. All CSC and NIOS AIs (Study Centres) are authorized for facilitating the learners to take admission online. There are no other Agencies/Cybercafe/any other institutions recognized by NIOS for doing Online Admission.</strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub15C">
                                        <div class="stream__data">
                                            <h4>Supporting Documents required</h4>
                                            <p>The learner has to be ready with the Scanned copy/soft copy (jpg, jpeg files) of the given below documents which will be required to be uploaded while registering for the Admission to Secondary and Senior Secondary courses</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td>Recent Passport size color Photograph</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Signature (preferably in Black Ink)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Valid identity proof (like Aadhaar Card or Passport or Ration card or etc.)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Valid proof of Date of Birth (like Aadhaar Card with date of birth printed on it in the dd/mm/yyyy format, Birth Certificate etc.)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>A valid proof of Residence (like Aadhaar Card with complete address printed on it, valid Passport etc.).</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Address proof i.e. Aadhaar Card/Water Bill/Electricity Bill/Voter ID/Ration Card/Indian</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <p>Passport/Statement of Operational Bank Account/Appointment Letter from the Employer on Printed Letter Head, if living in rented accommodation - copy of any proof of permanent address along with present Rented Agreement</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td>Class 8th marksheet (in case of secondary course) or class 10th marksheet (in case of senior secondary course)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Social category/Caste certificate (in case the learner belongs to SC/ST/OBC social category).o Ex-serviceman certificate (in case he/she is an Ex-serviceman)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Disability certificate (in case he/she is having any kind of disability)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Fail Mark sheet of previous Board, failing which Transfer of Credit (TOC) marks will not be</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <p>updated in NIOS result. If TOC Board marked with (*Other) is selected then the Result should be available on the Concerned Board Website or Learner has to submit result verification letter from Concerned Board as per NIOS norms</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td>After reading the instructions click on the "Register" button in the Stream 1 block 1 section. This will display some other important instructions and a declaration. Read the instructions/declaration and then click on Proceed. The learner can click on Cancel button if he/she does not want to continue the process.</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>NOTE: The learner is not required to send/submit the hard copy of the form and the documents but it is mandatory to upload the required documents online. If required by NIOS management or if any other discrepancy is found in the submitted online application form/documents, the learner shall be required to submit the printed application form along with the documents and photograph. This requirement will be communicated to him/her through email and SMS.</strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub16C">
                                        <div class="stream__data">
                                            <h4>Transfer of Credit (TOC)</h4>
                                            <p>Ex-Secondary/Senior Secondary learners of the following Boards of School Education who have passed in at least one subject, but have not qualified in the course, may seek admission in the respective course at NIOS and avail facility of TOC.</p>
                                            <p>A learner should seek Transfer of Credits (TOC) at the time of admission in the subjects which are included in NIOS scheme of studies.</p>
                                            <p>The learners who had applied for Transfer of Credit (TOC) have to send original failed marksheet mentioning the Reference Number on the back of Mark Sheet to the concerned Regional Centre.</p>
                                            <div class="theme__accordion">
                                                <button type="button" class="btn btn-primary" data-toggle="collapse" data-target="#tocSt1">List of Recognised Board</button>
                                                <div id="tocSt1" class="collapse mt-4">
                                                    <div class="data--table">
                                                        <table class="table table-bordered table-responsive">
                                                            <tbody>
                                                                <tr>
                                                                    <td><strong>S.No.</strong></td>
                                                                    <td><strong>Code No.</strong></td>
                                                                    <td><strong>Name of the Board</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.</td>
                                                                    <td>0103</td>
                                                                    <td>Andhra Pradesh Open School Society, Hyderabad, Andhra Pradesh</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>2.</td>
                                                                    <td>0201</td>
                                                                    <td>Assam Higher Secondary Education Council, Guwahati, Assam</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>3.</td>
                                                                    <td>0301</td>
                                                                    <td>Bihar Intermediate Education Council, Patna, Bihar</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>4.</td>
                                                                    <td>0302</td>
                                                                    <td>Bihar School Examination Board, Patna, Bihar</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>5.</td>
                                                                    <td>0401</td>
                                                                    <td>Gujarat Secondary & Higher Secondary Education Board, Gandhinagar, Gujarat</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>6.</td>
                                                                    <td>0502</td>
                                                                    <td>Haryana Open School, Bhiwani, Haryana</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>7.</td>
                                                                    <td>0601</td>
                                                                    <td>Himachal Pardesh Board of School Education, Dharmasala</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>8.</td>
                                                                    <td>0702</td>
                                                                    <td>J&K State Open School, Srinagar</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>9.</td>
                                                                    <td>0801</td>
                                                                    <td>Department of Pre-Univesity Education, Government of Karnataka</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>10.</td>
                                                                    <td>0803</td>
                                                                    <td>Karnataka Open School, Mysore, Karnataka</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>11.</td>
                                                                    <td>0903</td>
                                                                    <td>Kerala State Open School, Thiruvananthapuram</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>12.</td>
                                                                    <td>1001</td>
                                                                    <td>Madhya Pradesh Board of Secondary Education, Bhopal, Madhya Pradesh</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>13.</td>
                                                                    <td>1002</td>
                                                                    <td>M.P. State Open School, Bhopal, Madhya Pradesh</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>14.</td>
                                                                    <td>1101</td>
                                                                    <td>Maharashtra State Board of Secondary and Higher Secondary Education, Pune</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>15.</td>
                                                                    <td>1301</td>
                                                                    <td>Meghalaya Board of School Education, Meghalaya</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>16.</td>
                                                                    <td>1601</td>
                                                                    <td>Punjab School Education Board, Mohali, Punjab</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>17.</td>
                                                                    <td>1602</td>
                                                                    <td>Punjab Open School, Punjab</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>18.</td>
                                                                    <td>1701</td>
                                                                    <td>Madhyamik Shiksha Board, Ajmer, Rajasthan</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>19.</td>
                                                                    <td>1702</td>
                                                                    <td>Rajasthan State Open School, Jaipur, Rajasthan</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>20.</td>
                                                                    <td>2001</td>
                                                                    <td>Tripura Board of Secondary Education, Agartala, Tripura West</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>21.</td>
                                                                    <td>2101</td>
                                                                    <td>UP Board of Secondary Education, Allahabad, U.P.</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>22.</td>
                                                                    <td>2201</td>
                                                                    <td>W.B. Board of Secondary Education, Kolkata, West Bengal</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>23.</td>
                                                                    <td>2202</td>
                                                                    <td>West Bengal Council of higher Secondary Education, Kolkata, West Bengal</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>24.</td>
                                                                    <td>2203</td>
                                                                    <td>West Bengal Council for Ravindra Open Schooling</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>25.</td>
                                                                    <td>2601</td>
                                                                    <td>Jharkhand Academic Council, Ranchi, Jharkhand</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>26.</td>
                                                                    <td>2801</td>
                                                                    <td>Goa Board of Secondary and Higher Secondry Education, Goa</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>27.</td>
                                                                    <td>2901</td>
                                                                    <td>Chhattisgarh Madhyamik Shiksha Mandal, Raipur, Chhattisgarh</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>28.</td>
                                                                    <td>2902</td>
                                                                    <td>Chhattisgarh State Open School, Raipur</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>29.</td>
                                                                    <td>3401</td>
                                                                    <td>Uttarakhand Board of Examination, Nainital, Uttarakhand</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>30.</td>
                                                                    <td>9809</td>
                                                                    <td>International Baccalaureate - Asia Pacific</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>31.</td>
                                                                    <td>9901</td>
                                                                    <td>National Institute of Open Schooling (See Section 2.5)</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>32.</td>
                                                                    <td>9902</td>
                                                                    <td>Central Board of Secondary Education (CBSE), Delhi</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>33.</td>
                                                                    <td>9903</td>
                                                                    <td>Council for the Indian School Certificate Examinations (CISCE), Delhi</td>
                                                                </tr>


                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="is__button--left mt-4">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/toc/toc.pdf" target="_blank" class="button orange">Details for Transfer of Credits</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub17C">
                                        <div class="stream__data">
                                            <h4>Dual Enrollment and Part Admission</h4>
                                            <p>Under this provision, if in case a learner is studying in a regular school, or has already passed Secondary/ Senior Secondary examination or any other higher course from any recognised Board/University, he/she may opt for upto four subjects of his/her choice, to update knowledge and educational qualifications. However, on passing, only the Marksheet will be issued and no other Certificate will be issued. The entry requirement for dual enrolment and part admission will be as per NIOS admission rules (Table-3 Entry Requirements).</p>
                                            <div class="is__button--left">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/subjects-available/subjects-available.pdf" target="_blank" class="button orange">Click here to see all Subjects Available</a>
                                            </div>
                                            <h4>Instructions for online Admission to Secondary and Sr. Secondary courses in NIOS for the year 2018-19</h4>
                                            <ul class="listview__numerical">
                                                <li>
                                                    <div class="count">1</div>
                                                    <div class="content">After successful submission of Online Application Form for Admission to Stream 1 Block 1, you will get a confirmation on your email address and Mobile Number submitted during registration process. </div>
                                                </li>
                                                <li>
                                                    <div class="count">2</div>
                                                    <div class="content">You can make the Payment during the registration process or you can also make the payment later by login into Student Panel using the user name and password sent to you in your email. </div>
                                                </li>
                                                <li>
                                                    <div class="count">3</div>
                                                    <div class="content">After successful payment of the Admission fee, you will be communicated through email with payment receipt. You can also print/download your payment receipt and your Application Form from your dashboard after login.</div>
                                                </li>
                                            </ul>
                                            <div class="is__button--left">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/stream-1/block-1_Important_Instructions.pdf" target="_blank" class="button blue">Click here to see all Important Insturctions</a>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <!-- End Custom tabbing -->
                            </div>
                        </div>
                        <div class="tab-pane fade p-0" id="tab2">
                            <div class="stream__content">
                                <!-- Begin Custom tabbing -->
                                <ul class="sub-tabs">
                                    <li>
                                        <?php if (Yii::$app->student->isGuest) : ?>
                                            <a class="sub-tabs--links selected" id="sub21" href="javascript:;">Register</a>
                                        <?php endif; ?>
                                        <a class="sub-tabs--links" id="sub23" href="javascript:;">Seat Availability</a>
                                        <a class="sub-tabs--links <?= !Yii::$app->student->isGuest ? 'selected' : '' ?>" id="sub22" href="javascript:;">Eligibility Criteria</a>
                                        <a class="sub-tabs--links" id="sub24" href="javascript:;">Fee Details</a>
                                        <a class="sub-tabs--links" id="sub25" href="javascript:;">Document Required</a>
                                        <a class="sub-tabs--links" id="sub26" href="javascript:;">Results</a>
                                        <a class="sub-tabs--links" id="sub27" href="javascript:;">Transfer of Credit (TOC)</a>
                                    </li>
                                </ul>
                                <div class="sub-content">
                                    <?php if (Yii::$app->student->isGuest) : ?>
                                        <div class="sub-content--area first" id="sub21C">
                                            <h4 class="text-center">You are registering for On Demand</h4>
                                            <div class="stream__data">
                                                <h4>On-line Admission for learners who want to appear under the On Demand Examination System (ODES) of NIOS for Secondary level (Stream-3)or Sr. Secondary level (Stream-4)</h4>
                                                <p>Stream for On-line admission is open throughout the year for those learners who have already passed the Secondary Examination from the recognised Board and wish to take part admission in one subject or up to 4 subjects for updating their qualification, or learners who had appeared but could not clear, or who were eligible but could not appear in the Public Examination of the Secondary level from any recognised Board and want to appear through On Demand Examination System of NIOS for the Secondary level only and entry requirement of age, address proof as per table 3. The learners may upload the failed marksheet/Admit Card (Hall Ticket) alongwith relevant/supporting document and photograph on appropriate space available in the Online Admission Form for confirmation of the admission. The learners who had applied for Transfer of Credit (TOC) have to send original failed marksheet mentioning the Reference Number on the back of Mark Sheet to Online Cell, NIOS, Room No. 408, A-24-25, Institutional Area, Sector-62, NOIDA-201309, Uttar Pradesh. The Subjects available for appearing through ODES at Secondary level are Hindi (201), English (202), Sanskrit (209), Mathematics (211), Science & Technology (212), Social Science (213), Economics (214), Business Studies (215), Home Science (216), Psychology (222), Indian Culture & Heritage (223), Painting (225) and Data Entry Operations (229).</p>
                                                <div class="is__button--left">
                                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/on-demand/ProcessFlow_On-Demand_2018.pdf" target="_blank" class="button orange"><span>Click here for</span> Procedure For Filling Online Application Form</a>
                                                    <a href="/registration/exam-center-seats" target="_blank" class="button orange"><span>Click here to</span> View Seat Availability</a>
                                                </div>
                                            </div>
                                            <?php // $form = ActiveForm::begin(['id' => 'ondemand']); ?>
<!--                                            <input hidden="true" name="stream" value="3" type="text" />
                                            <input hidden="true" name="block" value="1" type="text" />-->
                                            <?php // echo Yii::$app->student->isGuest ? Html::submitButton('Click here to Register', ['class' => 'button blue']) : '' ?>
                                            <?php // ActiveForm::end(); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="sub-content--area <?= !Yii::$app->student->isGuest ? 'first' : '' ?>" id="sub22C">
                                        <div class="stream__data">
                                            <h4>Eligibility Criteria</h4>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>Secondary:</strong> The minimum age to take admission in the Secondary Course is 14 years as on 31st July 2019 (born on or before 31.07.2005)</td>
                                                        </tr>
                                                        <!--                                                        <tr>
                                                            <td>A learner who has passed class VIII and has valid proof of attaining 14 years of age can apply for registration to the Secondary Course.</td> 
                                                        </tr>-->
                                                        <tr>
                                                            <td>A learner giving a self-certificate "I have studied enough to be able to pursue secondary course" is also eligible for admission to the Secondary Course.</td>
                                                        </tr>
                                                        <tr>
                                                            <td>A learner who had studied at the secondary level can also seek admission in NIOS either to complete his course or to improve his performance.</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>Sr. Secondary</strong>: The minimum age to take admission in the Senior Secondary Course is 15 years. As on 31st July, 2019 (born on or before 31.07.2004)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>In order to take admission in the Senior Secondary course, the learner must have passed the Secondary course from a recognised Board.</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub23C">
                                        <div class="stream__data">
                                            <a href="/registration/exam-center-seats" target="_blank" class="button orange"><span>Click here to</span> View Seat Availability</a>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub24C">
                                        <div class="stream__data">
                                            <h4>Fee Structure for Online Admission (Streams-2, 3 and 4)</h4>
                                            <p>National Institute of Open Schooling (NIOS) will not entertain any online Chargeback.</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>S.No.</strong></td>
                                                            <td><strong>Course</strong></td>
                                                            <td>Registration Fee</td>
                                                            <td>Exam Fee</td>
                                                            <td>TOC Fee</td>
                                                            <td>*Change/Fee additional Subject Fee</td>
                                                        </tr>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Secondary/Senior Secondary<br>(under Stream-2) Online admission</td>
                                                            <td>Rs. 480/-<br>(per subject)</td>
                                                            <td>Rs. 250/- per subject for Theory.<br>Additional Rs. 120/- for Practical per subject.</td>
                                                            <td>Rs. 180/-<br>(per subject)</td>
                                                            <td>Rs. 720/-<br>(per subject)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>Secondary (Under Stream-3)<br>Online admission</td>
                                                            <td>Rs. 480/-<br>(per subject)</td>
                                                            <td>Rs. 500/- per subject for Theory.<br>Additional Rs. 200/- for Practical per subject.</td>
                                                            <td>Rs. 180/-<br>(per subject)</td>
                                                            <td>Rs. 720/-<br>(per subject)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>3</td>
                                                            <td>Secondary (Under Stream-4)<br>Online admission</td>
                                                            <td>Rs. 480/-<br>(per subject)</td>
                                                            <td>Rs. 500/- per subject for Theory.<br>Additional Rs. 200/- for Practical per subject.</td>
                                                            <td>Rs. 180/-<br>(per subject)</td>
                                                            <td>Rs. 720/-<br>(per subject)</td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                            <p>Fee for Dual Enrolment / Part Admission / TOC (Stream -1)</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>S.No</strong></td>
                                                            <td><strong>Course</strong></td>
                                                            <td><strong>Fees (in rupees)</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Secondary and Sr. Secondary Registration fee (Per subject)</td>
                                                            <td>Rs. 480/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td>2</td>
                                                            <td>Secondary, cost of Course Material for each Subject</td>
                                                            <td>Rs. 360/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td>3</td>
                                                            <td>Senior Secondary, cost of Course Material for each Subject</td>
                                                            <td>Rs. 400/-</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <p>Fee for Streams - 2, 3 and 4</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>Registration fee (Stream 2,3 and 4)</strong></td>
                                                            <td><strong>Fees (in rupees)</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Secondary and Sr. Secondary (per subject) Stream 2,3 and 4 for all categories</td>
                                                            <td>Rs. 480/- <strong>(per subject)</strong></td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                            <p>Transfer of Credit (TOC) Fee for all Streams</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>TOC Fee for</strong></td>
                                                            <td><strong>Fees (in rupees)</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Secondary and Sr. Secondary (per subject)</td>
                                                            <td>Rs. 180/- <strong>(per subject)</strong></td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                            <p>Change of subject / additional subject for All Streams</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>S.No</strong></td>
                                                            <td><strong>Fees for Change of subject / additional subject</strong></td>
                                                            <td><strong>Fees (in rupees)</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Secondary Courses (per subject)</td>
                                                            <td>Rs. 720/-</td>
                                                        </tr>
                                                        <tr>
                                                            <td>1</td>
                                                            <td>Sr. Secondary Courses (per subject)</td>
                                                            <td>Rs. 720/-</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <h4>Fees for Online Admission</h4>
                                            <h5>There will be two options for the payment of fee</h5>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>(A)</strong> The fee can be deposited Online through Credit Card /Debit Card/Net Banking.</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>(B)</strong> In case admission is done through Common Services Centres, fee could be paid via Electronic Wallet of CSCs.</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <h4>Note:</h4>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td> In addition to above Fee, <strong>Rs. 50/- (Rs. Fifty Only)</strong> will be added as cost of online Application Form for all <strong>Streams (Stream 1, 2, 3 and 4).</strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>A learner registering under Stream-2, Stream-3, Stream-4 and desires to take different subjects or additional subject from parent boards, will have to pay Rs. 720/- per subject in addition to Admission/Registration Fee, Exam. Fee and TOC fee.</strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>NOTE: Kindly note that the fee payment is to be made online only. No Bank Draft/Demand Draft/Cash/Cheque or any other mode of fee payment is acceptable. All CSC and NIOS AIs (Study Centres) are authorized for facilitating the learners to take admission online. There are no other Agencies/Cybercafe/any other institutions recognized by NIOS for doing Online Admission.</strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub25C">
                                        <div class="stream__data">
                                            <h4>Supporting Documents required</h4>
                                            <p>The learner has to be ready with the Scanned copy/soft copy (jpg, jpeg files) of the given below documents which will be required to be uploaded while registering for the Admission to Secondary and Senior Secondary courses</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td>Recent Passport size color Photograph</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Signature (preferably in Black Ink)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Valid identity proof (like Aadhaar Card or Passport or Ration card or etc.)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Valid proof of Date of Birth (like Aadhaar Card with date of birth printed on it in the dd/mm/yyyy format, Birth Certificate etc.)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>A valid proof of Residence (like Aadhaar Card with complete address printed on it, valid Passport etc.).</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Address proof i.e. Aadhaar Card/Water Bill/Electricity Bill/Voter ID/Ration Card/Indian</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <p>Passport/Statement of Operational Bank Account/Appointment Letter from the Employer on Printed Letter Head, if living in rented accommodation - copy of any proof of permanent address along with present Rented Agreement</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td>Class 10th (fail/pass) marksheet (in case of secondary course) or class 12th (fail/pass) marksheet (in case of senior secondary course)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Social category/Caste certificate (in case the learner belongs to SC/ST/OBC social category).o Ex-serviceman certificate (in case he/she is an Ex-serviceman)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Disability certificate (in case he/she is having any kind of disability)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Fail Mark sheet of previous Board, failing which Transfer of Credit (TOC) marks will not be</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <p>updated in NIOS result. If TOC Board marked with (*Other) is selected then the Result should be available on the Concerned Board Website or Learner has to submit result verification letter from Concerned Board as per NIOS norms</p>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td>After reading the instructions click on the "Register" button in the Stream 1 block 1 section. This will display some other important instructions and a declaration. Read the instructions/declaration and then click on Proceed. The learner can click on Cancel button if he/she does not want to continue the process.</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>NOTE: The learner is not required to send/submit the hard copy of the form and the documents but it is mandatory to upload the required documents online. If required by NIOS management or if any other discrepancy is found in the submitted online application form/documents, the learner shall be required to submit the printed application form along with the documents and photograph. This requirement will be communicated to him/her through email and SMS.</strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub26C">
                                        <div class="stream__data">
                                            <h4>On Demand Result</h4>
                                            <div class="is__button--left">
                                                <a href="http://results.nios.ac.in" target="_blank" class="button orange"><span>Click here for</span> On Demand Result</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub27C">
                                        <div class="stream__data">
                                            <h4>Transfer of Credit (TOC)</h4>
                                            <p>Ex-Secondary/Senior Secondary learners of the following Boards of School Education who have passed in at least one subject, but have not qualified in the course, may seek admission in the respective course at NIOS and avail facility of TOC.</p>
                                            <p>A learner should seek Transfer of Credits (TOC) at the time of admission in the subjects which are included in NIOS scheme of studies.</p>
                                            <p>The learners who had applied for Transfer of Credit (TOC) have to send original failed marksheet mentioning the Reference Number on the back of Mark Sheet to Online Cell, NIOS, Room No. 408, A-24-25, Institutional Area, Sector-62, NOIDA-201309, Uttar Pradesh.</p>
                                            <div class="theme__accordion">
                                                <button type="button" class="btn btn-primary" data-toggle="collapse" data-target="#tocOd1">List of Recognised Board</button>
                                                <div id="tocOd1" class="collapse mt-4">
                                                    <div class="data--table">
                                                        <table class="table table-bordered table-responsive">
                                                            <tbody>
                                                                <tr>
                                                                    <td><strong>S.No.</strong></td>
                                                                    <td><strong>Code No.</strong></td>
                                                                    <td><strong>Name of the Board</strong></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>1.</td>
                                                                    <td>0103</td>
                                                                    <td>Andhra Pradesh Open School Society, Hyderabad, Andhra Pradesh</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>2.</td>
                                                                    <td>0201</td>
                                                                    <td>Assam Higher Secondary Education Council, Guwahati, Assam</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>3.</td>
                                                                    <td>0301</td>
                                                                    <td>Bihar Intermediate Education Council, Patna, Bihar</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>4.</td>
                                                                    <td>0302</td>
                                                                    <td>Bihar School Examination Board, Patna, Bihar</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>5.</td>
                                                                    <td>0401</td>
                                                                    <td>Gujarat Secondary & Higher Secondary Education Board, Gandhinagar, Gujarat</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>6.</td>
                                                                    <td>0502</td>
                                                                    <td>Haryana Open School, Bhiwani, Haryana</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>7.</td>
                                                                    <td>0601</td>
                                                                    <td>Himachal Pardesh Board of School Education, Dharmasala</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>8.</td>
                                                                    <td>0702</td>
                                                                    <td>J&K State Open School, Srinagar</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>9.</td>
                                                                    <td>0801</td>
                                                                    <td>Department of Pre-Univesity Education, Government of Karnataka</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>10.</td>
                                                                    <td>0803</td>
                                                                    <td>Karnataka Open School, Mysore, Karnataka</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>11.</td>
                                                                    <td>0903</td>
                                                                    <td>Kerala State Open School, Thiruvananthapuram</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>12.</td>
                                                                    <td>1001</td>
                                                                    <td>Madhya Pradesh Board of Secondary Education, Bhopal, Madhya Pradesh</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>13.</td>
                                                                    <td>1002</td>
                                                                    <td>M.P. State Open School, Bhopal, Madhya Pradesh</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>14.</td>
                                                                    <td>1101</td>
                                                                    <td>Maharashtra State Board of Secondary and Higher Secondary Education, Pune</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>15.</td>
                                                                    <td>1301</td>
                                                                    <td>Meghalaya Board of School Education, Meghalaya</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>16.</td>
                                                                    <td>1601</td>
                                                                    <td>Punjab School Education Board, Mohali, Punjab</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>17.</td>
                                                                    <td>1602</td>
                                                                    <td>Punjab Open School, Punjab</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>18.</td>
                                                                    <td>1701</td>
                                                                    <td>Madhyamik Shiksha Board, Ajmer, Rajasthan</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>19.</td>
                                                                    <td>1702</td>
                                                                    <td>Rajasthan State Open School, Jaipur, Rajasthan</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>20.</td>
                                                                    <td>2001</td>
                                                                    <td>Tripura Board of Secondary Education, Agartala, Tripura West</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>21.</td>
                                                                    <td>2101</td>
                                                                    <td>UP Board of Secondary Education, Allahabad, U.P.</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>22.</td>
                                                                    <td>2201</td>
                                                                    <td>W.B. Board of Secondary Education, Kolkata, West Bengal</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>23.</td>
                                                                    <td>2202</td>
                                                                    <td>West Bengal Council of higher Secondary Education, Kolkata, West Bengal</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>24.</td>
                                                                    <td>2203</td>
                                                                    <td>West Bengal Council for Ravindra Open Schooling</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>25.</td>
                                                                    <td>2601</td>
                                                                    <td>Jharkhand Academic Council, Ranchi, Jharkhand</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>26.</td>
                                                                    <td>2801</td>
                                                                    <td>Goa Board of Secondary and Higher Secondry Education, Goa</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>27.</td>
                                                                    <td>2901</td>
                                                                    <td>Chhattisgarh Madhyamik Shiksha Mandal, Raipur, Chhattisgarh</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>28.</td>
                                                                    <td>2902</td>
                                                                    <td>Chhattisgarh State Open School, Raipur</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>29.</td>
                                                                    <td>3401</td>
                                                                    <td>Uttarakhand Board of Examination, Nainital, Uttarakhand</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>30.</td>
                                                                    <td>9809</td>
                                                                    <td>International Baccalaureate - Asia Pacific</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>31.</td>
                                                                    <td>9901</td>
                                                                    <td>National Institute of Open Schooling (See Section 2.5)</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>32.</td>
                                                                    <td>9902</td>
                                                                    <td>Central Board of Secondary Education (CBSE), Delhi</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>33.</td>
                                                                    <td>9903</td>
                                                                    <td>Council for the Indian School Certificate Examinations (CISCE), Delhi</td>
                                                                </tr>


                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="is__button--left mt-4">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/toc/toc.pdf" target="_blank" class="button orange">Details for Transfer of Credits</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade p-0" id="tab3">
                            <div class="stream__content">
                                <!-- Begin Custom tabbing -->
                                <ul class="sub-tabs">
                                    <li>
                                        <?php if (Yii::$app->student->isGuest) : ?>
                                            <a class="sub-tabs--links selected" id="sub31" href="javascript:;">Register</a>
                                        <?php endif; ?>
                                        <a class="sub-tabs--links <?= !Yii::$app->student->isGuest ? 'selected' : '' ?>" id="sub32" href="javascript:;">The Aim</a>
                                        <a class="sub-tabs--links" id="sub33" href="javascript:;">Coordination and Contact Point</a>
                                        <a class="sub-tabs--links" id="sub34" href="javascript:;">Document Required</a>
                                        <a class="sub-tabs--links" id="sub35" href="javascript:;">Study Centers</a>
                                        <a class="sub-tabs--links" id="sub36" href="javascript:;">Other Details</a>
                                    </li>
                                </ul>
                                <div class="sub-content">
                                    <?php if (Yii::$app->student->isGuest) : ?>
                                        <div class="sub-content--area first" id="sub31C">
                                            <h4 class="text-center">You are registering for NEPIA (Army Only)</h4>
                                            <div class="stream__data">
                                                <h4>Online Admission Procedure for NEPIA</h4>
                                                <div class="data--table">
                                                    <table class="table table-bordered table-responsive">
                                                        <tbody>
                                                            <tr>
                                                                <td>At NEPIA Centre through online process on the portal sdmis.nios.ac.in</td>
                                                            </tr>
                                                            <tr>
                                                                <td>NIOS will be providing online registration portal for admission (sdmis.nios.ac.in)</td>
                                                            </tr>
                                                            <tr>
                                                                <td>NIOS will maintain the admission database </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="is__button--left">
                                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/nepia/Process Flow - NEPIA.pdf" target="_blank" class="button orange">Process Flow - NEPIA</a>
                                                </div>
                                            </div>
                                            <?php // $form = ActiveForm::begin(['id' => 'nepia']); ?>
<!--                                            <input hidden="true" name="stream" value="1" type="text" />
                                            <input hidden="true" name="is_special_category" value="<?php //echo Student::SPECIAL_CATEGORY_NEPIA; ?>" type="text" />
                                            <input hidden="true" name="block" value="<?php //echo \common\models\Block::getActiveBlock(Stream::STREAM_1CODE); ?>" type="text" />-->
                                            <?php //echo Yii::$app->student->isGuest ? Html::submitButton('Click here to Register', ['class' => 'button blue']) : '' ?>
                                            <?php // ActiveForm::end(); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="sub-content--area <?= !Yii::$app->student->isGuest ? 'first' : '' ?>" id="sub32C">
                                        <div class="stream__data">
                                            <h4>(NIOS Education Project for the Indian Army)</h4>
                                            <h5>The Aim</h5>
                                            <p>The aim of NEPIA is to enhance Human Resource quotient of the personnel of Indian Army by enrolling them for Secondary (10th) & Senior Secondary (12th) through educational Programmes offered by NIOS.</p>

                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub33C">
                                        <div class="stream__data">
                                            <h4>Coordination and Contact Point</h4>
                                            <div class="fees__wrapper__block">
                                                <div class="table-responsive">
                                                    <table class="table table--customize table-bordered table-responsive">
                                                        <thead>
                                                            <tr>
                                                                <th>S. No.</th>
                                                                <th>Location</th>
                                                                <th>Army Command HQ</th>
                                                                <th>NIOS Regional Centre</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>Kolkata</td>
                                                                <td>HQ Eastern Command</td>
                                                                <td>Regional Centre, Kolkata </td>
                                                            </tr>
                                                            <tr>
                                                                <td>2</td>
                                                                <td>Chandimandir</td>
                                                                <td>HQ Western Command</td>
                                                                <td>Regional Centre, Chandigarh</td>
                                                            </tr>
                                                            <tr>
                                                                <td>3</td>
                                                                <td>Lucknow</td>
                                                                <td>HQ Central Command</td>
                                                                <td>Regional Centre, Allahabad</td>
                                                            </tr>
                                                            <tr>
                                                                <td>4</td>
                                                                <td>Pune</td>
                                                                <td>HQ Southern Command</td>
                                                                <td>Regional Centre, Pune</td>
                                                            </tr>
                                                            <tr>
                                                                <td>5</td>
                                                                <td>Udhampur</td>
                                                                <td>HQ Northern Command</td>
                                                                <td>Regional Centre, Chandigarh</td>
                                                            </tr>
                                                            <tr>
                                                                <td>6</td>
                                                                <td>Jaipur</td>
                                                                <td>HQ South West Command</td>
                                                                <td>Regional Centre, Jaipur</td>
                                                            </tr>

                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub34C">
                                        <div class="stream__data">
                                            <h4>Documents required to be uploaded for online Admission</h4>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td>Recent colored passport size Photograph of the Army personal seeking admission in NIOS under NEPIA</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Scanned image of the signature of the Army personal seeking admission in NIOS under NEPIA</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Date of Birth proof (copy of Aadhaar Card (with date of birth in dd/mm/yyyy format), birth certificate/original Transfer Certificate) - for Secondary (10th) </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Copy of 10th pass marksheet/certificate (for Senior Secondary (12th) </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Fee will be accepted online only. No other mode of fee payment is permitted.</td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                            <h4>For any query/clarification Please feel free to write to skp@nios.ac.in or sap@nios.ac.in</h4>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>NOTE: The learner is not required to send/submit the hard copy of the form and the documents but it is mandatory to upload the required documents online. If required by NIOS management or if any other discrepancy is found in the submitted online application form/documents, the learner shall be required to submit the printed application form along with the documents and photograph. This requirement will be communicated to him/her through email and SMS.</strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub35C">
                                        <div class="stream__data">
                                            <h4>Functions of NEPIA Study Centres:</h4>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td>NEPIA Centre will be notified as Study Centre of NIOS </td>
                                                        </tr>
                                                        <tr>
                                                            <td>NEPIA Study Centre(s) will hold Personal Contact Programmes (PCP)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>NEPIA Study Centre(s) will evaluate Tutor Marked Assignments (TMA)</td>
                                                        </tr>
                                                        <tr>
                                                            <td>NEPIA Study Centre(s) will facilitate learners for online registration for admission and online submission of examination form and fees</td>
                                                        </tr>
                                                        <tr>
                                                            <td>NEPIA Study Centre(s) will Conduct Practical Examination as per NIOS instructions/guidelines</td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub36C">
                                        <div class="stream__data">
                                            <h4>Standard Operating Procedures for NEPIA</h4>
                                            <div class="is__button--left">
                                                <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/nepia/SOPNEPIA2018.pdf" target="_blank" class="button blue">SoP for NEPIA</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade p-0" id="tab5">
                            <div class="stream__content">
                                <!-- Begin Custom tabbing -->
                                <ul class="sub-tabs">
                                    <li>
                                        <a class="sub-tabs--links selected" id="sub41" href="javascript:;">Related Links</a>
                                        <a class="sub-tabs--links" id="sub42" href="javascript:;">For Books / Study Material</a>
                                        <a class="sub-tabs--links" id="sub43" href="javascript:;">TMA</a>
                                        <a class="sub-tabs--links" id="sub44" href="javascript:;">Fee related queries</a>
                                        <a class="sub-tabs--links" id="sub45" href="javascript:;">Regional Centers</a>
                                        <a class="sub-tabs--links" id="sub46" href="javascript:;">Study Centers</a>
                                        <a class="sub-tabs--links" id="sub47" href="javascript:;">Student Support Services</a>
                                        <a class="sub-tabs--links" id="sub48" href="javascript:;">Call Us - Toll Free</a>
                                        <a class="sub-tabs--links" id="sub49" href="javascript:;">Technical Support</a>
                                        <a class="sub-tabs--links" id="sub410" href="javascript:;">Important Instructions</a>
                                        <a class="sub-tabs--links" id="sub411" href="javascript:;">FAQ</a>
                                    </li>
                                </ul>
                                <div class="sub-content">
                                    <div class="sub-content--area first" id="sub41C">
                                        <h4 class="text-center">Related Links</h4>
                                        <div class="otherlinks__wrapper">
                                            <a href="/registration/locate-study-center" target="_blank">Locate<span>(Study centre)</span></a>
                                            <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus.pdf" target="_blank">Academic Course Prospectus 2018-19</a>
                                            <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/grouping-of-subject-at-sr-sec-level.pdf" target="_blank">Grouping of Subject at Sr. Sec. level</a>
                                            <a href="/home/fees" target="_blank">Fees at a Glance</a>
                                            <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/NIOS-Admission.pdf" target="_blank">Procedure for Online Admission</a>
                                            <a href="<?= Url::toRoute(['/home/regional-center']) ?>" target="_blank">List of Regional Centre</a>
                                            
                                            <?php // $form = ActiveForm::begin(['id' => 'jail']); ?>
<!--                                            <input hidden="true" name="stream" value="1" type="text" />
                                            <input hidden="true" name="is_special_category" value="<?php //echo Student::SPECIAL_CATEGORY_JAIL; ?>" type="text" />
                                            <input hidden="true" name="block" value="<?php //echo \common\models\Block::getActiveBlock(Stream::STREAM_1CODE); ?>" type="text" />-->
                                            <?php //echo Yii::$app->student->isGuest ? Html::submitButton('Click here to Register jail learners', ['class' => 'button blue']) : '' ?>
                                            <?php //ActiveForm::end(); ?>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub42C">
                                        <div class="stream__data">
                                            <h4 class="text-center">For any query related Books / Study Material contact</h4>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td class="text-center"><strong>National Institute of Open Schooling</strong>
                                                                <br>Material Distribution Unit<br>
                                                                4B, Central Wareshousing Corporation<br>Rana Pratap Bagh, Opp. State Bank Colony,<br>G.T. Karnal Road New Delhi - 110 033
                                                                <br>E-mail:mpdd@nios.ac.in<br>Phone: 011-27416329, 27462690
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub43C">
                                        <div class="stream__data">
                                            <h4 class="text-center">Tutor Mark Assignment</h4>
                                            <h5>Schedule of Submission of TMA for the session 2018-19</h5>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>For April/May & Oct/Nov</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>TMA - By Learners to Study centres - 31st January</td>
                                                        </tr>
                                                        <tr>
                                                            <td>TMA - Feedback by the Subject Teacher to the Learner - 15th February</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <br>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>For October/November Exam</strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td>TMA - By Learners to Study centres - 31st July</td>
                                                        </tr>
                                                        <tr>
                                                            <td>TMA - Feedback by the Subject Teacher to the Learner - 15th August</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <br>
                                            <h5>Secondary Assignments - 2018-19</h5>
                                            <div class="stream__data">
                                                <div class="is__button--left">
                                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/tma/Tutor_Marked_Assignment_(TMA)_Secondary_Course_2018_19.pdf" target="_blank" class="button blue">Assignment of all the Subject of Secondary</a>
                                                </div>
                                            </div>
                                            <br>
                                            <h5>Secondary Assignments - 2018-19</h5>
                                            <div class="stream__data">
                                                <div class="is__button--left">
                                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/tma/Tutor_Marked_Assignment_(TMA)_SR_Secondary_2018_19.pdf" target="_blank" class="button orange">Assignment of all the Subject of Senior Secondary</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub44C">
                                        <div class="stream__data">
                                            <h4>Fee related queries</h4>
                                            <div class="otherlinks__wrapper">
                                                <a href="/home/fees" target="_blank">Fees at a Glance</a>
                                            </div>
                                            <h4>Fee Disclaimer</h4>
                                            <p>National Institute of Open Schooling (NIOS) will not entertain any online Chargeback.</p>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub45C">
                                        <div class="stream__data">
                                            <h4>Regional Centers</h4>
                                            <div class="otherlinks__wrapper">
                                                <a href="<?= Url::toRoute(['/home/regional-center']) ?>" target="_blank">List of Regional Centre</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub46C">
                                        <div class="stream__data">
                                            <h4>Study Centers</h4>
                                            <div class="otherlinks__wrapper">
                                                <a href="/registration/locate-study-center" target="_blank">Locate<span>(Study centre)</span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub47C">
                                        <div class="stream__data">
                                            <h4>Student Support Services</h4>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub48C">
                                        <div class="stream__data">
                                            <h4>Call Us - Toll Free</h4>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>Call Us:</strong> 1800-180-9393
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub49C">
                                        <div class="stream__data">
                                            <h4>Technical Support</h4>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>Mail Us:</strong> <a href="mailto:sap.nios@gmail.com">sap.nios@gmail.com</a>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub410C">
                                        <div class="stream__data">
                                            <h4>Important Instructions</h4>
                                            <ul class="listview__numerical">
                                                <li>
                                                    <div class="count">1</div>
                                                    <div class="content">There is no Agencies/Cybercafe/any other institutions recognised by NIOS for Doing Online Admission.</div>
                                                </li>
                                                <li>
                                                    <div class="count">2</div>
                                                    <div class="content">You can take Admission yourself on the Internet without involving any middle man and without paying any extra amount to such middle man. You can take up help of your friends or family members in filling the online application form. You may visit your nearest Accredited Institution (AI) (Study Centre)/ <a href="http://locator.csccloud.in/" target="_blank">CSC (Common Service Centre)/Facilitation centre</a> or NIOS Regional Centre for Online Registration.</div>
                                                </li>
                                                <li>
                                                    <div class="count">3</div>
                                                    <div class="content">The Study Material will be delivered to you at your address provided by you during the Registration free of cost. Do not accept any VPP Parcel from anybody.</div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub411C">
                                        <div class="stream__data">
                                            <h4>Frequently Asked Questions (FAQs)</h4>
                                            <div class="data--table">
                                                <table class="table table-bordered table-responsive">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>What is the procedure for taking admission in NIOS?</strong><br>NIOS has introduced 100% On-line admission at the Secondary and the Senior Secondary level in order to facilitate learners to register.<br>Under this scheme, the learner have three options:<br>(i) &nbsp;&nbsp;&nbsp;He/She can register on-line directly by visiting the website of NIOS i.e., www.nios.ac.in<br>(ii) &nbsp;&nbsp;&nbsp;He/She may visit his/her nearest AI (Study Centre)/Facilitation Centre and take help for on-line registration.<br>(iii) &nbsp;&nbsp;&nbsp;He/She may visit the concerned Regional Centre of NIOS and take help for on line registration.<br>(iv) &nbsp;&nbsp;&nbsp;He/She can use the services of the Common Services Centres of the Govt. of India for Online registration throughout the
                                                                Country.</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>What is the eligibility criteria for admission to the Secondary Course?</strong><br>A learner who has passed class VIII and has valid proof of attaining 14 years of age can apply for registration to the
                                                                Secondary Course.<br>The learner who gives a self certificate stating that "I have studied and able to pursue the secondary course" is also eligible for admission to the Secondary Course.<br>The learner who had studied at the Secondary level can also seek admission in NIOS either to complete his course or to improve his performance.<br>Residential proof of the learner.</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>What is the valid proof of date of birth?</strong><br>The certificate of date of birth issued by a Municipal Corporation, a Municipal Body, a Village Panchayat or any other body authorised by the Registrar, Birth and Death, Government of India, and the Aadhaar Card issued by Govt. Agency is a valid proof of date of birth. However, in case of orphans, street children etc., a medical certificate in respect of age issued by a Government Hospital is also acceptable as a valid proof of date of birth.</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="stream__data">
                                                <div class="is__button--left">
                                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/NIOS_Faqs.pdf" target="_blank" class="button blue">Click here to view all FAQ's</a>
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
</div>
<!-- End Floating section -->
<div id="container-floating">
    <div class="nd4 nds" data-toggle="tooltip" data-placement="top" data-original-title="e-Services">
        <a href="/registration/existing-eservice-registration" class="letter">e-Services</a>
    </div>
    <div class="nd3 nds" data-toggle="tooltip" data-placement="top" data-original-title="Results">
        <a href="https://results.nios.ac.in/" target="_blank" class="letter">Results</a>
    </div>
    <div class="nd1 nds" data-toggle="tooltip" data-placement="top" data-original-title="Admission Status">
        <a href="/registration/check-admission-status" class="letter">Adm. Status</a>
    </div>
    <div id="floating-button">
        <p class="plus">Menu</p>
        <span class="edit">Close</span>
    </div>

</div>

<!--  Modal Markups Start here -->
<!-- fee details popup start -->
<div class="modal" id="feeDetailDateProcess">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Exam fee Details for October/November 2019</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <figure>
                    <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/process-flow_ExamFeePayment_Apr2019.PNG" class="img-fluid" alt="Details, Dates & Process">
                </figure>
            </div>
            <div class="modal-footer">
                <?php if (Yii::$app->student->isGuest) : ?>
<!--                    <div class="is__button__container">
                        <a href="<?php // echo Url::toRoute(['/registration/exam']) ?>" class="button blue button--small button--block button--radius mr-5 ml-5">Pay Exam Fee</a>
                    </div>-->
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>
<!-- fee details popup end -->
<!-- Eservices popup Start -->
<div class="modal__wrapper">
    <div class="modal" id="eServicesModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <button type="button" class="close" data-dismiss="modal">&times;</button>


                <div class="modal-body">
                    <figure>
                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/eServices_banner.png" alt="eServices" class="img-fluid">
                    </figure>
                </div>


                <div class="modal-footer">
                    <a class="button blue" href="/auth">Click Here to use e-Services</a>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- Eservices popup end -->



<!--  Modal Markups End here -->