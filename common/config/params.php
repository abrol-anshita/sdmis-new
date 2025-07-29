<?php
$domain = (isset($_SERVER) && isset($_SERVER['HTTP_HOST'])) ? $_SERVER['HTTP_HOST'] : '';
$isHttps = (isset($_SERVER) && ((isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') || (isset($_SERVER['HTTPS']) && !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on'))) ? TRUE : FALSE;
if (!$isHttps && isset($_SERVER) && isset($_SERVER['HTTP_CF_VISITOR']) && strpos($_SERVER['HTTP_CF_VISITOR'], 'https') !== false ) { 
    $isHttps = TRUE;
} 

$httpProtocol = ($isHttps) ? 'https' : 'http';

return [
    'adminEmail' => ' cm@nios.ac.in',
    'supportEmail' => 'support@example.com',
    'user.passwordResetTokenExpire' => 3600,
    'applicationEnv' => isset($_SERVER['APPLICATION_ENV']) ? $_SERVER['APPLICATION_ENV'] : 'PROD',
    //Upload Settings
    'upload.ai.dir' => dirname(__FILE__) . '/../../ai/web/uploads',
    'upload.dir' => dirname(__FILE__) . '/../../frontend/web/uploads',
    'upload.dir.back' => dirname(__FILE__) . '/../../backend/web/uploads',
    'upload.dir.tempFolderName' => 'temp',
    'upload.dir.paperFolderName' => 'paper',
    'upload.baseHttpPath' => $httpProtocol.'://' . $domain . '/uploads',
    'upload.baseHttpPath.relative' => '/uploads',
    'upload.deletelocalfile.afterUploadToS3' => true,
    'upload.uploadToS3' => true, 
    'staticHttpPath' => $httpProtocol.'://'.$domain.'/static',
    'newStaticHttpPath' => $httpProtocol.'://'.$domain.'/new-static',
    'rootHttpPath' => $httpProtocol.'://'.$domain,
    'adminDomain' => $httpProtocol.'://sdmisadmin.nios.ac.in',
    'domain' => $httpProtocol.'://sdmis.nios.ac.in',
    'aiDomain' => $httpProtocol.'://eaccr.nios.ac.in',
    'examDomain' => $httpProtocol.'://examsadmin.nios.ac.in',
    'examPortalDomain' => $httpProtocol.'://exams.nios.ac.in',
    'apiDomain' => $httpProtocol.'://sdmisapi.nios.ac.in',
    'httpProtocol' => 'https',
    'brand' => 'National Institute of Open Schooling',
    
    // Sending email from name and support mail
    'email.fromName' => 'NIOS TEAM',
    'email.fromEmail' => 'admin@nios.ac.in',
    
    'applicationEnv' => 'PROD',

    'cacheBustingTimestamp' => '2024043051', 

    'master.password' => 'ispl@nios!@12',
    
    'paginationLimit' => 100,
    'paginationLimitStudent' => 20,
    
    'enabled.email.api' => 'awsSes', //sendGrid
    'aws.url.validity.minutes' => 10,
    
    'paper.downloading.time' => '13:00',
    'hq.paper.downloading.time' => '11:00',
    'other.paper.downloading.time' => '13:00',
    'ondemand.confirm.date.allow' => '10:00',

    'student.default.photo' => $httpProtocol.'://'.$domain.'/static/dist/pdf/images/student-img-blank.jpg',
    'student.default.signature' => $httpProtocol.'://'.$domain.'/static/dist/pdf/images/signature-blank.jpg',
    
    'existing_learner.s3.uri' => 'https://nios-ex-students.s3.ap-south-1.amazonaws.com/existing-students/',
    'existing_learner.bucket' => 'nios-ex-students',
    'existing_learner.s3.sec_photo' => 'NIOS10PH',
    'existing_learner.s3.sr_sec_photo' => 'NIOS12PH',
    'amazons3.bucket.datesheet.dir' => 'nios-datesheet',
     
    'payment.gateway.env' => 'dev',
    'icici.enabled.payment.gateway' => 'dev',
    'payu.enabled.payment.gateway' => 'dev',
    
    'template' => [
        'keywords' => [
            '{{username}}', '{{date}}', '{{age}}', '{{password}}', '{{firstname}}', '{{lastname}}'
        ]
    ],
    
    'otp.enabled.api' => 'sendGrid.apiKey1',
    'user.passwordResetTokenExpire' => 3600,
    'student_fields' => [
        'stream_code' => 'Stream Code',
        'block_code' => 'Block Code',
        'course_code' => 'Course Code',
        'regional_code' => 'Regional Code',
        'study_center_id' => 'Study Center',
        'reference_no' => 'Reference No',
        'enrollment_no' => 'Enrollment No',
        'application_status' => 'Application Status',
        'pay_status' => 'Pay Status',
        'name' => 'Name',
        'father_name' => 'Father Name',
        'mother_name' => 'Mother Name',
        'guardian_name' => 'Guardian Name',
        'date_of_birth' => 'Date of Birth',
        'gender' => 'Gender',
        'social_class_id' => 'Social Class',
        'mobile_no' => 'Mobile No',
        'email' => 'Email',
        'aadhaar_number' => 'Aadhaar No',
        'disability_id' => 'Disability',
        'medium_code' => 'Medium Code',
        'subjects' => 'Subjects',
        'house_number' => 'House No',
        'street' => 'Street',
        'village' =>'Village',
        'country_code' => 'Country Code',
        'state_code' => 'State Code',
        'district_code' => 'District Code',
        'std_code' => 'STD Code',
        'telephone' => 'Telephone',
        'pincode' => 'Pincode',
        'cros_house_number' => 'Corresponding House No',
        'cros_street' => 'Corresponding Street',
        'cros_village' => 'Corresponding Village',
        'cros_country_code' => 'Corresponding Country',
        'cros_state_code' => 'Corresponding State Code',
        'cros_district_code' => 'Corresponding District Code',
        'cros_std_code' => 'Corresponding STD Code',
        'cros_telephone' => 'Corresponding Telephone',
        'cros_pincode' => 'Corresponding Pincode',
        'is_exserviceman' => 'Ex Serviceman',
        'disadvantage_group_id' => 'Disadvantage Group',
        'orphan_id' => 'Orphan',
        'mother_tongue_id' => 'Mother Tongue',
        'nationality_id' => 'Nationality',
        'religion_id' => 'Religion',
        'previous_qualification_id' => 'Previous Qualification',
        'father_educational_qualification_id' => 'Father Qualification',
        'mother_educational_qualification_id' => 'Mother Qualification',
        'residence_place_id' => 'Residence Place',
        'geographical_area_id' => 'Geographical Area',
        'employment_id' => 'Employment',
        'extra_curricular_id' => 'Extra Curricular',
        'annual_family_income_id' => 'Annual Family Income',
        'economically_backward_class_id' => 'Economically Backward',
        'previous_board' => 'Previous Board',
        'previous_year_of_passing' => 'Previous Passing Year',
        'previous_roll_number' => 'Previous Roll No',
        'x_passing_year' => 'X Passing Year',
        'x_roll_number' => 'X Roll No',
        'x_board' => 'X Board',
        'existing_learner' => 'Existing Learner',
        'identity_type' => 'Identity Type',
        'identity_no' => 'Identity No',
        'is_nepia' => 'Is Nepia',
        'is_army_ward' => 'Is Army Ward',       
    ],
    'existing.learner.exam.date' => "+1 days",
    'nonexisting.learner.exam.date' => "+2 days",
    'hashKey' => "27kozQaXwGuNJ35t",
    'hashKeySSO' => "FYmwNX71B4Gz45df",
    'enableGlobalCaching' => TRUE,

    //keys for google re-captcha v3
    'siteKey' => "6Lc07T4iAAAAADsnW1ZXbEz0GUissRcasTnSS4Nj",
    'secretKey' => "6Lc07T4iAAAAAAGh-6l1JaFPu1y1erQ4VHTnpJX1",
    
    //8 Hours in seconds
    'exam.center.login.time' => 28800,
    'examYear' => 2019,
    'public.exam' => [
        'qrCode' => [
            'startTime' => '13:00', //13:00
            'endTime' => '19:00'
        ],
        'startTime' => [
            '12Format' => '2:00 PM', //3:00 PM
            '24Format' => '14:00'   //15:00
        ],
        'endTime' => [
            '12Format' => '6:45 PM',
            '24Format' => '18:45'
        ],
    ],
    'apiAuthToken' => 'YgTZdmIXJWuDU22utPNMxm68yhHyuHla',
    'bleapAuthToken' => '8GMJyVgK8E4jUdWehSa5p3wXbAZ6B61n',
    'secondary.dob' => '31-07-2006',
    'sr.secondary.dob' => '31-07-2005',
    'block2.secondary.dob' => '31-01-2007',
    'block2.sr.secondary.dob' => '31-01-2006',
    'practical.attendance.url' => "https://examsapi.nios.ac.in/v1/student/get-attendance",
    'update.examai.password' => "https://examsapi.nios.ac.in/v1/user/update-password",
    'exam.centre.details' => "https://examsapi.nios.ac.in/v1/exam-center/get-name",
    'public.exam.label' => 'Oct/Nov 2025',
    'public.exam.hallticketlabel' => 'April-May 2025',
    'public.exam.year' => '2023',
    'public.exam.block' => '12',
    'hall.ticket.theory' => true,
    'hall.ticket.practical' => true,
    'mime.type' => 'image/jpeg, image/png, image/x-png,image/gif, image/webp, image/tiff, image/svg+xml, application/pdf, application/octet-stream',
    'currencyApi' => 'https://api.exchangeratesapi.io/latest?base=USD',
    'currencyApiNew' => 'https://free.currconv.com/api/v7/convert?q=USD_INR&compact=ultra&apiKey=7e4d06d28143165018d0',
    'exchangeRate'=> 83,
    // 'easygo_call_api' => [
    //     'gentoken_url' => 'https://client.easygoivr.com/masterapi/gentoken',
    //     'login_url' => 'https://client.easygoivr.com/easygoapi/request/dial',
    //     'userid' => 'mr.nbhatia@gmail.com',
    //     'access_token' => '67a5e8dbf1a3358eb0609dd7a0bdd6ab',
    //     'unique_id' => '1602669780.149'
    // ],
    'edmingle.redirectUrl' => 'niosopen.edmingle.com',
    'edmingle' => [
        'redirectUrl' => 'niosopen.edmingle.com',
        'apiUrl' => 'https://niosopen-api.edmingle.com/nuSource/api/v1/',
        'institutionId' => 3524,
        'organizationId' => 4355,
        'srSecodaryPackageId' => 22684,
        'secodaryPackageId' => 22687,
        'vocationalPackageId' => 22688,
        'adminUsername' => 'mr.nbhatia@gmail.com',
        'adminPswd' => 'Admin@2201',
    ],
    'c2c_call_api' => [
        'url' => 'http://103.73.188.150/C2CAPI/webresources/Click2CallPost',
        'sourcetype' => '0',
        'customivr' => true,
        'credittype' => '2',
        'filetype' => '2',
        'ukey' =>'5i3vlyijTdhp642UCWKYMfHsA',
        'serviceno' => '7316171826',
        'ivrtemplateid' => '11',
        'agentretryatmpt' => 0,
        'retryduration' => 2,
        'custretryatmpt' => 0,
        'custcli' => '7316171826',
        'isrefno' => true,
    ],
    "payu" => [
        'url' => 'https://secure.payu.in/_payment',        
        'BLEAP' => [
            'merchantKey' => '9umek189',
            'merchantSalt' => 'V8WRWMMQTK',
            'parentMerchantId' => '7459740',
            'childMerchantId' => '7460477',
            'parentSplitPercent' => .75,
            'childSplitPercent' => .25,
            'transactionFee' => 50,
        ]
    ],
    "ccavenue" => [
        'url' => 'https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction',
        'apiDetailsUrl' => 'https://apitest.ccavenue.com/apis/servlet/DoWebTrans',
        'merchantId' => 3941811,
        'workingKey' => '1D4EBFC380B43F5362580CA5D51E03A2',
        'accessCode' => 'AVIJ31LK95AW64JIWA'
    ],
    'awardEntryAgniveer' => [
        'entry' => [
            'startDate' => '2025-06-26',
            'endDate' => '2025-07-27',
        ],
    ],
    'nilp-ullas' => [
        'apiUrl' => 'https://ullas.education.gov.in/nilpapi/api/v1/nios/ack',
        'XAuthorizationToken' => 'MOW1fHHRwyEi-RRRB88FYtxZw_6Swex6'
    ]
];
