<!doctype html>
<?php
use common\models\CenterRegistration;
use common\models\OtherTransaction;
$centerMedium = \common\models\CenterRegistrationCourseTradeMedium::findByCenterRegistrationId($model->id);
$centerLab = \common\models\CenterRegistrationLab::findByCenterRegistrationId($model->id, [
    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
]);
$centerTransaction = OtherTransaction::getAllSuccessfulTransaction($model->id);
$otherFees = \common\models\OtherFee::getOtherFeesByReferenceId($model->id, ['module' => \common\models\OtherFee::MODULE_REGISTRATION]);
?>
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
    <link rel="icon" type="image/png" sizes="192x192"  href="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/favicon/android-icon-192x192.png">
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
            size: auto;   /* auto is the initial value */
            margin:0mm;/* this affects the margin in the printer settings */
        }
    </style>
</head>
<body>
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding:8px;"><table cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="width:780px; border:solid 0.264583333mm #000000;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr class="printBt">
                                    <td style="width:780px; padding-bottom:15px; padding-top:15px;" align="right">
                                        <a href="javascript:window.print()"  style=" padding:8px 22px; background:#1b4ea2; letter-spacing:1px; text-decoration:None; font-size:16px; font-weight:500; color:#fff;">Print</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td valign="top" style="border-bottom:solid 0.264583333mm #000000; padding-bottom:4px;" align="center">
                                        <img src="<?= \Yii::$app->params['staticHttpPath'] ?>/dist/images/nios-logo-main-2024.png" class="logotop" ></td>
                                </tr>
                            </table>
                            <!--....................-->
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="70%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Basic Details</td>
                                                <td width="30%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Application No: <?= $model->application_no ?></td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="width:49.5%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <td><strong>Category</strong> <span>: <?= CenterRegistration::getCategoryName($model->category); ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Level of school</strong> <span>: <?= CenterRegistration::getLevelOfSchoolName($model->school_level) ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Gender</strong> <span>: <?= CenterRegistration::getGenderName($model->gender) ?> </span></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td style="width:1%"></td>
                                                <td style="width:49.5%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <td><strong>Type</strong> <span>: <?= CenterRegistration::getTypeName($model->special_category) ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Study Medium</strong> <span>: <?= isset($centerMedium['medium_code']) ? \common\models\Medium::getName($centerMedium['medium_code']) : '-' ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>With Science</strong> <span>: <?= empty($model->is_science) ? 'No' : 'Yes' ?></span></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table></td>
                                </tr>
                            </table>
                            <!--....................-->
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Address</td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="width:49.5%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <td><strong>House/Flat No</strong> <span>: <?= $model->address1 ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Country</strong> <span>: <?= $model->countryCode->countryCode->name ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>District</strong> <span>: <?= \common\models\location\District::getName($model->district_code) ?> </span></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td style="width:1%"></td>
                                                <td style="width:49.5%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <td><strong>Village / City / Town</strong> <span>: <?= $model->address2 ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>State/UT</strong> <span>: <?= common\models\location\State::getName($model->state_code) ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Pin Code</strong> <span>: <?= $model->pincode ?></span></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <!--....................-->
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">School Details</td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="width:100%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <td><strong>Name of the School</strong> <span>: <?= $model->name ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Name of the Vice Principal (as coordinator)</strong> <span>: <?= $model->viceprincipal_name ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Email</strong> <span>: <?= \components\Helper::emailMasking( $model->email) ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>STD Code</strong> <span>: <?= $model->std_code ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Name of the Principal (as coordinator)</strong> <span>: <?= $model->principal_name ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Name of the Second signatory (Vice Principal/PGT)</strong> <span>: <?= $model->coordinator_name ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Mobile</strong> <span>: <?= \components\Helper::mask($model->mobile_no, 0, 7) ?></span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Email</strong> <span>: <?= \components\Helper::emailMasking($model->email); ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Phone Number (School)</strong> <span>: <?= \components\Helper::mask($model->phone_no, 0, 7) ?></span></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <!--....................-->
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">No. of students in the school</td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="width:49.5%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <td><strong>Boys (Secondary)</strong> <span>: <?= $model->sec_boys ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Boys (Senior Secondary)</strong> <span>: <?= $model->srsec_boys ?> </span></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td style="width:1%"></td>
                                                <td style="width:49.5%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <td><strong>Girls (Secondary)</strong> <span>: <?= $model->sec_girls ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Girls (Senior Secondary)</strong> <span>: <?= $model->srsec_girls ?></span></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <!--....................-->
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">No. of classrooms in the school</td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="width:49.5%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <td><strong>No. of Classrooms</strong> <span>: <?= $model->classroom ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>No. of Halls</strong> <span>: <?= $model->hall ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>No. of Teachers (PGT)</strong> <span>: <?= $model->pgt_tch ?> </span></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td style="width:1%"></td>
                                                <td style="width:49.5%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <td><strong>No. of Computers</strong> <span>: <?= $model->computers ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Library</strong> <span>: <?= $model->is_library ?></span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>No. of Teachers (TGT)</strong> <span>: <?= $model->tgt_tch ?></span></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <!--....................-->
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Details of Laboratories</td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="width:49.5%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <?php 
                                                            foreach ($centerLab as $key => $lab): 
                                                                if($key%2==0):
                                                        ?>
                                                            <tr>
                                                                <td><strong><?= \common\models\CenterRegistrationLab::getLabName($lab['lab_type']) ?></strong> <span>: <?= empty($lab['is_available']) ? 'No' : 'Yes' ?> </span></td>
                                                            </tr>
                                                        <?php endif; endforeach; ?>
                                                    </table>
                                                </td>
                                                <td style="width:1%"></td>
                                                <td style="width:49.5%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <?php 
                                                            foreach ($centerLab as $key => $lab): 
                                                                if($key%2==0):
                                                        ?>
                                                            <tr>
                                                                <td><strong><?= \common\models\CenterRegistrationLab::getLabName($lab['lab_type']) ?></strong> <span>: <?= empty($lab['is_available']) ? 'No' : 'Yes' ?> </span></td>
                                                            </tr>
                                                        <?php endif; endforeach; ?>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <!--....................-->
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Trust/Society Details</td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="width:100%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <td><strong>Name of Trust/Society</strong> <span>: <?= $model->management_name ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Year of Registration</strong> <span>: <?= $model->registration_year ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Period of Registration</strong> <span>: <?= $model->registration_period ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Address of Trust/Society</strong> <span>: <?= $model->management_address ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Registration No.</strong> <span>: <?= $model->registration_no ?></span></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <!--....................-->
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Affiliation Details</td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="width:100%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <td><strong>Name of the Board with which affiliated</strong> <span>: <?= $model->affiliation_board_code ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Year of Affiliation</strong> <span>: <?= $model->affiliation_year ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Is the affiliation permanent or temporary?</strong> <span>: <?= $model->affiliation_type ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Certificate to be Enclosed</strong> <span>: <?= $model->certificate_enclosed ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Affiliation No</strong> <span>: <?= $model->management_address ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Level up to which Affiliated</strong> <span>: <?= $model->affiliation_level ?></span></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>If the affiliation is temporary, up to what period?</strong> <span>: <?= $model->affiliation_period ?></span></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <!--....................-->
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td style=" border-bottom:solid 0.264583333mm #000000; padding:7px;"><table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="100%" style="background:#e3e4e4; padding:7px; font-size:14px; font-family:Arial, Helvetica, sans-serif; font-weight:bold;">Bank Details</td>
                                            </tr>
                                        </table>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="width:100%">
                                                    <table width="100%" cellpadding="0" cellspacing="0" class="detailTable">
                                                        <tr>
                                                            <?php \ai\models\form\RegistrationForm::decrypt($model->bank_account_holder_name); ?>
                                                            <td><strong>Bank Account Holder Name</strong> <span>: <?= \ai\models\form\RegistrationForm::mask($model->bank_account_holder_name); ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                             <?php \ai\models\form\RegistrationForm::decrypt($model->bank_account_number); ?>
                                                            <td><strong>Bank Account Number</strong> <span>: <?= \ai\models\form\RegistrationForm::mask($model->bank_account_number) ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                             <?php \ai\models\form\RegistrationForm::decrypt($model->bank_name); ?>
                                                            <td><strong>Bank Name</strong> <span>: <?= \ai\models\form\RegistrationForm::mask($model->bank_name) ?> </span></td>
                                                        </tr>
                                                        <tr>
                                                             <?php \ai\models\form\RegistrationForm::decrypt($model->ifsc_code); ?>
                                                            <td><strong>IFSC Code</strong> <span>: <?= \ai\models\form\RegistrationForm::mask($model->ifsc_code) ?> </span></td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <!--....................-->
                            <?php if(!empty($otherFees)) { ?>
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
                                                    <td><strong>Registration Fees</strong> <span>: <?= $otherFees['registrationFees'] . '.00' ?></span></td>
                                                    <td><strong>Online Application Fees</strong> <span>: <?= $otherFees['applicationFees'] ?></span></td>
                                                    <td><strong>Total Fees</strong> <span>: <?= $otherFees['totalFees'] ?></span></td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            <?php } ?>
                            <?php if(!empty($centerTransaction)): ?>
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
                                                    <td><span>Transaction Date</span></td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if (!empty($centerTransaction)) {
                                                        $i = 1;
                                                        ?>
                                                        <?php foreach ($centerTransaction as $key => $value): ?>
                                                            <tr>
                                                                <td><?= $i++; ?></td>
                                                                <td><?= $value['transaction_id']; ?></td>
                                                                <td><?= $value['type']; ?></td>
                                                                <td><?= $value['amount'] ?></td>
                                                                <td><?= $value['payment_mode'] ?></td>
                                                                <td><?= !empty($value['modified_on']) ? date('d-m-Y H:i:s', $value['modified_on']) : '' ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php } ?>
                                            </tbody>
                                            
                                        </table></td>
                                </tr>
                            </table>
                            <?php endif; ?>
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