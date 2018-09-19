<?php

$domain = (isset($_SERVER) && isset($_SERVER['HTTP_HOST'])) ? $_SERVER['HTTP_HOST'] : '';
return [
    'adminEmail' => ' cm@nios.ac.in',
    'supportEmail' => 'support@example.com',
    'user.passwordResetTokenExpire' => 3600,
    'applicationEnv' => isset($_SERVER['APPLICATION_ENV']) ? $_SERVER['APPLICATION_ENV'] : 'PROD',
    //Upload Settings
    'upload.dir' => dirname(__FILE__) . '/../../frontend/web/uploads',
    'upload.dir.tempFolderName' => 'temp',
    'upload.dir.paperFolderName' => 'paper',
    'upload.baseHttpPath' => 'http://' . $domain . '/uploads',
    'upload.baseHttpPath.relative' => '/uploads',
    'upload.deletelocalfile.afterUploadToS3' => true,
    'upload.uploadToS3' => FALSE,
    
    // Sending email from name and support email
    'email.fromName' => 'NIOS TEAM',
    'email.fromEmail' => 'admin@nios.ac.in',
    
    'applicationEnv' => 'PROD',
    'cacheBustingTimestamp' => '15321478064119',
    'master.password' => 'ispl@nios!20!*!',
    
    'paginationLimit' => 50,
    
    'amazons3.key' => 'AKIAIXM4YCPKQI23TCWA',//'AKIAJZL7HJBJ7AD24HYDDQ',
    'amazons3.secret' => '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',//'qG8MUZt9g3qbjNM0w0DDF5Jbc1gTQXeuryCHIqD5a2',
    'amazons3.bucket' => 'nios-vocational', //'redox-uat',
    'amazons3.region' => 'ap-south-1',

    'amazons3.sqs.key' => 'AKIAI5FI6G2CGWMA2YVA ',
    'amazons3.sqs.secret' => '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',
    'amazons3.sqs.region' => 'ap-south-1',
    'amazons3.sqs.url' => 'https://sqs.ap-south-1.amazonaws.com/517800542635/nios-production',
    
    'paper.downloading.time' => '10:00',
    'ondemand.confirm.date.allow' => '10:00',

    'student.default.photo' => 'http://'.$domain.'/static/dist/pdf/images/student-img-blank.jpg',
    'student.default.signature' => 'http://'.$domain.'/static/dist/pdf/images/signature-blank.jpg',
    
    'existing_learner.s3.uri' => 'https://s3.ap-south-1.amazonaws.com/nios-existing-students/',
    'existing_learner.s3.sec_photo' => 'nios-10ph',
    'existing_learner.s3.sr_sec_photo' => 'nios-12ph',
     
    'payu' => [
//        'dev' => [
//            'url' => 'https://test.payu.in/_payment',
//            'surl' => 'http://'.$domain.'/payment/payu-success',
//            'furl' => 'http://'.$domain.'/payment/payu-failed',
//            'surlShortFee' => 'http://'.$domain.'/payment/payu-short-fee-success',
//            'furlShortFee' => 'http://'.$domain.'/payment/payu-short-fee-failed',
//            'surlReAppearFee' => 'http://'.$domain.'/payment/payu-reappear-fee-success',
//            'furlReAppearFee' => 'http://'.$domain.'/payment/payu-reappear-fee-failed',
//            'merchantID' => 4991634,
//            'UBI' => [
//                'merchantKey' => 'gtKFFx',
//                'merchantSalt' => 'eCwWELxi'
//            ],
//            'IDBI' => [
//                'merchantKey' => 'gtKFFx',
//                'merchantSalt' => 'eCwWELxi'
//            ],
//            'HDFC' => [
//                'merchantKey' => 'IewMtu',
//                'merchantSalt' => 'yJ8OC2bS'
//            ]           
//        ],
//        'prod' => [
            'url' => 'https://secure.payu.in/_payment',
            'surlShortFee' => 'http://'.$domain.'/payment/payu-short-fee-success',
            'furlShortFee' => 'http://'.$domain.'/payment/payu-short-fee-failed',
            'surlReAppearFee' => 'http://'.$domain.'/payment/payu-reappear-fee-success',
            'furlReAppearFee' => 'http://'.$domain.'/payment/payu-reappear-fee-failed',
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
            ]
//        ]
    ],
    'icici' => [
        'url' => 'https://eazypay.icicibank.com/EazyPG',
        'merchantKey' => '166859',
        'submerchantKey' => '1234',
        'paymentMode' => '9',
        'defaultStatus' => '2',
        'returnPath' => $domain.'/payment/icici-response',
        'dev' => [
            'aesKey' => '1234567891234567'
        ],
        'prod' => [
            'aesKey' => '1615802168501001'
        ]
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
        'reference_no' => 'Reference No',
        'stream_code' => 'Stream Code',
        'course_code' => 'Course Code',
        'regional_code' => 'Regional Code',
        'study_center_id' => 'Study Center',
        'name' => 'Name',
        'father_name' => 'Father Name',
        'mother_name' => 'Mother Name',
        'guardian_name' => 'Guardian Name',
        'date_of_birth' => 'Date of Birth',
        'gender' => 'Gender',
        'mobile_no' => 'Mobile No',
        'email' => 'Email',
        'aadhaar_number' => 'Aadhaar No',
        'house_number' => 'House No',
        'street' => 'Street',
        'village' =>'Village',
        'country_code' => 'Country Code',
        'state_code' => 'State Code',
        'district_code' => 'District Code',
        'medium_code' => 'Medium Code',
        'std_code' => 'STD Code',
        'telephone' => 'Telephone',
        'pincode' => 'Pincode',
        'cros_house_number' => 'Corresponding House No',
        'cros_village' => 'Corresponding Village',
        'cros_country_code' => 'Corresponding Country',
        'cros_state_code' => 'Corresponding State Code',
        'cros_district_code' => 'Corresponding District Code',
        'cros_std_code' => 'Corresponding STD Code',
        'cros_telephone' => 'Corresponding Telephone',
        'cros_pincode' => 'Corresponding Pincode',
        'social_class_id' => 'Social Class',
        'is_exserviceman' => 'Ex Serviceman',
        'disability_id' => 'Disability',
        'disadvantage_group_id' => 'Disadvantage Group',
        'orphan_id' => 'Orphan',
        'mother_tongue_id' => 'Mother Tongue',
        'nationality_id' => 'Nationality',
        'religion_id' => 'Reeligion',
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
        'application_status' => 'Application Status',
        'pay_status' => 'Pay Status',
        'enrollment_no' => 'Enrollment No',
        'existing_learner' => 'Existing Learner',
        'identity_type' => 'Identity Type',
        'identity_no' => 'Identity No',
        'is_nepia' => 'Is Nepia',
        'is_army_ward' => 'Is Army Ward',
        'subjects' => 'Subjects'
        
    ],
    'existing.learner.exam.date' => "+1 days",
    'nonexisting.learner.exam.date' => "+6 days",
    'hashKey' => "eqwewq4234sdvsdffdsfdsfdsf",
];
