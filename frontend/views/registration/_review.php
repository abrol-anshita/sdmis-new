<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
?>
<?php
$form = ActiveForm::begin([
            'id' => 'BasicDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?= $this->render('partials/_tabs.php') ?>
            <div class="is__list-section">
                <div class="is__section-head d2"><span class="fa fa-eye"></span>Review</div>
                <div class="is__review-container">
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Please Confirm The Details Entered By You: (Basic Details)</span> <a class="icon" href="javascript:;"><span class="fa fa-pencil"></span></a></div> 
                        <ul class="is__review-section__list">
                            <li>
                                <span class="is__review-section__list--field">Name of Candidate</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->first_name; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Father's Name</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->father_name; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Mother's Name</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->mother_name; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Guardian's / Institution's Name</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->guardian_name; ?></span>
                            </li>
                        </ul>  
                    </div>
                    <div class="is__review-section multi">
                        <div class="is__review-section--title"><span class="text">Permanent Address Details</span> <a class="icon" href="javascript:;"><span class="fa fa-pencil"></span></a></div>
                        <ul class="is__review-section__list">
                            <li class="single">
                                <span class="is__review-section__list--field">House / Flat No</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->house_number; ?></span>
                            </li> 
                            <li class="single">
                                <span class="is__review-section__list--field">Street / Village</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->street; ?>, <?= Yii::$app->student->identity->village; ?></span>
                            </li> 
                            <li class="single">
                                <span class="is__review-section__list--field">State/UT</span>
                                <span class="is__review-section__list--detail"><?= \common\models\location\State::getName(Yii::$app->student->identity->state_code); ?> </span>
                            </li> 
                            <li class="single">
                                <span class="is__review-section__list--field">District</span>
                                <span class="is__review-section__list--detail"><?= \common\models\location\District::getName(Yii::$app->student->identity->district_code); ?> </span>
                            </li> 
                            <li class="single">
                                <span class="is__review-section__list--field">Pin Code</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->pincode; ?> </span>
                            </li> 
                            <li class="single">
                                <span class="is__review-section__list--field">Telephone</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->std_code; ?> <?= Yii::$app->student->identity->telephone; ?> </span>
                            </li> 
                        </ul>    
                    </div>
                    <div class="is__review-section multi">
                        <div class="is__review-section--title"><span class="text">Correspondence Address Details</span> <a class="icon" href="javascript:;"><span class="fa fa-pencil"></span></a></div>
                        <ul class="is__review-section__list">
                            <li class="single">
                                <span class="is__review-section__list--field">House / Flat No</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->cros_house_number; ?></span>
                            </li> 
                            <li class="single">
                                <span class="is__review-section__list--field">Street / Village</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->cros_street; ?>, <?= Yii::$app->student->identity->cros_village; ?></span>
                            </li> 
                            <li class="single">
                                <span class="is__review-section__list--field">State/UT</span>
                                <span class="is__review-section__list--detail"><?= \common\models\location\State::getName(Yii::$app->student->identity->cros_state_code); ?> </span>
                            </li> 
                            <li class="single">
                                <span class="is__review-section__list--field">District</span>
                                <span class="is__review-section__list--detail"><?= \common\models\location\District::getName(Yii::$app->student->identity->cros_district_code); ?> </span>
                            </li> 
                            <li class="single">
                                <span class="is__review-section__list--field">Pin Code</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->cros_pincode; ?> </span>
                            </li> 
                            <li class="single">
                                <span class="is__review-section__list--field">Telephone</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->cros_std_code; ?> <?= Yii::$app->student->identity->cros_telephone; ?> </span>
                            </li> 
                        </ul>    
                    </div>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Other Details</span> <a class="icon" href="javascript:;"><span class="fa fa-pencil"></span></a></div>
                        <ul class="is__review-section__list">
                            <li class="third">
                                <span class="is__review-section__list--field">Email</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->email; ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Mobile No</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->mobile_no; ?> </span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Date of Birth</span>
                                <span class="is__review-section__list--detail"><?= date('d-m-Y', strtotime(Yii::$app->student->identity->date_of_birth)); ?> </span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Aadhaar No</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->aadhaar_number; ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Identity Type</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->identity_type; ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Identity No</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->identity_no; ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Gender</span>
                                <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->gender; ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Social Category / Caste</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->social_class_id); ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Disability</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->disability_id); ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Ex-serviceman</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->is_exserviceman); ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Orphan</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->orphan_id); ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Course Applied For</span>
                                <span class="is__review-section__list--detail"><?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code); ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Medium of Study</span>
                                <span class="is__review-section__list--detail"><?= \common\models\Medium::getName(Yii::$app->student->identity->medium_code); ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Your Previous Qualification</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->previous_qualification_id); ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Are You Applying Under Part Admission or Dual Enrollment</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->part_admission); ?></span>
                            </li>
                            <?php if(Yii::$app->student->identity->course_code == 2){ ?>
                                <li class="third">
                                    <span class="is__review-section__list--field">Persuing Pilot Licence</span>
                                    <span class="is__review-section__list--detail"><?= !empty(Yii::$app->student->identity->persuing_pilot_licence) ? 'Yes' : 'No'; ?></span>
                                </li>
                            <?php } ?>
                        </ul>    
                    </div>
                    <?php if (Yii::$app->student->identity->course_code == 2) { ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Xth Board Exam Details</span> <a class="icon" href="javascript:;"><span class="fa fa-pencil"></span></a></div>
                            <ul class="is__review-section__list">
                                <li>
                                    <span class="is__review-section__list--field">Year of Passing</span>
                                    <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->x_passing_year; ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Roll Number</span>
                                    <span class="is__review-section__list--detail"><?= Yii::$app->student->identity->x_roll_number; ?></span>
                                </li> 
                                <li class="single">
                                    <span class="is__review-section__list--field">Board</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\Board::getName(Yii::$app->student->identity->x_board); ?></span>
                                </li>

                            </ul>    
                        </div>
                    <?php } ?>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Optional Details</span> <a class="icon" href="javascript:;"><span class="fa fa-pencil"></span></a></div>
                        <ul class="is__review-section__list">
                            <li class="third">
                                <span class="is__review-section__list--field">Disadvantaged Group</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->disadvantage_group_id); ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Mother Tongue</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->mother_tongue_id); ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Nationality</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->nationality_id); ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Religion</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->religion_id); ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Father's Edu. Qualification</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->father_educational_qualification_id); ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Mother's Edu. Qualification</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->mother_educational_qualification_id); ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Place of Residence</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->residence_place_id); ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Your Geographical Area</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->geographical_area_id); ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Employment</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->employment_id); ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Extra Curricular</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->extra_curricular_id); ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Annual Family Income</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->annual_family_income_id); ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Economically Backward Class</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->economically_backward_class_id); ?></span>
                            </li>
                        </ul>    
                    </div>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Subjects</span> <a class="icon" href="javascript:;"><span class="fa fa-pencil"></span></a></div>
                        <ul class="is__review-section__list">
                            <li class="third">
                                <span class="is__review-section__list--field">Subject 1</span>
                                <span class="is__review-section__list--detail">Hindi-201</span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Subject 2</span>
                                <span class="is__review-section__list--detail">Bengali-203</span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Subject 3</span>
                                <span class="is__review-section__list--detail">Science and Technology-212</span>
                            </li> 
                        </ul>    
                    </div>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Study Centers</span> <a class="icon" href="javascript:;"><span class="fa fa-pencil"></span></a></div>
                        <ul class="is__review-section__list">
                            <li class="single">
                                <span class="is__review-section__list--field">Name</span>
                                <span class="is__review-section__list--detail">P.l. Shiksha Niketan</span>
                            </li>
                            <li class="">
                                <span class="is__review-section__list--field">Address</span>
                                <span class="is__review-section__list--detail">Mathurapur Gogri . Khagaria , Bihar</span>
                            </li>
                            <li class="">
                                <span class="is__review-section__list--field">Preference</span>
                                <span class="is__review-section__list--detail">1</span>
                            </li>
                        </ul>
                        <ul class="is__review-section__list">
                            <li class="single">
                                <span class="is__review-section__list--field">Name</span>
                                <span class="is__review-section__list--detail">Pirnagra</span>
                            </li>
                            <li class="">
                                <span class="is__review-section__list--field">Address</span>
                                <span class="is__review-section__list--detail">Pirnagra P.o. Prinagar, Via Beldour, Khagaria, Bihar</span>
                            </li>
                            <li class="">
                                <span class="is__review-section__list--field">Preference</span>
                                <span class="is__review-section__list--detail">2</span>
                            </li>
                        </ul>
                    </div>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Previous Subjects Details</span> <a class="icon" href="javascript:;"><span class="fa fa-pencil"></span></a></div>
                        <ul class="is__review-section__list">
                            <li>
                                <span class="is__review-section__list--field">Enrollment No</span>
                                <span class="is__review-section__list--detail">785445</span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Year of Passing</span>
                                <span class="is__review-section__list--detail">2014</span>
                            </li> 
                            <li class="single">
                                <span class="is__review-section__list--field">Board</span>
                                <span class="is__review-section__list--detail">Andhra Pradesh Board of Secondary Education, Hyderabad</span>
                            </li>

                        </ul>    
                    </div>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Fee Details</span> <a class="icon" href="javascript:;"><span class="fa fa-pencil"></span></a></div>
                        <ul class="is__review-section__list">
                            <li class="third">
                                <span class="is__review-section__list--field">Registration Fees</span>
                                <span class="is__review-section__list--detail">1200</span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Online Application Fees</span>
                                <span class="is__review-section__list--detail">50</span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Total Fees</span>
                                <span class="is__review-section__list--detail">1535</span>
                            </li> 
                        </ul>

                    </div>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Documents</span> <a class="icon" href="javascript:;"><span class="fa fa-pencil"></span></a></div> 
                        <ul class="is__review-section__img-wrap">
                            <li>
                                <a href="javascript:;">
                                    <figure>
                                        <img src="http://via.placeholder.com/500x500" alt="image" />
                                        <figcaption>Photo</figcaption>
                                    </figure>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;">
                                    <figure>
                                        <img src="http://via.placeholder.com/500x500" alt="image" />
                                        <figcaption>Ex-Serviceman Certificate</figcaption>
                                    </figure>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;">
                                    <figure>
                                        <img src="http://via.placeholder.com/500x500" alt="image" />
                                        <figcaption>Identify Document</figcaption>
                                    </figure>
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;">
                                    <figure>
                                        <img src="http://via.placeholder.com/500x500" alt="image" />
                                        <figcaption>Signature Document</figcaption>
                                    </figure>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Payment Mode</span> <a class="icon" href="javascript:;"><span class="fa fa-pencil"></span></a></div> 
                        <ul class="is__review-section__payment-mode">
                            <li class="is__form is__form__check-inc">
                                <div class="radio pull-left">
                                    <label>
                                        <input name="exampleRadios" id="exampleRadios1" value="option1" type="radio" checked>
                                        <span for="exampleRadios1">UBI</span>
                                    </label>
                                </div>
                            </li>
                            <li class="is__form is__form__check-inc">
                                <div class="radio pull-left">
                                    <label>
                                        <input name="exampleRadios" id="exampleRadios2" value="option2" type="radio">
                                        <span for="exampleRadios2">ICICI</span>
                                    </label>
                                </div>
                            </li>
                            <li class="is__form is__form__check-inc">
                                <div class="radio pull-left">
                                    <label>
                                        <input name="exampleRadios" id="exampleRadios2" value="option2" type="radio">
                                        <span for="exampleRadios2">IDBI</span>
                                    </label>
                                </div>
                            </li>
                            <li class="is__form is__form__check-inc">
                                <div class="radio pull-left">
                                    <label>
                                        <input name="exampleRadios" id="exampleRadios2" value="option2" type="radio">
                                        <span for="exampleRadios2">CSC Wallet</span>
                                    </label>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>
