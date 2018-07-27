<?php

namespace frontend\widgets;

use Yii;
use yii\base\Widget;
use yii\helpers\Url;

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
        else if (Yii::$app->user->hasOnDemandRole()) {
            $this->onDemandMenu();
        }
        else if (Yii::$app->user->hasOnDemandCheckerRole()) {
            $this->onDemandCheckerMenu();
        }
    }
    
    public function onDemandCheckerMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => '/admin/home/index',
                'name' => 'Dashboard'
            ],
            'summary' => [
                'icon' => 'fa fa-tachometer',
                'url' => '/admin/ondemand/checker/index',
                'name' => 'Student Summary'
            ]
        ];
    }
    
    public function onDemandMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => '/admin/home/index',
                'name' => 'Dashboard'
            ],
            'summary' => [
                'icon' => 'fa fa-tachometer',
                'url' => '/admin/modules/on-demand/index',
                'name' => 'Student Summary'
            ]
        ];
    }
    
    public function regionalCenterMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => '/admin/home/index',
                'name' => 'Dashboard'
            ],
            'summary' => [
                'icon' => 'fa fa-tachometer',
                'url' => '/admin/modules/regional/index',
                'name' => 'Summary'
            ]
        ];
    }

    
    
    public function examCenterMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => '/admin/modules/exam-center/index',
                'name' => 'Dashboard'
            ],
            'summary' => [
                'icon' => 'fa fa-tachometer',
                'url' => '/admin/modules/exam-center/summary',
                'name' => 'Summary'
            ],
            'attendance' => [
                'icon' => 'fa fa-file',
                'url' => '/admin/modules/exam-center/attendance',
                'name' => 'Attendance'
            ],
            'practical-attendance' => [
                'icon' => 'fa fa-file',
                'url' => '/admin/modules/exam-center/practical-attendance',
                'name' => 'Practical Attendance'
            ],
        ];
    }

    public function examinerMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => '/admin/modules/examiner/index',
                'name' => 'Dashboard'
            ],
            'summary' => [
                'icon' => 'fa fa-tachometer',
                'url' => '/admin/modules/examiner/summary',
                'name' => 'Summary'
            ],
        ];
    }

    public function adminMenu()
    {
        $this->menu = [

            'dashboard' => [
                'icon' => 'fa fa-tachometer',
                'url' => '/admin/home/index',
                'name' => 'Dashboard'
            ],
            'registration' => [
                'icon' => 'fa fa-users',
                'url' => '',
                'name' => 'Students',
                'children' => [
                    [
                        'icon' => 'fa fa-recycle',
                        'url' => Url::toRoute(['student/dashboard']),
                        'name' => 'Dashboard',
                    ],
                    [
                        'icon' => 'fa fa fa-key',
                        'url' => Url::toRoute(['student/index']),
                        'name' => 'Paid Summary'
                    ],
                    [
                        'icon' => 'fa fa fa-key',
                        'url' => Url::toRoute(['student/index']),
                        'name' => 'Unpaid Summary'
                    ]
                ]
            ],
            'regional' => [
                'icon' => 'fa fa-users',
                'url' => '/admin/regional/index',
                'name' => 'Regional Center'
            ],
            'examcenter' => [
                'icon' => 'fa fa-users',
                'url' => '/admin/exam-center/index',
                'name' => 'Exam Center'
            ],
            'user' => [
                'icon' => 'fa fa-users',
                'url' => '',
                'name' => 'Users',
                'children' => [
                    [
                        'icon' => 'fa fa-recycle',
                        'url' => '/admin/user/index',
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa fa-key',
                        'url' => '/admin/role',
                        'name' => 'User Groups'
                    ]
                ]
            ],
            'location' => [
                'icon' => 'fa fa-location-arrow',
                'url' => 'javascript:void()',
                'name' => 'Location',
                'children' => [
                    [
                        'icon' => 'fa fa-map',
                        'url' => '/admin/location/country',
                        'name' => 'Country',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/location/state',
                        'name' => 'State',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/location/district',
                        'name' => 'District',
                    ],
                ]
            ],
            'master' => [
                'icon' => 'fa fa-server',
                'url' => 'javascript:void()',
                'name' => 'Masters',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/course',
                        'name' => 'Course'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/course-group',
                        'name' => 'Course Group'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/subject',
                        'name' => 'Subject'
                    ],
//                    [
//                        'icon' => 'fa fa-angle-double-right',
//                        'url' => '/admin/course-group-subject',
//                        'name' => 'Course Group Subject'
//                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/course-medium',
                        'name' => 'Course Medium'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/board',
                        'name' => 'Board'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/medium',
                        'name' => 'Medium'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/fees',
                        'name' => 'Fees'
                    ],
                ]
            ],
            'setup' => [
                'icon' => 'fa fa-cogs',
                'url' => 'javascript:void()',
                'name' => 'Setup',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/academic-year',
                        'name' => 'Academic Year'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/stream',
                        'name' => 'Stream'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/block',
                        'name' => 'Block'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/block-date',
                        'name' => 'Block Date'
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => '/admin/list-type',
                        'name' => 'List Type'
                    ],
                ]
            ]
        ];
    }
    
    private function accountantMenu()
    {
        return $this->menu = [
            'student' => [
                'icon' => 'fa fa-users',
                'url' => '',
                'name' => 'Students',
                'children' => [
                    [
                        'icon' => 'fa fa fa-key',
                        'url' => Url::toRoute(['/admin/modules/accountant/index', 'type' => \common\models\Student::TYPE_PAID]),
                        'name' => 'Paid Summary'
                    ],
                    [
                        'icon' => 'fa fa fa-key',
                        'url' => Url::toRoute(['/admin/modules/accountant/index', 'type' => \common\models\Student::TYPE_UNPAID]),
                        'name' => 'Unpaid Summary'
                    ]
                ]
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
                'url' => Url::toRoute(['/admin/modules/maker/index']),
                'name' => 'Student Summary'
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
                'icon' => 'fa fa-graduation-cap',
                'url' => Url::toRoute(['/admin/modules/verifier/index']),
                'name' => 'Student Summary'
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
