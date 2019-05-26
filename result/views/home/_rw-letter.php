<?php

use yii\helpers\Html;
use app\models\Subject;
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
                    <div class="metainfo__section-left">
                        <p>F-3-2/2018/NIOS/Eval./Conf.</p>
                    </div>
                    <div class="metainfo__section-right">
                        <p>Ref: No.<span>NIOS/UFM/SEC/Sept-Nov-2018 </span></p>
                        <p>Date: <span>20/12/2018 </span></p>
                    </div>
                </div>
                <div class="letterinfo__section">
                    <p>To,</p>
                    <span><?= Html::encode($result->NAME) ?></span>
                    <span><?= Html::encode($result->FNAME) ?></span>
                    <span><?= Html::encode($result->MNAME) ?></span>
                    <span>
                        <?= !empty($unfairMeansModel->adds1) ? Html::encode($unfairMeansModel->adds1) : "" ?>
                        <?= !empty($unfairMeansModel->adds2) ? ", " . Html::encode($unfairMeansModel->adds2) : "" ?>
                    </span>
                    <span>
                        <?= !empty($unfairMeansModel->adds3) ? Html::encode($unfairMeansModel->adds3) : "" ?>
                        <?= !empty($unfairMeansModel->adds4) ? ", " . Html::encode($unfairMeansModel->adds4) : "" ?>
                    </span>
                    <span>
                        <?= !empty($unfairMeansModel->distt) ? Html::encode($unfairMeansModel->distt) : "" ?>
                    </span>
                    <span>
                        <?= !empty($unfairMeansModel->state) ? Html::encode($unfairMeansModel->state) : "" ?>
                    </span>
                    <span>
                        <?= !empty($unfairMeansModel->pin) ? Html::encode($unfairMeansModel->pin) : "" ?>
                    </span>
                </div>
                <div class="studentinfo__section">
                    <div class="roll--no">
                        <p>Roll No.: <span><?= Html::encode($result->OLROLL) ?></span></p>
                    </div>
                    <div class="course">
                        <p>Course: <span><?php
                                $code = $result->OLROLL[0] . '' . $result->OLROLL[1];
                                if ($code == '92' || $code == '93') {
                                    echo $result->OLROLL[6] == 3 ? 'Senior Secondary' : 'Secondary';
                                }
                                else {
                                    echo $result->OLROLL[8] == 3 ? 'Senior Secondary' : 'Secondary';
                                }
                                ?> - <?= $result->PTAG; ?></span></p>
                    </div>
                    <div class="subjects">
                        <p>Subject(S): 
                            <span>
                                <?= !empty($unfairMeansModel->ex_sub1) ? Html::encode($unfairMeansModel->ex_sub1) . "-" . Subject::getName($unfairMeansModel->ex_sub1) : "" ?>
                            </span>
                            <span>
                                <?= !empty($unfairMeansModel->ex_sub2) ? Html::encode($unfairMeansModel->ex_sub2) . "-" . Subject::getName($unfairMeansModel->ex_sub2) . ",<br>" : "" ?>
                            </span>
                            <span>
                                <?= !empty($unfairMeansModel->ex_sub3) ? Html::encode($unfairMeansModel->ex_sub3) . "-" . Subject::getName($unfairMeansModel->ex_sub3) . ",<br>" : "" ?>
                            </span>
                            <span>
                                <?= !empty($unfairMeansModel->ex_sub4) ? Html::encode($unfairMeansModel->ex_sub4) . "-" . Subject::getName($unfairMeansModel->ex_sub4) . ",<br>" : "" ?>
                            </span>
                            <span>
                                <?= !empty($unfairMeansModel->ex_sub5) ? Html::encode($unfairMeansModel->ex_sub5) . "-" . Subject::getName($unfairMeansModel->ex_sub5) . ",<br>" : "" ?>
                            </span>
                            <span>
                                <?= !empty($unfairMeansModel->ex_sub6) ? Html::encode($unfairMeansModel->ex_sub6) . "-" . Subject::getName($unfairMeansModel->ex_sub6) . ",<br>" : "" ?>
                            </span>
                            <span>
                                <?= !empty($unfairMeansModel->ex_sub7) ? Html::encode($unfairMeansModel->ex_sub7) . "-" . Subject::getName($unfairMeansModel->ex_sub7) : "" ?>
                            </span>
                        </p>
                    </div>
                </div>
                <?php if (in_array($result->PTAG, ['MC', 'FC', 'FA'])): ?>
                    <div class="subject__section">
                        <p>Subject:-

                            <span>
                                Submission of statement for use of Unfair means in the NIOS Examination held in Sept-Nov-2018
                            </span>
                        </p>
                    </div>
                    <div class="main__content">
                        <p>Dear student,</p>
                        <p>
                            During the  process of  Special  Evaluation/Scrutiny  of
                            Answer Books/Report from Flying Squad Teams, a  case of 
                            use of Unfair Means (involved in Mass Copying/Group Copying)
                            in the subjects  mentioned  above was reported against you.
                            The UFM Committee  of  NIOS  will  scrutinize  the charges and
                            takes suitable action.
                        </p>
                        <p>
                            The National Institute of Open Schooling is considering
                            your case as per NIOS rules,but before any decision taken by the
                            Committee in this regard you are hereby given an opportunity  to
                            explain your conduct for above alleged unfair means  in  NIOS  
                            Exam by sending written statement so as to reach this office by
                            <?= $unfairMeansModel->ldate; ?> positively to place before the Unfair means Committee
                            of NIOS.You may also send your representation through Fax No-
                            0120-4089850 and 4089847.
                        </p>
                        <p>
                            Please note that if you fail  to send your written  statement
                            by the above said date, no further opportunity will be available
                            to you to represent your case.It will be assumed that you are 
                            accepting the allegations and a decision taken by the Unfair 
                            Means Committee of NIOS on merits shall be final and binding on you.
                        </p>
                        <p>
                            Please  quote invariably  complete  Reference  No., Enrollment No. 
                            and Subject(s) mentioned as above in your statement letter.
                        </p>
                        <div class="auth__section">
                            <p>Yours faithfully,</p>
                            <p>Sd/</p>
                            <p>Assistant Director (Conf.)</p>
                            <p>(Evaluation Department)</p> 
                        </div>	
                        <div class="clearfix"></div>
                        <p class="note">Note:-This is computer generated letter hence no signature is required</p>
                    </div>
                <?php endif; ?>

                <?php if (in_array($result->PTAG, ['IT'])): ?>
                    <div class="subject__section">
                        <p>Subject:-

                            <span>
                                Use of Unfair means in the NIOS Examination held in Sept-Nov-2018
                            </span>
                        </p>
                    </div>
                    <div class="main__content">
                        <p>Dear student,</p>
                        <p>
                            A  case of unfair means  has been registered  during the NIOS
                            Examination held in Sept-Nov-2018 in which there are allegations
                            against you.The UFM Committee of NIOS will scrutinize the charges
                            and takes suitable action.
                        </p>
                        <p>
                            The National Institute of Open Schooling is considering your
                            case under it's rules, but  before any decision is  taken  in this
                            regard you are hereby given an opportunity  to  appear in  person
                            and explain your conduct for above alleged unfair means  in  NIOS
                            Exam before the Unfair Means Committee on <?= $unfairMeansModel->mdate; ?> at 10.30 A.M
                            at NIOS Headquarters, A 24/25,Institutional Area Sector-62,Noida.
                        </p>
                        <p>
                            If you are unable to personally present yourself,you may send
                            written statement so as to reach this office  by <?= $unfairMeansModel->ldate; ?>
                            positively for consideration of  Unfair means   Committee. Pl note
                            that no other  person shall be allowed to  represent  you in this
                            matter.You  have  to  show  your  identity card  and  this letter
                            before you are allowed  to appear  before the  Committee. You may
                            also send your representation through FAX No-0120-4089850 and 4089847
                        </p>
                        <p>
                            Please note that if you fail  to present yourself or  send
                            your written statement by the above   said  date,  no   further
                            opportunity will be available to you. It  will assumed that you
                            are accepting the allegations and a decision taken  by the Unfair
                            Means  Committee on merits shall be final and  binding  on  you.
                        </p>
                        <p>
                            Please  quote invariably complete Reference  No.,Roll No and
                            Subject(s) mentioned as above in your letter.
                        </p>
                        <p>
                            You have to bear the cost of Travel and other  expenses  at
                            your own. No TA/DA and conveyance charges will be paid by NIOS.
                        </p>
                        <div class="auth__section">
                            <p>Yours faithfully,</p>
                            <p>Sd/</p>
                            <p>Assistant Director (Conf.)</p>
                            <p>(Evaluation Department)</p> 
                        </div>	
                        <div class="clearfix"></div>
                        <p class="note">Note:-This is computer generated letter hence no signature is required</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<div class="buttonSection hidden-print" style="width:100%; text-align:center;">
    <a onclick="window.print();" href="javascript:;" class="print btn btn-info">Print</a>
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