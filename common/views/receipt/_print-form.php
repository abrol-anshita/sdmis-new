<?php
$skipRoleCheck = $skipRoleCheck ?? false;

$courseName = \common\models\Course::getNameByCode($student->course_code);

$permanentStateName = $correspondenceStateName = '';
$permanentDistrictName = $correspondenceDistrictName = '';
if (!empty($studentAddress)) {
    $stateParams =  $districtParams = [];
    // for state 
    if (!empty($studentAddress['permanentAddress']['state_code'])) {
        $stateParams['code'][] = $studentAddress['permanentAddress']['state_code'];
    }
    if (!empty($studentAddress['correspondenceAddress']['state_code']) && $studentAddress['permanentAddress']['state_code'] != $studentAddress['correspondenceAddress']['state_code']) {
        $stateParams['code'][] = $studentAddress['correspondenceAddress']['state_code'];
    }

    $stateData = !empty($stateParams) ? \common\models\location\State::getAll($stateParams) : $stateParams;
    $stateNames = \yii\helpers\ArrayHelper::map($stateData, 'code', 'name');
    if (!empty($studentAddress['permanentAddress']['state_code'])) {
        $permanentStateName = !empty($stateNames[$studentAddress['permanentAddress']['state_code']]) ? $stateNames[$studentAddress['permanentAddress']['state_code']] : $permanentStateName;
    }
    if (!empty($studentAddress['correspondenceAddress']['state_code'])) {
        $correspondenceStateName = !empty($stateNames[$studentAddress['correspondenceAddress']['state_code']]) ? $stateNames[$studentAddress['correspondenceAddress']['state_code']] : $correspondenceStateName;
    }

    // for district 
    if (!empty($studentAddress['permanentAddress']['district_code'])) {
        $districtParams['code'][] = $studentAddress['permanentAddress']['district_code'];
    }
    if (!empty($studentAddress['correspondenceAddress']['district_code']) && $studentAddress['permanentAddress']['district_code'] != $studentAddress['correspondenceAddress']['district_code'] ) {
        $districtParams['code'][] = $studentAddress['correspondenceAddress']['district_code'];
    }

    $districtData = !empty($districtParams) ? \common\models\location\District::getAll(array_unique($districtParams)) : $districtParams;
    $districtNames = \yii\helpers\ArrayHelper::map($districtData, 'code', 'name');

    if (!empty($studentAddress['permanentAddress']['district_code'])) {
        $permanentDistrictName = !empty($districtNames[$studentAddress['permanentAddress']['district_code']]) ? $districtNames[$studentAddress['permanentAddress']['district_code']] : $permanentDistrictName;
    }
    if (!empty($studentAddress['correspondenceAddress']['district_code'])) {
        $correspondenceDistrictName = !empty($districtNames[$studentAddress['correspondenceAddress']['district_code']]) ? $districtNames[$studentAddress['correspondenceAddress']['district_code']] : $correspondenceDistrictName;
    }
}

$studentProfile = \common\models\StudentProfile::findByStudentId($student->id);

?>
<!doctype html>

<head>
    <meta charset="utf-8">
    <title>Print Form</title>
    <link rel="apple-touch-icon" sizes="57x57" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" type="text/css" media="screen" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/print/style.css" />
    <link rel="stylesheet" type="text/css" media="print" href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/deploy/print/print.css" />
    <style type="text/css" media="print">
        @page {
            size: auto;
            /* auto is the initial value */
            margin: 0mm;
            /* this affects the margin in the printer settings */
        }
    </style>
</head>

<body>
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding:8px;">
                <table cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="width:780px; border:solid 0.264583333mm #000000;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr class="printBt">
                                    <td style="width:780px; padding-bottom:15px; padding-top:15px;" align="right">
                                        <a href="javascript:window.print()" style=" padding:8px 22px; background:#1b4ea2; letter-spacing:1px; text-decoration:None; font-size:16px; font-weight:500; color:#fff;">Print</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td valign="top" style="border-bottom:solid 0.264583333mm #000000; padding-bottom:4px;" align="center">
                                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/nios-logo-main-2024.png" class="logotop">
                                    </td>
                                </tr>
                            </table>

                            <!--Head Section start-->

                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td valign="top" style="width:84%;" align="left">
                                                    <table width="100%" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            <td style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Basic Details</td>
                                                        </tr>
                                                    </table>
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <td><strong>Name of Candidate</strong> <span>: <?= strtoupper($student->name); ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Stream</strong> <span>: <?= $student->stream_code; ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Course</strong> <span>: <?= $courseName; ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Reference No.</strong> <span>: <?= $student->reference_no; ?> </span></td>
                                                        </tr>
                                                        <?php if (!empty($student->enrollment_no)) { ?>
                                                            <tr>
                                                                <td><strong>Enrollment No.</strong> <span>: <?= $student->enrollment_no; ?> </span></td>
                                                            </tr>
                                                        <?php } ?>

                                                        <?php if ($student->stream_code == \common\models\Stream::STREAM_3CODE || $student->stream_code == \common\models\Stream::STREAM_4CODE) { ?>
                                                            <tr>
                                                                <td><strong>Existing Learner</strong> <span>: <?= $student->existing_learner == 1 ? 'Yes' : 'No'; ?> </span></td>
                                                            </tr>
                                                        <?php } ?>

                                                        <tr>
                                                            <td><strong>Email</strong>
                                                                <span>:
                                                                    <?php
                                                                    if (!empty($student->email)) {
                                                                        $emailArr = explode('@', $student->email);
                                                                        $maskData = \components\Helper::mask($emailArr[0], 0, (strlen($emailArr[0]) - 3));
                                                                        echo $maskData . '@' . $emailArr[1];
                                                                    }
                                                                    ?></span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Father's Name</strong> <span>: <?= strtoupper($student->father_name); ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Mother's Name</strong> <span>: <?= strtoupper($student->mother_name); ?></span></td>
                                                        </tr>
                                                        <?php if ($studentProfile['orphan_id'] != 117) { ?>
                                                            <tr>
                                                                <td><strong>Guardian's / Institution's Name</strong> <span>: <?= $studentProfile['guardian_name'] ? $studentProfile['guardian_name'] : 'N/A'; ?> </span></td>
                                                            </tr>
                                                        <?php } ?>
                                                    </table>
                                                </td>
                                                <td valign="top" style="width:2%;" align="left">&nbsp;</td>
                                                <td style="width:14%;" align="right">
                                                    <table width="100%" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            <td valign="middle" width="100%" style=" height:108px; border:solid 0.264583333mm #000000; text-align:center; font-size:9px;">
                                                                <?php if (array_key_exists(\common\models\StudentDocument::PHOTO, $studentDocuments)): ?>
                                                                    <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($studentDocuments[\common\models\StudentDocument::PHOTO]) ?>" width="450" height="450" class="possportimg">
                                                                <?php endif; ?>

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td valign="top" width="100%">
                                                                <table width="100%" cellpadding="0" cellspacing="0">
                                                                    <tr>
                                                                        <td height="3"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td style="border:solid 0.264583333mm #000000;">
                                                                            <table width="100%" cellpadding="0" cellspacing="0">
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
                                                                            </table>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Head Section end-->
                            <!--....................-->
                            <?php if ($skipRoleCheck || (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()
                                || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole())): ?>
                                <table cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;">
                                            <table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td width="50%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Permanent Address Details</td>
                                                    <td width="50%" style="background:#e3e4e4; border-left:solid 0.264583333mm #000000; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Correspondence Address Details</td>
                                                </tr>
                                            </table>
                                            <table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <?php if (!empty($studentAddress) && !empty($studentAddress['permanentAddress'])): ?>
                                                        <td style="width:49.5%">
                                                            <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                                <tr>
                                                                    <td><strong>House / Flat No</strong> <span>: <?= $studentAddress['permanentAddress']['house_number']; ?> </span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Street / Village</strong> <span>: <?= $studentAddress['permanentAddress']['street']; ?>, <?= $studentAddress['permanentAddress']['village']; ?> </span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>State/UT</strong> <span>: <?= $permanentStateName;?></span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>District</strong> <span>: <?= $permanentDistrictName; ?> </span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Pin Code</strong> <span>: <?= $studentAddress['permanentAddress']['pincode']; ?></span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Telephone</strong> <span>: <?= $studentAddress['permanentAddress']['std_code']; ?> <?= $studentAddress['permanentAddress']['telephone'] ? $studentAddress['permanentAddress']['telephone'] : 'N/A'; ?> </span></td>
                                                                </tr>
                                                            </table>
                                                        </td>
                                                    <?php endif; ?>
                                                    <td style="width:1%"></td>
                                                    <?php if (!empty($studentAddress) && !empty($studentAddress['correspondenceAddress'])): ?>
                                                        <td style="width:49.5%">
                                                            <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                                <tr>
                                                                    <td><strong>House / Flat No</strong> <span>: <?= $studentAddress['correspondenceAddress']['house_number']; ?> </span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Street / Village</strong> <span>: <?= $studentAddress['correspondenceAddress']['street']; ?>, <?= $studentAddress['correspondenceAddress']['village']; ?> </span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>State/UT</strong> <span>: <?= $correspondenceStateName; ?></span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>District</strong> <span>: <?= $correspondenceDistrictName; ?> </span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Pin Code</strong> <span>: <?= $studentAddress['correspondenceAddress']['pincode']; ?></span></td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Telephone</strong> <span>: <?= $studentAddress['correspondenceAddress']['std_code']; ?> <?= $studentAddress['correspondenceAddress']['telephone'] ? $studentAddress['correspondenceAddress']['telephone'] : 'N/A'; ?> </span></td>
                                                                </tr>
                                                            </table>
                                                        </td>
                                                    <?php endif; ?>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            <?php endif; ?>
                            <!--....................-->
                            <!--....................-->

                            <?php if ($skipRoleCheck || (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole())): ?>
                                <table cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;">
                                            <table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Other Details</td>
                                                </tr>
                                            </table>
                                            <table width="100%" cellpadding="0" cellspacing="0" class="detailTable threeColumn">
                                                <tr>
                                                    <td><strong>Aadhaar No</strong> <span>: <?= \components\Helper::mask($student->aadhaar_number, 0, 7); ?></span></td>
                                                    <td><strong>Mobile No</strong> <span>: <?= \components\Helper::mask($student->mobile_no, 0, 7) ?></span></td>
                                                    <td><strong>Date of Birth</strong> <span>: <?= date('d-m-Y', strtotime($student->date_of_birth)); ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Gender</strong> <span>: <?= $student->gender; ?></span></td>
                                                    <td><strong>Identity Type</strong> <span>: <?= $student->identity_type; ?></span></td>
                                                    <td><strong>Identity No</strong> <span>: <?= \components\Helper::mask($student->identity_no, 0, 7); ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Social Category / Caste</strong> <span>: <?= \common\models\ListType::getListTypeName($student->social_class_id); ?></span></td>
                                                    <td><strong>Disability</strong> <span>: <?= \common\models\ListType::getListTypeName($student->disability_id); ?></span></td>
                                                    <td><strong>Ex-serviceman</strong> <span>: <?= \common\models\ListType::getListTypeName($student->is_exserviceman); ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Orphan</strong> <span>: <?= \common\models\ListType::getListTypeName($studentProfile['orphan_id']); ?></span></td>
                                                    <td><strong>Course Applied For</strong> <span>: <?= $courseName; ?></span></td>
                                                    <td><strong>Medium of Study</strong> <span>: <?= \common\models\Medium::getName($student->medium_code); ?></span></td>
                                                </tr>
                                                <?php if ($student->course_code == \common\models\Course::SENIOR_SECONDARY) { ?>
                                                    <tr>
                                                        <td><strong>Persuing Pilot Licence</strong> <span>: <?= !empty($student->persuing_pilot_licence) ? 'Yes' : 'No'; ?></span></td>
                                                        <td><strong>Existing Learner</strong> <span>: <?= !empty($student->existing_learner) ? 'Yes' : 'No'; ?></span></td>
                                                        <td><strong>Enrollment No</strong> <span>: <?= $student->enrollment_no ? $student->enrollment_no : 'N/A'; ?></span></td>
                                                    </tr>
                                                <?php } ?>
                                                <tr>
                                                    <td><strong>Your Previous Qualification</strong> <span>: <?= \common\models\ListType::getListTypeName($student->previous_qualification_id); ?></span></td>
                                                    <td><strong>Are You Applying Under Part Admission or Dual Enrollment</strong> <span>: <?= \common\models\ListType::getListTypeName($student->part_admission); ?></span></td>
                                                    <td><strong></strong> <span></span></td>
                                                </tr>


                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            <?php endif; ?>

                            <!--....................-->

                            <!--....................-->
                            <?php if ($student->course_code == \common\models\Course::SENIOR_SECONDARY) { ?>
                                <table cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;">
                                            <table width="100%" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Xth Board Exam Details</td>
                                                </tr>
                                            </table>
                                            <table width="100%" cellpadding="0" cellspacing="0" class="detailTable twoColumn">
                                                <tr>
                                                    <td><strong>Year of Passing</strong> <span>: <?= $student->x_passing_year; ?></span></td>
                                                    <td><strong>Roll Number</strong> <span>: <?= $student->x_roll_number; ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2"><strong style="width:15%">Board</strong> <span style="width:83%">: <?= \common\models\Board::getName($student->x_board); ?></span></td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            <?php } ?>


                            <!--....................-->

                            <!--....................-->
                            <?php if ($skipRoleCheck || (\Yii::$app->user->hasAdminRole() || \Yii::$app->user->hasSubAdminRole()
                                || \Yii::$app->user->hasVerifierRole() || \Yii::$app->user->hasMakerRole())): ?>
                                <?php if ($student->stream_code < \common\models\Stream::STREAM_3CODE): ?>
                                    <table cellpadding="0" cellspacing="0" width="100%">
                                        <tr>
                                            <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;">
                                                <table width="100%" cellpadding="0" cellspacing="0">
                                                    <tr>
                                                        <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Optional Details</td>
                                                    </tr>
                                                </table>
                                                <table width="100%" cellpadding="0" cellspacing="0" class="detailTable threeColumn">
                                                    <tr>
                                                        <td><strong>Disadvantaged Group</strong> <span>: <?= isset($studentProfile['disadvantage_group_id']) ? \common\models\ListType::getListTypeName($studentProfile['disadvantage_group_id']) : ''; ?></span></td>
                                                        <td><strong>Mother Tongue</strong> <span>: <?= isset($studentProfile['mother_tongue_id']) ? \common\models\ListType::getListTypeName($studentProfile['mother_tongue_id']) : ''; ?></span></td>
                                                        <td><strong>Nationality</strong> <span>: <?= isset($studentProfile['nationality_id']) ? \common\models\ListType::getListTypeName($studentProfile['nationality_id']) : ''; ?></span></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Religion</strong> <span>: <?= isset($studentProfile['religion_id']) ? \common\models\ListType::getListTypeName($studentProfile['religion_id']) : ''; ?></span></td>
                                                        <td><strong>Father's Edu. Qualification</strong> <span>: <?= isset($studentProfile['father_edu_qualification_id']) ? \common\models\ListType::getListTypeName($studentProfile['father_edu_qualification_id']) : ''; ?></span></td>
                                                        <td><strong>Mother's Edu. Qualification</strong> <span>: <?= isset($studentProfile['mother_edu_qualification_id']) ? \common\models\ListType::getListTypeName($studentProfile['mother_edu_qualification_id']) : ''; ?></span></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Place of Residence</strong> <span>: <?= isset($studentProfile['residence_place_id']) ? \common\models\ListType::getListTypeName($studentProfile['residence_place_id']) : ''; ?></span></td>
                                                        <td><strong>Your Geographical Area</strong> <span>: <?= isset($studentProfile['geographical_area_id']) ? \common\models\ListType::getListTypeName($studentProfile['geographical_area_id']) : ''; ?></span></td>
                                                        <td><strong>Employment</strong> <span>: <?= isset($studentProfile['employment_id']) ? \common\models\ListType::getListTypeName($studentProfile['employment_id']) : ''; ?></span></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Extra Curricular</strong> <span>: <?= isset($studentProfile['extra_curricular_id']) ? \common\models\ListType::getListTypeName($studentProfile['extra_curricular_id']) : ''; ?></span></td>
                                                        <td><strong>Annual Family Income</strong> <span>: <?= isset($studentProfile['annual_family_income_id']) ? \common\models\ListType::getListTypeName($studentProfile['annual_family_income_id']) : ''; ?></span></td>
                                                        <td><strong>Economically Backward Class</strong> <span>: <?= isset($studentProfile['economically_backward_class_id']) ? \common\models\ListType::getListTypeName($studentProfile['economically_backward_class_id']) : ''; ?></span></td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                <?php endif; ?>
                            <?php endif; ?>
                            <!--....................-->

                            <!--....................-->

                            <table cellpadding="0" cellspacing="0" width="100%" style="margin-top:22px;">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Previous Qualification Details</td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0" class="detailTable twoColumn">
                                            <tr>
                                                <td><strong>Roll No</strong> <span>: <?= $student->previous_roll_number; ?></span></td>
                                                <td><strong>Year of Passing</strong> <span>: <?= $student->previous_year_of_passing; ?></span></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><strong style="width:15%">Board</strong> <span style="width:83%">: <?= \common\models\Board::getName($student->previous_board); ?></span></td>
                                            </tr>
                                        </table>
                                    </td>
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
                                                            <td><?= \common\models\Subject::getName($studentPrevSubject['subject_code']); ?></td>
                                                            <td><?= $studentPrevSubject['is_transfer_of_credit'] == 1 ? 'Yes' : 'No'; ?></td>
                                                            <td><?= $studentPrevSubject['transfer_of_credit_thory_mark'] ?></td>
                                                            <td><?= $studentPrevSubject['transfer_of_credit_practical_mark'] ?></td>
                                                            <td><?= $studentPrevSubject['transfer_of_credit_thory_mark'] + $studentPrevSubject['transfer_of_credit_practical_mark'] ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php } ?>
                                            </tbody>

                                        </table>
                                    </td>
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
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!--....................-->
                            <?php if ($student->stream_code <= \common\models\Stream::STREAM_2CODE) { ?>
                                <table cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;">
                                            <table width="100%" cellpadding="0" cellspacing="0">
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
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            <?php } ?>

                            <?php if ($student->stream_code >= \common\models\Stream::STREAM_3CODE) { ?>
                                <table cellpadding="0" cellspacing="0" width="100%">
                                    <tr>
                                        <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;">
                                            <table width="100%" cellpadding="0" cellspacing="0">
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
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            <?php } ?>
                            <!--....................-->
                            <?php if (!empty($studentFees)) { ?>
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
                                                    <td><strong>Registration Fees</strong> <span>: <?= \common\models\Student::currencySign($student->admission_type) . $studentFees['registrationFees'] . '.00' ?></span></td>
                                                    <td><strong>Online Application Fees</strong> <span>: <?= \common\models\Student::currencySign($student->admission_type) . $studentFees['applicationFees'] ?></span></td>
                                                    <td><strong>Total Fees</strong> <span>: <?= \common\models\Student::currencySign($student->admission_type) . $studentFees['totalFees'] ?></span></td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            <?php } ?>

                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Transaction Details</td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0" class="detailTable subjectsColumn">
                                            <thead>
                                                <tr>
                                                    <td><span>#</span></td>
                                                    <td><span>Transaction Id</span></td>
                                                    <td><span>Bank</span></td>
                                                    <td><span>Amount</span></td>
                                                    <td><span>Mode</span></td>
                                                    <td><span>Status</span></td>
                                                    <td><span>Transaction Date</span></td>
                                                    <td><span>Transaction Updated Date</span></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (!empty($studentTransaction)) {
                                                    $i = 1;
                                                ?>
                                                    <?php foreach ($studentTransaction as $key => $value): ?>
                                                        <tr>
                                                            <td><?= $i++; ?></td>
                                                            <td><?= $value['transaction_id']; ?></td>
                                                            <td><?= $value['type']; ?></td>
                                                            <td><?= \common\models\Student::currencySign($student->admission_type) . $value['amount'] ?></td>
                                                            <td><?= $value['payment_mode'] ?></td>
                                                            <td><?= $value['status'] ?></td>
                                                            <td><?= !empty($value['created_on']) ? date('d-m-Y H:i:s', $value['created_on']) : '' ?></td>
                                                            <td><?= !empty($value['modified_on']) ? date('d-m-Y H:i:s', $value['modified_on']) : '' ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php } ?>
                                            </tbody>

                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <!--....................-->


                            <!--....................-->


                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <script>
        function myFunction() {
            window.print();
        }
    </script>
</body>

</html>