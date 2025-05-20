<?php 
use common\models\Student;

?>
<!doctype html>

<head>
    <meta charset="utf-8">
    <title>Registration Summary</title>
    <link rel="stylesheet" type="text/css" media="screen" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/style.css?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>" />
    <link rel="stylesheet" type="text/css" media="print" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/print.css?rel=<?= Yii::$app->params['cacheBustingTimestamp']?>" />
    <style type="text/css" media="print">
        @page {
            size: auto;   /* auto is the initial value */
            margin:0mm;/* this affects the margin in the printer settings */
        }
    </style>
</head>
<?php
$studentProfile = \common\models\StudentProfile::findByStudentId(Yii::$app->student->identity->id); 
?>
<body>
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding:8px;"><table cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="width:780px; border:solid 0.264583333mm #000000;"><table width="100%" cellpadding="0" cellspacing="0">
                                <tr class="printBt">
                                    <td style="width:780px; padding-bottom:15px; padding-top:15px;" align="right">
                                        <a href="javascript:window.print()"  style=" padding:8px 22px; background:#1b4ea2; letter-spacing:1px; text-decoration:None; font-size:16px; font-weight:500; color:#fff;">Print</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td valign="top" style="border-bottom:solid 0.264583333mm #000000; padding-bottom:4px;" align="center">
                                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/nios-logo-main-2024-new.png" class="logotop" ></td>
                                </tr>
                            </table>

                            <!--Head Section start-->

                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td valign="top" style="width:84%;" align="left"><table width="100%" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            <td style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Basic Details</td>
                                                        </tr>
                                                    </table>
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <td><strong>Name of Candidate</strong> <span>: <?= strtoupper(Yii::$app->student->identity->name); ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Stream</strong> <span>: <?= Yii::$app->student->identity->stream_code; ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Reference No.</strong> <span>: <?= Yii::$app->student->identity->reference_no; ?> </span></td>
                                                        </tr>
                                                        <?php if(!empty(Yii::$app->student->identity->enrollment_no)){ ?>
                                                            <tr>
                                                                <td><strong>Enrollment No.</strong> <span>: <?= Yii::$app->student->identity->enrollment_no; ?> </span></td>
                                                            </tr>
                                                        <?php } ?>
                                                        <tr>
                                                            <td><strong>Email</strong> <span>: <?= Yii::$app->student->identity->email; ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Father's Name</strong> <span>: <?= strtoupper(Yii::$app->student->identity->father_name); ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Mother's Name</strong> <span>: <?= strtoupper(Yii::$app->student->identity->mother_name); ?></span></td>
                                                        </tr>
                                                        <?php if (Yii::$app->student->identity->orphan_id != 117) { ?>
                                                            <tr>
                                                                <td><strong>Guardian's / Institution's Name</strong> <span>: <?= isset($studentProfile['guardian_name']) ? $studentProfile['guardian_name'] : 'N/A'; ?> </span></td>
                                                            </tr>
                                                        <?php } ?>
                                                    </table></td>
                                                <td valign="top" style="width:2%;" align="left">&nbsp;</td>
                                                <td style="width:14%;" align="right"><table width="100%" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            <td valign="middle" width="100%" style=" height:108px; border:solid 0.264583333mm #000000; text-align:center; font-size:9px;">
                                                                <?php if (array_key_exists(\common\models\StudentDocument::PHOTO, $studentDocuments)): ?>
                                                                    <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PHOTO]) ?>" width="450" height="450" class="possportimg">
                                                                <?php endif; ?>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td valign="top" width="100%"><table width="100%" cellpadding="0" cellspacing="0">
                                                                    <tr>
                                                                        <td height="3"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="border:solid 0.264583333mm #000000;"><table width="100%" cellpadding="0" cellspacing="0">
                                                                                <tr>
                                                                                    <td height="30" style="border-bottom:solid 0.264583333mm #000000;">
                                                                                        <?php if (array_key_exists(\common\models\StudentDocument::SIGNATURE, $studentDocuments)): ?>
                                                                                            <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::SIGNATURE]) ?>" width="100" height="60" style="margin: 0 auto;display: block;">
                                                                                        <?php endif; ?>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td height="30" align="center" valign="middle" style="font-size:9px; color:#000;"> Signature of the Learner</td>
                                                                                </tr>
                                                                            </table></td>
                                                                    </tr>
                                                                </table></td>
                                                        </tr>
                                                    </table></td>
                                            </tr>
                                        </table></td>
                                </tr>
                            </table>

                            <!-- Head Section end--> 
                            <!--....................-->
                            <?php if(Yii::$app->student->identity->stream_code < \common\models\Stream::STREAM_3CODE): ?>
                                <table cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td width="50%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Permanent Address Details</td>
                                                    <td width="50%" style="background:#e3e4e4; border-left:solid 0.264583333mm #000000; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Correspondence Address Details</td>
                                                </tr>
                                            </table>
                                            <table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <?php if(!empty($studentAddress) && !empty($studentAddress['permanentAddress'])): ?>
                                                        <td style="width:49.5%"><table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                                <tr>
                                                                    <td><strong>House / Flat No</strong> <span>: <?= $studentAddress['permanentAddress']['house_number']; ?> </span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Street / Village</strong> <span>: <?= $studentAddress['permanentAddress']['street']; ?>, <?= $studentAddress['permanentAddress']['village']; ?> </span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>State/UT</strong> <span>: <?= \common\models\location\State::getName($studentAddress['permanentAddress']['state_code']); ?></span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>District</strong> <span>: <?= \common\models\location\District::getName($studentAddress['permanentAddress']['district_code']); ?> </span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Pin Code</strong> <span>: <?= $studentAddress['permanentAddress']['pincode']; ?></span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Telephone</strong> <span>: <?= $studentAddress['permanentAddress']['std_code']; ?> <?= $studentAddress['permanentAddress']['telephone'] ? $studentAddress['permanentAddress']['telephone'] : 'N/A'; ?> </span></td>
                                                                </tr>
                                                            </table></td>
                                                    <?php endif; ?>
                                                    <td style="width:1%"></td>
                                                    <?php if(!empty($studentAddress) && !empty($studentAddress['correspondenceAddress'])): ?>
                                                        <td style="width:49.5%"><table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                                <tr>
                                                                    <td><strong>House / Flat No</strong> <span>: <?= $studentAddress['correspondenceAddress']['house_number']; ?> </span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Street / Village</strong> <span>: <?= $studentAddress['correspondenceAddress']['street']; ?>, <?= $studentAddress['correspondenceAddress']['village']; ?> </span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>State/UT</strong> <span>: <?= \common\models\location\State::getName($studentAddress['correspondenceAddress']['state_code']); ?></span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>District</strong> <span>: <?= \common\models\location\District::getName($studentAddress['correspondenceAddress']['district_code']); ?> </span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Pin Code</strong> <span>: <?= $studentAddress['correspondenceAddress']['pincode']; ?></span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Telephone</strong> <span>: <?= $studentAddress['correspondenceAddress']['std_code']; ?> <?= $studentAddress['correspondenceAddress']['telephone'] ? $studentAddress['correspondenceAddress']['telephone'] : 'N/A'; ?> </span></td>
                                                                </tr>
                                                            </table></td>
                                                        <?php endif; ?>
                                                </tr>
                                            </table></td>
                                    </tr>
                                </table>

                                <!--....................--> 
                                <!--....................-->

                                <table cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Other Details</td>
                                                </tr>
                                            </table>
                                            <table width="100%" cellpadding="0" cellspacing="0" class="detailTable threeColumn">
                                                <tr>
                                                    <td><strong>Aadhaar No</strong> <span>: <?= Yii::$app->student->identity->aadhaar_number; ?></span></td>
                                                    <td><strong>Mobile No</strong> <span>: <?= Yii::$app->student->identity->mobile_no; ?></span></td>
                                                    <td><strong>Date of Birth</strong> <span>: <?= date('d-m-Y', strtotime(Yii::$app->student->identity->date_of_birth)); ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Gender</strong> <span>: <?= Yii::$app->student->identity->gender; ?></span></td>
                                                    <td><strong>Identity Type</strong> <span>: <?= Yii::$app->student->identity->identity_type; ?></span></td>
                                                    <td><strong>Identity No</strong> <span>: <?= Yii::$app->student->identity->identity_no; ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Social Category / Caste</strong> <span>: <?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->social_class_id); ?></span></td>
                                                    <td><strong>Disability</strong> <span>: <?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->disability_id); ?></span></td>
                                                    <td><strong>Ex-serviceman</strong> <span>: <?= Yii::$app->student->identity->is_exserviceman == Student::IS_EX_SERVICEMAN_YES ? 'Yes' : 'No';; ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Orphan</strong> <span>: <?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->orphan_id); ?></span></td>
                                                    <td><strong>Course Applied For</strong> <span>: <?= \common\models\Course::getNameByCode(Yii::$app->student->identity->course_code); ?></span></td>
                                                    <td><strong>Medium of Study</strong> <span>: <?= \common\models\Medium::getName(Yii::$app->student->identity->medium_code); ?></span></td>
                                                </tr>
                                                <?php if (Yii::$app->student->identity->course_code == \common\models\Course::SENIOR_SECONDARY) { ?>
                                                    <tr>
                                                        <td><strong>Persuing Pilot Licence</strong> <span>: <?= !empty(Yii::$app->student->identity->persuing_pilot_licence) ? 'Yes' : 'No'; ?></span></td>
                                                        <td><strong>Existing Learner</strong> <span>: <?= !empty(Yii::$app->student->identity->existing_learner) ? 'Yes' : 'No'; ?></span></td>
                                                        <td><strong>Enrollment No</strong> <span>: <?= Yii::$app->student->identity->enrollment_no ? Yii::$app->student->identity->enrollment_no : 'N/A'; ?></span></td>
                                                    </tr>
                                                <?php } ?>
                                                <tr>
                                                    <td><strong>Your Previous Qualification</strong> <span>: <?= \common\models\ListType::getListTypeName(Yii::$app->student->identity->previous_qualification_id); ?></span></td>
                                                    <td><strong>Are You Applying Under Part Admission or Dual Enrollment</strong> <span>: <?= Yii::$app->student->identity->part_admission == Student::IS_PART_ADMISSION_YES ? 'Yes' : 'No'; ?></span></td>
                                                    <td><strong></strong> <span></span></td>
                                                </tr>


                                            </table></td>
                                    </tr>
                                </table>
                            <?php endif; ?>    
                            <!--....................--> 

                            <!--....................-->
                            <?php if (Yii::$app->student->identity->course_code == \common\models\Course::SENIOR_SECONDARY) { ?>
                                <table cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Xth Board Exam Details</td>
                                                </tr>
                                            </table>
                                            <table width="100%" cellpadding="0" cellspacing="0" class="detailTable twoColumn">
                                                <tr>
                                                    <td><strong>Year of Passing</strong> <span>: <?= Yii::$app->student->identity->x_passing_year; ?></span></td>
                                                    <td><strong>Roll Number</strong> <span>: <?= Yii::$app->student->identity->x_roll_number; ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2"><strong style="width:15%">Board</strong> <span style="width:83%">: <?= \common\models\Board::getName(Yii::$app->student->identity->x_board); ?></span></td>
                                                </tr>
                                            </table></td>
                                    </tr>
                                </table>
                            <?php } ?>


                            <!--....................--> 

                            <!--....................-->
                            <?php if(Yii::$app->student->identity->stream_code < \common\models\Stream::STREAM_3CODE): ?>
                                <table cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Optional Details</td>
                                                </tr>
                                            </table>
                                            <table width="100%" cellpadding="0" cellspacing="0" class="detailTable threeColumn">
                                                <tr>
                                                    <td><strong>Disadvantaged Group</strong> <span>: <?= isset($studentProfile['disadvantage_group_id']) ? \common\models\ListType::getListTypeName($studentProfile['disadvantage_group_id']) : ""; ?></span></td>
                                                    <td><strong>Mother Tongue</strong> <span>: <?= isset($studentProfile['mother_tongue_id']) ? \common\models\ListType::getListTypeName($studentProfile['mother_tongue_id']) : ""; ?></span></td>
                                                    <td><strong>Nationality</strong> <span>: <?= isset($studentProfile['nationality_id']) ? \common\models\ListType::getListTypeName($studentProfile['nationality_id']) : ""; ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Religion</strong> <span>: <?= isset($studentProfile['religion_id']) ? \common\models\ListType::getListTypeName($studentProfile['religion_id']) : ""; ?></span></td>
                                                    <td><strong>Father's Edu. Qualification</strong> <span>: <?= isset($studentProfile['father_edu_qualification_id']) ? \common\models\ListType::getListTypeName($studentProfile['father_edu_qualification_id']) : ""; ?></span></td>
                                                    <td><strong>Mother's Edu. Qualification</strong> <span>: <?= isset($studentProfile['mother_edu_qualification_id']) ? \common\models\ListType::getListTypeName($studentProfile['mother_edu_qualification_id']) : ""; ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Place of Residence</strong> <span>: <?= isset($studentProfile['residence_place_id']) ? \common\models\ListType::getListTypeName($studentProfile['residence_place_id']) : ""; ?></span></td>
                                                    <td><strong>Your Geographical Area</strong> <span>: <?= isset($studentProfile['geographical_area_id']) ? \common\models\ListType::getListTypeName($studentProfile['geographical_area_id']) : ""; ?></span></td>
                                                    <td><strong>Employment</strong> <span>: <?= isset($studentProfile['employment_id']) ? \common\models\ListType::getListTypeName($studentProfile['employment_id']) : ""; ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Extra Curricular</strong> <span>: <?= isset($studentProfile['extra_curricular_id']) ? \common\models\ListType::getListTypeName($studentProfile['extra_curricular_id']) : ""; ?></span></td>
                                                    <td><strong>Annual Family Income</strong> <span>: <?= isset($studentProfile['annual_family_income_id']) ? \common\models\ListType::getListTypeName($studentProfile['annual_family_income_id']) : ""; ?></span></td>
                                                    <td><strong>Economically Backward Class</strong> <span>: <?= isset($studentProfile['economically_backward_class_id']) ? \common\models\ListType::getListTypeName($studentProfile['economically_backward_class_id']) : ""; ?></span></td>
                                                </tr>
                                            </table></td>
                                    </tr>
                                </table>
                            <?php endif; ?>
                            <!--....................--> 

                            <!--....................-->

                            <table cellpadding="0" cellspacing="0" width="100%" style="margin-top:22px;">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Previous Qualification Details</td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0" class="detailTable twoColumn">
                                            <tr>
                                                <td><strong>Roll No</strong> <span>: <?= Yii::$app->student->identity->previous_roll_number; ?></span></td>
                                                <td><strong>Year of Passing</strong> <span>: <?= Yii::$app->student->identity->previous_year_of_passing; ?></span></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><strong style="width:15%">Board</strong> <span style="width:83%">: <?= isset(Yii::$app->student->identity->previous_board) ? \common\models\Board::getName(Yii::$app->student->identity->previous_board) : NULL; ?></span></td>
                                            </tr>
                                        </table></td>
                                </tr>
                            </table>

                            <!--....................--> 

                            <!--....................-->
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Previous Subject Details</td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0" class="detailTable subjectsColumn">
                                            <thead>
                                                <tr>
                                                    <td><span>#</span></td>
                                                    <td><span>Subject</span></td>
                                                    <td><span>TOC</span></td>
                                                    <td><span>Theory Marks</span></td>
                                                    <td><span>Practical Marks</span></td>
                                                    <td><span>Total</span></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if (!empty($studentPreviousSubjects)) {
                                                        $i = 1;
                                                        ?>
                                                        <?php foreach ($studentPreviousSubjects as $studentPrevSubject): ?>
                                                            <tr>
                                                                <td><?= $i++; ?></td>
                                                                <td><?= $studentPrevSubject['subject_name']; ?></td>
                                                                <td><?= $studentPrevSubject['is_transfer_of_credit'] == 1 ? 'Yes' : 'No'; ?></td>
                                                                <td><?= $studentPrevSubject['transfer_of_credit_thory_mark'] ?></td>
                                                                <td><?= $studentPrevSubject['transfer_of_credit_practical_mark'] ?></td>
                                                                <td><?= $studentPrevSubject['transfer_of_credit_thory_mark'] + $studentPrevSubject['transfer_of_credit_practical_mark'] ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php } ?>
                                            </tbody>
                                            
                                        </table></td>
                                </tr>
                            </table>
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Subjects</td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0" class="detailTable threeColumn subjectsColumn">
                                            <?php
                                            if (!empty($subjects)) {
                                                $i = 1;
                                                ?>
                                                <?php foreach (array_chunk($subjects, 3) as $value): ?>
                                                    <tr>
                                                        <?php foreach ($value as $val) { ?>
                                                            <td><strong>Subject <?= $i++ ?></strong> <span>: <?= $val ?></span></td>
                                                        <?php } ?>
                                                        <?php
                                                        $chunkCount = count($value);
                                                        if ($chunkCount === 1) {
                                                            echo '<td><strong></strong> <span></span></td>';
                                                            echo '<td><strong></strong> <span></span></td>';
                                                        } elseif ($chunkCount === 2) {
                                                            echo '<td><strong></strong> <span></span></td>';
                                                        }
                                                        ?>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php } ?>
                                        </table></td>
                                </tr>
                            </table>

                            <!--....................-->
                            <?php if (Yii::$app->student->identity->stream_code <= 2) { ?>
                                <table cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Study Centers</td>
                                                </tr>
                                            </table>
                                            <table width="100%" cellpadding="0" cellspacing="0" class="detailTable twoColumn">
                                                <?php if (!empty($studentStudyCentes)) { ?>
                                                    <?php foreach ($studentStudyCentes as $studyCenter): ?>
                                                        <tr>
                                                            <td colspan="2"><strong style="width:15%">Name</strong> <span style="width:83%">: <?= $studyCenter['code'] . ' -- ' . $studyCenter['name']; ?></span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Address</strong> <span>: <?= $studyCenter['address1'] . ', ' . $studyCenter['address2'] . ', ' . $studyCenter['address3']; ?></span></td>
                                                            <td><strong>Preference</strong> <span>: <?= $studyCenter['perference']; ?></span></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php } ?>
                                            </table></td>
                                    </tr>
                                </table>
                            <?php } ?>

                            <?php if (Yii::$app->student->identity->stream_code >= 3) { ?>
                                <table cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Exam Centers</td>
                                                </tr>
                                            </table>
                                            <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                <?php if (!empty($studentExamCentes)) { ?>
                                                <thead>
                                                    <tr>
                                                        <td>
                                                            <span>Name</span>    
                                                        </td>
                                                        <td>
                                                            <span>Subject</span>    
                                                        </td>
                                                        <td>
                                                            <span>Proposed Date</span>    
                                                        </td>
                                                        <td>
                                                            <span>Confirm Date</span>    
                                                        </td>
                                                    </tr>
                                                </thead>
                                                    <?php foreach ($studentExamCentes as $examCenter): ?>
                                                        <tr>
                                                            <td><?= $examCenter['name']; ?></td>
                                                            <td><?= $examCenter['subject_code'] ?> - <?= $examCenter['subjectName'] ?></td>
                                                            <td><?= !empty($examCenter['proposed_date']) ? date('d-m-Y', strtotime($examCenter['proposed_date'])) : '' ?></td>
                                                            <td><?= !empty($examCenter['confirm_date']) ? date('d-m-Y', strtotime($examCenter['confirm_date'])) : '' ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php } ?>
                                            </table></td>
                                    </tr>
                                </table>
                            <?php } ?>
                            <!--....................-->

                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;">

                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Fee Details</td>
                                            </tr>
                                        </table>

                                        <table width="100%" cellpadding="0" cellspacing="0" class="detailTable threeColumn">
                                            <tr>
                                                <td><strong>Registration Fees</strong> <span>: <?=  \common\models\student::currencySign(Yii::$app->student->identity->admission_type). $studentFees['registrationFees'] . '.00' ?></span></td>
                                                <td><strong>Online Application Fees</strong> <span>: <?=  \common\models\student::currencySign(Yii::$app->student->identity->admission_type) .$studentFees['applicationFees'] ?></span></td>
                                                <td><strong>Total Fees</strong> <span>: <?=  \common\models\student::currencySign(Yii::$app->student->identity->admission_type).$studentFees['totalFees'] ?></span></td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            
                            <?php if(!empty($studentTransaction)): ?>
                                <table cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Transactions</td>
                                                </tr>
                                            </table>
                                            <table width="100%" cellpadding="0" cellspacing="0" class="detailTable twoColumn">
                                                <thead>
                                                    <tr>
                                                        <td>
                                                            <span>#</span>    
                                                        </td>
                                                        <td>
                                                            <span>Transaction ID</span>    
                                                        </td>
                                                        <td>
                                                            <span>Bank</span>    
                                                        </td>
                                                        <td>
                                                            <span>Amount</span>    
                                                        </td>
                                                        <td>
                                                            <span>Mode</span>    
                                                        </td>
                                                        <td>
                                                            <span>Status</span>    
                                                        </td>
                                                        <td>
                                                            <span>Consumed</span>    
                                                        </td>
                                                        <td>
                                                            <span>Transaction Date</span>    
                                                        </td>
                                                    </tr>
                                                </thead>
                                                    <?php foreach ($studentTransaction as $key => $value): ?>
                                                        <tr>
                                                            <td><?= ++$key; ?></td>
                                                            <td><?= $value['transaction_id']; ?></td>
                                                            <td><?= $value['type'] ?></td>
                                                            <td><?=  \common\models\student::currencySign(Yii::$app->student->identity->admission_type).$value['amount'] ?></td>
                                                            <td><?= $value['payment_mode'] ?></td>
                                                            <td><?= $value['status'] ?></td>
                                                            <td><?= $value['is_consumed'] == 1 ? 'Yes' : 'No' ?></td>
                                                            <td><?= !empty($value['modified_on']) ? date('d-m-Y H:i:s', $value['modified_on']) : '' ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                            </table></td>
                                    </tr>
                                </table>
                            <?php endif; ?>

                            <!--....................-->


                            <!--....................-->

<!--            <table cellpadding="0" cellspacing="0" width="100%">
  <tr>
    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;">
   
   
      <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
          <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Payment Mode</td>
        </tr>
      </table>
      
      <table width="100%" cellpadding="0" cellspacing="0" class="detailTable paycolumn ">
        <tr>
          <td><strong>UBI</strong> <span>: &#10006;</span></td>
          <td><strong>IDBI</strong> <span>: &#10004;</span></td>
          <td><strong>ICICI</strong> <span>: &#10006;</span></td>
          <td><strong>CSC Wallet</strong> <span>: &#10006;</span></td>
        </tr>
        </table>
   
    </td>
    </tr>
    </table>-->
                            <!--....................-->

                        </td>
                    </tr>
                </table></td>
        </tr>
    </table>
    <script>
        function myFunction() {
            window.print();
        }
    </script>
</body>
</html>