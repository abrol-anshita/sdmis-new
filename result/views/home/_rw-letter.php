<?php

use yii\helpers\Html;
use common\models\Subject;
use common\models\Subject as ModelsSubject;

//$course = app\models\SearchModel::getCourseName($result->OLROLL);
?>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12 col-centered">
        <div class="certificate__wrapper">
            <div class="certificate__wrapper-head">
                <figure>
                    <img src="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/logo.png" alt="National Institute of Open Learning" class="img-responsive">
                </figure>
                <p>A 24/25,INSTITUTIONAL AREA, SECTOR-62,NOIDA-201309,(U.P)</p>
            </div>
            <div class="certificate__wrapper-body">
                <div class="metainfo__section">
                    
                    <div class="metainfo__section-right">
                        <p>Serial No.<?= $unfairMeansModel->unfair_serial_no;?></p>
                        <!-- <p>Date: <span>04th August 2023</span></p> -->
                    </div>
                </div>
                <div class="letterinfo__section">
                    <p>To,</p>
                    <span><?= Html::encode($unfairMeansModel->student_name) ?></span>

                </div>
                <div class="studentinfo__section">
                    <div class="roll--no">
                        <p>Enrollment No.: <span><?= Html::encode($unfairMeansModel->enrollment_no) ?></span></p>
                    </div>
                    
               
                    </div>
                    
                </div>
                
              
                    <div class="subject__section">
                        <p>Subject:-

                            <span>
                                Regarding use of Unfair Means in the NIOS Examinations held in October-November, 2023 (Secondary/Sr. Secondary).
 	                        </span>
                        </p>
                    </div>
                    <div class="main__content">
                        <p>Dear Student,</p>
                        <p>
                            A case of Unfair Means has been registered against you in the following subjects on the basis of 
                            reports of Centre Superintendent/Officer on Special Duty/Flying Squads during the NIOS Examinations 
                            held in October-November, 2023wherein the allegation of indulging malpractices has been reportedin the 
                            Examinations.<br>
                            <strong><span></span>
                                <?php foreach($unfairMeansSubjectModels as $srn => $unfairMeansSubjectModel): ?>
                                <span>
                                    <?= !empty($unfairMeansSubjectModel->subject_code) ? "Subject-" . ($srn+1) .  " ". Html::encode($unfairMeansSubjectModel->subject_code) . "-" . Subject::getName($unfairMeansSubjectModel->subject_code) . ",<br>" : "" ?>
                                </span>
                                <?php endforeach ?>
                            </strong>
                        </p>
                        <p>A Committee has been constituted by NIOS to scrutinize the allegation of unfair means in the above subjects 
                            based on the reports and to decide/ impose penalty in each case on merit as per NIOS norms.</p>
                        <p>
                            Before any decision taken on this matter, the Competent Authority of NIOS has decided to give an 
                            opportunity to you to appear in person before the Committee to explain your conduct for above alleged unfair 
                            means in NIOS Examinations.  You are requested to appear in person before the Committee on <strong> 12/12/2023 at 
                                02:30 PM at NIOS Headquarters, A-24/25, Institutional Area, Sector-62, NH-24, NOIDA– 201309 (UP).</strong>  
                        </p>
                        <p>
                        In case, you are unable to appear before the Committee on the scheduled date and time personally, you may send your 
                        written statement duly signed by the student/learner through email at conf@nios.ac.in.so as to 
                        reach(signed and scanned copy)  this office by <strong><?= $unfairMeansModel->unfair_letter_date; ?> </strong>  
                        positively for consideration and taking suitable decision.  
					   </p>
                        <p><strong>
                            Only the concerned student/learner will be allowed to appear in person before the Committee 
                            Members on above date. No other person shall be allowed to represent the case on your behalf. 
                            Please accompany the NIOS IdentityCard and this letter with you for appearing before the Committee</strong>
                        </p>
						  <p>
                            You may note that, if you fail to present yourself or send your written statement on scheduleddate, no 
                            further opportunity will be given to you and it will be presumed that you are accepting the allegations 
                            and no further correspondence shall be made on this matter. The decision of the Committee shall be taken 
                            on merit and the same shall be final and binding on you.
						 </p>
						 <p>
						 Please quote the Serial no. as mentioned above and Reference no., Enrolment no., subject(s) and 
                         email ID on the written statement.  It is further to mention that, you have to 
                         bear the cost of Travel and other expenses at your own for appearing before the Committee 
                         on scheduled date. No TA/DA and conveyance charges will be paid by NIOS.  Copy of sample 
                         reply enclosed for your reference.
						</p>
							
                        <div class="auth__section">
                            <p>Yours faithfully,</p>
                            <p>-Sd-</p>
                            <p>Assistant  Director (Evaluation)</p>
                            <p>Evaluation Department, NIOS, HQs</p> 
                        </div>	
                        <div class="clearfix"></div>
                        <p class="note">Note:-This is computer generated letter hence no signature is required</p>
                    </div>
                
				
            </div>
        </div>
    </div>
</div>
<div class="buttonSection hidden-print" style="width:100%; text-align:center;">
    <a onclick="window.print();" href="javascript:;" class="print btn btn-info">Print</a>
    <a href="<?= Yii::$app->params['staticHttpPath'] ?>/dist/images/Sample-Letter-for-reply.pdf" class="btn btn-info" target="_blank">Download Sample Letter for reply</a>
</div>
<style>
    * {
        margin: 0px;
        padding: 0px;
        font-family: Arial, Helvetica, sans-serif;
    }

    @media print {
        @page { 
            padding: 0 !important;	 
            margin: 3mm 0.3mm; 
        }
        .certificate__wrapper {
            border:10px solid #fcfcfc !important;
            margin: 0 !important;
            padding: 30px; 
        }
        .certificate__wrapper-head {
            border-bottom: 1px solid #e9e9e9 !important;
            margin-bottom: 10px;
        }
        .certificate__wrapper-head figure {
            width: 100%;
        }
        .certificate__wrapper-head figure img {
            margin: 0 auto 10px auto;
        }
        .certificate__wrapper-head p {
            width: 100%;
            text-align: center;
            font-size: 8pt;
            font-weight: 600;
        }
        .metainfo__section {
            display: -webkit-box;
            display: -moz-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            width: 100%;	
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .metainfo__section > div p {
            margin-bottom: 3px;
            font-size: 8pt;
        }
        .letterinfo__section {
            margin-bottom: 10px;
        }
        .letterinfo__section p {
            color: #000000;
            font-size: 8pt;
        }
        .letterinfo__section span {
            display: block;
            color: #000000;
            font-size: 8pt;
        } 
        .studentinfo__section {
            display: -webkit-box;
            display: -moz-box;
            display: -ms-flexbox;
            display: -webkit-flex;
            display: flex;
            width: 100%;	
            justify-content: space-between;
        }
        .studentinfo__section > div p span {
            font-weight: normal;
            font-size: 8pt;
        }
        .studentinfo__section > div p {
            font-weight: bold;
            font-size: 8pt;
        }
        .subject__section {
            margin: 12px 0px 30px 0px;
            background: #fbfbfb none repeat scroll 0 0 !important;
            padding: 10px 15px;
        }
        .subject__section > p {
            margin-bottom: 0px;
            font-size: 8pt;
        }
        .subject__section p {
            font-weight: bold;
            font-size: 8pt;
        }
        .subject__section p span {
            font-weight: normal;
            font-size: 8pt;
        }
        .auth__section {
            width: 280px;
            float: right;
            clear: both;
            text-align: right;
        }
        .auth__section p {
            margin-bottom: 3px;
            font-size: 8pt;
        }
        .note {
            width: 100%;
            text-align: center;
            margin-top: 25px;
            color: #d5d5d5 !important;
            font-size: 8pt;
        }
        .main__content p {
            font-size: 8pt;
        }
        .result-wrapper .container, .result-wrapper .container .row {
            width: auto !important;
            margin: 0 !important;
            padding: 0 !important;
        }
    }

</style>