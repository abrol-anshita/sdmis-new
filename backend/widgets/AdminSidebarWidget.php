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
        $this->commonMenu();
    }

    private function commonMenu()
    {
        $summaryUrl = [
            Yii::$app->user->hasAdminRole() => '/student/index',
            Yii::$app->user->hasSubAdminRole() => '/student/index',
            Yii::$app->user->hasTocManagerRole() => '/modules/toc-manager/index',
            Yii::$app->user->hasProjectManagerRole() => '/modules/project-manager/index',
            Yii::$app->user->hasProjectManagerJEURole() => '/modules/project-manager/index',
        ];
        $paidUrl = [
            Yii::$app->user->hasAdminRole() => '/student/paid',
            Yii::$app->user->hasSubAdminRole() => '/student/paid',
            Yii::$app->user->hasOnDemandCheckerRole() => '/ondemand/checker/paid',
            Yii::$app->user->hasNepiaCheckerRole() => '/nepia/checker/paid',
            Yii::$app->user->hasMakerRole() => '/modules/maker/paid',
            Yii::$app->user->hasOnDemandMakerRole() => '/ondemand/maker/paid',
            Yii::$app->user->hasNepiaMakerRole() => '/nepia/maker/paid',
            Yii::$app->user->hasAccountantRole() => '/modules/accountant/paid',
            Yii::$app->user->hasAdmissionApproverRole() => '/modules/admission-approver',
            Yii::$app->user->hasVerifierRole() => '/modules/verifier/paid',
            Yii::$app->user->hasAdmissionVerifierRole() => '/modules/admission-verifier/paid',
            Yii::$app->user->hasProjectManagerRole() => '/modules/project-manager/paid',
            Yii::$app->user->hasProjectManagerJEURole() => '/modules/project-manager/paid',
        ];
        $unpaidUrl = [
            Yii::$app->user->hasAdminRole() => '/student/unpaid',
            Yii::$app->user->hasSubAdminRole() => '/student/unpaid',
            Yii::$app->user->hasMakerRole() => '/modules/maker/unpaid',
            Yii::$app->user->hasAccountantRole() => '/modules/accountant/unpaid',
            Yii::$app->user->hasVerifierRole() => '/modules/verifier/unpaid',
            Yii::$app->user->hasStudyCenterRole() => '/modules/study-center/unpaid',
            Yii::$app->user->hasProjectManagerRole() => '/modules/project-manager/unpaid',
            Yii::$app->user->hasProjectManagerJEURole() => '/modules/project-manager/unpaid',
        ];
        $approvedUrl = [
            Yii::$app->user->hasOnDemandCheckerRole() => '/ondemand/checker/approved',
            Yii::$app->user->hasNepiaCheckerRole() => '/nepia/checker/approved',
            Yii::$app->user->hasMakerRole() => '/modules/maker/approved',
            Yii::$app->user->hasOnDemandMakerRole() => '/ondemand/maker/approved',
            Yii::$app->user->hasNepiaMakerRole() => '/nepia/maker/approved',
            Yii::$app->user->hasAdmissionApproverRole() => '/modules/admission-approver/approved',
            Yii::$app->user->hasVerifierRole() => '/modules/verifier/approved',
            Yii::$app->user->hasAdmissionVerifierRole() => '/modules/admission-verifier/approved',
            Yii::$app->user->hasStudyCenterRole() => '/modules/study-center/approved',
            Yii::$app->user->hasNodalCenterRole() => '/modules/nodal-center/approved',
            Yii::$app->user->hasProjectManagerRole() => '/modules/project-manager/approved',
            Yii::$app->user->hasProjectManagerJEURole() => '/modules/project-manager/approved',
        ];

        $dashboardUrl = [
            Yii::$app->user->hasAdminRole() => '/home/index',
            Yii::$app->user->hasExaminerRole() => '/modules/examiner/index',
            Yii::$app->user->hasAccountantRole() => '/home/index',
            Yii::$app->user->hasAccountsMakerRole() => '/home/index',
            Yii::$app->user->hasMakerRole() => '/home/index',
            Yii::$app->user->hasAdmissionApproverRole() => '/home/index',
            Yii::$app->user->hasVerifierRole() => '/home/index',
            Yii::$app->user->hasAdmissionVerifierRole() => '/home/index',
            Yii::$app->user->hasStudyCenterRole() => '/home/index',
            Yii::$app->user->hasNodalCenterRole() => '/home/index',
            Yii::$app->user->hasTocManagerRole() => '/home/index',
            Yii::$app->user->hasProjectManagerRole() => '/home/index',
            Yii::$app->user->hasProjectManagerJEURole() => '/home/index',
            Yii::$app->user->hasSubjectExpertRole() => '/home/index',
            Yii::$app->user->hasAllRcExaminationRole() => '/home/index',
            Yii::$app->user->hasRcExaminationRole() => '/home/index',
            Yii::$app->user->hasPublicExamCenterRole() => '/home/exam-center',
            Yii::$app->user->hasSubAdminRole() => '/home/index',
            Yii::$app->user->hasOnDemandCheckerRole() => '/home/index',
            Yii::$app->user->hasNepiaCheckerRole() => '/home/index',
            Yii::$app->user->hasOnDemandMakerRole() => '/home/index',
            Yii::$app->user->hasNepiaMakerRole() => '/home/index',
            Yii::$app->user->hasRegionalCenterRole() => '/home/index',
            Yii::$app->user->hasExamCenterRole() => '/modules/exam-center/index',
        ];
        $exportUrl = [
            Yii::$app->user->hasAdminRole() => '/student/secrecy',
            Yii::$app->user->hasMakerRole() => '/modules/maker/admission-export',
            Yii::$app->user->hasOnDemandMakerRole() => '/ondemand/maker/toc',
        ];
        $this->menu['home'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute([isset($dashboardUrl['1']) ? $dashboardUrl['1'] : 'javascript:void()']),
            'name' => 'Dashboard',
            'visibility' => true,
        ];
        $this->menu['registraion-dashboard'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/home/registration-dashboard']),
            'name' => 'Stream Wise Counters',
            'visibility' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasRegionalCenterRole(),
        ];
        
        $this->menu['student'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => 'javascript:void()',
            'name' => 'Student Manager',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::STUDENT) 
                && (!Yii::$app->user->hasMPDDRole() && !Yii::$app->user->hasStudentEserviceMakerRole() 
                && !Yii::$app->user->hasStudentEserviceVerifierRole()
                && !Yii::$app->user->hasStudentEserviceViewerRole()
                && !Yii::$app->user->hasStudentEserviceApproverRole()
                && !Yii::$app->user->hasAsstSSSRole()
                && !Yii::$app->user->hasSOSSSRole()
                && !Yii::$app->user->hasJDSSSRole()
                && !Yii::$app->user->hasResultCorrectionVeRole()
                && !Yii::$app->user->hasDdEvaluationRole()
                && !Yii::$app->user->hasRCellStaffRole()
                && !Yii::$app->user->hasSpotEvaluationCentreRole()) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute([isset($summaryUrl['1']) ? $summaryUrl['1'] : 'javascript:void()']),
                    'name' => 'Summary',
                    'visibility' => ((Yii::$app->user->hasAdminRole()
                        || Yii::$app->user->hasSubAdminRole()
                        || Yii::$app->user->hasTocManagerRole()
                        || Yii::$app->user->hasProjectManagerRole()
                        || Yii::$app->user->hasProjectManagerJEURole()) ? true : false),
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute([isset($paidUrl['1']) ? $paidUrl['1'] : 'javascript:void()']),
                    'name' => 'Paid',
                    'visibility' => ((Yii::$app->user->can(AuthItem::PAID_STUDENT)
                        || Yii::$app->user->can(AuthItem::VIEW_PM_PAID_STUDENT)) ? true : false),
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute([isset($unpaidUrl['1']) ? $unpaidUrl['1'] : 'javascript:void()']),
                    'name' => 'Unpaid',
                    'visibility' => ((Yii::$app->user->can(AuthItem::UNPAID_STUDENT)
                        || Yii::$app->user->can(AuthItem::VERIFIER_UNPAID_STUDENTS) 
                        || Yii::$app->user->can(AuthItem::VIEW_PM_UNPAID_STUDENT)) ? true : false),
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute([isset($approvedUrl['1']) ? $approvedUrl['1'] : 'javascript:void()']),
                    'name' => 'Approved',
                    'visibility' => ((!Yii::$app->user->hasAdminRole()) && (Yii::$app->user->can(AuthItem::ONDEMAND_CHECKER_APPROVED_STUDENTS) 
                        || Yii::$app->user->can(AuthItem::NEPIA_CHECKER_APPROVED_STUDENTS) 
                        || Yii::$app->user->can(AuthItem::APPROVED_STUDENTS) 
                        || Yii::$app->user->can(AuthItem::ONDEMAND_MAKER_APPROVED_STUDENTS) 
                        || Yii::$app->user->can(AuthItem::NEPIA_MAKER_APPROVED_STUDENTS)
                        || Yii::$app->user->can(AuthItem::VIEW_ADMISSION_APPROVER_APPROVED_STUDENT)
                        || Yii::$app->user->can(AuthItem::VERIFIER_APPROVED_STUDENTS)
                        || Yii::$app->user->can(AuthItem::VIEW_ADMISSION_VERIFIER_APPROVED_STUDENT)
                        || Yii::$app->user->can(AuthItem::STUDY_CENTER_APPROVED)
                        || Yii::$app->user->can(AuthItem::VIEW_NODAL_APPROVED_STUDENTS)
                        || Yii::$app->user->can(AuthItem::VIEW_PM_APPROVED_STUDENT)) ? true : false),
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/modules/study-center/oosc-unpaid']),
                    'name' => 'OOSC Unpaid',
                    'visibility' => Yii::$app->user->can(AuthItem::OOSC_UNPAID) && !Yii::$app->user->hasAdminRole()
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Yii::$app->params['domain'] . '/auth/impersonate?guid=' . Yii::$app->user->identity->guid,
                    'name' => 'Register Student',
                    'visibility' => Yii::$app->user->isStudentRegistrationEnabled()
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/existing-student/index']),
                    'name' => 'Existing Student',
                    'visibility' => Yii::$app->user->can(AuthItem::EXISTING_STUDENT_VIEW)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/student/deleted-index']),
                    'name' => 'Deleted Student',
                    'visibility' => Yii::$app->user->can(AuthItem::VIEW_DELETE_STUDENT)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute([isset($exportUrl['1']) ? $exportUrl['1'] : 'javascript:void()']),
                    'name' => 'Export',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDENT_SECRECY)
                ],

                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/student/all-activity']),
                    'name' => 'Student Activity',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDENT_ALL_ACTIVITY)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/student/activity-report']),
                    'name' => 'User Activity',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDENT_ACTIVITY_REPORT)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/student/exam-fee-paid']),
                    'name' => 'Exam Fee Paid',
                    'visibility' => Yii::$app->user->can(AuthItem::EXAM_FEE_PAID)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/student/recheck-fee-paid']),
                    'name' => 'Recheck/Re-eval Fee Paid',
                    'visibility' => Yii::$app->user->can(AuthItem::RECHECK_FEE_PAID)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/student/tma-list']),
                    'name' => 'TMA List',
                    'visibility' => Yii::$app->user->can(AuthItem::TMA_LIST)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/exam-on-demand/create']),
                    'name' => 'Book OnDemand',
                    'visibility' => Yii::$app->user->can(AuthItem::EXAM_ON_DEMAND_ADD)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/student-result/student-result']),
                    'name' => 'OBE Result Summary',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDENT_RESULT_VIEW)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['address-export/index']),
                    'name' => 'Address Export',
                    'visibility' => Yii::$app->user->can(AuthItem::ADDRESS_EXPORT_VIEW)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['export/index']),
                    'name' => 'Photo/Subject Export',
                    'visibility' => Yii::$app->user->can(AuthItem::EXPORT_STUDENT_VIEW)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/student/student-video-screen']),
                    'name' => 'Student Video Screen',
                    'visibility' => Yii::$app->user->can(AuthItem::VIEW_STUDENT_VIDEO_SCREEN)
                ],
            ],
        ];
        $this->menu['master'] = [
            'icon' => 'fa fa-server',
            'url' => 'javascript:void()',
            'name' => 'Masters',
            'visibility' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole(),
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/course/index']),
                    'name' => 'Course',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::COURSE)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/course-group/index']),
                    'name' => 'Course Group',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::COURSE_GROUP)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/subject/index']),
                    'name' => 'Subject',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::SUBJECT)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/course-group-subject/index']),
                    'name' => 'Course Group Subject',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::COURSE_GROUP_SUBJECT)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/course-medium/index']),
                    'name' => 'Course Medium',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::COURSE_MEDIUM)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/board/index']),
                    'name' => 'Board',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::BOARD)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/medium/index']),
                    'name' => 'Medium',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::MEDIUM)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/banner/index']),
                    'name' => 'Banner',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::BANNER)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/event/index']),
                    'name' => 'Event',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::EVENT)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/lab-practical/index']),
                    'name' => 'Lab Practical',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::LAB_PRACTICAL)
                ],
                [
                    'icon' => 'fa fa-list',
                    'url' => Url::toRoute(['/otp-log/index']),
                    'name' => 'OTP Log Summary',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::OTP_LOG)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/result-correction/index']),
                    'name' => 'Result Correction',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::RESULT_CORRECTION)
                ]
            ],
        ];
        $this->menu['video-gallery'] = [
            'icon' => 'fa fa-angle-double-right',
            'url' => Url::toRoute(['/video-gallery/index']),
            'name' => 'Video Gallery',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::VIDEO_GALLERY)
        ];
        $this->menu['log-student-delete'] = [
            'icon' => 'fa fa-list',
            'url' => Url::toRoute(['/log-student-delete/index']),
            'name' => 'Log Student Delete Summary',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::LOG_STUDENT_DELETE),
        ];
        $this->menu['dashboard-notification'] = [
            'icon' => 'fa fa-user',
            'url' => 'javascript:void(0)',
            'name' => 'Dashboard Notification',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::DASHBOARD_NOTIFICATION),
            'children' => [                    
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/dashboard-notification/index']),
                    'name' => 'Notification',
                    'visibility' => Yii::$app->user->can(AuthItem::DASHBOARD_NOTIFICATION_VIEW),
                ],
            ],
        ];
        $this->menu['study_center_datesheet'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => 'javascript:void()',
            'name' => 'Study Center Datesheet',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE_DATESHEET),
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/study-center-datesheet/index']),
                    'name' => 'Summary',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDY_CENTRE_DATESHEET_VIEW),
                ],
            ],
        ];
        $this->menu['student-connection'] = [
            'icon' => 'fa fa-comment',
            'url' => Url::toRoute(['/student-connection/index']),
            'name' => 'Message Log',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::STUDENT_CONNECTION),
        ];
        $this->menu['study_centre_subject'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => 'javascript:void()',
            'name' => 'Vocational Subjects',
            'visibility' => Yii::$app->user->isObeStudyCenter(),
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/study-centre-subject/study-centre-subject-save']),
                    'name' => 'Vocational Subjects',
                    'visibility' => Yii::$app->user->isObeStudyCenter(),
                ],
            ],
        ];
        $this->menu['reset-password'] = [
            'icon' => 'fa fa-key',
            'url' => Url::toRoute(['/user/reset-study-center-password']),
            'name' => 'Reset AI Password',
            'visibility' => Yii::$app->user->can(AuthItem::RESET_STUDY_CENTER_PASSWORD),
        ];
        $summaryUrl = [
            Yii::$app->user->hasRegionalCenterRole() => '/modules/regional/index',
            Yii::$app->user->hasExamCenterRole() => '/modules/exam-center/summary',
            Yii::$app->user->hasExaminerRole() => '/modules/examiner/summary',
        ];
        $this->menu['summary'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute([isset($summaryUrl['1']) ? $summaryUrl['1'] : 'javascript:void()']),
            'name' => 'Summary',
            'visibility' => (((Yii::$app->user->can(AuthItem::REGIONAL_VIEW)
                || Yii::$app->user->can(AuthItem::EXAM_CENTER_SUMMARY)
                || Yii::$app->user->can(AuthItem::VIEW_SUMMARY)) && !Yii::$app->user->hasAdminRole() ) ? true : false),
        ];
        $tmaReceivedListUrl = [
            Yii::$app->user->hasRcExaminationRole() => '/modules/maker/tma-received-list',
            Yii::$app->user->hasSubAdminRole() => '/student/tma-received-list',
            Yii::$app->user->hasAllRcExaminationRole() => '/modules/maker/tma-received-list',
        ];
        $tmaReceivedArchivedListUrl = [
            Yii::$app->user->hasRcExaminationRole() => '/modules/maker/tma-archived-received-list',
            Yii::$app->user->hasSubAdminRole() => '/student/tma-archived-received-list',
            Yii::$app->user->hasAllRcExaminationRole() => '/modules/maker/tma-archived-received-list',
        ];
        $tmaLateFeeReceivedListUrl = [
            Yii::$app->user->hasRcExaminationRole() => '/modules/maker/tma-late-fee-received-list',
            Yii::$app->user->hasSubAdminRole() => '/student/tma-late-fee-received-list',
            Yii::$app->user->hasAllRcExaminationRole() => '/modules/maker/tma-late-fee-received-list',
        ];
        $this->menu['TMA Receivng'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => 'javascript:void()',
            'name' => 'TMA Receiving Manager',
            'visibility' => (!Yii::$app->user->hasAdminRole()) && 
            (Yii::$app->user->can(AuthItem::STUDENT_TMA_RECIEVED_LIST) 
            || Yii::$app->user->can(AuthItem::STUDENT_TMA_ARCHIVED_RECIEVED_LIST)
            || Yii::$app->user->can(AuthItem::STUDENT_TMA_LATE_FEE_RECIEVED_LIST)
            || Yii::$app->user->hasSubAdminRole()) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute([isset($tmaReceivedListUrl['1']) ? $tmaReceivedListUrl['1'] : 'javascript:void()']),
                    'name' => 'Current Session Students',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDENT_TMA_RECIEVED_LIST) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute([isset($tmaReceivedArchivedListUrl['1']) ? $tmaReceivedArchivedListUrl['1'] : 'javascript:void()']),
                    'name' => 'Previous Year Students',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDENT_TMA_ARCHIVED_RECIEVED_LIST) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute([isset($tmaLateFeeReceivedListUrl['1']) ? $tmaLateFeeReceivedListUrl['1'] : 'javascript:void()']),
                    'name' => 'Late Fee Students',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDENT_TMA_LATE_FEE_RECIEVED_LIST) ? true : false,
                ],
            ],
        ];
        $tmaListUrl = [
            Yii::$app->user->hasRcExaminationRole() => '/modules/maker/tma-list',
            Yii::$app->user->hasSubAdminRole() => '/student/tma-list',
            Yii::$app->user->hasAllRcExaminationRole() => '/modules/maker/tma-list',
        ];
        $tmaArchivedListUrl = [
            Yii::$app->user->hasRcExaminationRole() => '/modules/maker/tma-archived-list',
            Yii::$app->user->hasSubAdminRole() => '/student/tma-archived-list',
            Yii::$app->user->hasAllRcExaminationRole() => '/modules/maker/tma-archived-list',
        ];
        $tmaLateFeeListUrl = [
            Yii::$app->user->hasRcExaminationRole() => '/modules/maker/tma-late-fee-list',
            Yii::$app->user->hasSubAdminRole() => '/student/tma-late-fee-list',
            Yii::$app->user->hasAllRcExaminationRole() => '/modules/maker/tma-late-fee-list',
        ];
        $this->menu['TMA Marking'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => 'javascript:void()',
            'name' => 'TMA Manager',
            'visibility' => (!Yii::$app->user->hasAdminRole()) && 
            (Yii::$app->user->can(AuthItem::TMA_LIST) 
            || Yii::$app->user->can(AuthItem::STUDENT_TMA_ARCHIEVED_LIST)
            || Yii::$app->user->can(AuthItem::STUDENT_TMA_LATE_FEE_LIST)
            || Yii::$app->user->hasSubAdminRole()) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute([isset($tmaListUrl['1']) ? $tmaListUrl['1'] : 'javascript:void()']),
                    'name' => 'Current Session Students',
                    'visibility' => Yii::$app->user->can(AuthItem::TMA_LIST)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute([isset($tmaArchivedListUrl['1']) ? $tmaArchivedListUrl['1'] : 'javascript:void()']),
                    'name' => 'Previous Year Students',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDENT_TMA_ARCHIEVED_LIST)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute([isset($tmaLateFeeListUrl['1']) ? $tmaLateFeeListUrl['1'] : 'javascript:void()']),
                    'name' => 'Late Fee Students',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDENT_TMA_LATE_FEE_LIST)
                ],

            ],
        ];
        $this->menu['existing-student-tma'] = [
            'icon' => 'fa fa-list',
            'url' => Url::toRoute(['/existing-student/tma-list']),
            'name' => 'Existing Student TMA',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::EXISTING_STUDENT_TMA_LIST),
        ];
        $this->menu['tma-upload'] = [
            'icon' => 'fa fa-file-upload',
            'url' => 'javascript:void()',
            'name' => 'TMA Upload',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::TMA),
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/tma/index']),
                    'name' => 'Summary',
                    'visibility' => Yii::$app->user->can(AuthItem::TMA_VIEW)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/tma/upload-tma']),
                    'name' => 'Tma Upload',
                    'visibility' => Yii::$app->user->can(AuthItem::UPLOAD_TMA)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/student-subject-tma-log/index']),
                    'name' => 'Tma Uploaded By Student Activity',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDENT_SUBJECT_TMA_LOG_VIEW)
                ],
            ],
        ];
        $this->menu['tma_reallocation'] = [
            'icon' => 'fa fa-list',
            'url' => Url::toRoute(['/student/rc-and-ai-wise-re-allocate-tma']),
            'name' => 'TMA Re-Allocation Process',
            'visibility' => (Yii::$app->user->can(AuthItem::RC_AND_AI_WISE_RE_ALLOCATE_TMA)) ? true : false,
        ];

        $this->menu['un_allocate_tma'] = [
            'icon' => 'fa fa-list',
            'url' => Url::toRoute(['/student/allocated-and-un-evaluated-tma']),
            'name' => 'Un-Allocate TMA',
            'visibility' => (Yii::$app->user->can(AuthItem::STUDENT_ALLOCATED_AND_UNEVALUATED_TMA)) ? true : false,
        ];

        $tmaAllocationUrl = [
            Yii::$app->user->hasSubAdminRole() => '/student/tma-student-subject-list',
            Yii::$app->user->hasStudyCenterRole() => '/modules/study-center/tma-student-subject-list',
        ];
        $this->menu['TMA_Marking'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => 'javascript:void()',
            'name' => 'TMA Marking',
            'visibility' => ((Yii::$app->user->can(AuthItem::STUDENT_TMA_SUBJECT_LIST)
                || Yii::$app->user->can(AuthItem::STUDENT_TMA_MAPPED_SUBJECT_LIST)
                || Yii::$app->user->can(AuthItem::VIEW_TMA_LISTING)) ? true : false),
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute([isset($tmaAllocationUrl['1']) ? $tmaAllocationUrl['1'] : 'javascript:void()']),
                    'name' => 'TMA Allocation',
                    'visibility' => (Yii::$app->user->can(AuthItem::STUDENT_TMA_SUBJECT_LIST)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/modules/study-center/tma-mapped-student-subject-list']),
                    'name' => 'Mapped Students TMA Allocation',
                    'visibility' => (Yii::$app->user->can(AuthItem::STUDENT_TMA_MAPPED_SUBJECT_LIST)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/modules/subject-expert/tma-listing']),
                    'name' => 'TMA Listing',
                    'visibility' => (Yii::$app->user->can(AuthItem::VIEW_TMA_LISTING)) ? true : false,
                ],
            ],
        ];
        $this->menu['eservice'] = [
            'icon' => 'fa fa-universal-access',
            'url' => Url::toRoute(['/eservice/index']),
            'name' => 'E-Service',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::ESERVICE) ? true : false,
        ];
        $studentEserviceUrl = [
            Yii::$app->user->hasAdminRole() => '/student-eservice/index',
            Yii::$app->user->hasSubAdminRole() => '/student-eservice/index',
            Yii::$app->user->hasOnDemandCheckerRole() => '/ondemand/eservice-checker',
            Yii::$app->user->hasOnDemandMakerRole() => '/ondemand/eservice-maker',
            Yii::$app->user->hasMakerRole() => '/modules/eservice-maker',
            Yii::$app->user->hasStudentEserviceApproverRole() => '/modules/eservice-maker',
            Yii::$app->user->hasAsstSSSRole() => '/modules/eservice-maker',
            Yii::$app->user->hasSOSSSRole() => '/modules/eservice-maker',
            Yii::$app->user->hasJDSSSRole() => '/modules/eservice-maker',
            Yii::$app->user->hasEvalVerifierRole() => '/modules/eservice-maker',
            Yii::$app->user->hasStudentEserviceMakerRole() => '/modules/eservice-maker',
            Yii::$app->user->hasVerifierRole() => '/modules/eservice-verifier',
            Yii::$app->user->hasStudentEserviceVerifierRole() => '/modules/eservice-verifier',
            Yii::$app->user->hasStudentEserviceViewerRole() => '/modules/eservice-verifier',
        ];
        $this->menu['student-eservices'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => Url::toRoute([isset($studentEserviceUrl['1']) ? $studentEserviceUrl['1'] : 'javascript:void()']),
            'name' => 'Student E-Services',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::STUDENT_ESERVICE) ? true : false,
        ];
        $studentResultCorrectionUrl = [
            Yii::$app->user->hasAdminRole() => '/student-result-correction/index',
            Yii::$app->user->hasRCellStaffRole() => '/modules/result-correction/index',
            Yii::$app->user->hasResultCorrectionVeRole() => '/modules/result-correction/index',
            Yii::$app->user->hasDdEvaluationRole() => '/modules/result-correction/index',
            Yii::$app->user->hasSpotEvaluationCentreRole() => '/modules/result-correction/index',
        ];
        $this->menu['student-result-correction'] = [
            'icon' => 'fa fa-universal-access',
            'url' => Url::toRoute([isset($studentResultCorrectionUrl['1']) ? $studentResultCorrectionUrl['1'] : 'javascript:void()']),
            'name' => 'Student Result Correction',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::STUDENT_RESULT_CORRECTION) ? true : false,
        ];
        $this->menu['award-entry'] = [
            'icon' => 'fa fa-trophy',
            'url' => 'javascript:void()',
            'name' => 'Award Entry',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::AWARD_ENTRY) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/award-entry/import']),
                    'name' => 'Import',
                    'visibility' => (Yii::$app->user->can(AuthItem::IMPORT_AWARD_ENTRY)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/award-entry/index']),
                    'name' => 'Summary',
                    'visibility' => (Yii::$app->user->can(AuthItem::AWARD_ENTRY_VIEW)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/award-entry/media-index']),
                    'name' => 'Uploaded File Summary',
                    'visibility' => (Yii::$app->user->can(AuthItem::AWARD_ENTRY_VIEW_MEDIA)) ? true : false,
                ],
            ],
        ];
        $this->menu['practical-award-entry'] = [
            'icon' => 'fa fa-file',
            'url' => Url::toRoute(['/summative-assessment/index']),
            'name' => 'Practical Award Entry',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::SUMMATIVE_ASSESSMENT) ? true : false,
        ];

        $this->menu['pcp-allocation'] = [
            'icon' => 'fa fa-list',
            'url' => 'javascript:void()',
            'name' => 'PCP Centre Allocation',
            'visibility' => Yii::$app->user->can(AuthItem::PCP_ALLOCATION_VIEW) || Yii::$app->user->can(AuthItem::NOTIFICATION_PCP_CENTRE) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/modules/pcp-allocation/index']),
                    'name' => 'Allocation Process',
                    'visibility' => Yii::$app->user->can(AuthItem::PCP_ALLOCATION_VIEW) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/notification/pcp-centre']),
                    'name' => 'Allocation Report',
                    'visibility' => Yii::$app->user->can(AuthItem::NOTIFICATION_PCP_CENTRE) ? true : false,
                ],
            
            ],
        ];
        $this->menu['toc-manager'] = [
            'icon' => 'fa fa-list',
            'url' => 'javascript:void()',
            'name' => 'TOC Manager',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::TOC_MANAGER) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/toc-manager/index']),
                    'name' => 'Summary',
                    'visibility' => (Yii::$app->user->can(AuthItem::TOC_MANAGER_VIEW)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/toc-manager/export-raw']),
                    'name' => 'Export',
                    'visibility' => (Yii::$app->user->can(AuthItem::TOC_EXPORT_RAW)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/toc-manager/export']),
                    'name' => 'Export (Result Cell)',
                    'visibility' => (Yii::$app->user->can(AuthItem::TOC_EXPORT_LIST)) ? true : false,
                ],
            ],
        ];
        $this->menu['subject-expert'] = [
            'icon' => 'fa fa-user',
            'url' => 'javascript:void(0)',
            'name' => 'Subject Expert',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::SUBJECT_EXPERT) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/subject-expert/index']),
                    'name' => 'Summary',
                    'visibility' => (Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_VIEW)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/subject-expert/basic-details']),
                    'name' => 'Add',
                    'visibility' => (Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_BASIC_DETAIL)) ? true : false,
                ]
            ],
        ];
        $this->menu['refund-manager'] = [
            'icon' => 'fa fa-list',
            'url' => 'javascript:void()',
            'name' => 'Refund Manager',
            'visibility' => (Yii::$app->user->hasModulePermission(AuthItem::REFUND)
                || Yii::$app->user->hasModulePermission(AuthItem::MODULE_CSC_WALLET)) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/refund/index']),
                    'name' => 'Transaction Summary',
                    'visibility' => (Yii::$app->user->can(AuthItem::REFUND_VIEW)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/refund/summary']),
                    'name' => 'Refund Summary',
                    'visibility' => (Yii::$app->user->can(AuthItem::REFUND_SUMMARY)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/modules/csc-wallet/refund-summary']),
                    'name' => 'Existing Transactions',
                    'visibility' => (Yii::$app->user->can(AuthItem::VIEW_REFUND)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/modules/csc-wallet/other-refund-summary']),
                    'name' => 'Non Existing Transactions',
                    'visibility' => (Yii::$app->user->can(AuthItem::VIEW_OTHER_REFUND)) ? true : false,
                ],
            ],
        ];
        $this->menu['study-center-refund-manager'] = [
            'icon' => 'fa fa-list',
            'url' => 'javascript:void()',
            'name' => 'Study Centre Refund Manager',
            'visibility' => (Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE_REFUND)) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/study-centre-refund/index']),
                    'name' => 'Transaction Summary',
                    'visibility' => (Yii::$app->user->can(AuthItem::STUDY_CENTRE_REFUND_VIEW)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/study-centre-refund/summary']),
                    'name' => 'Refund Summary',
                    'visibility' => (Yii::$app->user->can(AuthItem::STUDY_CENTRE_REFUND_SUMMARY)) ? true : false,
                ],
            ],
        ];
        $this->menu['mis- csc-wallet'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/modules/csc-wallet/index']),
            'name' => 'MIS CSC Wallet',
            'visibility' => (Yii::$app->user->hasModulePermission(AuthItem::MODULE_CSC_WALLET)) ? true : false,
        ];

        $this->menu['process-refund'] = [
            'icon' => 'fa fa-money',
            'url' => Url::toRoute(['/modules/csc-wallet/process-refund']),
            'name' => 'Process Refund',
            'visibility' => (Yii::$app->user->hasModulePermission(AuthItem::MODULE_CSC_WALLET)) ? true : false,
        ];
        $this->menu['transaction'] = [
            'icon' => 'fa fa-money',
            'url' => Url::toRoute(['/transaction/index']),
            'name' => 'Transaction Status',
            'visibility' => (Yii::$app->user->hasModulePermission(AuthItem::TRANSACTION)) ? true : false,
        ];
        $this->menu['other-transaction'] = [
            'icon' => 'fa fa-money-bill-alt',
            'url' => Url::toRoute(['/other-transaction/index']),
            'name' => 'AI Transactions',
            'visibility' => (Yii::$app->user->hasModulePermission(AuthItem::OTHER_TRANSACTION)) ? true : false,
        ];
        $this->menu['bulk_transaction'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => 'javascript:void()',
            'name' => 'Bulk Transactions',
            'visibility' => (Yii::$app->user->hasModulePermission(AuthItem::BULK_TRANSACTION)) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/bulk-transaction/index']),
                    'name' => 'Summary',
                    'visibility' => (Yii::$app->user->can(AuthItem::BULK_TRANSACTION_VIEW)) ? true : false,
                ],
            ],
        ];
        $this->menu['cache-bust'] = [
            'icon' => 'fa fa-file',
            'url' => Url::toRoute(['/student/clear-cache']),
            'name' => 'Clear Cache',
            'visibility' => Yii::$app->user->hasAdminRole()  ? true : false,
        ];

        
        $this->menu['user'] = [
            'icon' => 'fa fa-user-plus',
            'url' => 'javascript:void(0);',
            'name' => 'User Manager',
            'visibility' => (Yii::$app->user->hasModulePermission(AuthItem::USER)) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-recycle',
                    'url' => Url::toRoute(['/user/index']),
                    'name' => 'Summary',
                    'visibility' => (Yii::$app->user->hasModulePermission(AuthItem::USER)) ? true : false,
                ],
                [
                    'icon' => 'fa fa fa-key',
                    // 'url' => Url::toRoute(['/role']),
                    'url' => Url::toRoute(['/auth-item']),
                    'name' => 'User Roles',
                    'visibility' => (Yii::$app->user->can(AuthItem::ROLE_VIEW)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-list',
                    'url' => Url::toRoute(['/user-activity/index']),
                    'name' => 'User Activity',
                    'visibility' => (Yii::$app->user->can(AuthItem::USER_ACTIVITY_VIEW)) ? true : false,
                ],
            ],
        ];
        $resultSummaryUrl = [
            Yii::$app->user->hasStudyCenterRole() => '/modules/student-result/student-result',
            Yii::$app->user->hasAllRcExaminationRole() => '/modules/maker/result-summary',
            Yii::$app->user->hasRcExaminationRole() => '/modules/maker/result-summary',
        ];
        $this->menu['result-summary'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute([isset($resultSummaryUrl['1']) ? $resultSummaryUrl['1'] : 'javascript:void(0);']),
            'name' => 'Result Summary',
            'visibility' => ((Yii::$app->user->can(AuthItem::STUDENT_RESULT_VIEW) || Yii::$app->user->can(AuthItem::STUDENT_RESULT_SUMMARY)) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];
        $this->menu['attendance-pdf'] = [
            'icon' => 'fa fa-users',
            'url' => Url::toRoute(['/modules/exam-center/ode-attendance']),
            'name' => 'Attendance (pdf)',
            'target' => '_blank',
            'visibility' => (Yii::$app->user->can(AuthItem::EXAM_CENTER_ODE_SUMMARY) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];
        $this->menu['map-practical-center'] = [
            'icon' => 'fa fa-users',
            'url' => Url::toRoute(['/modules/exam-center/map-practical-centre']),
            'name' => 'Map Practical Centre',
            'target' => '_blank',
            'visibility' => (Yii::$app->user->can(AuthItem::EXAM_CENTER_MAP_PRACTICAL_CENTRE) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];
        $this->menu['ode-practical-list'] = [
            'icon' => 'fa fa-users',
            'url' => Url::toRoute(['/modules/exam-center/ode-practical-list']),
            'name' => 'ODE Practical List',
            'target' => '_blank',
            'visibility' => (Yii::$app->user->can(AuthItem::EXAM_CENTER_ODE_PRACTICAL_LIST) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];
        $this->menu['attendance-unsorted'] = [
            'icon' => 'fa fa-file-pdf-o',
            'url' => Url::toRoute(['/modules/exam-center/unsorted-attendance']),
            'name' => 'Unsorted Attendance (pdf)',
            'target' => '_blank',
            'visibility' => (Yii::$app->user->can(AuthItem::EXAM_CENTER_UNSORTED_ATTENDANCE) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];
        $this->menu['attendance-csv'] = [
            'icon' => 'fa fa-file-excel-o',
            'url' => Url::toRoute(['/modules/exam-center/csv-attendance']),
            'name' => 'Attendance (csv)',
            'visibility' => (Yii::$app->user->can(AuthItem::EXAM_CENTER_CSV_ATTENDANCE) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];
        $this->menu['attendance-unsorted-csv'] = [
            'icon' => 'fa fa-file-excel-o',
            'url' => Url::toRoute(['/modules/exam-center/csv-unsorted-attendance']),
            'name' => 'Unsorted Attendance (csv)',
            'visibility' => (Yii::$app->user->can(AuthItem::EXAM_CENTER_CSV_UNSORTED_ATTENDANCE) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];
        $this->menu['attendance'] = [
            'icon' => 'fa fa-graduation-cap',
            'url' => Url::toRoute(['/exam/attendance']),
            'name' => 'Mark Attendance',
            'visibility' => (Yii::$app->user->can(AuthItem::ATTENDANCE_VIEW) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];
        $this->menu['practical-attendance'] = [
            'icon' => 'fa fa-file',
            'url' => Url::toRoute(['/modules/exam-center/practical-attendance']),
            'name' => 'Practical Attendance',
            'target' => '_blank',
            'visibility' => (Yii::$app->user->can(AuthItem::EXAM_CENTER_PRACTICAL_ATTENDANCE) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];

        $urlAdd = 'https://examsadmin.nios.ac.in';
        $studyCenterId = Yii::$app->user->getStudyCenter();
        if(!empty($studyCenterId)){
            $studyCenterCode = StudyCenter::getCode($studyCenterId);
            if(!empty($studyCenterCode)){
                $valid = time() + (5 * 60); //5 min
                $token = md5(Yii::$app->security->generateRandomString(32)) . '_' . $valid;
                $urlAdd = 'https://examsadmin.nios.ac.in/auth/study-centre-login'.'?code='.$studyCenterCode.'&otp='. $token;
            }
        }
        $practAttendUrl = [
            Yii::$app->user->hasStudyCenterRole() => $urlAdd,
            Yii::$app->user->hasAdminRole() => 'https://examsadmin.nios.ac.in',
            Yii::$app->user->hasMakerRole() => 'https://examsadmin.nios.ac.in',
            
        ];
        $this->menu['practical-Attendances'] = [
            'icon' => 'fa fa-book',
            'url' => isset($practAttendUrl['1']) ? $practAttendUrl['1'] : 'javascript:void()',
            'name' => 'Practical Attendance',
            'target' => '_blank',
            'visibility' => (Yii::$app->user->hasAdminRole() 
                || Yii::$app->user->hasMakerRole()
                || (Yii::$app->user->hasStudyCenterRole() && !Yii::$app->user->isObeStudyCenter())) ? true : false,
        ];
        $this->menu['fa-entry'] = [
            'icon' => 'fa fa-book',
            'url' => $urlAdd,
            'name' => 'FA Entry',
            'target' => '_blank',
            'visibility' => (Yii::$app->user->hasStudyCenterRole() && !Yii::$app->user->isObeStudyCenter()) ? true : false,
        ];
        $this->menu['study-center-list'] = [
            'icon' => 'fa fa-list',
            'url' => Url::toRoute(['/modules/study-center/study-center-list']),
            'name' => 'Study Center List',
            'visibility' => (Yii::$app->user->can(AuthItem::STUDY_CENTER_LIST)) ? true : false,
        ];
        $this->menu['pcp'] = [
            'icon' => 'fa fa-list',
            'url' => 'javascript:void()',
            'name' => 'PCP',
            'visibility' => ((Yii::$app->user->can(AuthItem::STUDY_CENTER_PCP_SCHEDULE_STUDENT_COUNT)
                || Yii::$app->user->can(AuthItem::STUDY_CENTER_BATCH)
                || Yii::$app->user->can(AuthItem::STUDY_CENTER_CALENDAR)) 
                && !Yii::$app->user->hasAdminRole()) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/modules/study-center/pcp-schedule-student-count']),
                    'name' => 'Batch Creation',
                    'visibility' => (Yii::$app->user->can(AuthItem::STUDY_CENTER_PCP_SCHEDULE_STUDENT_COUNT)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/modules/study-center/batch']),
                    'name' => 'Batch',
                    'visibility' => (Yii::$app->user->can(AuthItem::STUDY_CENTER_BATCH)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/modules/study-center/calendar']),
                    'name' => 'Calendar',
                    'visibility' => (Yii::$app->user->can(AuthItem::STUDY_CENTER_CALENDAR)) ? true : false,
                ],
            ],
        ];
        $this->menu['edit-profile'] = [
            'icon' => 'fa fa-edit',
            'url' => Url::toRoute(['/modules/study-center/edit-profile']),
            'name' => 'Edit Profile',
            'visibility' => (Yii::$app->user->can(AuthItem::STUDY_CENTER_EDIT_PROFILE) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];
        $this->menu['renew-fees'] = [
            'icon' => 'fa fa-edit',
            'url' => Url::toRoute(['/modules/study-center/renewal']),
            'name' => 'Renew Fees',
            'visibility' => (Yii::$app->user->can(AuthItem::STUDY_CENTER_RENEWAL) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];
        $this->menu['accreditation'] = [
            'icon' => 'fa fa-list',
            'url' => Url::toRoute(['/modules/study-center/accreditation-save']),
            'name' => 'Accreditation Form',
            'visibility' => (Yii::$app->user->can(AuthItem::STUDY_CENTER_ACCREDITATION_SAVE) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];
        $this->menu['mark-attendance'] = [
            'icon' => 'fa fa-users',
            'url' => Url::toRoute(['/modules/exam-center/mark-attendance']),
            'name' => 'Mark Attendance',
            'visibility' => (Yii::$app->user->can(AuthItem::EXAM_CENTER_MARKED_ATTENDANCE) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];
        $this->menu['attendance-sheet'] = [
            'icon' => 'fa fa-window-restore"',
            'url' => 'javascript:void()',
            'name' => 'Attendance Sheet',
            'visibility' => ((Yii::$app->user->can(AuthItem::ATTENDANCE_DOWNLOAD)
                || Yii::$app->user->can(AuthItem::ATTENDANCE_VIEW)
                || Yii::$app->user->hasPublicExamCenterRole()) 
            && !Yii::$app->user->hasAdminRole()) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/exam/attendance/download']),
                    'name' => 'Download Sheet',
                    'visibility' => (Yii::$app->user->can(AuthItem::ATTENDANCE_DOWNLOAD)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/exam/attendance']),
                    'name' => 'Mark Attendance',
                    'visibility' => (Yii::$app->user->can(AuthItem::ATTENDANCE_VIEW)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/exam/public-exam-center/attendance']),
                    'name' => 'View Attendance',
                    'visibility' => (Yii::$app->user->hasPublicExamCenterRole()) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/exam/public-exam-center/calendar']),
                    'name' => 'View Calendar',
                    'visibility' => (Yii::$app->user->hasPublicExamCenterRole()) ? true : false,
                ],
            ],
        ];
        $viewAttendanceUrl = [
            Yii::$app->user->hasAdminRole() => '/student/attendance',
            Yii::$app->user->hasSubAdminRole() => '/student/attendance',
            Yii::$app->user->hasMakerRole() => '/modules/maker/attendance',
        ];
        $this->menu['public-exam'] = [
            'icon' => 'fa fa-list',
            'url' => 'javascript:void()',
            'name' => 'Public Exam',
            'visibility' => Yii::$app->user->can(AuthItem::DOWNLOAD_ATTENDANCE) 
                || Yii::$app->user->can(AuthItem::STUDENT_ATTENDANCE)
                || Yii::$app->user->can(AuthItem::PUBLIC_EXAM_CENTER)  ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-download',
                    'url' => Url::toRoute(['/exam/attendance/download-attendance']),
                    'name' => 'Download Sheet',
                    'visibility' => (Yii::$app->user->can(AuthItem::DOWNLOAD_ATTENDANCE)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute([isset($viewAttendanceUrl['1']) ? $viewAttendanceUrl['1'] : '']),
                    'name' => 'View Attendance',
                    'visibility' => (Yii::$app->user->can(AuthItem::STUDENT_ATTENDANCE)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-list',
                    'url' => Url::toRoute(['/modules/regional/public-exam-center']),
                    'name' => 'Public Exam Attendance',
                    'visibility' => (Yii::$app->user->can(AuthItem::PUBLIC_EXAM_CENTER)) ? true : false,
                ],
            ],
        ];
        $this->menu['study-center'] = [
            'icon' => 'fa fa-outdent',
            'url' => 'javascript:void(0);',
            'name' => 'Study Center Manager',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/study-center/index']),
                    'name' => 'Summary',
                    'visibility' => (Yii::$app->user->can(AuthItem::STUDY_CENTRE_VIEW)) ? true : false,
                ],
                [
                    'icon' => 'fa fa fa-random',
                    'url' => Url::toRoute(['/study-center/shift-students']),
                    'name' => 'Shift Students',
                    'visibility' => (Yii::$app->user->can(AuthItem::SHIFT_STUDENTS)) ? true : false,
                ],
                [
                    'icon' => 'fa fa-users',
                    'url' => Url::toRoute(['/study-center/create-user']),
                    'name' => 'Create Users',
                    'visibility' => (Yii::$app->user->can(AuthItem::CREATE_USER)) ? true : false,
                ],
            ],
        ];
        $this->menu['regional'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/regional/index']),
            'name' => 'Regional Center',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::REGIONAL_CENTER) ? true : false,
        ];
        
        $this->menu['exam-center'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute(['/exam-center/index']),
            'name' => 'Exam Center',
            'visibility' => Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() ? true : false,
        ];
        
        $this->menu['eaccr'] = [
            'icon' => 'fa fa-server',
            'url' => Url::toRoute(['/ai/center-registration/index']),
            'name' => 'Center Registration',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::CENTRE_REGISTRATION) ? true : false,
        ];
        $this->menu['examcenter'] = [
            'icon' => 'fa fa-server',
            'url' => 'javascript:void(0);',
            'name' => 'On Demand Manager',
            'visibility' => Yii::$app->user->hasAdminRole() ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-server',
                    'url' => Url::toRoute(['/exam-center/index']),
                    'name' => 'Exam Center',
                    'visibility' => Yii::$app->user->can(AuthItem::EXAM_CENTER_VIEW) ? true : false,
                ],
                [
                    'icon' => 'fa fa-server',
                    'url' => Url::toRoute(['/exam-center-practical/index']),
                    'name' => 'Exam Center Practical',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::EXAM_CENTER_PRACTICAL) ? true : false,
                ],
                [
                    'icon' => 'fa fa-server',
                    'url' => Url::toRoute(['/exam-center/exam-seats']),
                    'name' => 'Exam Seats',
                    'visibility' => Yii::$app->user->can(AuthItem::EXAM_SEATS) ? true : false,
                ],
            ],
        ];
        $this->menu['payment-history'] = [
            'icon' => 'fa fa-history',
            'url' => Url::toRoute(['/modules/study-center/payment-history']),
            'name' => 'Payment History',
            'visibility' => Yii::$app->user->can(AuthItem::STUDY_CENTER_PAYMENT_HISTORY) && !Yii::$app->user->hasAdminRole() ? true : false,
        ];

        $this->menu['location'] = [
            'icon' => 'fa fa-location-arrow',
            'url' => 'javascript:void()',
            'name' => 'Location Manager',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::LOCATION) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/location/country']),
                    'name' => 'Country',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::LOCATION_VIEW) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/location/state']),
                    'name' => 'State',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::LOCATION_VIEW) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/location/district']),
                    'name' => 'District',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::LOCATION_VIEW) ? true : false,
                ],
            ],
        ];
        
        $this->menu['setup'] = [
            'icon' => 'fa fa-cogs',
            'url' => 'javascript:void()',
            'name' => 'Setup',
            'visibility' => Yii::$app->user->hasAdminRole() ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/academic-year/index']),
                    'name' => 'Academic Year',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::ACADEMIC_YEAR) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/stream/index']),
                    'name' => 'Stream',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::STREAM) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/block/index']),
                    'name' => 'Block',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::BLOCK) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/block-date/index']),
                    'name' => 'Block Date',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::BLOCK_DATE)
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/list-type/index']),
                    'name' => 'List Type',
                    'visibility' => Yii::$app->user->hasModulePermission(AuthItem::LISTTYPE) ? true : false,
                ],
            ],
        ];
        $this->menu['template'] = [
            'icon' => 'fa fa-cogs',
            'url' => 'javascript:void()',
            'name' => 'Template',
            'visibility' => Yii::$app->user->hasAdminRole() ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/template/email/index']),
                    'name' => 'Email',
                    'visibility' => Yii::$app->user->hasAdminRole() ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/template/sms/index']),
                    'name' => 'Sms',
                    'visibility' => Yii::$app->user->hasAdminRole() ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/template/reason-message/index']),
                    'name' => 'Document',
                    'visibility' => Yii::$app->user->hasAdminRole() ? true : false,
                ],
            ],
        ];

        $studyMaterialDispatchUrl = [
            Yii::$app->user->hasMPDDRole() => '/modules/mpdd/index',
            Yii::$app->user->hasStudyCenterRole() => '/modules/study-center/study-material-dispatch',
        ];
        $this->menu['studymaterial'] = [
            'icon' => 'fas fa-tv',
            'url' => Url::toRoute([isset($studyMaterialDispatchUrl['1']) ? $studyMaterialDispatchUrl['1'] : 'javascript:void()' ]),
            'name' => 'Study Material Dispatch',
            'visibility' => (Yii::$app->user->hasModulePermission(AuthItem::MODULE_MPDD) || Yii::$app->user->can(AuthItem::STUDY_MATERIAL_DISPATCH)) ? true : false,
        ];
        $this->menu['uploadBookStatus'] = [
            'icon' => 'fas fa-upload',
            'url' => Url::toRoute(['/modules/mpdd/upload-book-status']),
            'name' => 'Upload Book Status',
            'visibility' => (Yii::$app->user->can(AuthItem::UPDATE_BOOK_STATUS) && !Yii::$app->user->hasAdminRole()) ? true : false,
        ];
        $this->menu['reports'] = [
            'icon' => 'fa fa-bar-chart',
            'url' => 'javascript:void()',
            'name' => 'Reports',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::REPORT),
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/account']),
                    'name' => 'Accounts',
                    'visibility' => Yii::$app->user->can(AuthItem::ACCOUNT_VIEW) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/rc-wise-report']),
                    'name' => 'Regional Centre Wise',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::RC_WISE_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/study-center-wise-report']),
                    'name' => 'Study Centre Wise',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDY_CENTER_WISE_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/recheck-reval/recheck-report-public-exam']),
                    'name' => 'Recheck/Re-eval Report Public Exam',
                    'visibility' => ((Yii::$app->user->can(AuthItem::RECHECK_REPORT_PUBLIC_EXAM) 
                        || Yii::$app->user->can(AuthItem::REEVAL_REPORT_PUBLIC_EXAM)) ? true : false),
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/recheck-reval/recheck-report-on-demand']),
                    'name' => 'Recheck/Re-eval Report On-Demand',
                    'visibility' => ((Yii::$app->user->can(AuthItem::RECHECK_REPORT_ONDEMAND)
                        || Yii::$app->user->can(AuthItem::REEVAL_REPORT_ONDEMAND)) ? true : false),
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/public-exam/tma']),
                    'name' => 'TMA Report',
                    'visibility' => Yii::$app->user->can(AuthItem::PUBLIC_EXAM_TMA) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/public-exam/exam-fee-report']),
                    'name' => 'Exam Fee Report',
                    'visibility' => Yii::$app->user->can(AuthItem::PUBLIC_EXAM_EXAM_FEE_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/public-exam/admission-course-wise']),
                    'name' => 'Admission Report',
                    'visibility' => Yii::$app->user->can(AuthItem::PUBLIC_EXAM_ADMISSION_COURSE_WISE) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/sc-wise-dril-down-report']),
                    'name' => 'AI wise students',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::SC_WISE_DRIL_DOWN_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/rc-wise-tma-report']),
                    'name' => 'TMA Submission Report',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::RC_WISE_TMA_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/tma-report-subject-wise']),
                    'name' => 'TMA Report Subject Wise',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::TMA_REPORT_SUBJECT_WISE) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/subject-expert-subject-and-medium-wise']),
                    'name' => 'Subject Expert Report',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_SUBJECT_AND_MEDIUM_WISE) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/subject-expert-name-report']),
                    'name' => 'Subject Expert Report',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_NAME_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/tma-status-report']),
                    'name' => 'Tma Status Report',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::TMA_STATUS_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/merged-pcp-centre-report']),
                    'name' => 'Mapped Center Report',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::MERGED_PCP_CENTRE_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/student-and-subject-expert-report-regional-wise']),
                    'name' => 'Tma Uploaded And Subject Expert Report RC Wise',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDENT_AND_SUBJECT_EXPERT_REPORT_REGIONAL_WISE) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/student-and-subject-expert-report']),
                    'name' => 'Tma Uploaded And Subject Expert Report',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::STUDENT_AND_SUBJECT_EXPERT_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/aggregate-tma-upload-report']),
                    'name' => 'Aggregate TMA upload report',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::AGGREGATE_TMA_UPLOAD_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/aggregate-tma-upload-report-ai-wise']),
                    'name' => 'Aggregate TMA upload report AI Wise',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::AGGREGATE_TMA_UPLOAD_REPORT_AI_WISE) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/subject-expert-and-student-name-tma-report']),
                    'name' => 'Subject Expert & Student Name Tma Report',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_AND_STUDENT_NAME_TMA_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/subject-and-subject-expert-name-report-student-wise']),
                    'name' => 'TMA Monitoring Report',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::SUBJECT_AND_SUBJECT_EXPERT_NAME_REPORT_STUDENT_WISE) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/tma-allocation-and-evaluation-status-report']),
                    'name' => 'TMA Allocation and Evaluation Status',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::TMA_ALLOCATION_AND_EVALUATION_STATUS_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/subject-expert-wise-tma-allocation-report']),
                    'name' => 'Subject Expert wise TMA allocation',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_WISE_TMA_ALLOCATION_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/subject-wise-number-of-students-report']),
                    'name' => 'Subject Wise Number Of Students Report',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::SUBJECT_WISE_NUMBER_OF_STUDENTS_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/tma-report/tma-recieved-rc-ai']),
                    'name' => 'TMA Recievced And not Mark Report',
                    'visibility' => Yii::$app->user->can(AuthItem::TMA_RECIEVED_RC_AI) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/tma-report/region-wise-tma-report']),
                    'name' => 'RC wise TMA Recievced And not Mark Report',
                    'visibility' => Yii::$app->user->can(AuthItem::REGION_WISE_TMA_REPORT) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/auth/subject-expert-evaluated-tma-of-other-ai']),
                    'name' => 'Subject Expert Evaluated TMA For Other AI Report',
                    'target' => '_blank',
                    'visibility' => Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_EVALUATED_TMA_FOR_OTHER_AI) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/ode/attendance']),
                    'name' => 'ODE Attendance Report',
                    'visibility' => Yii::$app->user->can(AuthItem::ODE_ATTENDANCE) ? true : false,
                ],
            ],
        ];
        $this->menu['studentreports'] = [
            'icon' => 'fa fa-file-alt',
            'url' => 'javascript:void()',
            'name' => 'Student Reports',
            'visibility' => Yii::$app->user->hasModulePermission(AuthItem::STUDENT_REPORT) ? true : false,
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/student-reports/admission']),
                    'name' => 'Admission Report',
                    'visibility' => Yii::$app->user->can(AuthItem::ADMISSION) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/student-reports/regional-center-wise']),
                    'name' => 'Regional Centre And Study Center Wise',
                    'visibility' => Yii::$app->user->can(AuthItem::REGIONAL_CENTER_WISE) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/student-reports/rc-wise-students']),
                    'name' => 'Regional Centre wise number of students',
                    'visibility' => Yii::$app->user->can(AuthItem::RC_WISE_STUDENTS) ? true : false,
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => Url::toRoute(['/report/student-reports/subject-wise-examfee']),
                    'name' => 'Student list who paid exam fee with subjects',
                    'visibility' => Yii::$app->user->can(AuthItem::SUBJECT_WISE_EXAM_FEE) ? true : false,
                ],

            ],
        ];
        return $this->menu;
    }

    public function run()
    {
        return $this->render('sidebar', [
            'menu' => $this->menu,
        ]);
    }
    
}
