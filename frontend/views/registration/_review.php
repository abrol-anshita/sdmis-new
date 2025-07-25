<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use common\models\Student;
use common\models\Stream;
use common\models\Transaction;
use common\models\caching\ModelCache;

$this->title = 'Online Admission-NIOS';
$this->registerJs('RegistrationController.createUpdate();');
//$this->registerJs('CropController.crop();');
$studentModel = Yii::$app->student->identity;
$isExistingLearner = !Yii::$app->student->isGuest && $studentModel->existing_learner == Student::IS_EXISTING_LEARNER_YES ? true : false;
$action = $studentModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC ? [''] : '/payment/payu/registration';

$exemptedCategories =  [
                        Student::SPECIAL_CATEGORY_JAIL,   
                        Student::SPECIAL_CATEGORY_TEJASVINI,
                        Student::SPECIAL_CATEGORY_CORRECTION_HOME,
                        Student::SPECIAL_CATEGORY_JAIN_SHWETAMBER,
                        ];

$specialCategories =  [
                        Student::SPECIAL_CATEGORY_OOSC
                        ];

// if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY){
//     $studentProfile = \common\models\StudentProfile::findByStudentId($studentModel->id, [
//         'isNotNullAgniveerBatchId' => true,
//         'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
//     ]);
// }
$studentProfile = \common\models\StudentProfile::findByStudentId($studentModel->id);
?>
<?php
$form = ActiveForm::begin([
            'action' => $action,
            'id' => 'ReviewDetailForm',
            'options' => [
                'class' => 'widget__wrapper-searchFilter',
                'autocomplete' => 'off'
            ],
        ]);
?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <?= $this->render('partials/_tabs.php', ['review' => 1]) ?>
            <div class="is__list-section">
                <div class="is__section-head d2"><span class="fa fa-eye"></span>Review</div>
                <div class="is__review-container">
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Please Confirm The Details Entered By You: (Basic Details)</span> <a class="icon" href="<?= Url::toRoute(['basic-detail']) ?>"><span class="fa fa-pencil"></span></a></div> 
                        <ul class="is__review-section__list">
                            <li>
                                <span class="is__review-section__list--field">Name of Candidate</span>
                                <span class="is__review-section__list--detail"><?= strtoupper($studentModel->name); ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Reference No</span>
                                <span class="is__review-section__list--detail"><?= $studentModel->reference_no; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Stream</span>
                                <span class="is__review-section__list--detail"><?= $studentModel->stream_code. ' '. $studentModel->blockCode->name; ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Father's Name</span>
                                <span class="is__review-section__list--detail"><?= strtoupper($studentModel->father_name); ?></span>
                            </li>
                            <li>
                                <span class="is__review-section__list--field">Mother's Name</span>
                                <span class="is__review-section__list--detail"><?= strtoupper($studentModel->mother_name); ?></span>
                            </li>
                            <?php if($studentProfile['orphan_id'] != 117) { ?>
                                <li>
                                    <span class="is__review-section__list--field">Guardian's / Institution's Name</span>
                                    <span class="is__review-section__list--detail"><?= isset($studentProfile['guardian_name']) ? $studentProfile['guardian_name'] :''; ?></span>
                                </li>
                            <?php } ?>
                            <?php if(!empty($studentModel->study_center_id)) { ?>
                                <li>
                                    <span class="is__review-section__list--field">Assigned Study Center</span>
                                    <span class="is__review-section__list--detail"><?= common\models\StudyCenter::getName($studentModel->study_center_id); ?></span>
                                </li>
                            <?php } ?>
                        </ul>  
                    </div>
                    <?php if ($studentModel->existing_learner != Student::IS_EXISTING_LEARNER_YES) { ?>
                    <?php if(!empty($studentAddress) && !empty($studentAddress['permanentAddress'])): ?>
                        <div class="is__review-section multi">
                            <div class="is__review-section--title"><span class="text">Permanent Address Details</span> <a class="icon" href="<?= Url::toRoute(['basic-detail']) ?>"><span class="fa fa-pencil"></span></a></div>
                            <ul class="is__review-section__list">
                                <li class="single">
                                    <span class="is__review-section__list--field">House / Flat No</span>
                                    <span class="is__review-section__list--detail"><?= $studentAddress['permanentAddress']['house_number']; ?></span>
                                </li> 
                                <li class="single">
                                    <span class="is__review-section__list--field">Street / Village</span>
                                    <span class="is__review-section__list--detail"><?= $studentAddress['permanentAddress']['street']; ?>, <?= $studentAddress['permanentAddress']['village']; ?></span>
                                </li> 
                                <li class="single">
                                    <span class="is__review-section__list--field">State/UT</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\location\State::getName($studentAddress['permanentAddress']['state_code']); ?> </span>
                                </li> 
                                <li class="single">
                                    <span class="is__review-section__list--field">District</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\location\District::getName($studentAddress['permanentAddress']['district_code']); ?> </span>
                                </li> 
                                <li class="single">
                                    <span class="is__review-section__list--field">Pin Code</span>
                                    <span class="is__review-section__list--detail"><?= $studentAddress['permanentAddress']['pincode']; ?> </span>
                                </li> 
                                <li class="single">
                                    <span class="is__review-section__list--field">Telephone</span>
                                    <span class="is__review-section__list--detail"><?= $studentAddress['permanentAddress']['std_code']; ?> <?= $studentAddress['permanentAddress']['telephone']; ?> </span>
                                </li>
                                <?php if (!empty($studentModel->nearest_post_office)) :
                                    $postOfficeDetail = json_decode($studentModel->nearest_post_office, true);
                                    if (is_array($postOfficeDetail) && isset($postOfficeDetail['Name'])):
                                ?>
                                <li class="single">
                                    <span class="is__review-section__list--field">Nearest Post Office</span>
                                    <span class="is__review-section__list--detail"><?=$postOfficeDetail['Name']?>, <?=$postOfficeDetail['BranchType']?> </span>
                                </li>
                                <?php endif; ?>
                                <?php endif; ?>
                            </ul>    
                        </div>
                    <?php endif; ?>
                    <?php if(!empty($studentAddress) && !empty($studentAddress['correspondenceAddress'])): ?>
                        <div class="is__review-section multi">
                            <div class="is__review-section--title"><span class="text">Correspondence Address Details</span> <a class="icon" href="<?= Url::toRoute(['basic-detail']) ?>"><span class="fa fa-pencil"></span></a></div>
                            <ul class="is__review-section__list">
                                <li class="single">
                                    <span class="is__review-section__list--field">House / Flat No</span>
                                    <span class="is__review-section__list--detail"><?= $studentAddress['correspondenceAddress']['house_number']; ?></span>
                                </li> 
                                <li class="single">
                                    <span class="is__review-section__list--field">Street / Village</span>
                                    <span class="is__review-section__list--detail"><?= $studentAddress['correspondenceAddress']['street']; ?>, <?= $studentAddress['correspondenceAddress']['village']; ?></span>
                                </li> 
                                <li class="single">
                                    <span class="is__review-section__list--field">State/UT</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\location\State::getName($studentAddress['correspondenceAddress']['state_code']); ?> </span>
                                </li> 
                                <li class="single">
                                    <span class="is__review-section__list--field">District</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\location\District::getName($studentAddress['correspondenceAddress']['district_code']); ?> </span>
                                </li> 
                                <li class="single">
                                    <span class="is__review-section__list--field">Pin Code</span>
                                    <span class="is__review-section__list--detail"><?= $studentAddress['correspondenceAddress']['pincode']; ?> </span>
                                </li>                                
                                <li class="single">
                                    <span class="is__review-section__list--field">Telephone</span>
                                    <span class="is__review-section__list--detail"><?= $studentAddress['correspondenceAddress']['std_code']; ?> <?= $studentAddress['correspondenceAddress']['telephone']; ?> </span>
                                </li> 
                            </ul>    
                        </div>
                    <?php endif; ?>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Other Details</span> <a class="icon" href="<?= Url::toRoute(['basic-detail']) ?>"><span class="fa fa-pencil"></span></a></div>
                        <ul class="is__review-section__list">
                            <li class="third">
                                <span class="is__review-section__list--field">Email</span>
                                <span class="is__review-section__list--detail">
                                    <?php if($studentModel->course_code == \common\models\Course::SENIOR_SECONDARY 
                                            && !empty($studentModel->parent_child_id)): ?>
                                            <?= \components\Helper::emailMasking($studentModel->alternate_email); ?>
                                    <?php else: ?>
                                        <?= \components\Helper::emailMasking($studentModel->email); ?>
                                    <?php endif;?>
                                </span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Mobile No</span>
                                <span class="is__review-section__list--detail">
                                    <?php if($studentModel->course_code == \common\models\Course::SENIOR_SECONDARY 
                                            && !empty($studentModel->parent_child_id)): ?>
                                            <?= \components\Helper::mask($studentModel->alternate_mobile, 0, 7); ?> 
                                    <?php else: ?>
                                        <?= \components\Helper::mask($studentModel->mobile_no, 0, 7); ?> 
                                    <?php endif;?>
                                    
                                </span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Date of Birth</span>
                                <span class="is__review-section__list--detail"><?= date('d-m-Y', strtotime($studentModel->date_of_birth)); ?> </span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Aadhaar No</span>
                                <span class="is__review-section__list--detail"><?= $studentModel->aadhaar_number; ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Identity Type</span>
                                <span class="is__review-section__list--detail"><?= $studentModel->identity_type; ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Identity No</span>
                                <span class="is__review-section__list--detail"><?= $studentModel->identity_no; ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Gender</span>
                                <span class="is__review-section__list--detail"><?= $studentModel->gender; ?></span>
                            </li> 
                             <?php if($studentModel->is_special_category != Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY): ?>
                            <li class="third">
                                <span class="is__review-section__list--field">Social Category / Caste</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName($studentModel->social_class_id); ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Disability</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName($studentModel->disability_id); ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Ex-serviceman</span>
                                <span class="is__review-section__list--detail"><?= $studentModel->is_exserviceman == Student::IS_EX_SERVICEMAN_YES ? 'Yes' : 'No'; ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Orphan</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName($studentProfile['orphan_id']); ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Course Applied For</span>
                                <span class="is__review-section__list--detail"><?= \common\models\Course::getNameByCode($studentModel->course_code); ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Medium of Study</span>
                                <span class="is__review-section__list--detail"><?= \common\models\Medium::getName($studentModel->medium_code); ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Previous Qualification</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName($studentModel->previous_qualification_id); ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Previous Qualification Status</span>
                                <span class="is__review-section__list--detail"><?= !empty($studentModel->previous_qualification_status) ? 'Passed' : 'Failed/Compartment' ; ?></span>
                            </li> 
                            <li class="third">
                                <span class="is__review-section__list--field">Are You Applying Under Part Admission or Dual Enrollment</span>
                                <span class="is__review-section__list--detail"><?= $studentModel->part_admission == Student::IS_PART_ADMISSION_YES ? 'Yes' : 'No'; ?></span>
                            </li>
                            <?php if ($studentModel->course_code == \common\models\Course::SENIOR_SECONDARY) { ?>
                                <li class="third">
                                    <span class="is__review-section__list--field">Persuing Pilot Licence</span>
                                    <span class="is__review-section__list--detail"><?= !empty($studentModel->persuing_pilot_licence) ? 'Yes' : 'No'; ?></span>
                                </li>
                                <li class="third">
                                    <span class="is__review-section__list--field">Existing Learner</span>
                                    <span class="is__review-section__list--detail"><?= !empty($studentModel->existing_learner) ? 'Yes' : 'No'; ?></span>
                                </li>
                                <?php if (!empty($studentModel->existing_learner)) { ?>
                                    <li class="third">
                                        <span class="is__review-section__list--field">Enrollment No</span>
                                        <span class="is__review-section__list--detail"><?= $studentModel->enrollment_no; ?></span>
                                    </li>
                                <?php } ?>

                            <?php } ?>
                                    <?php endif; ?>
                        </ul>    
                    </div>
                    <?php if ($studentModel->course_code == \common\models\Course::SENIOR_SECONDARY) { ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Xth Board Exam Details</span> <a class="icon" href="<?= Url::toRoute(['basic-detail']) ?>"><span class="fa fa-pencil"></span></a></div>
                            <ul class="is__review-section__list">
                                <li>
                                    <span class="is__review-section__list--field">Year of Passing</span>
                                    <span class="is__review-section__list--detail"><?= $studentModel->x_passing_year; ?></span>
                                </li>
                                <?php if(!empty($studentModel->x_passing_month)): ?>
                                    <li>
                                        <span class="is__review-section__list--field">Month of Passing</span>
                                        <span class="is__review-section__list--detail"><?= $studentModel->x_passing_month == \common\models\Student::X_PASSING_MONTH_APRIL ? 'April' : 'October'; ?></span>
                                    </li>
                                <?php endif;?>
                                <li>
                                    <span class="is__review-section__list--field">Roll Number</span>
                                    <span class="is__review-section__list--detail"><?= $studentModel->x_roll_number; ?></span>
                                </li> 
                                <li>
                                    <span class="is__review-section__list--field">Board</span>
                                    <span class="is__review-section__list--detail"><?= \common\models\Board::getName($studentModel->x_board); ?></span>
                                </li>
                                 
                            </ul>    
                        </div>
                    <?php } ?>
                    <?php if($studentModel->is_special_category != Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY):?>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Optional Details</span> <a class="icon" href="<?= Url::toRoute(['optional-detail']) ?>"><span class="fa fa-pencil"></span></a></div>
                        <ul class="is__review-section__list">
                            <li class="third">
                                <span class="is__review-section__list--field">Disadvantaged Group</span>
                                <span class="is__review-section__list--detail">
                                    <?= isset($studentProfile['disadvantage_group_id']) && !empty($studentProfile['disadvantage_group_id']) && isset($studentProfile['disadvantage_group_id']) ? \common\models\ListType::getListTypeName($studentProfile['disadvantage_group_id']) : '' ?>
                                </span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Mother Tongue</span>
                                <span class="is__review-section__list--detail"><?= isset($studentProfile['mother_tongue_id']) ? \common\models\ListType::getListTypeName($studentProfile['mother_tongue_id']) : ''; ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Nationality</span>
                                <span class="is__review-section__list--detail"><?= isset($studentProfile['nationality_id']) ? \common\models\ListType::getListTypeName($studentProfile['nationality_id']) : ''; ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Religion</span>
                                <span class="is__review-section__list--detail"><?= isset($studentProfile['religion_id']) ? \common\models\ListType::getListTypeName($studentProfile['religion_id']) : ''; ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Father's Edu. Qualification</span>
                                <span class="is__review-section__list--detail"><?= isset($studentProfile['father_edu_qualification_id']) ? \common\models\ListType::getListTypeName($studentProfile['father_edu_qualification_id']) : ''; ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Mother's Edu. Qualification</span>
                                <span class="is__review-section__list--detail"><?= isset($studentProfile['mother_edu_qualification_id']) ? \common\models\ListType::getListTypeName($studentProfile['mother_edu_qualification_id']) : ''; ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Place of Residence</span>
                                <span class="is__review-section__list--detail"><?= isset($studentProfile['residence_place_id']) ? \common\models\ListType::getListTypeName($studentProfile['residence_place_id']) : ''; ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Your Geographical Area</span>
                                <span class="is__review-section__list--detail"><?= isset($studentProfile['geographical_area_id']) ? \common\models\ListType::getListTypeName($studentProfile['geographical_area_id']) : ''; ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Employment</span>
                                <span class="is__review-section__list--detail"><?= isset($studentProfile['employment_id']) ? \common\models\ListType::getListTypeName($studentProfile['employment_id']) : ''; ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Extra Curricular</span>
                                <span class="is__review-section__list--detail"><?= isset($studentProfile['extra_curricular_id']) ? \common\models\ListType::getListTypeName($studentProfile['extra_curricular_id']) : ''; ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Annual Family Income</span>
                                <span class="is__review-section__list--detail"><?= isset($studentProfile['annual_family_income_id']) ? \common\models\ListType::getListTypeName($studentProfile['annual_family_income_id']) : ''; ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Economically Backward Class</span>
                                <span class="is__review-section__list--detail"><?= isset($studentProfile['economically_backward_class_id']) ? \common\models\ListType::getListTypeName($studentProfile['economically_backward_class_id']) : ''; ?></span>
                            </li>
                        </ul>    
                    </div>
                    <?php endif; ?>
                    <?php if($studentModel->is_special_category == Student::SPECIAL_CATEGORY_AGNIVEER_ID_ARMY && !empty($studentProfile['agniveer_batch_id'])):?>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Other Information</span> <a class="icon" href="<?= Url::toRoute(['basic-detail']) ?>"><span class="fa fa-pencil"></span></a></div>
                        <ul class="is__review-section__list">
                            <li class="third">
                                <span class="is__review-section__list--field">Batch Number</span>
                                <span class="is__review-section__list--detail"><?= \common\models\ListType::getListTypeName($studentProfile['agniveer_batch_id']); ?></span>
                            </li>
                        </ul>    
                    </div>
                    <?php endif; ?>
                    <?php } ?>
                    <?php if(!empty($studentModel->is_toc)): ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Previous Qualification Details</span> <a class="icon" href="<?= Url::toRoute(['subject']) ?>"><span class="fa fa-pencil"></span></a></div>
                            <ul class="is__review-section__list">
                                <li>
                                    <span class="is__review-section__list--field">Roll No</span>
                                    <span class="is__review-section__list--detail"><?= $studentModel->previous_roll_number; ?></span>
                                </li>
                                <li>
                                    <span class="is__review-section__list--field">Year of Passing</span>
                                    <span class="is__review-section__list--detail"><?= $studentModel->previous_year_of_passing; ?></span>
                                </li> 
                                <li class="single">
                                    <span class="is__review-section__list--field">Board</span>
                                    <span class="is__review-section__list--detail"><?= isset($studentModel->previous_board) ? \common\models\Board::getName($studentModel->previous_board) : NULL; ?></span>
                                </li>

                            </ul>    
                        </div>
                    <?php endif; ?>
                    
                    <?php if(!empty($studentPreviousSubjects)): ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Previous Subject Details</span></div>
                            <div class="table__structure">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Subject</th>
                                                <th>TOC</th>
                                                <th class="text-right">Theory Marks</th>
                                                <th class="text-right">Practical Marks</th>
                                                <th class="text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($studentPreviousSubjects as $key => $studentPrevSubject): ?>
                                                <tr>
                                                    <td><?= ++$key; ?></td>
                                                    <td><?= $studentPrevSubject['subject_name']; ?></td>
                                                    <td><?= $studentPrevSubject['is_transfer_of_credit'] == 1 ? 'Yes' : 'No'; ?></td>
                                                    <td class="text-right"><?= $studentPrevSubject['transfer_of_credit_thory_mark'] ?></td>
                                                    <td class="text-right"><?= $studentPrevSubject['transfer_of_credit_practical_mark'] ?></td>
                                                    <td class="text-right"><?= $studentPrevSubject['transfer_of_credit_thory_mark'] + $studentPrevSubject['transfer_of_credit_practical_mark'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>   
                        </div>
                    <?php endif; ?>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Subjects</span> <a class="icon" href="<?= !$isExistingLearner ? Url::toRoute(['subject']) : '' ?>"><span class="<?= !$isExistingLearner ? 'fa fa-pencil' : ''?>"></span></a></div>
                        <?php
                        if (!empty($subjects)) {
                            $i = 0
                            ?>
                            <ul class="is__review-section__list">
                                <?php foreach ($subjects as $value): ?>
                                    <li class="third">
                                        <span class="is__review-section__list--field">Subject <?= ++$i ?></span>
                                        <span class="is__review-section__list--detail"><?= $value ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php } ?>
                    </div>
                    <?php if(!empty($formativeSubjectData)): ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Formative Subject Details</span></div>
                            <div class="table__structure">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Subject Code-Name</th>
                                                <th>Status</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($formativeSubjectData as $subject => $hasMarks): ?>
                                                <tr>
                                                    <td style="color: #007bff;"><?= $subject; ?></td>
                                                    <td style="color: #007bff;"><?= $hasMarks == 1 ? 'Marks Awarded' : 'Marks Not Awarded'; ?></td>
                                                    
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>   
                        </div>
                    <?php endif; ?>
                    <?php if(!empty($summativeSubjectData)): ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Summative Subject Details</span></div>
                            <div class="table__structure">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Subject Code-Name</th>
                                                <th>Status</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($summativeSubjectData as $subject => $hasMarks): ?>
                                                <tr>
                                                    <td style="color: #007bff;"><?= $subject; ?></td>
                                                    <td style="color: #007bff;"><?= $hasMarks == 1 ? 'Marks Awarded' : 'Marks Not Awarded'; ?></td>
                                                    
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>   
                        </div>
                    <?php endif; ?>
                    <?php if ($studentModel->stream_code <= 2 && !$isExistingLearner) { ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Study Centers</span> <a class="icon" href="<?= Url::toRoute(['study-center']) ?>"><span class="fa fa-pencil"></span></a></div>
                            <?php if (!empty($studentStudyCentes)) { ?>
                                <?php foreach ($studentStudyCentes as $studyCenter): ?>
                                    <ul class="is__review-section__list">
                                        <li class="single">
                                            <span class="is__review-section__list--field">Name</span>
                                            <span class="is__review-section__list--detail"><?=$studyCenter['code']. '--'. $studyCenter['name']; ?></span>
                                        </li>
                                        <li class="">
                                            <span class="is__review-section__list--field">Address</span>
                                            <span class="is__review-section__list--detail"><?= $studyCenter['address1'] . ', ' . $studyCenter['address2'] . ', ' . $studyCenter['address3']. ',' . \common\models\location\District::getName($studyCenter['district_code']). ',' . \common\models\location\State::getName($studyCenter['state_code']); ?></span>
                                        </li>
                                        <li class="">
                                            <span class="is__review-section__list--field">Preference</span>
                                            <span class="is__review-section__list--detail"><?= $studyCenter['perference']; ?></span>
                                        </li>
                                    </ul>
                                <?php endforeach; ?>
                            <?php } ?>
                        </div>
                    <?php } ?>

                    <?php if (in_array($studentModel->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE])) { ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Exam Centers</span> <a class="icon" href="<?= Url::toRoute(['exam-center']) ?>"><span class="fa fa-pencil"></span></a></div>
                            <?php if (!empty($studentExamCentes)) { ?>
                                <?php foreach ($studentExamCentes as $examCenter): ?>
                                    <ul class="is__review-section__list">
                                        <li class="single">
                                            <span class="is__review-section__list--field">Exam Center</span>
                                            <span class="is__review-section__list--detail"><?= $examCenter['name'] ?></span>
                                        </li>
                                        <li>
                                            <span class="is__review-section__list--field">Subject</span>
                                            <span class="is__review-section__list--detail"><?= $examCenter['subject_code'] ?> - <?= $examCenter['subjectName'] ?></span>
                                        </li>
                                        <li>
                                            <span class="is__review-section__list--field">Proposed Date</span>
                                            <span class="is__review-section__list--detail"><?= !empty($examCenter['proposed_date']) ? date('d-M-Y', strtotime($examCenter['proposed_date'])) : '' ?></span>
                                        </li>
                                    </ul>
                                <?php endforeach; ?>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <?php if ($studentModel->existing_learner != 1) { ?>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Documents</span> <a class="icon" href="<?= Url::toRoute(['document-upload']) ?>"><span class="fa fa-pencil"></span></a></div> 
                        <ul class="is__review-section__img-wrap">
                            <?php if (!empty($studentDocuments)): ?>
                                <?php foreach ($studentDocuments as $value): ?>
                                    <li>
                                        <a href="javascript:;">
                                            <figure data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($value['cdn_path']) ?>">
                                                <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($value['cdn_path']) ?>" alt="image" />
                                                <!-- <//?php if($studentModel->application_status == Student::APPLICATION_STATUS_PENDING): ?>
                                                    <span class="croppingImages" data-id="<//?= $value['mediaId'] ?>" data-studentguid="<//?= $studentModel->guid ?>" title="Resize or Crop Media" data-path="<//?= Yii::$app->amazons3->getPrivateMediaUrl($value['cdn_path']) ?>" style="height: 25px; width: 25px;background-color: #e73c51;border-radius: 50%;display: inline-block;cursor: pointer;position: absolute; right: 10px; top: 5px;"><i class="fa fa-crop" style="color: #fff;left: 5px;top: 3px;position: relative;"></i></span>
                                                <//?php endif;?> -->
                                                <figcaption>
                                                    <?= \common\models\StudentDocument::getTypeName($value['type']); ?>
                                                    <br>
                                                    <?php //$date = !empty($value['modified_date']) ?  $value['modified_date'] :  $value['created_on']?>
                                                    <small>
                                                        Doc Upload/Re-upload On:<?= (!empty($value['created_on']) && $value['created_on'] <= time()) ? '(' . date('d-F-Y h:i A', $value['created_on']) . ')' : '' ?>
                                                    </small>
                                                    <br/>
                                                    <small>
                                                        <?= (!empty($value['modified_date']) && $value['modified_date'] <= time()) ? 'Doc commented On (' . date('d-F-Y h:i A', $value['modified_date']) . ')' : '' ?>
                                                    </small>
                                                </figcaption>
                                            </figure>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>

                        </ul>
                    </div>
                    <?php } ?>
                    <div class="is__review-section">
                        <div class="is__review-section--title"><span class="text">Fee Details</span></div>
                        <ul class="is__review-section__list">
                            <li class="third">
                                <span class="is__review-section__list--field">Registration Fees</span>
                                <span class="is__review-section__list--detail"><?=  !empty($studentFees['registrationFees']) ? Student::currencySign($studentModel->admission_type).' '.$studentFees['registrationFees'] . '.00' : '' ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Online Application Fees</span>
                                <span class="is__review-section__list--detail"><?= !empty($studentFees['applicationFees']) ? Student::currencySign($studentModel->admission_type).' '.$studentFees['applicationFees'] : '' ?></span>
                            </li>
                            <li class="third">
                                <span class="is__review-section__list--field">Total Fees</span>
                                <span class="is__review-section__list--detail"><?= !empty($studentFees['totalFees']) ? Student::currencySign($studentModel->admission_type).' '.$studentFees['totalFees'] : '' ?></span>
                            </li> 
                        </ul>

                    </div>
                    <?php if ($studentModel->pay_status == Student::PAY_STATUS_UNPAID && 
                            (!in_array($studentModel->is_special_category, $exemptedCategories) &&
                            !in_array($studentModel->is_special_category, $specialCategories ))) : ?>
                    <?php if($studentModel->admission_type == Student::ADMISSION_TYPE_FOREIGN ): ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Payment Gateways</span></div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <div class="is__form__sub-head bg-warning">
                                        <div class="is__form__sub-head--title">
                                            Note: These are payment gateways, you can select from multiple banks and multiple mode of payments(Debit Card, Credit Card, Net Banking etc) after selecting one from these payment gateways.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <ul class="is__review-section__payment-mode">
                                <li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_IHDFC ?>" type="radio" checked>
                                            <span for="exampleRadios2">HDFC</span>
                                        </label>
                                    </div>
                                </li>
                                <li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_SYNDICATE ?>" type="radio">
                                            <span for="exampleRadios4">SYNDICATE</span>
                                        </label>
                                    </div>
                                </li>
                            </ul>
                                <?= Html::submitButton('Pay in USD', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow']) ?>
                                <a href="javascript:;" class="button button--right-res-full button--small button--radius blue" data-toggle="modal" data-target="#inrPaymentModal">
                                    Pay in INR
                                </a>
                        </div>
                    <?php else: ?>
                        <div class="is__review-section">
                            
                            <div class="is__review-section--title"><span class="text">Payment Gateways</span></div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <div class="is__form__sub-head bg-warning">
                                        <div class="is__form__sub-head--title">
                                            Note: These are payment gateways, you can select from multiple banks and multiple mode of payments(Debit Card, Credit Card, Net Banking etc) after selecting one from these payment gateways.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php 
                                $shuffledPGArr = \common\models\StudentFee::registrationReviewPaymentMethods();
                            ?>
                            <p id="paymentMethodError" class="help-block help-block-error" style="color:red"></p>
                            <ul class="is__review-section__payment-mode">
                                <?php foreach($shuffledPGArr as $sk=>$shuffledPG): ?> 
                                <li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input name="paymentMethod" id="exampleRadios<?=$sk?>" value="<?=$shuffledPG?>" type="radio">
                                            <span for="exampleRadios<?=$sk?>"><?=$shuffledPG?></span>
                                        </label>
                                        <input class="payu" name="appModule" value="<?= \common\models\StudentFee::MODULE_REGISTRATION; ?>" type="hidden">
                                    </div>
                                </li>
                                <?php endforeach; ?>
<!--                                <li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input class="boi" name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_BOI ?>" type="radio">
                                            <span for="exampleRadios4">BOI</span>
                                        </label>
                                    </div>
                                    <input class="payu" name="appModule" value="<?= \common\models\StudentFee::MODULE_REGISTRATION; ?>" type="hidden">
                                </li>
                                <li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input name="paymentMethod" id="exampleRadios3" value="<?= \common\models\StudentFee::PAYMENT_MODE_HDFC ?>" type="radio" >
                                            <span for="exampleRadios2">HDFC</span>
                                        </label>
                                    </div>
                                </li>
                                <li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input class="payu" name="paymentMethod" id="exampleRadios5" value="<?='' // \common\models\StudentFee::PAYMENT_MODE_ICICI ?>" type="radio" >
                                            <span for="exampleRadios4">ICICI</span>
                                        </label>
                                    </div>
                                </li>
                                <li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input class="payu" name="paymentMethod" id="exampleRadios2" value="<?= \common\models\StudentFee::PAYMENT_MODE_IDBI ?>" type="radio">
                                            <span for="exampleRadios2">IDBI</span>
                                        </label>
                                    </div>
                                </li>
                                
                                <li class="is__form is__form__check-inc">
                                    <div class="radio pull-left">
                                        <label>
                                            <input class="payu" name="paymentMethod" id="exampleRadios4" value="<?= \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET ?>" type="radio">
                                            <span for="exampleRadios4">CSC WALLET</span>
                                        </label>
                                    </div>
                                    <input class="payu" name="appModule" value="<?= \common\models\StudentFee::MODULE_REGISTRATION; ?>" type="hidden">
                                </li>-->
                                                       
                            </ul>
                            <p class="info-csc-wallet hide">NOTE: Rs. 55 would be paid by citizen as facilitation charge to VLE.</p>
                            <?php endif; ?>
                          <?php endif; ?>
                        </div>
                              <div class="is__review-section">
                            <?php if(empty($studentModel->reference_no) 
                            && $studentModel->pay_status == Student::PAY_STATUS_UNPAID 
                            && $studentModel->form_step != Student::FORM_STEP_FINAL_SUBMITTED 
                            && ( $studentModel->is_special_category == Student::SPECIAL_CATEGORY_JAMAAT_E_ULEMA )
                            ):?>
                            <span></span>
                                <?= Html::a('Pay Later', ['/home/final-submit'], ['class' => 'button button--right-res-full button--small button--radius blue']) ?>
                                <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow']) ?>
                                
                            <?php elseif(empty($studentModel->reference_no) 
                            && $studentModel->pay_status == Student::PAY_STATUS_UNPAID 
                            && $studentModel->form_step != Student::FORM_STEP_FINAL_SUBMITTED 
                            && ($studentModel->is_special_category == Student::SPECIAL_CATEGORY_SSSLSG)
                            ):?>
                            <span></span>
                                <?= Html::a('Final Submit', ['/home/final-submit'], ['class' => 'button button--right-res-full button--small button--radius blue']) ?>
                            <?php elseif(empty($studentModel->reference_no) 
                            && (
                                in_array($studentModel->is_special_category, $exemptedCategories )
                          )): ?>
                            <?= Html::a('Final Submit', ['/home/generate-referenc-no'], ['class' => 'button button--right-res-full button--small button--radius blue pull-right']) ?>
                        <?php elseif(empty($studentModel->reference_no) 
                            && (
                                in_array($studentModel->is_special_category, $specialCategories )
                          )):?>
                            <?= Html::a('Final Submit', ['/home/final-submit-with-reference-no'], ['class' => 'button button--right-res-full button--small button--radius blue pull-right']) ?>
                        <?php elseif(empty($studentModel->reference_no)) : ?>
                                <?= Html::submitButton('Pay Now', ['class' => 'button button--right-res-full button--small button--radius blue', 'id' => 'payNow']) ?>
                            <?php endif;?>
                        </div>
                        
                </div>
                    
                    
                        <?php if(!empty($studentTransaction)): ?>
                        <div class="is__review-section">
                            <div class="is__review-section--title"><span class="text">Transaction Details</span></div>
                            <div class="table__structure">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Transaction ID</th>
                                                <th>PayU ID</th>
                                                <th>Module</th>
                                                <th>Bank</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th>Transaction Date</th>
                                                <th>Transaction Updated Date</th>
                                                <th>Is Chargeback</th>
                                                <th>Chargeback Remark</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($studentTransaction as $key => $value): ?>
                                                
                                                    <tr class="<?= $value['status'] == common\models\Transaction::TYPE_STATUS_PAID ? 'bg-success' : ''?>">
                                                        <td><?= ++$key; ?></td>
                                                        <td><?= $value['transaction_id']; ?></td>
                                                        <td><?= $value['gateway_id']; ?></td>
                                                        <td><?= ($value['module'] == \common\models\StudentFee::MODULE_RECHECK_FEE) ? 'RECHECK/RE-EVALUATION' : $value['module']; ?> <?= !empty($value['eservice_id']) ? ' ('.common\models\Eservice::getName($value['eservice_id']).')' : ''?> <?= $value['module'] == \common\models\StudentFee::MODULE_EXAM_FEE && !empty($value['isFaExam']) && $value['isFaExam'] == 1 ? ' ( FA )' : '' ?></td>
                                                        <td><?= $value['type'] ?></td>
                                                        <td><?= Student::currencySign($studentModel->admission_type).$value['amount'] ?></td>
                                                        <td><?= $value['status'] ?></td>
                                                       <?php //!empty(Transaction::getIsconsumedStatus()[$value['is_consumed']]) ? Transaction::getIsconsumedStatus()[$value['is_consumed']] : ''; ?>
                                                        <td><?= !empty($value['created_on']) ? date('d-m-Y H:i:s', $value['created_on']) : '' ?></td>
                                                        <td><?= !empty($value['modified_on']) ? date('d-m-Y H:i:s', $value['modified_on']) : '' ?></td>
                                                        <td><?= $value['is_chargeback']; ?></td>
                                                        <td><?= $value['chargeback_remark']; ?></td>
                                                    </tr>
                                                
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>   
                        </div>
                    <?php endif; ?>
                    <br/>
                </div>
            </div>
        </div>
    </div>
</div>
<?php ActiveForm::end(); ?>

<?= $this->render('partials/_inr_payment_modal.php', [
    'action' => $action,
    'studentFees' => $studentFees,
]);
?>