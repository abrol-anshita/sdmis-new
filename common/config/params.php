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
    'httpProtocol' => 'https',
    'brand' => 'National Institute of Open Schooling',
    
    // Sending email from name and support mail
    'email.fromName' => 'NIOS TEAM',
    'email.fromEmail' => 'admin@nios.ac.in',
    
    'applicationEnv' => 'PROD',
    'cacheBustingTimestamp' => '2019122834',
    'master.password' => 'ispl@nios!@12',
    
    'paginationLimit' => 100,
    
    'amazons3.key' => 'AKIAYRB2UWTK5UJ25VVN', 
    'amazons3.secret' => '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',
    'amazons3.bucket' => 'sdmis',
    'amazons3.region' => 'ap-south-1',
    'enabled.email.api' => 'awsSes', //sendGrid
    'aws.url.validity.minutes' => 10,
    
    'asg.amazons3.key' => 'AKIAXRD2RIGV74N2APF6', 
    'asg.amazons3.secret' => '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',
    'asg.amazons3.bucket' => 'nios-asg',

    'amazons3.sqs.key' => 'AKIAI5FI6G2CGWMA2YVA ',
    'amazons3.sqs.secret' => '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',
    'amazons3.sqs.region' => 'ap-south-1',
 //   'amazons3.sqs.url' => 'https://sqs.ap-south-1.amazonaws.com/517800542635/nios-production',
    'amazons3.sqs.url' => 'https://sqs.ap-south-1.amazonaws.com/586386027733/sdmis-production',
    
    'paper.downloading.time' => '10:00',
    'ondemand.confirm.date.allow' => '10:00',

    'student.default.photo' => $httpProtocol.'://'.$domain.'/static/dist/pdf/images/student-img-blank.jpg',
    'student.default.signature' => $httpProtocol.'://'.$domain.'/static/dist/pdf/images/signature-blank.jpg',
    
    'existing_learner.s3.uri' => 'https://nios-ex-students.s3.ap-south-1.amazonaws.com/existing-students/',
    'existing_learner.bucket' => 'nios-ex-students',
    'existing_learner.s3.sec_photo' => 'NIOS10PH',
    'existing_learner.s3.sr_sec_photo' => 'NIOS12PH',
     
    'payu' => [
        'url' => 'https://secure.payu.in/_payment',
        'surlShortFee' => $httpProtocol.'://' . $domain . '/payment/payu-short-fee-success',
        'furlShortFee' => $httpProtocol.'://' . $domain . '/payment/payu-short-fee-failed',
        'surlReAppearFee' => $httpProtocol.'://' . $domain . '/payment/payu-reappear-fee-success',
        'furlReAppearFee' => $httpProtocol.'://' . $domain . '/payment/payu-reappear-fee-failed',
        'merchantID' => 4991634,
        'UBI' => [
            'merchantKey' => 'J8nizU',
            'merchantSalt' => 'jZx9FYGq'
        ],
        'IDBI' => [
            'merchantKey' => 'JZ7wme',
            'merchantSalt' => 'tbjgYrVZ'
        ],
        'HDFC' => [
            'merchantKey' => 'IewMtu',
            'merchantSalt' => 'yJ8OC2bS'
        ],
        'IHDFC' => [
            'merchantKey' => 'QsA1dS',
            'merchantSalt' => 'Iy9nLMbe'
        ]
    ],
    'icici' => [
        'url' => 'https://eazypay.icicibank.com/EazyPG',
        'merchantKey' => '242198',
        'submerchantKey' => '1234',
        'paymentMode' => '9',
        'defaultStatus' => '2',
        'returnPath' => $httpProtocol.'://' .$domain.'/payment/icici/response',
        'dev' => [
            'aesKey' => '1234567891234567'
        ],
        'prod' => [
            'aesKey' => '2415800721901001'
        ]
    ],
    'csc.wallet' => [
        'clientId' => 'e3aa5a67-ba10-4e6e-a821-501b3f4826d1', //'fc65ca98-b68c-487d-b41b-90d03045a022',
        'clientSecret' => '3HNRlCO7PUkE', //'TQgeYU7swIJc', //'OWSFMwmCh9zK',
        'clientToken' => 'HOqX8D3hOkvtSy6B', //'rYIV5F66JixnogTf', //'kkMlW8miPcvK3qSQ',
        'responseType' => 'code',
        'productId' => '9920326969',
        'productIdExam' => '9920366142',
        'redirectUrl' => $httpProtocol.'://' .$domain.'/payment/csc/connect-response', // /payment/csc-connect-response
        'surlFee' => $httpProtocol.'://' .$domain.'/payment/csc/success',       // /payment/csc-wallet-success
        'furlFee' => $httpProtocol.'://' .$domain.'/payment/csc/failed'         // /payment/csc-wallet-failed
    ],
    
    'payment.gateway.env' => 'dev',
    'icici.enabled.payment.gateway' => 'dev',
    'payu.enabled.payment.gateway' => 'dev',
    
    'template' => [
        'keywords' => [
            '{{username}}', '{{date}}', '{{age}}', '{{password}}', '{{firstname}}', '{{lastname}}'
        ]
    ],
   
    'sendGrid.apiKey1' => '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',
    'sendGrid.apiKey2' => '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',
    'sendGrid.apiKeyNIOS' => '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',
   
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
    'nonexisting.learner.exam.date' => "+6 days",
    'hashKey' => "27kozQaXwGuNJ35t",
    'enableGlobalCaching' => TRUE,
    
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
            '12Format' => '6:00 PM',
            '24Format' => '18:00'
        ],
    ],
    'apiAuthToken' => 'YgTZdmIXJWuDU22utPNMxm68yhHyuHla',
    'secondary.dob' => '31-07-2006',
    'sr.secondary.dob' => '31-07-2005',
    'block2.secondary.dob' => '31-01-2007',
    'block2.sr.secondary.dob' => '31-01-2006',
    'practical.attendance.url' => "https://examsapi.nios.ac.in/v1/student/get-attendance",
    'update.examai.password' => "https://examsapi.nios.ac.in/v1/user/update-password",
    'exam.centre.details' => "https://examsapi.nios.ac.in/v1/exam-center/get-name",
    'public.exam.label' => 'March/April 2020',
    'public.exam.year' => '2020',
    'public.exam.block' => '11'
];
