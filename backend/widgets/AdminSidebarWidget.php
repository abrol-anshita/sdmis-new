<?php

namespace backend\widgets;

use common\models\AuthItem;
use common\models\StudyCenter;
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
    public $menu = [];

    public function init()
    {

        parent::init();
        if (Yii::$app->user->hasAdminRole()) {
            $this->adminMenu();
        } else if (Yii::$app->user->hasExamCenterRole()) {
            $this->examCenterMenu();
        } else if (Yii::$app->user->hasExaminerRole()) {
            $this->examinerMenu();
        } else if (Yii::$app->user->hasVerifierRole()) {
            $this->verifierMenu();
        } else if (Yii::$app->user->hasAdmissionVerifierRole()) {
            $this->admissionVerifierMenu();
        } else if (Yii::$app->user->hasMakerRole()) {
            $this->makerMenu();
        } else if (Yii::$app->user->hasAdmissionApproverRole()) {
            $this->admissionApproverMenu();
        } else if (Yii::$app->user->hasAccountantRole()) {
            $this->accountantMenu();
        } else if (Yii::$app->user->hasAccountsMakerRole()) {
            $this->accountsMakerMenu();
        } else if (Yii::$app->user->hasMPDDRole()) {
            $this->mpddMenu();
        } else if (Yii::$app->user->hasRegionalCenterRole()) {
            $this->regionalCenterMenu();
        } else if (Yii::$app->user->hasOnDemandMakerRole()) {
            $this->onDemandMenu();
        } else if (Yii::$app->user->hasOnDemandCheckerRole()) {
            $this->onDemandCheckerMenu();
        } else if (Yii::$app->user->hasCSCWalletMisRole()) {
            $this->cscWalletMisMenu();
        } else if (Yii::$app->user->hasSubAdminRole()) {
            $this->subAdminMenu();
        } else if (Yii::$app->user->hasStudyCenterRole()) {
            $this->studyCenterMenu();
        } elseif (Yii::$app->user->hasNepiaMakerRole()) {
            $this->nepiaMakerMenu();
        } elseif (Yii::$app->user->hasNepiaCheckerRole()) {
            $this->nepiaCheckerMenu();
        } elseif (Yii::$app->user->hasPublicExamCenterRole()) {
            $this->publicExamCenterMenu();
        } elseif (Yii::$app->user->hasStudyCenterAccrediationRole()) {
            $this->studyCenterAccrediationMenu();
        } elseif (Yii::$app->user->hasStudentEserviceMakerRole()) {
            $this->studentEserviceMakerMenu();
        } elseif (Yii::$app->user->hasStudentEserviceVerifierRole()) {
            $this->studentEserviceVerifierMenu();
        } elseif (Yii::$app->user->hasRcExaminationRole()) {
            $this->rcExaminationMenu();
        } elseif (Yii::$app->user->hasNodalCenterRole()) {
            $this->nodalCenterMenu();
        } elseif (Yii::$app->user->hasTocManagerRole()) {
            $this->tocManagerMenu();
        } elseif (Yii::$app->user->hasStudentEserviceViewerRole()) {
            $this->studentEserviceViewerMenu();
        } elseif (Yii::$app->user->hasStudentEserviceApproverRole()) {
            $this->studentEserviceApproverMenu();
        } elseif (Yii::$app->user->hasAllRcExaminationRole()) {
            $this->allRcExaminationMenu();
        } elseif (Yii::$app->user->hasAsstSSSRole()) {
            $this->studentEserviceAsstSSSMenu();
        } elseif (Yii::$app->user->hasSOSSSRole()) {
            $this->studentEserviceSOSSSMenu();
        } elseif (Yii::$app->user->hasJDSSSRole()) {
            $this->studentEserviceJDSSSMenu();
        } elseif (Yii::$app->user->hasEvalVerifierRole()) {
            $this->studentEserviceEvalVerifierMenu();
        } elseif (Yii::$app->user->hasProjectManagerRole() || Yii::$app->user->hasProjectManagerJEURole()) {
            $this->projectManagerMenu();
        } else if (Yii::$app->user->hasSubjectExpertRole()) {
            $this->subjectExpertMenu();
        } else if (Yii::$app->user->hasMediaUserRole()) {
            $this->mediaUserMenu();
        }else if (Yii::$app->user->hasRCellStaffRole()) {
            $this->RCellStaffMenu();
        }else if (Yii::$app->user->hasResultCorrectionVeRole()) {
            $this->ResultCorrectionVeMenu();
        }else if (Yii::$app->user->hasDdEvaluationRole()) {
            $this->DdEvaluationMenu();
        }else if (Yii::$app->user->hasSpotEvaluationCentreRole()) {
            $this->SpotEvaluationCentreRoleMenu();
        }else if (Yii::$app->user->hasDevRole()) {
            $this->DevRoleMenu();
        }else if (Yii::$app->user->hasAdminViewRole()) {
            $this->AdminViewRoleMenu();
        } else if (Yii::$app->user->hasAgniveerVerifierRole()) {
            $this->AgniveerVerifierRoleMenu();
        } else if (Yii::$app->user->hasResultPlaAdminRole()) {
            $this->resultPlaAdminRoleMenu();
        }
        

    }

    private function allRcExaminationMenu()
    {
        $this->menu['home'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::REPORT)) {
            $this->menu['report'] = [
                'icon' => 'fa fa-bar-chart',
                'url' => 'javascript:void()',
                'name' => 'Reports',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-public-exam']),
                        'name' => 'Recheck/Re-eval Report Public Exam',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-on-demand']),
                        'name' => 'Recheck/Re-eval Report On-Demand',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/tma']),
                        'name' => 'TMA Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/exam-fee-report']),
                        'name' => 'Exam Fee Report',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_MAKER)) {
            $this->menu['TMA Receiving'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'TMA Receiving Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/tma-received-list']),
                        'name' => 'Current Session Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/tma-archived-received-list']),
                        'name' => 'Previous Year Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/tma-late-fee-received-list']),
                        'name' => 'Late Fee Students',
                    ],

                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_MAKER)) {
            $this->menu['TMA Marking'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'TMA Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/tma-list']),
                        'name' => 'Current Session Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/tma-archived-list']),
                        'name' => 'Previous Year Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/tma-late-fee-list']),
                        'name' => 'Late Fee Students',
                    ],

                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_MAKER)) {
            $this->menu['result-summary'] = [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/modules/maker/result-summary']),
                'name' => 'Result Summary',
            ];
        }
        $this->menu['public-exam-attendance'] = [
            'icon' => 'fa fa-list',
            'url' => Url::toRoute(['/modules/regional/public-exam-center']),
            'name' => 'Public Exam Attendance',
        ];
        return $this->menu;
    }

    private function rcExaminationMenu()
    {
        $this->menu['home'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::REPORT)) {
            $this->menu['report'] = [
                'icon' => 'fa fa-bar-chart',
                'url' => 'javascript:void()',
                'name' => 'Reports',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-public-exam']),
                        'name' => 'Recheck/Re-eval Report Public Exam',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-on-demand']),
                        'name' => 'Recheck/Re-eval Report On-Demand',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/tma']),
                        'name' => 'TMA Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/exam-fee-report']),
                        'name' => 'Exam Fee Report',
                    ],

                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_MAKER)) {
            $this->menu['TMA Receivng'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'TMA Receiving Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/tma-received-list']),
                        'name' => 'Current Session Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/tma-archived-received-list']),
                        'name' => 'Previous Year Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/tma-late-fee-received-list']),
                        'name' => 'Late Fee Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/tma-report/tma-recieved-rc-ai']),
                        'name' => 'TMA Recievced And not Mark Report',
                    ],

                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_MAKER)) {
            $this->menu['TMA Marking'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'TMA Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/tma-list']),
                        'name' => 'Current Session Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/tma-archived-list']),
                        'name' => 'Previous Year Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/tma-late-fee-list']),
                        'name' => 'Late Fee Students',
                    ],

                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_MAKER)) {
            $this->menu['result-summary'] = [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/modules/maker/result-summary']),
                'name' => 'Result Summary',
            ];
        }
        $this->menu['public-exam-attendance'] = [
            'icon' => 'fa fa-list',
            'url' => Url::toRoute(['/modules/regional/public-exam-center']),
            'name' => 'Public Exam Attendance',
        ];
        return $this->menu;
    }

    public function publicExamCenterMenu()
    {
        $this->menu['home'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/exam-center']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::EXAM_CENTER)) {
        $this->menu['attendance'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => Url::toRoute(['/exam/attendance']),
            'name' => 'Mark Attendance',
        ];
        $this->menu['attendance-sheet'] = [
            'icon' => 'fa fa-window-restore"',
            'url' => 'javascript:void()',
            'name' => 'Attendance Sheet',
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/exam/attendance/download']),
                    'name' => 'Download Sheet',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/exam/attendance']),
                    'name' => 'Mark Attendance',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/exam/public-exam-center/attendance']),
                    'name' => 'View Attendance',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/exam/public-exam-center/calendar']),
                    'name' => 'View Calendar',
                ],
            ],
        ];
        }
        return $this->menu;
    }

    public function studyCenterAccrediationMenu()
    {
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE)) {
        $this->menu['study-center'] = [
            'icon' => 'fa fa-book',
            'url' => Url::toRoute(['/study-center/index']),
            'name' => 'Study Center',
        ];
        }
        return $this->menu;
    }

    public function subAdminMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/home/index']),
                'name' => 'Dashboard',
            ],
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::USER)) {
            $this->menu['reset-password'] = [
                'icon' => 'fa fa-key',
                'url' => Url::toRoute(['/user/reset-study-center-password']),
                'name' => 'Reset AI Password',
            ];
        }

        if (Yii::$app->user->hasModulePermission(AuthItem::OTP_LOG)) {
            $this->menu['otp-log'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/otp-log/index']),
                'name' => 'OTP Log Summary',
            ];
        }

        if (Yii::$app->user->hasModulePermission(AuthItem::LAB_PRACTICAL)) {
            $this->menu['lab-practical'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/lab-practical/index']),
                'name' => 'Lab Practical',
            ];
        }

        if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/paid']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/unpaid']),
                        'name' => 'Unpaid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/deleted-index']),
                        'name' => 'Deleted Student',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/secrecy']),
                        'name' => 'Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/attendance']),
                        'name' => 'Attendance',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/exam-fee-paid']),
                        'name' => 'Exam Fee Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/recheck-fee-paid']),
                        'name' => 'Recheck/Re-eval Fee Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/tma-list']),
                        'name' => 'TMA List',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/exam-on-demand/create']),
                        'name' => 'Book OnDemand',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::VIDEO_GALLERY)) {
            $this->menu['video-gallery'] = [
                'icon' => 'fa fa-angle-double-right',
                'url' => Url::toRoute(['/video-gallery/index']),
                'name' => 'Video Gallery',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT)) {
            $this->menu['tma-receiving'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'TMA Receiving Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/tma-received-list']),
                        'name' => 'Current Session Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/tma-archived-received-list']),
                        'name' => 'Previous Year Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/tma-late-fee-received-list']),
                        'name' => 'Late Fee Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/tma-report/tma-recieved-rc-ai']),
                        'name' => 'TMA Recievced And not Mark Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/tma-report/region-wise-tma-report']),
                        'name' => 'RC wise TMA Recievced And not Mark Report',
                    ],

                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT)) {
            $this->menu['tma-marking'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'TMA Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/tma-list']),
                        'name' => 'Current Session Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/tma-archived-list']),
                        'name' => 'Previous Year Students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/tma-late-fee-list']),
                        'name' => 'Late Fee Students',
                    ],

                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::EXISTING_STUDENT)) {
            $this->menu['existing-student-tma'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/existing-student/tma-list']),
                'name' => 'Existing Student TMA',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::TOC_MANAGER)) {
            $this->menu['toc-manager'] = [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'TOC Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/export-raw']),
                        'name' => 'Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/export']),
                        'name' => 'Export (Result Cell)',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::REFUND)) {
            $this->menu['refund-manager'] = [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'Refund Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/refund/index']),
                        'name' => 'Transaction Summary',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::USER)) {
            $this->menu['user'] = [
                'icon' => 'fa fa-users',
                'url' => Url::toRoute(['/user/index']),
                'name' => 'User Manager',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE)) {
            $this->menu['study-center'] = [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/study-center/index']),
                'name' => 'Study Center',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::REGIONAL_CENTER)) {
            $this->menu['regional'] = [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/regional/index']),
                'name' => 'Regional Center',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::EXISTING_STUDENT)) {
            $this->menu['existing-student'] = [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/existing-student/index']),
                'name' => 'Existing Student',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::EXAM_CENTER)) {
            $this->menu['exam-center'] = [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/exam-center/index']),
                'name' => 'Exam Center',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT_ESERVICE)) {
            $this->menu['student-eservice'] = [
                'icon' => 'fa fa-universal-access',
                'url' => Url::toRoute(['/student-eservice/index']),
                'name' => 'Student E-Services',
            ];
        }
            $this->menu['public-exam-attendance'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/modules/regional/public-exam-center']),
                'name' => 'Public Exam Attendance',
            ];
        if (Yii::$app->user->hasModulePermission(AuthItem::TRANSACTION)) {
            $this->menu['transaction'] = [
                'icon' => 'fa fa-money',
                'url' => Url::toRoute(['/transaction/index']),
                'name' => 'Transaction Status',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::AWARD_ENTRY)) {
            $this->menu['award-entry'] = [
                'icon' => 'fa fa-trophy',
                'url' => 'javascript:void()',
                'name' => 'Award Entry',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/award-entry/import']),
                        'name' => 'Import',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/award-entry/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/award-entry/media-index']),
                        'name' => 'Uploaded File Summary',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::REPORT)) {
            $this->menu['report'] = [
                'icon' => 'fa fa-list-alt',
                'url' => 'javascript:void()',
                'name' => 'Report Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/account']),
                        'name' => 'Accounts',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/rc-wise-report']),
                        'name' => 'Regional Center Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/study-center-wise-report']),
                        'name' => 'Study Center Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-public-exam']),
                        'name' => 'Recheck/Re-eval Report Public Exam',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-on-demand']),
                        'name' => 'Recheck/Re-eval Report On-Demand',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/tma']),
                        'name' => 'TMA Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/exam-fee-report']),
                        'name' => 'Exam Fee Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/admission-course-wise']),
                        'name' => 'Admission Report',
                    ],
                ],
            ];
        }
        return $this->menu;
    }

    public function onDemandCheckerMenu()
    {
        $this->menu['dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_ONDEMAND_CHECKER)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/ondemand/checker/paid']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/ondemand/checker/approved']),
                        'name' => 'Approved',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT_ESERVICE)) {
            $this->menu['student-eservices'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => Url::toRoute(['/ondemand/eservice-checker']),
                'name' => 'Student E-Services',
            ];
        }
        return $this->menu;
    }

    public function nepiaCheckerMenu()
    {
        $this->menu['dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_NEPIA_CHECKER)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/nepia/checker/paid']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/nepia/checker/approved']),
                        'name' => 'Approved',
                    ],
                ],
            ];
        }
        return $this->menu;
    }

    public function onDemandMenu()
    {
        $this->menu['dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_ONDEMAND_MAKER)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/ondemand/maker/paid']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/ondemand/maker/approved']),
                        'name' => 'Approved',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/ondemand/maker/toc']),
                        'name' => 'Export',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT_ESERVICE)) {
            $this->menu['student-eservices'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => Url::toRoute(['/ondemand/eservice-maker']),
                'name' => 'Student E-Services',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::TOC_MANAGER)) {
            $this->menu['toc-manager'] = [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'TOC Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/export-raw']),
                        'name' => 'Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/export']),
                        'name' => 'Export (Result Cell)',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::TRANSACTION)) {
            $this->menu['transaction'] = [
                'icon' => 'fa fa-money',
                'url' => Url::toRoute(['/transaction/index']),
                'name' => 'Transaction Status',
            ];
        }
        if (Yii::$app->user->identity->username = "hqverifier_sunish" && Yii::$app->user->hasModulePermission(AuthItem::VIDEO_GALLERY)) {
            $this->menu['video-gallery'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/video-gallery/index']),
                'name' => 'Video Gallery',
            ];
        }
        return $this->menu;
    }

    public function nepiaMakerMenu()
    {
        $this->menu['dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_NEPIA_MAKER)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/nepia/maker/paid']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/nepia/maker/approved']),
                        'name' => 'Approved',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::TRANSACTION)) {
            $this->menu['transaction'] = [
                'icon' => 'fa fa-money',
                'url' => Url::toRoute(['/transaction/index']),
                'name' => 'Transaction Status',
            ];
        }
        return $this->menu; 
    }

    public function regionalCenterMenu()
    {
        $this->menu['dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        $this->menu['registraion-dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/registration-dashboard']),
            'name' => 'Stream Wise Counters',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_REGIONAL)) {
            $this->menu['summary'] = [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/modules/regional/index']),
                'name' => 'Summary',
            ];
            $this->menu['public-exam-attendance'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/modules/regional/public-exam-center']),
                'name' => 'Public Exam Attendance',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE)) {
            $this->menu['study-center'] = [
                'icon' => 'fa fa-snowflake-o',
                'url' => 'javascript:void(0);',
                'name' => 'Study Center Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-center/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-center/status-update-request-summary']),
                        'name' => 'Status Update Request Summary',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::TMA_REPORT)) {
            $this->menu['tma-received-not-marked'] = [
                'icon' => 'fa fa-angle-double-right',
                'url' => Url::toRoute(['/report/tma-report/tma-recieved-rc-ai']),
                'name' => 'TMA Recievced And not Mark Report',
            ];
            $this->menu['rc-wise-tma-received-not-marked'] = [
                'icon' => 'fa fa-angle-double-right',
                'url' => Url::toRoute(['/report/tma-report/region-wise-tma-report']),
                'name' => 'RC wise TMA Recievced And not Mark Report',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_PCP)) {
            $this->menu['pcp-allocation'] = [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'PCP Centre Allocation',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/pcp-allocation/index']),
                        'name' => 'Allocation Process',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/notification/pcp-centre']),
                        'name' => 'Allocation Report',
                    ],
                
                ],
            ];
        }
        if(Yii::$app->user->hasModulePermission(AuthItem::USER_ACTIVITY_REPORT)) {
            $this->menu['user-activity'] = [
                'icon' => 'fa fa-angle-double-right',
                'url' => Url::toRoute(['/auth/user-activity-report']),
                'name' => '
                User Activity',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::TMA)) {
            $this->menu['tma_reallocation'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/student/rc-and-ai-wise-re-allocate-tma']),
                'name' => 'TMA Re-Allocation Process',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::AGNIVEER_STUDENT)) {
            $this->menu['award-entry-agniveer'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/student/agniveer-students']),
                    'name' => 'Award Entry Agniveer',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::SUBJECT_EXPERT)) {
            $this->menu['subject-expert'] = [
                'icon' => 'fa fa-user',
                'url' => 'javascript:void(0)',
                'name' => 'Subject Expert',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject-expert/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject-expert/basic-details']),
                        'name' => 'Add',
                    ]
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::REPORT)) {
            $this->menu['report'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Report Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-subject-and-medium-wise']),
                        'name' => 'Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-report-subject-wise']),
                        'name' => 'TMA Report Subject Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/merged-pcp-centre-report']),
                        'name' => 'Mapped Center Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/student-and-subject-expert-report']),
                        'name' => 'Tma Uploaded And Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/aggregate-tma-upload-report-ai-wise']),
                        'name' => 'Aggregate TMA upload report AI Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-and-student-name-tma-report']),
                        'name' => 'Subject Expert & Student Name Tma Report',
                        'target' => '_blank',
                    ],
                    // [
                    //     'icon' => 'fa fa-angle-double-right',
                    //     'url' => Url::toRoute(['/auth/subject-and-subject-expert-name-report-student-wise']),
                    //     'name' => 'TMA Monitoring Report',
                    //     'target' => '_blank',
                    // ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-wise-number-of-students-report']),
                        'name' => 'Subject Wise Number Of Students Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/learners-report-for-obe-exam']),
                        'name' => 'OBE Exam Registration List',
                        'target' => '_blank',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->can(AuthItem::ODE_ATTENDANCE)) {
            $this->menu['ode-attendance'] = [
                'icon' => 'fa fa-file',
                'url' => Url::toRoute(['/report/ode/attendance']),
                'name' => 'ODE Attendance Report',
                'target' => '_blank',
            ];
        }
        if (Yii::$app->user->can(AuthItem::STUDY_CENTRE_DATESHEET)) {
            $this->menu['study_center_datesheet'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Study Center Datesheet',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-center-datesheet/index']),
                        'name' => 'Summary',
                    ],
                ],
            ];
        }
        return $this->menu;
    }

    public function examCenterMenu()
    {
        
        $this->menu['dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/modules/exam-center/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::EXAM_CENTER)) {      
            $this->menu['summary'] = [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/modules/exam-center/summary']),
                'name' => 'Summary',
            ];

            $this->menu['attendance'] = [
                'icon' => 'fa fa-file-pdf-o',
                'url' => Url::toRoute(['/modules/exam-center/ode-attendance']),
                'name' => 'Attendance (pdf)',
                'target' => '_blank',
            ];
            $this->menu['map-practical-center'] = [
                'icon' => 'fa fa-users',
                'url' => Url::toRoute(['/modules/exam-center/map-practical-centre']),
                'name' => 'Map Practical Centre',
                'target' => '_blank',
            ];
            $this->menu['ode-practical-list'] = [
                'icon' => 'fa fa-users',
                'url' => Url::toRoute(['/modules/exam-center/ode-practical-list']),
                'name' => 'ODE Practical List',
                'target' => '_blank',
            ];
            $this->menu['attendance-unsorted'] = [
                'icon' => 'fa fa-file-pdf-o',
                'url' => Url::toRoute(['/modules/exam-center/unsorted-attendance']),
                'name' => 'Unsorted Attendance (pdf)',
                'target' => '_blank',
            ];
            $this->menu['attendance-unsorted'] = [
                'icon' => 'fa fa-file-pdf-o',
                'url' => Url::toRoute(['/modules/exam-center/unsorted-attendance']),
                'name' => 'Unsorted Attendance (pdf)',
                'target' => '_blank',
            ];
            $this->menu['attendance-csv'] = [
                'icon' => 'fa fa-file-excel-o',
                'url' => Url::toRoute(['/modules/exam-center/csv-attendance']),
                'name' => 'Attendance (csv)',
            ];
            $this->menu['attendance-unsorted-csv'] = [
                'icon' => 'fa fa-file-excel-o',
                'url' => Url::toRoute(['/modules/exam-center/csv-unsorted-attendance']),
                'name' => 'Unsorted Attendance (csv)',
            ];
            $this->menu['practical-attendance'] = [
                'icon' => 'fa fa-file',
                'url' => Url::toRoute(['/modules/exam-center/practical-attendance']),
                'name' => 'Practical Attendance',
                'target' => '_blank',
            ];
            $this->menu['mark-attendance'] = [
                'icon' => 'fa fa-users',
                'url' => Url::toRoute(['/modules/exam-center/mark-attendance']),
                'name' => 'Mark Attendance',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::SUMMATIVE_ASSESSMENT)) {     
            $this->menu['practical-award-entry'] = [
                'icon' => 'fa fa-file',
                'url' => Url::toRoute(['/summative-assessment/index']),
                'name' => 'Practical Award Entry',
            ];
        }
        if (Yii::$app->user->can(AuthItem::ODE_ATTENDANCE)) { 
            $this->menu['ode-attendance'] = [
                'icon' => 'fa fa-file',
                'url' => Url::toRoute(['/report/ode/attendance']),
                'name' => 'ODE Attendance Report',
                'target' => '_blank',
            ];
        }
        return $this->menu;
    }

    public function examinerMenu()
    {
        $this->menu['dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/modules/examiner/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_EXAMINER)) {
            $this->menu['summary'] = [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/modules/examiner/summary']),
                'name' => 'Summary',
            ];
        }
    }

    public function adminMenu()
    {
        $this->menu = [
            'dashboard' => [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/home/index']),
                'name' => 'Dashboard',
            ],
            'registraion-dashboard' => [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/home/registration-dashboard']),
                'name' => 'Stream Wise Counters',
            ],
            'student' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/paid']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/unpaid']),
                        'name' => 'Unpaid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/existing-student/index']),
                        'name' => 'Existing Student',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/deleted-index']),
                        'name' => 'Deleted Student',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/secrecy']),
                        'name' => 'Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/all-activity']),
                        'name' => 'Student Activity',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/user-activity-report']),
                        'name' => 'User Activity',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/exam-fee-paid']),
                        'name' => 'Exam Fee Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/recheck-fee-paid']),
                        'name' => 'Recheck/Re-eval Fee Paid',
                    ],

                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/exam-on-demand/create']),
                        'name' => 'Book OnDemand',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student-result/student-result']),
                        'name' => 'OBE Result Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['address-export/index']),
                        'name' => 'Address Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['export/index']),
                        'name' => 'Photo/Subject Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/student-video-screen']),
                        'name' => 'Student Video Screen',
                    ],
                ],
            ],
            'log-student-delete' => [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/log-student-delete/index']),
                'name' => 'Log Student Delete Summary',
            ],
            'tma-upload' => [
                'icon' => 'fa fa-file-upload',
                'url' => 'javascript:void()',
                'name' => 'TMA Upload',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/tma/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/tma/upload-tma']),
                        'name' => 'Tma Upload',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/tma-detail/index']),
                        'name' => 'Tma Questions & Marks',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student-subject-tma-log/index']),
                        'name' => 'Tma Uploaded By Student Activity',
                    ],
                ],
            ],
//            'tma-receiving' => [
//                'icon' => 'fa fa-list',
//                'url' => 'javascript:void()',
//                'name' => 'TMA Receiving List',
//                'children' => [
//                    [
//                        'icon' => 'fa fa-angle-double-right',
//                        'url' => Url::toRoute(['/student/tma-received-list']),
//                        'name' => 'Current Session Students',
//                    ],
//                    [
//                        'icon' => 'fa fa-angle-double-right',
//                        'url' => Url::toRoute(['/student/tma-archived-received-list']),
//                        'name' => 'Previous Year Students',
//                    ],
//                    [
//                        'icon' => 'fa fa-angle-double-right',
//                        'url' => Url::toRoute(['/student/tma-late-fee-received-list']),
//                        'name' => 'Late Fee  Students',
//                    ],
//                    [
//                        'icon' => 'fa fa-angle-double-right',
//                        'url' => Url::toRoute(['/report/tma-report/tma-recieved-rc-ai']),
//                        'name' => 'TMA Recievced And not Mark Report',
//                    ],
//                    [
//                        'icon' => 'fa fa-angle-double-right',
//                        'url' => Url::toRoute(['/report/tma-report/region-wise-tma-report']),
//                        'name' => 'RC wise TMA Recievced And not Mark Report',
//                    ],
//                ],
//            ],
            'tma-marking' => [
                'icon' => 'fa fa-check-circle',
                'url' => 'javascript:void()',
                'name' => 'TMA Marking',
                'children' => [
//                    [
//                        'icon' => 'fa fa-angle-double-right',
//                        'url' => Url::toRoute(['/student/tma-list']),
//                        'name' => 'Current Session Students',
//                    ],
//                    [
//                        'icon' => 'fa fa-angle-double-right',
//                        'url' => Url::toRoute(['/student/tma-archived-list']),
//                        'name' => 'Previous Year Students',
//                    ],
//                    [
//                        'icon' => 'fa fa-angle-double-right',
//                        'url' => Url::toRoute(['/student/tma-late-fee-list']),
//                        'name' => 'Late Fee  Students',
//                    ],
                     [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/tma-student-subject-list']),
                        'name' => 'TMA Allocation',
                    ],
                ],
            ],
            'existing-student-tma' => [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/existing-student/tma-list']),
                'name' => 'Existing Student TMA',
            ],
            'tma_reallocation' => [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/student/rc-and-ai-wise-re-allocate-tma']),
                'name' => 'TMA Re-Allocation Process',
            ],
            'un_allocate_tma' => [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/student/allocated-and-un-evaluated-tma']),
                'name' => 'Un-Allocate TMA',
            ],
            'otp-log' => [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/otp-log/index']),
                'name' => 'OTP Log Summary',
            ],
            'public-exam' => [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'Public Exam',
                'children' => [
                    [
                        'icon' => 'fa fa-download',
                        'url' => Url::toRoute(['/exam/attendance/download-attendance']),
                        'name' => 'Download Sheet',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/attendance']),
                        'name' => 'View Attendance',
                    ],
                    [
                        'icon' => 'fa fa-list',
                        'url' => Url::toRoute(['/modules/regional/public-exam-center']),
                        'name' => 'Public Exam Attendance',
                    ],
                ],
            ],
            'practical-Attendance' => [
                'icon' => 'fa fa-book',
                'url' => 'https://examsadmin.nios.ac.in',
                'name' => 'Practical Attendance',
                'target' => '_blank',
            ],
            'regional' => [
                'icon' => 'fa fa-outdent',
                'url' => Url::toRoute(['/regional/index']),
                'name' => 'Regional Center',
            ],
            'study-center' => [
                'icon' => 'fa fa-outdent',
                'url' => 'javascript:void(0);',
                'name' => 'Study Center Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-center/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa fa-random',
                        'url' => Url::toRoute(['/study-center/shift-students']),
                        'name' => 'Shift Students',
                    ],
                    [
                        'icon' => 'fa fa-users',
                        'url' => Url::toRoute(['/study-center/create-user']),
                        'name' => 'Create Users',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-center/status-update-request-summary']),
                        'name' => 'Status Update Request Summary',
                    ],
                ],
            ],
            'eaccr' => [
                'icon' => 'fa fa-server',
                'url' => Url::toRoute(['/ai/center-registration/index']),
                'name' => 'Center Registration',
            ],
            'examcenter' => [
                'icon' => 'fa fa-server',
                'url' => 'javascript:void(0);',
                'name' => 'On Demand Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-server',
                        'url' => Url::toRoute(['/exam-center/index']),
                        'name' => 'Exam Center',
                    ],
                    [
                        'icon' => 'fa fa-server',
                        'url' => Url::toRoute(['/exam-center-practical/index']),
                        'name' => 'Exam Center Practical',
                    ],
                    [
                        'icon' => 'fa fa-server',
                        'url' => Url::toRoute(['/exam-center/exam-seats']),
                        'name' => 'Exam Seats',
                    ],
                    [
                        'icon' => 'fa fa-server',
                        'url' => Url::toRoute(['/report/ode/attendance']),
                        'name' => 'ODE attendance Report',
                    ],
                    [
                        'icon' => 'fa fa-file',
                        'url' => Url::toRoute(['/summative-assessment/index']),
                        'name' => 'Practical Award Entry',
                    ],
                ],
            ],
            'transaction' => [
                'icon' => 'fa fa-money-bill-alt',
                'url' => Url::toRoute(['/transaction/index']),
                'name' => 'Transaction Status',
            ],
            'bulk_transaction' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Bulk Transactions',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/bulk-transaction/index']),
                        'name' => 'Summary',
                    ],
                ],
            ],
            'cache-bust' => [
                'icon' => 'fa fa-file',
                'url' => Url::toRoute(['/student/clear-cache']),
                'name' => 'Clear Cache',
            ],

            'other-transaction' => [
                'icon' => 'fa fa-money-bill-alt',
                'url' => Url::toRoute(['/other-transaction/index']),
                'name' => 'AI Transactions',
            ],
            'user' => [
                'icon' => 'fa fa-user-plus',
                'url' => 'javascript:void(0);',
                'name' => 'User Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-recycle',
                        'url' => Url::toRoute(['/user/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa fa-key',
                        // 'url' => Url::toRoute(['/role']),
                        'url' => Url::toRoute(['/auth-item']),
                        'name' => 'User Roles',
                    ],
                    [
                        'icon' => 'fa fa-list',
                        'url' => Url::toRoute(['/user-activity/index']),
                        'name' => 'User Activity',
                    ],
                ],
            ],
            'location' => [
                'icon' => 'fa fa-location-arrow',
                'url' => 'javascript:void()',
                'name' => 'Location Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/location/country']),
                        'name' => 'Country',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/location/state']),
                        'name' => 'State',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/location/district']),
                        'name' => 'District',
                    ],
                ],
            ],
            'eservice' => [
                'icon' => 'fa fa-universal-access',
                'url' => Url::toRoute(['/eservice/index']),
                'name' => 'E-Service',
            ],
            'student-eservice' => [
                'icon' => 'fa fa-universal-access',
                'url' => Url::toRoute(['/student-eservice/index']),
                'name' => 'Student E-Services',
            ],
            'student-result-correction' => [
                'icon' => 'fa fa-universal-access',
                'url' => Url::toRoute(['/student-result-correction/index']),
                'name' => 'Student Result Correction',
            ],
            'award-entry' => [
                'icon' => 'fa fa-trophy',
                'url' => 'javascript:void()',
                'name' => 'Award Entry',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/award-entry/import']),
                        'name' => 'Import',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/award-entry/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/award-entry/media-index']),
                        'name' => 'Uploaded File Summary',
                    ],
                ],
            ],
            'award-entry-agniveer' => [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/student/agniveer-students']),
                'name' => 'Award Entry Agniveer',
            ],
            'toc-manager' => [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'TOC Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/export-raw']),
                        'name' => 'Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/export']),
                        'name' => 'Export (Result Cell)',
                    ],
                ],
            ],
            'refund-manager' => [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'Refund Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/refund/index']),
                        'name' => 'Transaction Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/refund/summary']),
                        'name' => 'Refund Summary',
                    ],
                ],
            ],
            'study-center-refund-manager' => [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'Study Centre Refund Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-centre-refund/index']),
                        'name' => 'Transaction Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-centre-refund/summary']),
                        'name' => 'Refund Summary',
                    ],
                ],
            ],
            'master' => [
                'icon' => 'fa fa-server',
                'url' => 'javascript:void()',
                'name' => 'Masters',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/course/index']),
                        'name' => 'Course',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/course-group/index']),
                        'name' => 'Course Group',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject/index']),
                        'name' => 'Subject',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/course-group-subject/index']),
                        'name' => 'Course Group Subject',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/course-medium/index']),
                        'name' => 'Course Medium',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/board/index']),
                        'name' => 'Board',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/medium/index']),
                        'name' => 'Medium',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/block-date/index']),
                        'name' => 'Block Date',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/banner/index']),
                        'name' => 'Banner',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/event/index']),
                        'name' => 'Event',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/video-gallery/index']),
                        'name' => 'Video Gallery',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/lab-practical/index']),
                        'name' => 'Lab Practical',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/result-correction/index']),
                        'name' => 'Result Correction',
                    ]
                ],
            ],
            'setup' => [
                'icon' => 'fa fa-cogs',
                'url' => 'javascript:void()',
                'name' => 'Setup',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/academic-year/index']),
                        'name' => 'Academic Year',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/stream/index']),
                        'name' => 'Stream',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/block/index']),
                        'name' => 'Block',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/block-date/index']),
                        'name' => 'Block Date',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/list-type/index']),
                        'name' => 'List Type',
                    ],
                ],
            ],
            'pcp-allocation' => [
                'icon' => 'fa fa-tasks',
                'url' => 'javascript:void()',
                'name' => 'PCP Centre Allocation',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                         'url' => Url::toRoute(['/modules/pcp-allocation/index']),
                        'name' => 'Allocation Process',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                         'url' => Url::toRoute(['/report/notification/pcp-centre']),
                        'name' => 'Allocation Report',
                    ],
                  
                ],
            ],
//            'pcp_allocation' => [
//                'icon' => 'fa fa-tachometer',
//                'url' => Url::toRoute(['/modules/pcp-allocation/index']),
//                'name' => 'PCP Centre Allocation ',
//
//            ],
            'template' => [
                'icon' => 'fa fa-cogs',
                'url' => 'javascript:void()',
                'name' => 'Template',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/template/email/index']),
                        'name' => 'Email',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/template/sms/index']),
                        'name' => 'Sms',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/template/reason-message/index']),
                        'name' => 'Document',
                    ],
                ],
            ],
            'report' => [
                'icon' => 'fa fa-file-alt',
                'url' => 'javascript:void()',
                'name' => 'Reports',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/account']),
                        'name' => 'Accounts',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/rc-wise-report']),
                        'name' => 'Regional Centre Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/study-center-wise-report']),
                        'name' => 'Study Centre Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-wise-medium-wise-admissions-report']),
                        'name' => 'Subject And Medium Wise Admission Report',
                    ],
                    // [
                    //     'icon' => 'fa fa-angle-double-right',
                        //     'url' => Url::toRoute(['/report/public-exam/recheck-report-public-exam']),
                        //     'name' => 'Recheck/Re-eval Report Public Exam',
                    // ],
                    // [
                    //     'icon' => 'fa fa-angle-double-right',
                        //     'url' => Url::toRoute(['/report/public-exam/recheck-report-on-demand']),
                        //     'name' => 'Recheck/Re-eval Report On-Demand',
                    // ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-public-exam']),
                        'name' => 'Recheck/Re-eval Report Public Exam(New)',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-on-demand']),
                        'name' => 'Recheck/Re-eval Report On-Demand(New)',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/tma']),
                        'name' => 'TMA Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/exam-fee-report']),
                        'name' => 'Exam Fee Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/admission-course-wise']),
                        'name' => 'Admission Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/sc-wise-dril-down-report']),
                        'name' => 'AI wise students',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/rc-wise-tma-report']),
                        'name' => 'TMA Submission Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-report-subject-wise']),
                        'name' => 'TMA Report Subject Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-subject-and-medium-wise']),
                        'name' => 'Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-status-report']),
                        'name' => 'Tma Status Report',
                        'target' => '_blank',
					],
			        [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/merged-pcp-centre-report']),
                        'name' => 'Mapped Center Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/student-and-subject-expert-report-regional-wise']),
                        'name' => 'Tma Uploaded And Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
			            'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/aggregate-tma-upload-report']),
                        'name' => 'Aggregate TMA upload report',
                        'target' => '_blank',
                    ],
                    [
			            'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-and-student-name-tma-report']),
                        'name' => 'Subject Expert & Student Name Tma Report',
                        'target' => '_blank',
                    ],
                    // [
			        //     'icon' => 'fa fa-angle-double-right',
                    //     'url' => Url::toRoute(['/auth/subject-and-subject-expert-name-report-student-wise']),
                    //     'name' => 'TMA Monitoring Report',
                    //     'target' => '_blank',
                    // ],
                    [
			            'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-allocation-and-evaluation-status-report']),
                        'name' => 'TMA Allocation and Evaluation Status',
                        'target' => '_blank',
                    ],
                    [
			            'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-wise-tma-allocation-report']),
                        'name' => 'Subject Expert wise TMA allocation',
                        'target' => '_blank',
                    ],
                    [
			            'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-wise-number-of-students-report']),
                        'name' => 'Subject Wise Number Of Students Report',
                        'target' => '_blank',
                    ],
//                    [
//			            'icon' => 'fa fa-angle-double-right',
//                        'url' => Url::toRoute(['/auth/subject-expert-wise-and-subject-wise-number-of-tma-allocated-and-evaluated']),
//                        'name' => 'Subject Expert And Subject Wise TMA Allocation And Evaluation Report',
//                        'target' => '_blank',
//                    ],
                    [
			            'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-evaluated-tma-of-other-ai']),
                        'name' => 'Subject Expert Evaluated TMA For Other AI Report',
                        'target' => '_blank',
                    ],
//                    [
//                        'icon' => 'fa fa-angle-double-right',
//                        'url' => Url::toRoute(['/report/notification/pcp-centre']),
//                        'name' => 'PCP Centre Allocation Report',
//                        'target' => '_blank',
//                    ],

                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/learners-report-for-obe-exam']),
                        'name' => 'OBE Exam Registration List',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/dynamic-report']),
                        'name' => 'Dynamic Reports',
                    ],
                ],
            ],
            'studentreports' => [
                'icon' => 'fa fa-file-alt',
                'url' => 'javascript:void()',
                'name' => 'Student Reports',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/student-reports/admission']),
                        'name' => 'Admission Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/student-reports/regional-center-wise']),
                        'name' => 'Regional Centre And Study Center Wise',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/student-reports/rc-wise-students']),
                        'name' => 'Regional Centre wise number of students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/student-reports/subject-wise-examfee']),
                        'name' => 'Student list who paid exam fee with subjects',
                    ],

                ],
            ],
            'student-connection' => [
                'icon' => 'fa fa-comment',
                'url' => Url::toRoute(['/student-connection/index']),
                'name' => 'Message Log',
            ],
            'subject-expert' => [
                'icon' => 'fa fa-user',
                'url' => 'javascript:void(0)',
                'name' => 'Subject Expert',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject-expert/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject-expert/basic-details']),
                        'name' => 'Add',
                    ]
                ],
            ],
            'dashboard-notification' => [
                'icon' => 'fa fa-user',
                'url' => 'javascript:void(0)',
                'name' => 'Dashboard Notification',
                'children' => [                    
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/dashboard-notification/index']),
                        'name' => 'Notification',
                    ],
                ],
            ],
            'study_center_datesheet' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Study Center Datesheet',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-center-datesheet/index']),
                        'name' => 'Summary',
                    ],
                ],
            ],
            'student_api_data' => [
                'icon' => 'fa fa fa-sync',
                'url' => 'javascript:void()',
                'name' => 'Student Api Data',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student-api-data/index']),
                        'name' => 'Student Api Data Summary',
                    ],
                ],
            ],
            'log_result_pla' => [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/log-pla-result/index']),
                'name' => 'Log Result PLA',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/log-pla-result/summary']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/log-pla-result/index']),
                        'name' => 'List',
                    ],
                ]
            ]
            // 'tejasvini-integration' => [
            //     'icon' => 'fa fa-user',
            //     'url' => 'javascript:void(0)',
            //     'name' => 'Tejasvini Integration',
            //     'children' => [
            //         [
            //             'icon' => 'fa fa-angle-double-right',
            //             'url' => Url::toRoute(['/tejasvini/index']),
            //             'name' => 'Summary',
            //         ]
            //     ],
            // ]
        ];
        
    }

    private function accountantMenu()
    {
        $this->menu['home'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_ACCOUNTANT)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/accountant/paid']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/accountant/unpaid']),
                        'name' => 'Unpaid',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::TRANSACTION)) {
            $this->menu['transaction'] = [
                'icon' => 'fa fa-money',
                'url' => Url::toRoute(['/transaction/index']),
                'name' => 'Transaction Status',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::REFUND)) {
            $this->menu['refund-manager'] = [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'Refund Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/refund/index']),
                        'name' => 'Transaction Summary',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::REPORT)) {
            $this->menu['report'] = [
                'icon' => 'fa fa-bar-chart',
                'url' => 'javascript:void()',
                'name' => 'Reports',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/account']),
                        'name' => 'Accounts',
                    ],
                ],
            ];
        }
        return $this->menu;
    }

    private function accountsMakerMenu()
    {
        $this->menu['home'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::TRANSACTION)) {
            $this->menu['transaction'] = [
                'icon' => 'fa fa-money',
                'url' => Url::toRoute(['/transaction/index']),
                'name' => 'Transaction Status',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::REFUND)) {
            $this->menu['refund-manager'] = [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'Refund Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/refund/index']),
                        'name' => 'Transaction Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/refund/summary']),
                        'name' => 'Refund Summary',
                    ],
                ],
            ];
        }
        return $this->menu;
    }

    private function mpddMenu()
    {
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_MPDD)) {
            $this->menu['studymaterial'] = [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/modules/mpdd/index']),
                'name' => 'Study Material Dispatch',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::UPLOAD_BOOK_STATUS)) {
            $this->menu['uploadBookStatus'] = [
                'icon' => 'fas fa-upload',
                'url' => Url::toRoute(['/modules/mpdd/upload-book-status']),
                'name' => 'Upload Book Status',
            ];
        }
        return $this->menu;
    }

    private function makerMenu()
    {
        $this->menu['home'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_MAKER)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/paid']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/unpaid']),
                        'name' => 'Unpaid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/approved']),
                        'name' => 'Approved',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/admission-export']),
                        'name' => 'Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['address-export/index']),
                        'name' => 'Address Export',
                    ],
    //                    [
                    //                        'icon' => 'fa fa-angle-double-right',
                    //                        'url' => Url::toRoute(['/modules/maker/tma-list']),
                    //                        'name' => 'TMA Marking',
                    //                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/user-activity-report']),
                        'name' => 'User Activity',
                    ],

                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::TOC_MANAGER)) {
            $this->menu['toc-manager'] = [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'TOC Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/export-raw']),
                        'name' => 'Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/export']),
                        'name' => 'Export (Result Cell)',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->can(AuthItem::PUBLIC_EXAM_CENTER)) { 
            $this->menu['public-exam-attendance'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/modules/regional/public-exam-center']),
                'name' => 'Public Exam Attendance',
            ];
        }
        
        if (Yii::$app->user->hasModulePermission(AuthItem::TRANSACTION)) {
            $this->menu['transaction'] = [
                'icon' => 'fa fa-money',
                'url' => Url::toRoute(['/transaction/index']),
                'name' => 'Transaction Status',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::USER)) {
            $this->menu['reset-password'] = [
                'icon' => 'fa fa-key',
                'url' => Url::toRoute(['/user/reset-study-center-password']),
                'name' => 'Reset AI Password',
            ];
        }
            $this->menu['practical-Attendance'] = [
                'icon' => 'fa fa-book',
                'url' => 'https://examsadmin.nios.ac.in',
                'name' => 'Practical Attendance',
                'target' => '_blank',
            ];
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT_ESERVICE)) {
            $this->menu['student-eservices'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => Url::toRoute(['/modules/eservice-maker']),
                'name' => 'Student E-Services',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_MAKER)) {
            $this->menu['public-exam'] = [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'Public Exam',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/maker/attendance']),
                        'name' => 'View Attendance',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE)) {
            $this->menu['study-center'] = [
                'icon' => 'fa fa-snowflake-o',
                'url' => 'javascript:void(0);',
                'name' => 'Study Center Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-center/index']),
                        'name' => 'Summary',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::AGNIVEER_STUDENT)) {
            $this->menu['award-entry-agniveer'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/student/agniveer-students']),
                    'name' => 'Award Entry Agniveer',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT)) {
            $this->menu['tma_reallocation'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/student/rc-and-ai-wise-re-allocate-tma']),
                'name' => 'TMA Re-Allocation Process',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::REPORT)) {
            $this->menu['report'] = [
                'icon' => 'fa fa-bar-chart',
                'url' => 'javascript:void()',
                'name' => 'Reports',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/account']),
                        'name' => 'Accounts',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-public-exam']),
                        'name' => 'Recheck/Re-eval Report Public Exam',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-on-demand']),
                        'name' => 'Recheck/Re-eval Report On-Demand',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/tma']),
                        'name' => 'TMA Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/admission-course-wise']),
                        'name' => 'Admission Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/exam-fee-report']),
                        'name' => 'Public Exam Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-report-subject-wise']),
                        'name' => 'TMA Report Subject Wise',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/merged-pcp-centre-report']),
                        'name' => 'Mapped Center Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-subject-and-medium-wise']),
                        'name' => 'Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/student-and-subject-expert-report']),
                        'name' => 'Tma Uploaded And Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/aggregate-tma-upload-report-ai-wise']),
                        'name' => 'Aggregate TMA upload report AI Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-and-student-name-tma-report']),
                        'name' => 'Subject Expert & Student Name Tma Report',
                        'target' => '_blank',
                    ],
                    // [
                    //     'icon' => 'fa fa-angle-double-right',
                    //     'url' => Url::toRoute(['/auth/subject-and-subject-expert-name-report-student-wise']),
                    //     'name' => 'TMA Monitoring Report',
                    //     'target' => '_blank',
                    // ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-allocation-and-evaluation-status-report']),
                        'name' => 'TMA Allocation and Evaluation Status',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-wise-number-of-students-report']),
                        'name' => 'Subject Wise Number Of Students Report',
                        'target' => '_blank',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::REPORT)) {
            $this->menu['ode-attendance'] = [
                'icon' => 'fa fa-file',
                'url' => Url::toRoute(['/report/ode/attendance']),
                'name' => 'ODE Attendance Report',
                'target' => '_blank',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_PCP)) {
            $this->menu['pcp-allocation'] = [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'PCP Centre Allocation',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/pcp-allocation/index']),
                        'name' => 'Allocation Process',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/notification/pcp-centre']),
                        'name' => 'Allocation Report',
                    ],
                
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::SUBJECT_EXPERT)) {
            $this->menu['subject-expert'] = [
                'icon' => 'fa fa-user',
                'url' => 'javascript:void(0)',
                'name' => 'Subject Expert',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject-expert/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject-expert/basic-details']),
                        'name' => 'Add',
                    ]
                ],
            ];
        }
//        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        //        if(!empty($userConnectionModel) && !empty($userConnectionModel['regional_code']) &&
        //                in_array($userConnectionModel['regional_code'], [Regional::REGION_CODE_RANCHI, Regional::REGION_CODE_GANDHINAGAR])){
        if (Yii::$app->user->hasModulePermission(AuthItem::AWARD_ENTRY)) {
            $this->menu['award-entry'] = [
                'icon' => 'fa fa-trophy',
                'url' => 'javascript:void()',
                'name' => 'Award Entry',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/award-entry/index']),
                        'name' => 'Summary',
                    ],
                ],
            ];
        }
//        }
        return $this->menu;
    }

    private function admissionApproverMenu()
    {
        $this->menu['home'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_ADMISSION_APPROVER)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/admission-approver']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/admission-approver/approved']),
                        'name' => 'Approved',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/admission-approver/admission-export']),
                        'name' => 'Export',
                    ],
    //                    [
                    //                        'icon' => 'fa fa-angle-double-right',
                    //                        'url' => Url::toRoute(['/modules/maker/tma-list']),
                    //                        'name' => 'TMA Marking',
                    //                    ],

                ],
            ];
        }
        return $this->menu;
    }

    private function verifierMenu()
    {
        $this->menu['home'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_VERIFIER)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-location-arrow',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/verifier/paid']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/verifier/unpaid']),
                        'name' => 'Unpaid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/verifier/approved']),
                        'name' => 'Approved',
                    ],
                    //      [
                    //                        'icon' => 'fa fa-angle-double-right',
                    //                        'url' => Url::toRoute(['/modules/verifier/tma-list']),
                    //                        'name' => 'TMA Marking',
                    //                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/user-activity-report']),
                        'name' => 'User Activity',
                    ],

                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT_ESERVICE)) {
            $this->menu['student-eservices'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => Url::toRoute(['/modules/eservice-verifier']),
                'name' => 'Student E-Services',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::REPORT)) {
            $this->menu['report'] = [
                'icon' => 'fa fa-bar-chart',
                'url' => 'javascript:void()',
                'name' => 'Reports',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-report-subject-wise']),
                        'name' => 'TMA Report Subject Wise',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/merged-pcp-centre-report']),
                        'name' => 'Mapped Center Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-subject-and-medium-wise']),
                        'name' => 'Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/student-and-subject-expert-report']),
                        'name' => 'Tma Uploaded And Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/aggregate-tma-upload-report-ai-wise']),
                        'name' => 'Aggregate TMA upload report AI Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-and-student-name-tma-report']),
                        'name' => 'Subject Expert & Student Name Tma Report',
                        'target' => '_blank',
                    ],
                    // [
                    //     'icon' => 'fa fa-angle-double-right',
                    //     'url' => Url::toRoute(['/auth/subject-and-subject-expert-name-report-student-wise']),
                    //     'name' => 'TMA Monitoring Report',
                    //     'target' => '_blank',
                    // ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-allocation-and-evaluation-status-report']),
                        'name' => 'TMA Allocation and Evaluation Status',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-wise-number-of-students-report']),
                        'name' => 'Subject Wise Number Of Students Report',
                        'target' => '_blank',
                    ],
                ],
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::TMA)) {
            $this->menu['tma_reallocation'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/student/rc-and-ai-wise-re-allocate-tma']),
                'name' => 'TMA Re-Allocation Process',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::REPORT)) {
            $this->menu['ode-attendance'] = [
                'icon' => 'fa fa-file',
                'url' => Url::toRoute(['/report/ode/attendance']),
                'name' => 'ODE Attendance Report',
                'target' => '_blank',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::AGNIVEER_STUDENT)) {
            $this->menu['award-entry-agniveer'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/student/agniveer-students']),
                    'name' => 'Award Entry Agniveer',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::SUBJECT_EXPERT)) {
            $this->menu['subject-expert'] = [
                'icon' => 'fa fa-user',
                'url' => 'javascript:void(0)',
                'name' => 'Subject Expert',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject-expert/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject-expert/basic-details']),
                        'name' => 'Add',
                    ]
                ],
            ];
        }

//        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        //        if(!empty($userConnectionModel) && !empty($userConnectionModel['regional_code']) &&
        //                in_array($userConnectionModel['regional_code'], [Regional::REGION_CODE_RANCHI, Regional::REGION_CODE_GANDHINAGAR])){
        if (Yii::$app->user->hasModulePermission(AuthItem::AWARD_ENTRY)) {
            $this->menu['award-entry'] = [
                'icon' => 'fa fa-trophy',
                'url' => 'javascript:void()',
                'name' => 'Award Entry',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/award-entry/index']),
                        'name' => 'Summary',
                    ],
                ],
            ];
        }
//        }
        return $this->menu;
    }

    private function admissionVerifierMenu()
    {
        $this->menu['home'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_ADMISSION_VERIFIER)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-location-arrow',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/admission-verifier/paid']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/admission-verifier/approved']),
                        'name' => 'Approved',
                    ],
                    //   [
                    //     'icon' => 'fa fa-angle-double-right',
                    //     'url' => Url::toRoute(['/modules/verifier/tma-list']),
                    //     'name' => 'TMA Marking',
                    //   ],

                ],
            ];
        }
        // $this->menu['student-eservices'] = [
        //     'icon' => 'fa fa-graduation-cap',
        //     'url' => Url::toRoute(['/modules/eservice-verifier']),
        //     'name' => 'Student E-Services',
        // ];
        // $this->menu['public-exam-attendance'] = [
        //     'icon' => 'fa fa-list',
        //     'url' => Url::toRoute(['/modules/regional/public-exam-center']),
        //     'name' => 'Public Exam Attendance'
        // ];

        return $this->menu;
       
    }

    private function cscWalletMisMenu()
    {
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_CSC_WALLET)) {
            $this->menu['studymaterial'] = [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/modules/csc-wallet/index']),
                'name' => 'MIS CSC Wallet',
            ];

            $this->menu['process-refund'] = [
                'icon' => 'fa fa-money',
                'url' => Url::toRoute(['/modules/csc-wallet/process-refund']),
                'name' => 'Process Refund',
            ];
        
            $this->menu['refund-summary'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Refund Summary',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/csc-wallet/refund-summary']),
                        'name' => 'Existing Transactions',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/csc-wallet/other-refund-summary']),
                        'name' => 'Non Existing Transactions',
                    ],
                ],
            ];
        }
        return $this->menu;
    }

    public function studyCenterMenu()
    {
       $urlAdd = 'https://examsadmin.nios.ac.in';
       $studyCenterId = Yii::$app->user->getStudyCenter();
//        if(!empty($studyCenterId)){
//            $studyCenterCode = StudyCenter::getCode($studyCenterId);
//            if(!empty($studyCenterCode)){
//                $valid = time() + (5 * 60); //5 min
//                $token = md5(Yii::$app->security->generateRandomString(32)) . '_' . $valid;
//                $urlAdd = 'https://examsadmin.nios.ac.in/auth/study-center-login'.'?code='.$studyCenterCode.'&otp='. $token;
//            }
//        }
        if(!empty($studyCenterId)){
            $studyCenterGuid = StudyCenter::getGuid($studyCenterId);
            if(!empty($studyCenterGuid)){
               //  $urlAdd = "/study-centre/other-login?guid=". $studyCenterGuid.'&link=1';
                 $urlAdd = "/study-center/other-login?".'link=3';
            }
        }
       // $urlAdd = "/study-centre/other-login?guid=". $studyCentreModel['guid'].'&link=1';
             
        $this->menu['dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];

    if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT)) {
        $this->menu['student'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => 'javascript:void()',
            'name' => 'Student Manager',
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/modules/study-center/approved']),
                    'name' => 'Approved',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/modules/study-center/paid']),
                    'name' => 'Paid',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/modules/study-center/unpaid']),
                    'name' => 'Unpaid',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/modules/study-center/oosc-unpaid']),
                    'name' => 'OOSC Unpaid',
                ],

                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Yii::$app->params['domain'] . '/auth/impersonate?guid=' . Yii::$app->user->identity->guid,
                    'name' => 'Register Student',
                    'visibility' => Yii::$app->user->isStudentRegistrationEnabled(),
                ],

            ],
        ];
    }
    if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT)) {
        $this->menu['result-summary'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/modules/student-result/student-result']),
            'name' => 'Result Summary',
        ];
    }
    if (Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE)) {
        $this->menu['payment-history'] = [
            'icon' => 'fa fa-history',
            'url' => Url::toRoute(['/modules/study-center/payment-history']),
            'name' => 'Payment History',
        ];
    }
    if (!Yii::$app->user->isObeStudyCenter()) {
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE)) {
            $this->menu['studymaterial'] = [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/modules/study-center/study-material-dispatch']),
                'name' => 'Study Material Dispatch',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::AGNIVEER_STUDENT)) {
            $this->menu['award-entry-agniveer'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/student/agniveer-students']),
                    'name' => 'Award Entry Agniveer',
            ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE)) {
            $this->menu['pcp'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/modules/study-center/study-center-list']),
                'name' => 'PCP',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/study-center/pcp-schedule-student-count']),
                        'name' => 'Batch Creation',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/study-center/batch']),
                        'name' => 'Batch',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/study-center/calendar']),
                        'name' => 'Calendar',
                    ],
                ],
            ];
        }
    }
    if (Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE)) {
        $this->menu['study-center'] = [
            'icon' => 'fa fa-list',
            'url' => Url::toRoute(['/modules/study-center/study-center-list']),
            'name' => 'Study Center List',
        ];
    }
    if (Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE)) {
        $this->menu['edit-profile'] = [
            'icon' => 'fa fa-edit',
            'url' => Url::toRoute(['/modules/study-center/edit-profile']),
            'name' => 'Edit Profile',
        ];
        $this->menu['renew-fees'] = [
            'icon' => 'fa fa-edit',
            'url' => Url::toRoute(['/modules/study-center/renewal']),
            'name' => 'Renew Fees',
        ];
        $this->menu['accreditation'] = [
            'icon' => 'fa fa-list',
            'url' => Url::toRoute(['/modules/study-center/accreditation-save']),
            'name' => 'Accreditation Form',
        ];
    }
    if (Yii::$app->user->hasModulePermission(AuthItem::BULK_TRANSACTION)) {
        // if (Yii::$app->user->hasOoscManagerRole()) {
            $this->menu['bulk_transaction'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Bulk Transactions',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/bulk-transaction/index']),
                        'name' => 'Summary',
                    ],
                ],
            ];
        // }
    }
        if (!Yii::$app->user->isObeStudyCenter()) {
        if (Yii::$app->user->hasModulePermission(AuthItem::REPORT)) {
            $this->menu['report'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Report Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-report-subject-wise']),
                        'name' => 'Tma Report Subject Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-name-report']),
                        'name' => 'Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
						'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/student-and-subject-expert-report']),
                        'name' => 'Tma Uploaded And Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
						'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-and-student-name-tma-report']),
                        'name' => 'Subject Expert & Student Name Tma Report',
                        'target' => '_blank',
                    ],
                    // [
					// 	'icon' => 'fa fa-angle-double-right',
                    //     'url' => Url::toRoute(['/auth/subject-and-subject-expert-name-report-student-wise']),
                    //     'name' => 'TMA Monitoring Report',
                    //     'target' => '_blank',
                    // ],
                    [
						'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-allocation-and-evaluation-status-report-ai-wise']),
                        'name' => 'TMA Allocation and Evaluation Status',
                        'target' => '_blank',
                    ],
                ],
            ];
        }

            $this->menu['practical-Attendance'] = [
                'icon' => 'fa fa-book',
                'url' => $urlAdd,
                'name' => 'Practical Attendance',
                'target' => '_blank',
            ];

            $this->menu['fa-entry'] = [
                'icon' => 'fa fa-book',
                'url' => $urlAdd,
                'name' => 'FA /SA Entry',
                'target' => '_blank',
            ];

            $this->menu['tma-marking'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'TMA Manager',
                'children' => [
    //                    [
    //                        'icon' => 'fa fa-angle-double-right',
    //                        'url' => Url::toRoute(['/modules/study-center/tma-list']),
    //                        'name' => 'Current Session Students',
    //                    ],
    //                    [
    //                        'icon' => 'fa fa-angle-double-right',
    //                        'url' => Url::toRoute(['/modules/study-center/tma-archived-list']),
    //                        'name' => 'Previous Year Students',
    //                    ],
    //                    [
    //                        'icon' => 'fa fa-angle-double-right',
    //                        'url' => Url::toRoute(['/modules/study-center/tma-late-fee-list']),
    //                        'name' => 'Late Fee Students',
    //                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/study-center/tma-student-subject-list']),
                        'name' => 'TMA Allocation',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/study-center/tma-mapped-student-subject-list']),
                        'name' => 'Mapped Students TMA Allocation',
                    ],
                ],
            ];
            if (Yii::$app->user->hasModulePermission(AuthItem::SUBJECT_EXPERT)) {
            $this->menu['subject-expert'] = [
                'icon' => 'fa fa-user',
                'url' => 'javascript:void(0)',
                'name' => 'Subject Expert',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject-expert/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject-expert/basic-details']),
                        'name' => 'Add',
                    ]
                ],
            ];
            }
        }

        if (Yii::$app->user->isObeStudyCenter()) {
            $this->menu['study_centre_subject'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Vocational Subjects',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-centre-subject/study-centre-subject-save']),
                        'name' => 'Vocational Subjects',
                    ],
                ],
            ];
            $this->menu['study_center_datesheet'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Study Center Datesheet',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-center-datesheet/index']),
                        'name' => 'Summary',
                    ],
                ],
            ];
            $this->menu['obe_exam_registration'] = [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/auth/learners-report-for-obe-exam']),
                'name' => 'OBE Exam Registration List',
            ];
        }
    }

    public function nodalCenterMenu()
    {
        $this->menu['dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_NODAL_CENTRE)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/nodal-center/approved']),
                        'name' => 'Approved',
                    ],
                ],
            ];
        }
        return $this->menu;
    }

    private function studentEserviceVerifierMenu()
    {
        if(Yii::$app->user->hasModulePermission(AuthItem::ESERVICE_VERIFIER)){
        $this->menu['student-eservices'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => Url::toRoute(['/modules/eservice-verifier']),
            'name' => 'Student E-Services',
        ];
        }
        return $this->menu;
    }

    private function studentEserviceViewerMenu()
    {
        if(Yii::$app->user->hasModulePermission(AuthItem::ESERVICE_VERIFIER)){
        $this->menu['student-eservices'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => Url::toRoute(['/modules/eservice-verifier']),
            'name' => 'Student E-Services',
        ];
        }
        return $this->menu;
    }

    private function studentEserviceApproverMenu()
    {
        if(Yii::$app->user->hasModulePermission(AuthItem::MODULE_ESERVICE_MAKER)){
        $this->menu['student-eservices'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => Url::toRoute(['/modules/eservice-maker']),
            'name' => 'Student E-Services',
        ];
        }
        return $this->menu;
    }

    private function studentEserviceAsstSSSMenu()
    {
        if(Yii::$app->user->hasModulePermission(AuthItem::MODULE_ESERVICE_MAKER)){
        $this->menu['student-eservices'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => Url::toRoute(['/modules/eservice-maker']),
            'name' => 'Student E-Services',
        ];
        }
        return $this->menu;
    }

    private function studentEserviceSOSSSMenu()
    {
        if(Yii::$app->user->hasModulePermission(AuthItem::MODULE_ESERVICE_MAKER)){
        $this->menu['student-eservices'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => Url::toRoute(['/modules/eservice-maker']),
            'name' => 'Student E-Services',
        ];
        }
        return $this->menu;
    }

    private function studentEserviceJDSSSMenu()
    {
        if(Yii::$app->user->hasModulePermission(AuthItem::MODULE_ESERVICE_MAKER)){
        $this->menu['student-eservices'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => Url::toRoute(['/modules/eservice-maker']),
            'name' => 'Student E-Services',
        ];
        }
        if (Yii::$app->user->hasModulePermission(AuthItem::TOC_MANAGER)) {
            $this->menu['toc-manager'] = [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'TOC Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/index']),
                        'name' => 'Summary',
                    ],
                ],
            ];
        }
        return $this->menu;
    }

    private function studentEserviceEvalVerifierMenu()
    {
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_ESERVICE_MAKER)) {
            $this->menu['student-eservices'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => Url::toRoute(['/modules/eservice-maker']),
                'name' => 'Student E-Services',
            ];
        }
        return $this->menu;
    }

    private function studentEserviceEvalApproverMenu()
    {
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_ESERVICE_MAKER)) {
            $this->menu = [
                'student-eservices' => [
                    'icon' => 'fa fa-graduation-cap',
                    'url' => Url::toRoute(['/modules/eservice-maker']),
                    'name' => 'Student E-Services',
                ],
            ];
        }
        return $this->menu;
    }

    private function studentEserviceMakerMenu()
    {
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_ESERVICE_MAKER)) {
            $this->menu['student-eservices'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => Url::toRoute(['/modules/eservice-maker']),
                'name' => 'Student E-Services',
            ];
        }
        return $this->menu;
    }

    public function tocManagerMenu()
    {
        $this->menu['dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_TOC_MANAGER)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/toc-manager/index']),
                        'name' => 'Summary',
                    ],
                ],
            ];
        }
        return $this->menu;
    }

    public function projectManagerMenu()
    {
        $this->menu['dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_PROJECT_MANAGER)) {
            $this->menu['student'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/project-manager/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/project-manager/approved']),
                        'name' => 'Approved',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/project-manager/unpaid']),
                        'name' => 'Unpaid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/project-manager/paid']),
                        'name' => 'Paid',
                    ],
                ],
            ];
        }
        $this->menu['bulk_transaction'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => 'javascript:void()',
            'name' => 'Bulk Transactions',
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/bulk-transaction/index']),
                    'name' => 'Summary',
                ],
            ],
        ];
        return $this->menu;
    }

    public function subjectExpertMenu()
    {
        $this->menu['dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::MODULE_SUBJECT_EXPERT)) {
            $this->menu['TMA Marking'] = [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'TMA Marking',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/modules/subject-expert/tma-listing']),
                        'name' => 'TMA Listing',
                    ],

                ],
            ];
        }
        return $this->menu;
    }
    
    public function mediaUserMenu()
    {
        if (Yii::$app->user->can(AuthItem::VIEW_STUDENT_VIDEO_SCREEN)) {
        $this->menu['Student Videos'] = [
            'icon' => 'fa fa-angle-double-right',
            'url' => Url::toRoute(['/student/student-video-screen']),
            'name' => 'Student Video Screen',
        ];
        }
        return $this->menu;
    }

    public function run()
    {
        return $this->render('sidebar', [
            'menu' => $this->menu,
        ]);
    }
    
    public function RCellStaffMenu(){
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT_CORRECTION)) {
            $this->menu['student-result-correction'] = [
                'icon' => 'fa fa-universal-access',
                'url' => Url::toRoute(['/modules/result-correction/index']),
                'name' => 'Student Result Correction',
            ];
        }
        return $this->menu;
    }
    
    public function ResultCorrectionVeMenu(){
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT_CORRECTION)) {
        $this->menu['student-result-correction'] = [
            'icon' => 'fa fa-universal-access',
            'url' => Url::toRoute(['/modules/result-correction/index']),
            'name' => 'Student Result Correction',
        ];
        }
        return $this->menu;
    }
    
    public function DdEvaluationMenu(){
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT_CORRECTION)) {
        $this->menu['student-result-correction'] = [
            'icon' => 'fa fa-universal-access',
            'url' => Url::toRoute(['/modules/result-correction/index']),
            'name' => 'Student Result Correction',
        ];
        }
        return $this->menu;
    }
    
    public function SpotEvaluationCentreRoleMenu(){
        if (Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT_CORRECTION)) {
        $this->menu['student-result-correction'] = [
            'icon' => 'fa fa-universal-access',
            'url' => Url::toRoute(['/modules/result-correction/index']),
            'name' => 'Student Result Correction',
        ];
        }
        return $this->menu;
    }
    public function DevRoleMenu(){
        $this->menu['dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/index']),
            'name' => 'Dashboard',
        ];
        if (Yii::$app->user->hasModulePermission(AuthItem::REPORT)) {
            $this->menu['report'] = [
                'icon' => 'fa fa-bar-chart',
                'url' => 'javascript:void()',
                'name' => 'Reports',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-public-exam']),
                        'name' => 'Recheck/Re-eval Report Public Exam(New)',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-on-demand']),
                        'name' => 'Recheck/Re-eval Report On-Demand(New)',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-subject-and-medium-wise']),
                        'name' => 'Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-report-subject-wise']),
                        'name' => 'TMA Report Subject Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/merged-pcp-centre-report']),
                        'name' => 'Mapped Center Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/student-and-subject-expert-report-regional-wise']),
                        'name' => 'Tma Uploaded And Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/aggregate-tma-upload-report']),
                        'name' => 'Aggregate TMA upload report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-and-student-name-tma-report']),
                        'name' => 'Subject Expert & Student Name Tma Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-wise-number-of-students-report']),
                        'name' => 'Subject Wise Number Of Students Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/account']),
                        'name' => 'Accounts',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/tma']),
                        'name' => 'TMA Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/admission-course-wise']),
                        'name' => 'Admission Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/exam-fee-report']),
                        'name' => 'Public Exam Report',
                    ],
                    
                    
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-allocation-and-evaluation-status-report']),
                        'name' => 'TMA Allocation and Evaluation Status',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/learners-report-for-obe-exam']),
                        'name' => 'OBE Exam Registration List',
                        'target' => '_blank',
                    ],
                    
                ],
            ];
        }
        $this->menu['master'] = [
            'icon' => 'fa fa-server',
            'url' => 'javascript:void()',
            'name' => 'Masters',
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/course/index']),
                    'name' => 'Course',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/course-group/index']),
                    'name' => 'Course Group',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/subject/index']),
                    'name' => 'Subject',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/course-group-subject/index']),
                    'name' => 'Course Group Subject',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/course-medium/index']),
                    'name' => 'Course Medium',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/board/index']),
                    'name' => 'Board',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/medium/index']),
                    'name' => 'Medium',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/block-date/index']),
                    'name' => 'Block Date',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/banner/index']),
                    'name' => 'Banner',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/event/index']),
                    'name' => 'Event',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/video-gallery/index']),
                    'name' => 'Video Gallery',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/lab-practical/index']),
                    'name' => 'Lab Practical',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/result-correction/index']),
                    'name' => 'Result Correction',
                ]
            ],
        ];
        
        $this->menu['student'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => 'javascript:void()',
            'name' => 'Student Manager',
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/student/index']),
                    'name' => 'Summary',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/student/deleted-index']),
                    'name' => 'Deleted Student',
                ],
            ],
        ];
        
        $this->menu['study-center'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/study-center/index']),
            'name' => 'Study Center',
        ];
        
        
        return $this->menu;
    }

    public function AdminViewRoleMenu(){
        $this->menu = [
            'dashboard' => [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/home/index']),
                'name' => 'Dashboard',
            ],
            'registraion-dashboard' => [
                'icon' => 'fas fa-tv',
                'url' => Url::toRoute(['/home/registration-dashboard']),
                'name' => 'Stream Wise Counters',
            ],
            'student' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Student Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/paid']),
                        'name' => 'Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/unpaid']),
                        'name' => 'Unpaid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/existing-student/index']),
                        'name' => 'Existing Student',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/deleted-index']),
                        'name' => 'Deleted Student',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/secrecy']),
                        'name' => 'Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/all-activity']),
                        'name' => 'Student Activity',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/user-activity-report']),
                        'name' => 'User Activity',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/exam-fee-paid']),
                        'name' => 'Exam Fee Paid',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/recheck-fee-paid']),
                        'name' => 'Recheck/Re-eval Fee Paid',
                    ],

                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/exam-on-demand/create']),
                        'name' => 'Book OnDemand',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student-result/student-result']),
                        'name' => 'OBE Result Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['address-export/index']),
                        'name' => 'Address Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['export/index']),
                        'name' => 'Photo/Subject Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/student-video-screen']),
                        'name' => 'Student Video Screen',
                    ],
                ],
            ],
            'log-student-delete' => [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/log-student-delete/index']),
                'name' => 'Log Student Delete Summary',
            ],
            'tma-upload' => [
                'icon' => 'fa fa-file-upload',
                'url' => 'javascript:void()',
                'name' => 'TMA Upload',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/tma/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/tma/upload-tma']),
                        'name' => 'Tma Upload',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/tma-detail/index']),
                        'name' => 'Tma Questions & Marks',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student-subject-tma-log/index']),
                        'name' => 'Tma Uploaded By Student Activity',
                    ],
                ],
            ],

            'tma-marking' => [
                'icon' => 'fa fa-check-circle',
                'url' => 'javascript:void()',
                'name' => 'TMA Marking',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/tma-student-subject-list']),
                        'name' => 'TMA Allocation',
                    ],
                ],
            ],
            'existing-student-tma' => [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/existing-student/tma-list']),
                'name' => 'Existing Student TMA',
            ],
            'tma_reallocation' => [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/student/rc-and-ai-wise-re-allocate-tma']),
                'name' => 'TMA Re-Allocation Process',
            ],
            'un_allocate_tma' => [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/student/allocated-and-un-evaluated-tma']),
                'name' => 'Un-Allocate TMA',
            ],
            'otp-log' => [
                'icon' => 'fa fa-list',
                'url' => Url::toRoute(['/otp-log/index']),
                'name' => 'OTP Log Summary',
            ],
            'public-exam' => [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'Public Exam',
                'children' => [
                    [
                        'icon' => 'fa fa-download',
                        'url' => Url::toRoute(['/exam/attendance/download-attendance']),
                        'name' => 'Download Sheet',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/student/attendance']),
                        'name' => 'View Attendance',
                    ],
                    [
                        'icon' => 'fa fa-list',
                        'url' => Url::toRoute(['/modules/regional/public-exam-center']),
                        'name' => 'Public Exam Attendance',
                    ],
                ],
            ],
            'practical-Attendance' => [
                'icon' => 'fa fa-book',
                'url' => 'https://examsadmin.nios.ac.in',
                'name' => 'Practical Attendance',
                'target' => '_blank',
            ],
            'regional' => [
                'icon' => 'fa fa-outdent',
                'url' => Url::toRoute(['/regional/index']),
                'name' => 'Regional Center',
            ],
            'study-center' => [
                'icon' => 'fa fa-outdent',
                'url' => 'javascript:void(0);',
                'name' => 'Study Center Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-center/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa fa-random',
                        'url' => Url::toRoute(['/study-center/shift-students']),
                        'name' => 'Shift Students',
                    ],
                    [
                        'icon' => 'fa fa-users',
                        'url' => Url::toRoute(['/study-center/create-user']),
                        'name' => 'Create Users',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-center/status-update-request-summary']),
                        'name' => 'Status Update Request Summary',
                    ],
                ],
            ],
            'eaccr' => [
                'icon' => 'fa fa-server',
                'url' => Url::toRoute(['/ai/center-registration/index']),
                'name' => 'Center Registration',
            ],
            'examcenter' => [
                'icon' => 'fa fa-server',
                'url' => 'javascript:void(0);',
                'name' => 'On Demand Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-server',
                        'url' => Url::toRoute(['/exam-center/index']),
                        'name' => 'Exam Center',
                    ],
                    [
                        'icon' => 'fa fa-server',
                        'url' => Url::toRoute(['/exam-center-practical/index']),
                        'name' => 'Exam Center Practical',
                    ],
                    [
                        'icon' => 'fa fa-server',
                        'url' => Url::toRoute(['/exam-center/exam-seats']),
                        'name' => 'Exam Seats',
                    ],
                    [
                        'icon' => 'fa fa-server',
                        'url' => Url::toRoute(['/report/ode/attendance']),
                        'name' => 'ODE attendance Report',
                    ],
                    [
                        'icon' => 'fa fa-file',
                        'url' => Url::toRoute(['/summative-assessment/index']),
                        'name' => 'Practical Award Entry',
                    ],
                ],
            ],
            'transaction' => [
                'icon' => 'fa fa-money-bill-alt',
                'url' => Url::toRoute(['/transaction/index']),
                'name' => 'Transaction Status',
            ],
            'bulk_transaction' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Bulk Transactions',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/bulk-transaction/index']),
                        'name' => 'Summary',
                    ],
                ],
            ],
            'cache-bust' => [
                'icon' => 'fa fa-file',
                'url' => Url::toRoute(['/student/clear-cache']),
                'name' => 'Clear Cache',
            ],

            'other-transaction' => [
                'icon' => 'fa fa-money-bill-alt',
                'url' => Url::toRoute(['/other-transaction/index']),
                'name' => 'AI Transactions',
            ],
            'user' => [
                'icon' => 'fa fa-user-plus',
                'url' => 'javascript:void(0);',
                'name' => 'User Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-recycle',
                        'url' => Url::toRoute(['/user/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa fa-key',
                        // 'url' => Url::toRoute(['/role']),
                        'url' => Url::toRoute(['/auth-item']),
                        'name' => 'User Roles',
                    ],
                    [
                        'icon' => 'fa fa-list',
                        'url' => Url::toRoute(['/user-activity/index']),
                        'name' => 'User Activity',
                    ],
                ],
            ],
            'location' => [
                'icon' => 'fa fa-location-arrow',
                'url' => 'javascript:void()',
                'name' => 'Location Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/location/country']),
                        'name' => 'Country',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/location/state']),
                        'name' => 'State',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/location/district']),
                        'name' => 'District',
                    ],
                ],
            ],
            'eservice' => [
                'icon' => 'fa fa-universal-access',
                'url' => Url::toRoute(['/eservice/index']),
                'name' => 'E-Service',
            ],
            'student-eservice' => [
                'icon' => 'fa fa-universal-access',
                'url' => Url::toRoute(['/student-eservice/index']),
                'name' => 'Student E-Services',
            ],
            'student-result-correction' => [
                'icon' => 'fa fa-universal-access',
                'url' => Url::toRoute(['/student-result-correction/index']),
                'name' => 'Student Result Correction',
            ],
            'award-entry' => [
                'icon' => 'fa fa-trophy',
                'url' => 'javascript:void()',
                'name' => 'Award Entry',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/award-entry/import']),
                        'name' => 'Import',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/award-entry/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/award-entry/media-index']),
                        'name' => 'Uploaded File Summary',
                    ],
                ],
            ],
            'toc-manager' => [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'TOC Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/export-raw']),
                        'name' => 'Export',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/toc-manager/export']),
                        'name' => 'Export (Result Cell)',
                    ],
                ],
            ],
            'refund-manager' => [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'Refund Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/refund/index']),
                        'name' => 'Transaction Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/refund/summary']),
                        'name' => 'Refund Summary',
                    ],
                ],
            ],
            'study-center-refund-manager' => [
                'icon' => 'fa fa-list',
                'url' => 'javascript:void()',
                'name' => 'Study Centre Refund Manager',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-centre-refund/index']),
                        'name' => 'Transaction Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-centre-refund/summary']),
                        'name' => 'Refund Summary',
                    ],
                ],
            ],
            'master' => [
                'icon' => 'fa fa-server',
                'url' => 'javascript:void()',
                'name' => 'Masters',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/course/index']),
                        'name' => 'Course',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/course-group/index']),
                        'name' => 'Course Group',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject/index']),
                        'name' => 'Subject',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/course-group-subject/index']),
                        'name' => 'Course Group Subject',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/course-medium/index']),
                        'name' => 'Course Medium',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/board/index']),
                        'name' => 'Board',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/medium/index']),
                        'name' => 'Medium',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/block-date/index']),
                        'name' => 'Block Date',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/banner/index']),
                        'name' => 'Banner',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/event/index']),
                        'name' => 'Event',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/video-gallery/index']),
                        'name' => 'Video Gallery',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/lab-practical/index']),
                        'name' => 'Lab Practical',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/result-correction/index']),
                        'name' => 'Result Correction',
                    ]
                ],
            ],
            'setup' => [
                'icon' => 'fa fa-cogs',
                'url' => 'javascript:void()',
                'name' => 'Setup',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/academic-year/index']),
                        'name' => 'Academic Year',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/stream/index']),
                        'name' => 'Stream',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/block/index']),
                        'name' => 'Block',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/block-date/index']),
                        'name' => 'Block Date',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/list-type/index']),
                        'name' => 'List Type',
                    ],
                ],
            ],
            'pcp-allocation' => [
                'icon' => 'fa fa-tasks',
                'url' => 'javascript:void()',
                'name' => 'PCP Centre Allocation',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                         'url' => Url::toRoute(['/modules/pcp-allocation/index']),
                        'name' => 'Allocation Process',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                         'url' => Url::toRoute(['/report/notification/pcp-centre']),
                        'name' => 'Allocation Report',
                    ],
                  
                ],
            ],

            'template' => [
                'icon' => 'fa fa-cogs',
                'url' => 'javascript:void()',
                'name' => 'Template',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/template/email/index']),
                        'name' => 'Email',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/template/sms/index']),
                        'name' => 'Sms',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/template/reason-message/index']),
                        'name' => 'Document',
                    ],
                ],
            ],
            'report' => [
                'icon' => 'fa fa-file-alt',
                'url' => 'javascript:void()',
                'name' => 'Reports',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/account']),
                        'name' => 'Accounts',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/rc-wise-report']),
                        'name' => 'Regional Centre Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/study-center-wise-report']),
                        'name' => 'Study Centre Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-wise-medium-wise-admissions-report']),
                        'name' => 'Subject And Medium Wise Admission Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-public-exam']),
                        'name' => 'Recheck/Re-eval Report Public Exam(New)',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/recheck-reval/recheck-report-on-demand']),
                        'name' => 'Recheck/Re-eval Report On-Demand(New)',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/tma']),
                        'name' => 'TMA Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/exam-fee-report']),
                        'name' => 'Exam Fee Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/public-exam/admission-course-wise']),
                        'name' => 'Admission Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/sc-wise-dril-down-report']),
                        'name' => 'AI wise students',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/rc-wise-tma-report']),
                        'name' => 'TMA Submission Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-report-subject-wise']),
                        'name' => 'TMA Report Subject Wise',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-subject-and-medium-wise']),
                        'name' => 'Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-status-report']),
                        'name' => 'Tma Status Report',
                        'target' => '_blank',
					],
			        [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/merged-pcp-centre-report']),
                        'name' => 'Mapped Center Report',
                        'target' => '_blank',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/student-and-subject-expert-report-regional-wise']),
                        'name' => 'Tma Uploaded And Subject Expert Report',
                        'target' => '_blank',
                    ],
                    [
			            'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/aggregate-tma-upload-report']),
                        'name' => 'Aggregate TMA upload report',
                        'target' => '_blank',
                    ],
                    [
			            'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-and-student-name-tma-report']),
                        'name' => 'Subject Expert & Student Name Tma Report',
                        'target' => '_blank',
                    ],
                    // [
			        //     'icon' => 'fa fa-angle-double-right',
                    //     'url' => Url::toRoute(['/auth/subject-and-subject-expert-name-report-student-wise']),
                    //     'name' => 'TMA Monitoring Report',
                    //     'target' => '_blank',
                    // ],
                    [
			            'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/tma-allocation-and-evaluation-status-report']),
                        'name' => 'TMA Allocation and Evaluation Status',
                        'target' => '_blank',
                    ],
                    [
			            'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-wise-tma-allocation-report']),
                        'name' => 'Subject Expert wise TMA allocation',
                        'target' => '_blank',
                    ],
                    [
			            'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-wise-number-of-students-report']),
                        'name' => 'Subject Wise Number Of Students Report',
                        'target' => '_blank',
                    ],
//                    [
//			            'icon' => 'fa fa-angle-double-right',
//                        'url' => Url::toRoute(['/auth/subject-expert-wise-and-subject-wise-number-of-tma-allocated-and-evaluated']),
//                        'name' => 'Subject Expert And Subject Wise TMA Allocation And Evaluation Report',
//                        'target' => '_blank',
//                    ],
                    [
			            'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/subject-expert-evaluated-tma-of-other-ai']),
                        'name' => 'Subject Expert Evaluated TMA For Other AI Report',
                        'target' => '_blank',
                    ],
//                    [
//                        'icon' => 'fa fa-angle-double-right',
//                        'url' => Url::toRoute(['/report/notification/pcp-centre']),
//                        'name' => 'PCP Centre Allocation Report',
//                        'target' => '_blank',
//                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/auth/learners-report-for-obe-exam']),
                        'name' => 'OBE Exam Registration List',
                        'target' => '_blank',
                    ],
                ],
            ],
            'studentreports' => [
                'icon' => 'fa fa-file-alt',
                'url' => 'javascript:void()',
                'name' => 'Student Reports',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/student-reports/admission']),
                        'name' => 'Admission Report',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/student-reports/regional-center-wise']),
                        'name' => 'Regional Centre And Study Center Wise',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/student-reports/rc-wise-students']),
                        'name' => 'Regional Centre wise number of students',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/report/student-reports/subject-wise-examfee']),
                        'name' => 'Student list who paid exam fee with subjects',
                    ],

                ],
            ],
            'student-connection' => [
                'icon' => 'fa fa-comment',
                'url' => Url::toRoute(['/student-connection/index']),
                'name' => 'Message Log',
            ],
            'subject-expert' => [
                'icon' => 'fa fa-user',
                'url' => 'javascript:void(0)',
                'name' => 'Subject Expert',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject-expert/index']),
                        'name' => 'Summary',
                    ],
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/subject-expert/basic-details']),
                        'name' => 'Add',
                    ]
                ],
            ],
            'dashboard-notification' => [
                'icon' => 'fa fa-user',
                'url' => 'javascript:void(0)',
                'name' => 'Dashboard Notification',
                'children' => [                    
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/dashboard-notification/index']),
                        'name' => 'Notification',
                    ],
                ],
            ],
            'study_center_datesheet' => [
                'icon' => 'fa fa-graduation-cap',
                'url' => 'javascript:void()',
                'name' => 'Study Center Datesheet',
                'children' => [
                    [
                        'icon' => 'fa fa-angle-double-right',
                        'url' => Url::toRoute(['/study-center-datesheet/index']),
                        'name' => 'Summary',
                    ],
                ],
            ],
        ];
    }
    public function AgniveerVerifierRoleMenu(){
        if (Yii::$app->user->hasModulePermission(AuthItem::AGNIVEER_STUDENT)) {
        $this->menu['agniveer-students-award-entry'] = [
            'icon' => 'fa fa-list',
            'url' => Url::toRoute(['/student/agniveer-students']),
            'name' => 'Award Entry Agniveer',
        ];
        }
        return $this->menu;
    }

    public function resultPlaAdminRoleMenu() {
        $this->menu['log_result_pla'] = [
            'icon' => 'fa fa-list',
            'url' => Url::toRoute(['/log-pla-result/index']),
            'name' => 'ULLAS Result Manager',
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/log-pla-result/summary']),
                    'name' => 'Summary',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/log-pla-result/index']),
                    'name' => 'List',
                ],
            ]
        ];
        return $this->menu;
    }
}
