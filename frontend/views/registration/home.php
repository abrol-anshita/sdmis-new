<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
$this->registerJs('RegistrationController.createUpdate();');
?>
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
                                            </tr> 
                                            <tr>
                                                <td>1st aug - 15th aug 2018</td> 
                                                <td>with late fee of rs 200</td> 
                                            </tr>
                                            <tr>
                                                <td>16 aug - 31st aug</td> 
                                                <td>with late fee of rs 400</td> 
                                            </tr>
                                            <tr>
                                                <td>1st sep - 15th sep 2018</td> 
                                                <td>with late fee of rs 700</td> 
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <h4>Important Section</h4>
                                <div class="is__button--left">
                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/stream-1/block-1_Important_Instructions.pdf" target="_blank" class="button blue">Important Insturctions</a>
                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/stream-1/block-1-nios-admission.pdf" target="_blank" class="button orange"><span>Click here for</span> Procedure For Filling Online Application Form</a>
                            </div>
                        </div> 
                    </div> 
                    </div> 
                    <div class="stream-wrapper__main--tile">
                        <div class="stream-wrapper__main--tile--content streamTileTwo">
                            <div class="stream">
                                <div class="stream__head clrg-2">
                                    Stream 2
                                </div>
                                <div class="stream__content">
                                    <h4>Instructions for learners wanting to appear in October- November, 2018 Examinations</h4>
                                    <p>Eligibility: On-line admission is open for all those learners who had appeared in the Public Examination of Secondary/Senior Secondary Levels from any recognized Examination Board but could not clear or who were eligible but could not appear in the Public Examination of Secondary/Senior Secondary Levels from any recognized Examination Board.</p>
                                    <p>Important Information - On Line Admission</p>
                                </div>
                                <div class="stream__action">
                                    <a href="javascript:;" class="readmore strm2--detail">Read More</a>
                                    <?php $form = ActiveForm::begin([ 'id' => 'stream2' ]); ?>
                                        <input hidden="true" name="stream"  value="2" type="text" />
                                        <input hidden="true" name="block" value="<?= \common\models\Block::getActiveBlock(2); ?>" type="text" />
                                        <?= Yii::$app->student->isGuest ? Html::submitButton('Register', ['class' => 'btn-register']): '' ?>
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
                                                <td><strong>Study Material</strong> Either download from the website or send the requisition to NIOS</td>  
                                            </tr> 
                                            <tr>
                                                <td><strong>Personal Contact Programme (PCP)</strong> No Personal Contact Programme (PCP)</td>   
                                            </tr>
                                            <tr>
                                                <td><strong>Tutor Marked Assignment (TMA)</strong> No TMA</td>  
                                            </tr>
                                            <tr>  
                                                <td><strong>Practicals</strong> No Practicals</td> 
                                            </tr>
                                            <tr>  
                                                <td><strong>Practical Exam</strong> Will be conducted At the allotted AI (Study Centre) - For Stream 2<br> Forthcoming October Examination - For Stream 2</td> 
                                            </tr>
                                            <tr>  
                                                <td><strong>Note : For Stream 2 the learner can take :</strong> </td> 
                                            </tr>
                                            <tr>
                                                <td>any subject offered by NIOS in place of Physical Education or the subjects which are not listed in the NIOS</td>
                                            </tr>
                                            <tr>
                                                <td>Data Entry Operations in place of Informatics Practice</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <h4>Important Section</h4>
                                <div class="is__button--left">
                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/stream-2/block-2_Important_Instructions.pdf" target="_blank" class="button blue">Important Insturctions</a>
                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/stream-2/block-2-nios-admission.pdf" target="_blank" class="button orange"><span>Click here for</span> Procedure For Filling Online Application Form</a>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="stream-wrapper__main--tile">
                        <div class="stream-wrapper__main--tile--content streamTileThree">
                            <div class="stream">
                                <div class="stream__head clrg-3">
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
                                    <a href="javascript:;" class="readmore strm3--detail">Read More</a>
                                    <?php $form = ActiveForm::begin([ 'id' => 'ondemand' ]); ?>
                                        <input hidden="true" name="stream"  value="3" type="text" />
                                        <input hidden="true" name="block" value="1" type="text" />
                                        <?= Yii::$app->student->isGuest ? Html::submitButton('Register', ['class' => 'btn-register']) : '' ?>
                                    <?php ActiveForm::end(); ?>
                                </div>
                            </div>
                            <div class="stream__subcontent">
                                <a href="javascript:;" class="strm--back">Back</a>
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
                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/stream-3/block-1_Important_Instructions.pdf" target="_blank" class="button blue">Important Insturctions</a>
                                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/stream-3/block-1-nios-admission.pdf" target="_blank" class="button orange"><span>Click here for</span> Procedure For Filling Online Application Form</a>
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
                    <a href="<?= \yii\helpers\Url::toRoute(['/registration/locate-study-center'])?>">Locate (AI) (Study centre)</a>
                    <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/NIOS_RegionalOffices.pdf" target="_blank">List of Regional Centre</a>
                    <a href="<?= \yii\helpers\Url::toRoute(['/registration/check-admission-status'])?>">Check Admission Status</a>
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
                                                <div class="content">You can take Admission yourself on the Internet without involving any middle man and without paying any extra amount to such middle man. You can take up help of your friends or family members in filling the online application form. You may visit your nearest Accredited Institution (AI) (Study Centre)/ <a href="http://locator.csccloud.in/" target="_blank">CSC (Common Service Centre)/Facilitation centre</a> or NIOS Regional Centre for Online Registration.</div>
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
                                            <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/academic_prospectus.pdf" target="_blank">Academic Course Prospectus 2018-19</a>
                                            <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/grouping-of-subject-at-sr-sec-level.pdf" target="_blank">Grouping of Subject at Sr. Sec. level</a>
                                            <a href="<?= Url::toRoute(['/home/fees']); ?>" target="_blank">Fees at a Glance</a> 
                                            <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/NIOS-Admission.pdf" target="_blank">Procedure for Online Admission</a> 
                                            <a href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/pdf/NIOS_RegionalOffices.pdf" target="_blank">List of Regional Centre</a>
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
