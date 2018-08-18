<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
$this->registerJs('RegistrationController.createUpdate();');
?>
<div class="onload__wrapper">
    <div class="onload__wrapper--content text-center">
        <span class="fa fa-close close"></span>
        <figure> 
            <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/PopUpLateFee200.jpg" class="img-fluid"> 
        </figure>
        <button type="submit" class="button blue button--small continue2home button--radius">Continue to home</button>
    </div>
</div>
<div class="streams__wrapper">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="streams__wrapper-banner">
                    <figure>
                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/banner/banner-1.jpg" class="img-fluid">
                    </figure>
                </div>
                <div class="streams__wrapper-stream">
                    <ul class="nav nav-tabs main--tabs">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#tab1">Stream 1 (Block -1)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab2">On Demand</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab3">NEPIA(Army Only)</a>
                        </li> 
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab5">Related Links</a>
                        </li>
                    </ul>
                    <div class="tab-content main--content">
                        <div class="tab-pane active p-0" id="tab1">
                            <div class="stream__content">
                                <!-- Begin Custom tabbing -->
                                <ul class="sub-tabs">
                                    <li>
                                        <?php if(Yii::$app->student->isGuest): ?>
                                        <a class="sub-tabs--links selected" id="sub11" href="javascript:;">Register</a>
                                        <?php endif; ?>
                                        <a class="sub-tabs--links <?= !Yii::$app->student->isGuest ? 'selected' : '' ?>" id="sub12" href="javascript:;">Eligibility Criteria</a>
                                        <a class="sub-tabs--links" id="sub13" href="javascript:;">Date of admission block - I</a>
                                        <a class="sub-tabs--links" id="sub14" href="javascript:;">Important Section</a> 
                                    </li>
                                </ul>
                                <div class="sub-content">
                                    <?php if (Yii::$app->student->isGuest): ?>
                                        <div class="sub-content--area first" id ="sub11C">
                                            <h4 class="text-center">You are Registring For Stream 1 (Block-1)</h4>
                                            <h4>Procedure For Filling Online Application Form</h4>
                                            <ul class="listview__numerical">
                                                <li>
                                                    <div class="count">1</div>
                                                    <div class="content">Visit the portal sdmis.nios.ac.in</div>
                                                </li>
                                                <li>
                                                    <div class="count">2</div>
                                                    <div class="content">Click on the "Register" button</div>
                                                </li> 
                                            </ul>
                                            <div class="is__button--left"> 
                                                <a href="http://d39vpsp5tn2021.cloudfront.net/static/dist/images/pdf/stream-1/block-1-nios-admission.pdf" target="_blank" class="button orange"><span>Click here for</span> Procedure For Filling Online Application Form</a>
                                            </div> 
                                            <?php $form = ActiveForm::begin(['id' => 'SelectStreamForm']); ?>
                                            <input hidden="true" name="stream"  value="1" type="text" />
                                            <input hidden="true" name="block" value="<?= \common\models\Block::getActiveBlock(1); ?>" type="text" />
                                            <?= Yii::$app->student->isGuest ? Html::submitButton('Click here to Register', ['class' => 'button blue']) : '' ?>
                                            <?php ActiveForm::end(); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="sub-content--area <?= !Yii::$app->student->isGuest ? 'first' : '' ?>" id ="sub12C">
                                        <div class="stream__data"> 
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
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id ="sub13C">
                                        <div class="stream__data"> 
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
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id ="sub14C">
                                        <div class="stream__data">
                                            <h4>Important Section</h4>
                                            <div class="is__button--left">
                                                <a href="http://d39vpsp5tn2021.cloudfront.net/static/dist/images/pdf/stream-1/block-1_Important_Instructions.pdf" target="_blank" class="button blue">Important Insturctions</a>
                                                <a href="http://d39vpsp5tn2021.cloudfront.net/static/dist/images/pdf/stream-1/block-1-nios-admission.pdf" target="_blank" class="button orange"><span>Click here for</span> Procedure For Filling Online Application Form</a>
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
                                        <?php if(Yii::$app->student->isGuest): ?>
                                        <a class="sub-tabs--links selected" id="sub21" href="javascript:;">Register Here</a>
                                        <?php endif; ?>
                                        <a class="sub-tabs--links <?= !Yii::$app->student->isGuest ? 'selected' : '' ?>" id="sub22" href="javascript:;">Instructions for learners</a>
                                        <a class="sub-tabs--links" id="sub23" href="javascript:;">Important Information</a>
                                        <a class="sub-tabs--links" id="sub24" href="javascript:;">Important Section</a> 
                                    </li>
                                </ul>
                                <div class="sub-content">
                                    <?php if(Yii::$app->student->isGuest): ?>
                                    <div class="sub-content--area first" id ="sub21C">
                                        <h4>You are Registring For On Demand</h4>
                                        <?php $form = ActiveForm::begin([ 'id' => 'ondemand' ]); ?>
                                            <input hidden="true" name="stream"  value="3" type="text" />
                                            <input hidden="true" name="block" value="1" type="text" />
                                            <?= Yii::$app->student->isGuest ? Html::submitButton('Register Here', ['class' => 'button blue']) : '' ?>
                                        <?php ActiveForm::end(); ?>
                                    </div>
                                    <?php endif; ?>
                                    <div class="sub-content--area <?= !Yii::$app->student->isGuest ? 'first' : '' ?>" id ="sub22C">
                                        <div class="stream__data"> 
                                            <h4>Instructions for learners wanting to appear in October- November, 2018 Examinations</h4> 
                                            <p>Eligibility: On-line admission is open for all those learners who had appeared in the Public Examination of Secondary/Senior Secondary Levels from any recognized Examination Board but could not clear or who were eligible but could not appear in the Public Examination of Secondary/Senior Secondary Levels from any recognized Examination Board. </p>
                                               
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id ="sub23C">
                                        <div class="stream__data"> 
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
                                                            <td><strong>Practical Exam - </strong>At the Identified Study Centre to be notified during theory paper - For Stream 3 &amp; 4
                                                                Round the Year - For Stream 3 &amp; 4</td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>  
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id ="sub24C">
                                        <div class="stream__data">
                                            <h4>Important Section</h4>
                                            <div class="is__button--left">
                                                <a href="http://frontend.nios-product.com/static/dist/images/pdf/on-demand/ProcessFlow_On-Demand_2018.pdf" target="_blank" class="button orange"><span>Click here for</span> Procedure For Filling Online Application Form</a>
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
                                        <?php if(Yii::$app->student->isGuest): ?>
                                            <a class="sub-tabs--links selected" id ="sub31" href="javascript:;">Register Here</a>
                                        <?php endif; ?>
                                        <a class="sub-tabs--links <?= !Yii::$app->student->isGuest ? 'selected' : '' ?>" id ="sub32" href="javascript:;">The Aim</a>
                                        <a class="sub-tabs--links" id ="sub33" href="javascript:;">Coordination and Contact Point</a>
                                        <a class="sub-tabs--links" id ="sub34" href="javascript:;">Other Information</a> 
                                        <a class="sub-tabs--links" id ="sub35" href="javascript:;">Important Section</a> 
                                    </li>
                                </ul>
                                <div class="sub-content">
                                    <?php if(Yii::$app->student->isGuest): ?>
                                    <div class="sub-content--area first" id ="sub31C">
                                        <h4>You are Registring For NEPIA (Army Only)</h4>
                                        <?php $form = ActiveForm::begin([ 'id' => 'nepia' ]); ?>
                                            <input hidden="true" name="stream"  value="1" type="text" />
                                            <input hidden="true" name="is_nepia"  value="1" type="text" />
                                            <input hidden="true" name="block" value="<?= \common\models\Block::getActiveBlock(1); ?>" type="text" />
                                            <?= Yii::$app->student->isGuest ? Html::submitButton('Register Here', ['class' => 'button blue']) : '' ?>
                                        <?php ActiveForm::end(); ?>
                                    </div>
                                    <?php endif; ?>
                                    <div class="sub-content--area <?= !Yii::$app->student->isGuest ? 'first' : '' ?>" id ="sub32C">
                                        <div class="stream__data"> 
                                            <h4>(NIOS Education Project for the Indian Army)</h4> 
                                            <h5>The Aim</h5>
                                            <p>The aim of NEPIA is to enhance Human Resource quotient of the personnel of Indian Army by enrolling them for Secondary (10th) & Senior Secondary (12th) through educational Programmes offered by NIOS.</p>
                                               
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id ="sub33C">
                                        <div class="stream__data"> 
                                            <h4>Coordination and Contact Point</h4>
                                            <div class="fees__wrapper__block"> 
                                                <div class="table-responsive">
                                                    <table class="table table--customize table-bordered">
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
                                    <div class="sub-content--area" id ="sub34C">
                                        <div class="stream__data"> 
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
                                            <h4>For any query/clarification Please feel free to write to skp@nios.ac.in or sap@nios.ac.in</h4>
                                        </div>
                                    </div>
                                     <div class="sub-content--area" id ="sub35C">
                                        <div class="stream__data">
                                            <h4>Important Section</h4>
                                            <div class="is__button--left">
                                                <a href="http://frontend.nios-product.com/static/dist/images/pdf/nepia/SOPNEPIA2018.pdf" target="_blank" class="button blue">SoP for NEPIA</a>
                                                <a href="http://frontend.nios-product.com/static/dist/images/pdf/nepia/Process Flow - NEPIA.pdf" target="_blank" class="button orange">Process Flow - NEPIA</a>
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
                                        <a class="sub-tabs--links selected" id="sub41" href="javascript:;">Important Links</a>
                                        <a class="sub-tabs--links" id="sub42" href="javascript:;">Important Instructions</a>
                                        <a class="sub-tabs--links" id="sub43" href="javascript:;">Related Links</a> 
                                    </li>
                                </ul>
                                <div class="sub-content">
                                    <div class="sub-content--area first" id="sub41C"> 
                                        <div class="stream-wrapper__links">
                                            <a href="/registration/locate-study-center">Locate (AI) <span>(Study centre)</span></a>
                                            <a href="http://frontend.nios-product.com/static/dist/images/pdf/NIOS_RegionalOffices.pdf" target="_blank">List of Regional <span>Centre</span></a>
                                            <a href="/registration/check-admission-status">Check Admission <span>Status</span></a>
                                            <a class="ondemand_results" href="http://results.nios.ac.in" target="_blank">On Demand <span>Results</span></a>
                                        </div>
                                    </div>
                                    <div class="sub-content--area" id="sub42C">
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
                                    <div class="sub-content--area" id="sub43C">
                                        <div class="stream__data"> 
                                            <h4>Related Links</h4> 
                                            <div class="otherlinks__wrapper">
                                                <a href="http://frontend.nios-product.com/static/dist/images/pdf/academic_prospectus.pdf" target="_blank">Academic Course Prospectus 2018-19</a>
                                                <a href="http://frontend.nios-product.com/static/dist/images/pdf/grouping-of-subject-at-sr-sec-level.pdf" target="_blank">Grouping of Subject at Sr. Sec. level</a>
                                                <a href="/home/fees" target="_blank">Fees at a Glance</a> 
                                                <a href="http://frontend.nios-product.com/static/dist/images/pdf/NIOS-Admission.pdf" target="_blank">Procedure for Online Admission</a> 
                                                <a href="http://frontend.nios-product.com/static/dist/images/pdf/NIOS_RegionalOffices.pdf" target="_blank">List of Regional Centre</a>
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

