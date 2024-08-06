<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
$this->registerJs('RegistrationController.createUpdate();');
?>
<div class="onload__wrapper">
    <div class="onload__wrapper--content">
        <span class="fa fa-close close"></span>
        <figure> 
            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/PopUpLateFee200.jpg" class="img-fluid"> 
        </figure>
    </div>
</div>
<div class="stream-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="stream-wrapper__main">
                    <div class="stream-wrapper__main--tile">
                        <div class="stream-wrapper__main--tile--content streamTileOne">
                            <div class="stream">
                                <div class="stream__head clrg-1">
                                    Stream 1 (Block I)
                                </div>
                                <div class="stream__content">
                                    <h4>Eligibility Criteria</h4>
                                    <div class="data--table">
                                        <table class="table table-bordered"> 
                                            <tbody>
                                                <tr> 
                                                    <td><strong>Secondary:</strong> The minimum age to take admission in the Secondary Course is 14 years as on 31st July 2018 (born on or before 31.07.2004)</td> 
                                                </tr>
                                                <tr> 
                                                    <td>A learner who has passed class VIII and has valid proof of attaining 14 years of age can apply for registration to the Secondary Course.</td> 
                                                </tr> 
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="stream__action">
                                    <a href="javascript:;" class="readmore strm1--detail">Read More</a>
                                    <?php $form = ActiveForm::begin([ 'id' => 'SelectStreamForm' ]); ?>
                                        <input hidden="true" name="stream"  value="1" type="text" />
                                        <input hidden="true" name="block" value="<?= \common\models\Block::getActiveBlock(1); ?>" type="text" />
                                        <?= Yii::$app->student->isGuest ? Html::submitButton('Register', ['class' => 'btn-register']) : '' ?>
                                    <?php ActiveForm::end(); ?>
                                </div>
                            </div>
                            <div class="stream__subcontent">
                                <a href="javascript:;" class="strm--back">Back</a>
                                <h4>Eligibility Criteria</h4>
                                <div class="data--table">
                                    <table class="table table-bordered"> 
                                        <tbody>
                                            <tr>
                                                <td><strong>Secondary:</strong> The minimum age to take admission in the Secondary Course is 14 years as on 31st July 2018 (born on or before 31.07.2004)</td> 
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
                                    <table class="table table-bordered"> 
                                        <tbody>
                                            <tr>
                                                <td><strong>Sr. Secondary</strong>: The minimum age to take admission in the Senior Secondary Course is 15 years. As on 31st July, 2018 (born on or before 31.07.2003)</td> 
                                            </tr>
                                            <tr>
                                                <td>In order to take admission in the Senior Secondary course, the learner must have passed the Secondary course from a recognised Board.</td> 
                                            </tr> 
                                        </tbody>
                                    </table>
                                </div>
                                <div class="data--table">
                                    <table class="table table-bordered"> 
                                        <tbody>
                                            <tr>
                                                <td><strong>Date of Examination</strong> in which the students can appear first time - April/May, 2019</td> 
                                            </tr> 
                                        </tbody>
                                    </table>
                                </div>
                                <h4>Date of admission block - I</h4>
                                <div class="data--table">
                                    <table class="table table-bordered"> 
                                        <tbody>
                                            <tr>
                                                <td>16th mar - 3rd aug 2018</td> 
                                                <td>without late fee</td> 
                                                <td></td> 
                                            </tr> 
                                            <tr>
                                                <td>1st aug - 15th aug 2018</td> 
                                                <td>with late fee of rs 200</td> 
                                                <td>Block - I : 16.03.2018 to 15.09.2018</td> 
                                            </tr>
                                            <tr>
                                                <td>16 aug - 31st aug</td> 
                                                <td>with late fee of rs 400</td> 
                                                <td>Secondary: 14 yrs as on 31st july 2018 (born on or before 31.07.2004)</td> 
                                            </tr>
                                            <tr>
                                                <td>1st sep - 15th sep 2018</td> 
                                                <td>with late fee of rs 700</td> 
                                                <td>Sr. Secondary: 15 yrs. As on 31st july, 2018 (born on or before 31.07.2004)</td> 
                                            </tr>
                                        </tbody>
                                    </table>
                                </div> 
                                <h4>Important Section</h4>
                                <div class="is__button--left">
                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/stream-1/block-1_Important_Instructions.pdf" target="_blank" rel="noopener noreferrer" class="button blue">Important Insturctions</a>
                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/stream-1/block-1-nios-admission.pdf" target="_blank" rel="noopener noreferrer" class="button orange"><span>Click here for</span> Procedure For Filling Online Application Form</a>
                            </div>
                        </div> 
                    </div> 
                    </div> 
                    <div class="stream-wrapper__main--tile">
                        <div class="stream-wrapper__main--tile--content streamTileTwo">
                            <div class="stream">
                                <div class="stream__head clrg-2">
                                    On Demand
                                </div>
                                <div class="stream__content">
                                    <h4>Important Information - On Line Admission</h4>
                                    <div class="data--table">
                                        <table class="table table-bordered"> 
                                            <tbody>
                                                <tr> 
                                                    <td><strong>Study Material</strong> Either download from the website or send the requisition to NIOS</td> 
                                                </tr>
                                                <tr> 
                                                    <td><strong>Personal Contact Programme (PCP)</strong>No Personal Contact Programme (PCP)</td> 
                                                </tr>
                                                <tr>
                                                    <td><strong>Tutor Marked Assignment (TMA)</strong>No TMA</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Practicals  </strong>No Practicals</td>
                                                </tr>

                                            </tbody>
                                        </table> 
                                </div>
                                   
                                </div>
                                <div class="stream__action">
                                    <a href="javascript:;" class="readmore strm2--detail">Read More</a>
                                    <?php $form = ActiveForm::begin([ 'id' => 'ondemand' ]); ?>
                                        <input hidden="true" name="stream"  value="3" type="text" />
                                        <input hidden="true" name="block" value="1" type="text" />
                                        <?= Yii::$app->student->isGuest ? Html::submitButton('Register', ['class' => 'btn-register']) : '' ?>
                                    <?php ActiveForm::end(); ?>
                                </div>
                            </div> 
                            <div class="stream__subcontent">
                                <a href="javascript:;" class="strm--back">Back</a>
                                <h4>Instructions for learners wanting to appear in October- November, 2018 Examinations</h4>
                                <p>Eligibility: On-line admission is open for all those learners who had appeared in the Public Examination of Secondary/Senior Secondary Levels from any recognized Examination Board but could not clear or who were eligible but could not appear in the Public Examination of Secondary/Senior Secondary Levels from any recognized Examination Board. </p>
                                <h4>Important Information - On Line Admission</h4>
                                <div class="data--table">
                                    <table class="table table-bordered"> 
                                        <tbody>
                                            <tr>
                                                <td><strong>Study Material - </strong> Either download from the website or send the requisition to NIOS</td> 
                                            </tr> 
                                            <tr>
                                                <td><strong>Personal Contact Programme (PCP) - </strong>No Personal Contact Programme (PCP)</td> 
                                            </tr>
                                            <tr>
                                                <td><strong>Tutor Marked Assignment (TMA) - </strong>No TMA</td>
                                            </tr>
                                            <tr>  
                                                <td><strong>Practicals - </strong>No Practicals</td>
                                            </tr>
                                            <tr>  
                                                <td><strong>Practical Exam - </strong>At the Identified Study Centre to be notified during theory paper - For Stream 3 & 4
                                                    Round the Year - For Stream 3 & 4</td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                                <h4>Important Section</h4>
                                <div class="is__button--left">
                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/on-demand/ProcessFlow_On-Demand_2018.pdf" target="_blank" rel="noopener noreferrer" class="button orange"><span>Click here for</span> Procedure For Filling Online Application Form</a>
                            </div>
                        </div>
                    </div>
                    </div>
                    
                    <div class="stream-wrapper__main--tile">
                        <div class="stream-wrapper__main--tile--content streamTileThree">
                            <div class="stream">
                                <div class="stream__head clrg-3">
                                   NEPIA (Army Only)
                                </div>
                                <div class="stream__content">
                                    <h4>(NIOS Education Project for the Indian Army)</h4>
                                    <h5>The Aim</h5>
                                    <p>The aim of NEPIA is to enhance Human Resource quotient of the personnel of Indian Army by enrolling them for Secondary (10th) & Senior Secondary (12th) through educational Programmes offered by NIOS. </p>
                                </div>
                                <div class="stream__action">
                                    <a href="javascript:;" class="readmore strm3--detail">Read More</a>
                                    <?php $form = ActiveForm::begin([ 'id' => 'nepia' ]); ?>
                                        <input hidden="true" name="stream"  value="1" type="text" />
                                        <input hidden="true" name="is_nepia"  value="1" type="text" />
                                        <input hidden="true" name="block" value="<?= \common\models\Block::getActiveBlock(1); ?>" type="text" />
                                        <?= Yii::$app->student->isGuest ? Html::submitButton('Register', ['class' => 'btn-register']) : '' ?>
                                    <?php ActiveForm::end(); ?>
                                </div>
                            </div>
                            <div class="stream__subcontent">
                                <a href="javascript:;" class="strm--back">Back</a>
                                <h5>Coordination and Contact Point</h5>
                                <div class="fees__wrapper__block"> 
                                    <div class="table-responsive">
                                        <table class="table table--customize table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>S. No.</th>
                                                    <th>Location</th>
                                                    <th>Army Command HQ</span></th>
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
                                <h4>Functions of NEPIA Study Centres:</h4>
                                <div class="data--table">
                                    <table class="table table-bordered"> 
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
                                <h4>Online Admission Procedure for NEPIA</h4>
                                <div class="data--table">
                                    <table class="table table-bordered"> 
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
                                <h4>Documents required to be uploaded for online Admission</h4>
                                <div class="data--table">
                                    <table class="table table-bordered"> 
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
                                <h4>For any query/clarification Please feel free to write to <?= \components\Helper::emailMasking('skp@nios.ac.in');?> or <?= \components\Helper::emailMasking('sap@nios.ac.in');?></h4> 
                                <div class="is__button--left">
                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/nepia/SOPNEPIA2018.pdf" target="_blank" rel="noopener noreferrer" class="button blue">SoP for NEPIA</a>
                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/nepia/Process Flow - NEPIA.pdf" target="_blank" rel="noopener noreferrer" class="button orange">Process Flow - NEPIA</a>
                                </div>
                            </div>
                        </div>   
                    </div> 
                    <div class="stream-wrapper__main--fullcontent">
                        <div class="streamTileOne--full"></div>
                        <div class="streamTileTwo--full"></div>
                        <div class="streamTileThree--full"></div>
                    </div>
                </div>
                <div class="stream-wrapper__links">
                    <a href="<?= \yii\helpers\Url::toRoute(['/registration/locate-study-center'])?>">Locate (AI) <span>(Study centre)</span></a>
                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/NIOS_RegionalOffices.pdf" target="_blank" rel="noopener noreferrer">List of Regional <span>Centre</span></a>
                    <a href="<?= \yii\helpers\Url::toRoute(['/registration/check-admission-status'])?>">Check Admission <span>Status</span></a>
                    <a class="ondemand_results" href="http://results.nios.ac.in" target="_blank" rel="noopener noreferrer">On Demand <span>Results</span></a>
                </div>
            </div>
        </div>
    </div>
    <div class="stream-wrapper__other">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="page__head">
                        <h3>Important Section</h3>
                    </div>
                    <div class="is__accordion">
                        <div id="accordion">
                            <div class="card">
                                <div class="card-header is__accordion__header" id="headingOne">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                            <span class="is__accordion__header--title">Important Instructions</span>
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion" style="">
                                    <div class="card-body">
                                        <ul class="listview__numerical">
                                            <li>
                                                <div class="count">1</div>
                                                <div class="content">There is no Agencies/Cybercafe/any other institutions recognised by NIOS for Doing Online Admission.</div>
                                            </li>
                                            <li>
                                                <div class="count">2</div>
                                                <div class="content">You can take Admission yourself on the Internet without involving any middle man and without paying any extra amount to such middle man. You can take up help of your friends or family members in filling the online application form. You may visit your nearest Accredited Institution (AI) (Study Centre)/ <a href="http://locator.csccloud.in/" target="_blank" rel="noopener noreferrer">CSC (Common Service Centre)/Facilitation centre</a> or NIOS Regional Centre for Online Registration.</div>
                                            </li>
                                            <li>
                                                <div class="count">3</div>
                                                <div class="content">The Study Material will be delivered to you at your address provided by you during the Registration free of cost. Do not accept any VPP Parcel from anybody.</div>
                                            </li> 
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header is__accordion__header" id="headingTwo">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                            <span class="is__accordion__header--title">Related Links</span>
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion" style="">
                                    <div class="card-body">
                                        <div class="otherlinks__wrapper">
                                            <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus.pdf" target="_blank" rel="noopener noreferrer">Academic Course Prospectus 2018-19</a>
                                            <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/grouping-of-subject-at-sr-sec-level.pdf" target="_blank" rel="noopener noreferrer">Grouping of Subject at Sr. Sec. level</a>
                                            <a href="<?= Url::toRoute(['/home/fees']); ?>" target="_blank" rel="noopener noreferrer">Fees at a Glance</a> 
                                            <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/NIOS-Admission.pdf" target="_blank" rel="noopener noreferrer">Procedure for Online Admission</a> 
                                            <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/NIOS_RegionalOffices.pdf" target="_blank" rel="noopener noreferrer">List of Regional Centre</a>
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
