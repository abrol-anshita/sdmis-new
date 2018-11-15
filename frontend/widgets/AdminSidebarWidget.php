<?php

namespace frontend\widgets;

use Yii;
use yii\base\Widget;
use yii\helpers\Url;
use common\models\Permission;

/**
 * Description of AdminSidebarWidget
 *
 * @author Pawan Kumar
 */
class AdminSidebarWidget extends Widget
{
    private $menu = [];

    public function init()
    {
       
        parent::init();
        
        if (Yii::$app->user->hasAdminRole()) {
            $this->adminMenu();
        }
        else if (Yii::$app->user->hasExamCenterRole()) {
            $this->examCenterMenu();
        }
        else if (Yii::$app->user->hasExaminerRole()) {
            $this->examinerMenu();
        }
        else if (Yii::$app->user->hasVerifierRole()) {
            $this->verifierMenu();
        }
        else if (Yii::$app->user->hasMakerRole()) {
            $this->makerMenu();
        }
        else if (Yii::$app->user->hasAccountantRole()) {
            $this->accountantMenu();
        }
        else if (Yii::$app->user->hasMPDDRole()) {
            $this->mpddMenu();
        }
        else if (Yii::$app->user->hasRegionalCenterRole()) {
            $this->regionalCenterMenu();
        }
        else if (Yii::$app->user->hasOnDemandMakerRole()) {
            $this->onDemandMenu();
        }
        else if (Yii::$app->user->hasOnDemandCheckerRole()) {
            $this->onDemandCheckerMenu();
        }
        else if (Yii::$app->user->hasCSCWalletMisRole()) {
            $this->cscWalletMisMenu();
        }
        else if (Yii::$app->user->hasSubAdminRole()) {
            $this->subAdminMenu();
        }
        else if (Yii::$app->user->hasStudyCenterRole()) {
            $this->studyCenterMenu();
        }elseif (Yii::$app->user->hasNepiaMakerRole()) {
            $this->nepiaMakerMenu();
        }elseif (Yii::$app->user->hasNepiaCheckerRole()) {
            $this->nepiaCheckerMenu();
        }
        elseif (Yii::$app->user->hasPublicExamCenterRole()) {
            $this->publicExamCenterMenu();
        }
    }
    
    public function publicExamCenterMenu()
    {
        $this->menu = [
            'home' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/exam-center']),
                'name' => 'Dashboard'
            ],
            'attendance' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => Url::toRoute(['/admin/exam/attendance']),
                'name' => 'Mark Attendance'
            ],
            'attendance' => [
                'icon' => 'fa fa-window-restore"',
                'url' => 'javascript:void()',
                'name' => 'Attendance Sheet',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/exam/attendance/download']),
                        'name' => 'Download Sheet',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/exam/attendance']),
                        'name' => 'Mark Attendance',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/exam/public-exam-center/attendance']),
                        'name' => 'View Attendance',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/exam/public-exam-center/calendar']),
                        'name' => 'View Calendar',
                    ]
                ]
            ]
        ];
    }

    public function subAdminMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/index']),
                'name' => 'Dashboard'
            ],
        ];

        if (Yii::$app->user->hasModulePermission(Permission::STUDENT)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/student/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/student/paid']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/student/unpaid']),
                        'name' => 'Unpaid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/student/deleted-index']),
                        'name' => 'Deleted Student',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/student/secrecy']),
                        'name' => 'Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/student/attendance']),
                        'name' => 'Attendance',
                    ]
                ]
            ];
        }
        if (Yii::$app->user->hasModulePermission(Permission::STUDY_CENTER)) {
            $this->menu['study-center'] = [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/study-center/index']),
                'name' => 'Study Center'
            ];
        }
        if (Yii::$app->user->hasModulePermission(Permission::REGIONAL_CENTER)) {
            $this->menu['regional'] = [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/regional/index']),
                'name' => 'Regional Center'
            ];
        }
        if (Yii::$app->user->hasModulePermission(Permission::EXISTING_STUDENT)) {
            $this->menu['existing-student'] = [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/existing-student/index']),
                'name' => 'Existing Student'
            ];
        }
        if (Yii::$app->user->hasModulePermission(Permission::EXAM_CENTER)) {
            $this->menu['exam-center'] = [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/exam-center/index']),
                'name' => 'Exam Center'
            ];
        }
        
        $this->menu['report'] = [
            'icon' => 'fa fa-list-alt',
            'url' => 'javascript:void()',
            'name' => 'Report Manager',
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/admin/auth/rc-wise-report']),
                    'name' => 'Regional Center Wise',
                    'target' => '_blank',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/admin/auth/study-center-wise-report']),
                    'name' => 'Study Center Wise',
                    'target' => '_blank',
                ]
            ]
        ];
    }

    public function onDemandCheckerMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/index']),
                'name' => 'Dashboard'
            ],
            'student' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/ondemand/checker']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/ondemand/checker/approved']),
                        'name' => 'Approved',
                    ],
                ]
            ],
        ];
    }
    
    public function nepiaCheckerMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/index']),
                'name' => 'Dashboard'
            ],
            'student' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/nepia/checker']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/nepia/checker/approved']),
                        'name' => 'Approved',
                    ],
                ]
            ],
        ];
    }
    
    public function onDemandMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/index']),
                'name' => 'Dashboard'
            ],
            'student' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/ondemand/maker']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/ondemand/maker/approved']),
                        'name' => 'Approved',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/ondemand/maker/toc']),
                        'name' => 'Export',
                    ],
                ]
            ],
        ];
    }
    
    public function nepiaMakerMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/index']),
                'name' => 'Dashboard'
            ],
            'student' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/nepia/maker']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/nepia/maker/approved']),
                        'name' => 'Approved',
                    ]
                ]
            ],
        ];
    }
    
    public function regionalCenterMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/index']),
                'name' => 'Dashboard'
            ],
            'registraion-dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/registration-dashboard']),
                'name' => 'Stream Wise Counters'
            ],
            'summary' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/modules/regional/index']),
                'name' => 'Summary'
            ]
        ];
    }

    public function examCenterMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/modules/exam-center/index']),
                'name' => 'Dashboard'
            ],
            'summary' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/modules/exam-center/summary']),
                'name' => 'Summary'
            ],
            'attendance' => [
                'icon' => 'fa fa-file-pdf-o',
                'url' => Url::toRoute(['/admin/modules/exam-center/attendance']),
                'name' => 'Attendance (pdf)',
                'target' => '_blank'
            ],
            'attendance-csv' => [
                'icon' => 'fa fa-file-excel-o',
                'url' => Url::toRoute(['/admin/modules/exam-center/csv-attendance']),
                'name' => 'Attendance (csv)'
            ],
            'practical-attendance' => [
                'icon' => 'fa fa-file',
                'url' => Url::toRoute(['/admin/modules/exam-center/practical-attendance']),
                'name' => 'Practical Attendance'
            ],
        ];
    }

    public function examinerMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/modules/examiner/index']),
                'name' => 'Dashboard'
            ],
            'summary' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/modules/examiner/summary']),
                'name' => 'Summary'
            ],
        ];
    }

    public function adminMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/index']),
                'name' => 'Dashboard'
            ],
            'registraion-dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/registration-dashboard']),
                'name' => 'Stream Wise Counters'
            ],
            'student' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/student/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/student/paid']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/student/unpaid']),
                        'name' => 'Unpaid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/existing-student/index']),
                        'name' => 'Existing Student'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/student/deleted-index']),
                        'name' => 'Deleted Student',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/student/secrecy']),
                        'name' => 'Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/student/all-activity']),
                        'name' => 'Student Activity',
                    ]
                ]
            ],
            'public-exam' => [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'Public Exam',
                'children' => [
                    [
                        'icon' => 'fa fa-download',
                        'url' => Url::toRoute(['/admin/exam/attendance/download-attendance']),
                        'name' => 'Download Sheet'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/student/attendance']),
                        'name' => 'View Attendance',
                    ]
                ]
            ],
            'regional' => [
                'icon' => 'fa fa-ravelry',
                'url' => Url::toRoute(['/admin/regional/index']),
                'name' => 'Regional Center'
            ],
            'study-center' => [
                'icon' => 'fa fa-snowflake-o',
                'url' => Url::toRoute(['/admin/study-center/index']),
                'name' => 'Study Center'
            ],
            'examcenter' => [
                'icon' => 'fa fa-server',
                'url' => Url::toRoute(['/admin/exam-center/index']),
                'name' => 'Exam Center'
            ],
            'exam-seats' => [
                'icon' => 'fa fa-server',
                'url' => Url::toRoute(['/admin/exam-center/exam-seats']),
                'name' => 'Exam Seats'
            ],
            'transaction' => [
                'icon' => 'fa fa-money',
                'url' => Url::toRoute(['/admin/transaction/index']),
                'name' => 'Transaction Status'
            ],
            'user' => [
                'icon' => 'fa fa-user-plus',
                'url' => 'javascript:void(0);',
                'name' => 'User Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-recycle',
                        'url' => Url::toRoute(['/admin/user/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa fa-key',
                        'url' => Url::toRoute(['/admin/role']),
                        'name' => 'User Groups'
                    ]
                ]
            ],
            'location' => [
                'icon' => 'fa fa-location-arrow',
                'url' => 'javascript:void()',
                'name' => 'Location Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/location/country']),
                        'name' => 'Country',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/location/state']),
                        'name' => 'State',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/location/district']),
                        'name' => 'District',
                    ],
                ]
            ],
            'eservice' => [
                'icon' => 'fa fa-universal-access',
                'url' => Url::toRoute(['/admin/eservice/index']),
                'name' => 'E-Service'
            ],
            
            'student-eservice' => [
                'icon' => 'fa fa-universal-access',
                'url' => Url::toRoute(['/admin/student-eservice/index']),
                'name' => 'Student E-Services'
            ],
            'master' => [
                'icon' => 'fa fa-server',
                'url' => 'javascript:void()',
                'name' => 'Masters',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/course']),
                        'name' => 'Course'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/course-group']),
                        'name' => 'Course Group'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/subject']),
                        'name' => 'Subject'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/course-group-subject']),
                        'name' => 'Course Group Subject'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/course-medium']),
                        'name' => 'Course Medium'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/board']),
                        'name' => 'Board'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/medium']),
                        'name' => 'Medium'
                    ]
                ]
            ],
            'setup' => [
                'icon' => 'fa fa-cogs',
                'url' => 'javascript:void()',
                'name' => 'Setup',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/academic-year']),
                        'name' => 'Academic Year'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/stream']),
                        'name' => 'Stream'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/block']),
                        'name' => 'Block'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/block-date']),
                        'name' => 'Block Date'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/list-type']),
                        'name' => 'List Type'
                    ]
                ]
            ],
            'template' => [
                'icon' => 'fa fa-cogs',
                'url' => 'javascript:void()',
                'name' => 'Template',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/template/email/index']),
                        'name' => 'Email'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/template/sms/index']),
                        'name' => 'Sms'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/template/reason-message/index']),
                        'name' => 'Document'
                    ]
                ]
            ],
            'report' => [
                'icon' => 'fa fa-list-alt',
                'url' => 'javascript:void()',
                'name' => 'Report Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/auth/rc-wise-report']),
                        'name' => 'Regional Center Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/auth/study-center-wise-report']),
                        'name' => 'Study Center Wise',
                        'target' => '_blank',
                    ]
                ]
            ]
        ];
    }

    private function accountantMenu()
    {
        return $this->menu = [
             'home' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/index']),
                'name' => 'Dashboard'
            ],
            'student' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/modules/accountant/index']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/modules/accountant/unpaid']),
                        'name' => 'Unpaid',
                    ],
                ]
            ],
            'transaction' => [
                'icon' => 'fa fa-money',
                'url' => Url::toRoute(['/admin/transaction/index']),
                'name' => 'Transaction Status'
            ],
            
        ];
    }

    private function mpddMenu()
    {
        return $this->menu = [
            'studymaterial' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/modules/mpdd/index']),
                'name' => 'Study Material Dispatch'
            ],
        ];
    }
    
    private function makerMenu()
    {
        return $this->menu = [
             'home' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/index']),
                'name' => 'Dashboard'
            ],
            'student' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/modules/maker']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/modules/maker/approved']),
                        'name' => 'Approved',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/modules/maker/admission-export']),
                        'name' => 'Export',
                    ],
                   
                ]
            ],
            'public-exam' => [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'Public Exam',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/modules/maker/attendance']),
                        'name' => 'View Attendance',
                    ]
                ]
            ],
        ];
    }

    private function verifierMenu()
    {
        return $this->menu = [
            'home' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/index']),
                'name' => 'Dashboard'
            ],
            'student' => [
                'icon' => 'fa fa-location-arrow',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/modules/verifier']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/modules/verifier/approved']),
                        'name' => 'Approved',
                    ],
                   
                ]
            ],
        ];
    }

    private function cscWalletMisMenu()
    {
        return $this->menu = [
            'studymaterial' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/modules/csc-wallet/index']),
                'name' => 'MIS CSC Wallet'
            ],
        ];
    }
    
    public function studyCenterMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => Url::toRoute(['/admin/home/index']),
                'name' => 'Dashboard'
            ],
            'student' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/admin/modules/study-center/approved']),
                        'name' => 'Approved',
                    ],
                ]
            ],
        ];
    }

    public function run()
    {
        return $this->render('sidebar', [
                    'menu' => $this->menu
        ]);
    }

}
