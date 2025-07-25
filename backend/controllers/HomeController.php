<?php

namespace backend\controllers;

use common\models\Course;
use common\models\StudentEservice;
use Yii;

/**
 * Description of HomeController
 *
 * @author Pawan Kumar
 */
class HomeController extends AdminController
{
    public function beforeAction($action)
    {
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (Yii::$app->user->hasPublicExamCenterRole()) {
            return $this->redirect(\yii\helpers\Url::toRoute(['home/exam-center']));
        }

        $view = 'index.php';

        $cacheParams = [
            'forceCache' => true,
            'cacheTime' => 15 * 60, // 15 min
        ];

        $dashboardCacheObj = new \frontend\components\caching\DashboardCache(Yii::$app->user->id, $cacheParams);
        if (($data = $dashboardCacheObj->get())) {
            return $this->render($view, $data);
        }

        $params = [];
        $studyCenterModel = null;
        if (Yii::$app->user->hasRegionalCenterRole() ||
            Yii::$app->user->hasMakerRole() ||
            Yii::$app->user->hasVerifierRole() ||
            Yii::$app->user->hasRcExaminationRole()) {

            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == null || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $params['regionalCode'] = $userConnectionModel['regional_code'];
            $params['isNotNullRegional'] = true;
        }

        if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()) {
            $params['inStreamCode'] = [
                \common\models\Stream::STREAM_3CODE,
                \common\models\Stream::STREAM_4CODE,
            ];
        }
        if (Yii::$app->user->hasStudyCenterRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == null || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $studyCenterModel = \common\models\StudyCenter::findById($userConnectionModel['study_center_id']);
//            if ($studyCenterModel == null || empty($studyCenterModel['nodal_center_code'])) {
//                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//            }
            if ($studyCenterModel == null) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $params['studyCenterId'] = $userConnectionModel['study_center_id'];
            $params['isNotNullStudyCenter'] = true;
            Yii::$app->session->set('ai_logged_in_dashboard_notification', true);

            // if (!empty($studyCenterModel) && empty($studyCenterModel['geo_block_code'])) {
            //     Yii::$app->session->set('ai_geo_block_enter', true);
            // }
        }

        if (Yii::$app->user->hasNodalCenterRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == null || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $studyCenterModel = \common\models\StudyCenter::findById($userConnectionModel['study_center_id']);
            if ($studyCenterModel == null || empty($studyCenterModel['nodal_center_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            //$params['studyCenterId'] = $userConnectionModel['study_center_id'];
            $params['joinStudentStudyCenter'] = 'innerJoin';
            $params['joinStudyCenter'] = 'innerJoin';
            $params['studentStudyCenterPerference'] = 1;
            $params['isNotNullRefNumber'] = true;
            $params['notExistingLearner'] = true;
            $params['studyCenterNodalCenterCode'] = $studyCenterModel['nodal_center_code'];
            $params['streamCode'] = \common\models\Stream::STREAM_1CODE;
            $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_APPROVED;
        }

        if (Yii::$app->user->hasAllRcExaminationRole()) {
            $params['isNotNullRegional'] = true;
        }

        if (Yii::$app->user->hasProjectManagerRole()) {
            $params['isSpecialCategory'] = \common\models\Student::SPECIAL_CATEGORY_SSSLSG;
            $params['formStep'] = \common\models\Student::FORM_STEP_FINAL_SUBMITTED;
        }
        $grahOrder = ['createdDate' => SORT_DESC]; 

        $totalStudents = \common\models\Student::getTotalStudents($params);
        $srSecondaryPaidGraph['graphData'] = '';
        $secondaryPaidGraph['graphData'] = '';
        $secondaryGraph = $this->getLastTenDaysRegistration(\common\models\Course::SECONDARY,\yii\helpers\ArrayHelper::merge(['orderBy' => $grahOrder, 'limit' => 10 ], $params));
        $secondaryPaidGraph = $this->getLastTenDaysRegistration(\common\models\Course::SECONDARY, \yii\helpers\ArrayHelper::merge(['payStatus' => \common\models\Student::PAY_STATUS_PAID, 'orderBy' => $grahOrder, 'limit' => 10 ], $params));
        
        $srSecondaryGraph = $this->getLastTenDaysRegistration(\common\models\Course::SENIOR_SECONDARY, \yii\helpers\ArrayHelper::merge(['orderBy' => $grahOrder, 'limit' => 10 ], $params));
        $srSecondaryPaidGraph = $this->getLastTenDaysRegistration(\common\models\Course::SENIOR_SECONDARY, \yii\helpers\ArrayHelper::merge(['payStatus' => \common\models\Student::PAY_STATUS_PAID, 'orderBy' => $grahOrder, 'limit' => 10 ], $params));
        $obePaidGraph = $this->getLastTenDaysRegistration([Course::OBE_LEVEL_A, Course::OBE_LEVEL_B, Course::OBE_LEVEL_C], \yii\helpers\ArrayHelper::merge(['payStatus' => \common\models\Student::PAY_STATUS_PAID, 'orderBy' => $grahOrder, 'limit' => 10 ], $params));
        $obeGraph = $this->getLastTenDaysRegistration([Course::OBE_LEVEL_A, Course::OBE_LEVEL_B, Course::OBE_LEVEL_C], \yii\helpers\ArrayHelper::merge(['orderBy' => $grahOrder, 'limit' => 10 ], $params));

        $totalEserviceGraph = $this->getLastTenDaysEservice();
        $approvedEserviceGraph = $this->getLastTenDaysEservice(['requestStatus' => StudentEservice::STATUS_APPROVED]);
        $params['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $totalPaidStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_UNPAID;
        $totalUnpaidStudents = \common\models\Student::getTotalStudents($params);

        unset($params['payStatus']);

        // For Secondary
        $params['courseCode'] = \common\models\Course::SECONDARY;
        $totalSecStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $totalSecPaidStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_UNPAID;
        $totalSecUnpaidStudents = \common\models\Student::getTotalStudents($params);

        unset($params['payStatus']);
        // For Senior Secondary
        $params['courseCode'] = \common\models\Course::SENIOR_SECONDARY;
        $totalSrStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $totalSrPaidStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_UNPAID;
        $totalSrUnpaidStudents = \common\models\Student::getTotalStudents($params);

        if (!empty($studyCenterModel) && $studyCenterModel['accreditation_expiry_date'] < date('Y-m-d')) {
            Yii::$app->session->set('ai_logged_in_renewal_notification', true);
        }

        $dashboardArr = [
            'totalStudents' => $totalStudents['total'],
            'totalPaidStudents' => $totalPaidStudents['total'],
            'totalUnpaidStudents' => $totalUnpaidStudents['total'],
            'secondary' => [
                'total' => $totalSecStudents,
                'paid' => $totalSecPaidStudents,
                'unpaid' => $totalSecUnpaidStudents,
                'graph' => [
                    'xLabels' => \yii\helpers\Json::encode($srSecondaryGraph['xLabels']),
                    'graphData' => \yii\helpers\Json::encode($srSecondaryGraph['graphData']),
                    'graphPaidData' => \yii\helpers\Json::encode($srSecondaryPaidGraph['graphData']),
                ],
            ],
            'srSecondary' => [
                'total' => $totalSrStudents,
                'paid' => $totalSrPaidStudents,
                'unpaid' => $totalSrUnpaidStudents,
                'graph' => [
                    'xLabels' => \yii\helpers\Json::encode($secondaryGraph['xLabels']),
                    'graphData' => \yii\helpers\Json::encode($secondaryGraph['graphData']),
                    'graphPaidData' => \yii\helpers\Json::encode($secondaryPaidGraph['graphData']),
                ],
            ],
            'eservice' => [
                'graph' => [
                    'xLabels' => \yii\helpers\Json::encode($totalEserviceGraph['xLabels']),
                    'graphData' => \yii\helpers\Json::encode($totalEserviceGraph['graphData']),
                    'graphApprovedData' => \yii\helpers\Json::encode($approvedEserviceGraph['graphData']),
                ],
            ],
            'obe' => [
                'graph' => [
                    'xLabels' => \yii\helpers\Json::encode($obePaidGraph['xLabels']),
                    'graphPaidData' => \yii\helpers\Json::encode($obePaidGraph['graphData']),
                    'graphData' => \yii\helpers\Json::encode($obeGraph['graphData']),
                ],
            ],
        ];

        //home controller data caching in redis server
        $dashboardCacheObj->set($dashboardArr);
        return $this->render($view, $dashboardArr);
    }

    private function getLastTenDaysRegistration($courseCode, $params = [])
    {
        $queryParams = [
            'fromDate' => date('Y-m-d H:i:s', strtotime('-10 days')),
            'days' => 10,
            'courseCode' => $courseCode,
            'groupBy' => 'createdDate',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ];

        $LastSevenStudents = \common\models\Student::getStudentGraphData(\yii\helpers\ArrayHelper::merge($queryParams, $params));       
        $list = $daysArr = [];
        $sevenDaysArr = \components\Helper::getDaysDates(10);
        foreach ($sevenDaysArr as $days) {
            $daysArr[$days] = date('d M', strtotime($days));
            $list[$days] = 0;
        }

        $xLabels = array_values($daysArr);
        if ($LastSevenStudents !== null) {
            foreach ($LastSevenStudents as $student) {
                if (isset($daysArr[$student['createdDate']])) {
                    $list[$student['createdDate']] = $student['total'];
                }
            }
        }
        $graphData = array_values($list);        
        return [
            'xLabels' => $xLabels,
            'graphData' => $graphData,
        ];
    }

    private function getLastTenDaysEservice($params = [])
    {
        $queryParams = [
            'limit' => 10,
            'orderBy' => ['createdDate' => SORT_DESC],
            'groupBy' => 'createdDate',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ];

        $LastSevenStudents = \common\models\StudentEservice::getStudentGraphData(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        
        $list = $daysArr = [];
        $sevenDaysArr = \components\Helper::getDaysDates(10);
        foreach ($sevenDaysArr as $days) {
            $daysArr[$days] = date('d M', strtotime($days));
            $list[$days] = 0;
        }

        $xLabels = array_values($daysArr);
        if ($LastSevenStudents !== null) {
            foreach ($LastSevenStudents as $student) {
                if (isset($daysArr[$student['createdDate']])) {
                    $list[$student['createdDate']] = $student['total'];
                }
            }
        }
        $graphData = array_values($list);        
        return [
            'xLabels' => $xLabels,
            'graphData' => $graphData,
        ];
    }

    public function actionRegistrationDashboard()
    {

        if (!Yii::$app->user->hasRegionalCenterRole() && !Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $params = [];
        if (Yii::$app->user->hasRegionalCenterRole()) {

            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == null || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $params['regionalCode'] = $userConnectionModel['regional_code'];
            $params['isNotNullRegional'] = true;
        }

        $totalStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_UNPAID;
        $totalUnpaidStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $totalPaidStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_APPROVED;
        $totalApprovedStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_VERIFIED;
        $totalVerifiedStudents = \common\models\Student::getTotalStudents($params);

        unset($params['payStatus']);
        unset($params['applicationStatus']);

        // For Stream 1 and block 1 and Secondary
        $params['streamCode'] = \common\models\Stream::STREAM_1CODE;
        $params['blockCode'] = \common\models\Block::STREAM_1BLOCK_1_CODE;

        $params['courseCode'] = \common\models\Course::SECONDARY;
        $totalStreamOneSecStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_UNPAID;
        $totalStreamOneSecUnpaidStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $totalStreamOneSecPaidStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_APPROVED;
        $totalStreamOneSecApprovedStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_VERIFIED;
        $totalStreamOneSecVerifiedStudents = \common\models\Student::getTotalStudents($params);

        unset($params['payStatus']);
        unset($params['applicationStatus']);

        // For Stream 1 and block 1 and Senior Secondary
        $params['courseCode'] = \common\models\Course::SENIOR_SECONDARY;
        $totalStreamOneSrStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_UNPAID;
        $totalStreamOneSrUnpaidStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $totalStreamOneSrPaidStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_APPROVED;
        $totalStreamOneSrApprovedStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_VERIFIED;
        $totalStreamOneSrVerifiedStudents = \common\models\Student::getTotalStudents($params);

        unset($params['payStatus']);
        unset($params['applicationStatus']);

        // For Stream 1 and block 2 and Secondary
        $params['streamCode'] = \common\models\Stream::STREAM_1CODE;
        $params['blockCode'] = \common\models\Block::STREAM_1BLOCK_2_CODE;

        $params['courseCode'] = \common\models\Course::SECONDARY;
        $totalStreamOneBlockTwoSecStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_UNPAID;
        $totalStreamOneBlockTwoSecUnpaidStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $totalStreamOneBlockTwoSecPaidStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_APPROVED;
        $totalStreamOneBlockTwoSecApprovedStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_VERIFIED;
        $totalStreamOneBlockTwoSecVerifiedStudents = \common\models\Student::getTotalStudents($params);

        unset($params['payStatus']);
        unset($params['applicationStatus']);

        // For Stream 1 and block 2 and Senior Secondary
        $params['courseCode'] = \common\models\Course::SENIOR_SECONDARY;
        $totalStreamOneBlockTwoSrStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_UNPAID;
        $totalStreamOneBlockTwoSrUnpaidStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $totalStreamOneBlockTwoSrPaidStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_APPROVED;
        $totalStreamOneBlockTwoSrApprovedStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_VERIFIED;
        $totalStreamOneBlockTwoSrVerifiedStudents = \common\models\Student::getTotalStudents($params);

        unset($params['payStatus']);
        unset($params['applicationStatus']);
        unset($params['blockCode']);

        // For Stream 2 and Secondary
        $params['streamCode'] = \common\models\Stream::STREAM_2CODE;

        $params['courseCode'] = \common\models\Course::SECONDARY;
        $totalStreamTwoSecStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_UNPAID;
        $totalStreamTwoSecUnpaidStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $totalStreamTwoSecPaidStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_APPROVED;
        $totalStreamTwoSecApprovedStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_VERIFIED;
        $totalStreamTwoSecVerifiedStudents = \common\models\Student::getTotalStudents($params);

        unset($params['payStatus']);
        unset($params['applicationStatus']);

        // For Stream 2 and Senior Secondary
        $params['courseCode'] = \common\models\Course::SENIOR_SECONDARY;
        $totalStreamTwoSrStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_UNPAID;
        $totalStreamTwoSrUnpaidStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $totalStreamTwoSrPaidStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_APPROVED;
        $totalStreamTwoSrApprovedStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_VERIFIED;
        $totalStreamTwoSrVerifiedStudents = \common\models\Student::getTotalStudents($params);

        unset($params['payStatus']);
        unset($params['applicationStatus']);
        unset($params['streamCode']);

        // For OnDemand and Secondary
        $params['inStreamCode'] = [
            \common\models\Stream::STREAM_3CODE,
            \common\models\Stream::STREAM_4CODE,
        ];

        $params['courseCode'] = \common\models\Course::SECONDARY;
        $totalOnDemandSecStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_UNPAID;
        $totalOnDemandSecUnpaidStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $totalOnDemandSecPaidStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_APPROVED;
        $totalOnDemandSecApprovedStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_VERIFIED;
        $totalOnDemandSecVerifiedStudents = \common\models\Student::getTotalStudents($params);

        unset($params['payStatus']);
        unset($params['applicationStatus']);

        // For OnDemand and Senior Secondary
        $params['courseCode'] = \common\models\Course::SENIOR_SECONDARY;
        $totalOnDemandSrStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_UNPAID;
        $totalOnDemandSrUnpaidStudents = \common\models\Student::getTotalStudents($params);

        $params['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $totalOnDemandSrPaidStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_APPROVED;
        $totalOnDemandSrApprovedStudents = \common\models\Student::getTotalStudents($params);

        $params['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_VERIFIED;
        $totalOnDemandSrVerifiedStudents = \common\models\Student::getTotalStudents($params);

        return $this->render('registration-dashboard.php', [
            'counters' => [
                'stream-1-block-1' => [
                    'secondary' => [
                        'total' => $totalStreamOneSecStudents['total'],
                        'unpaid' => $totalStreamOneSecUnpaidStudents['total'],
                        'paid' => $totalStreamOneSecPaidStudents['total'],
                        'approved' => $totalStreamOneSecApprovedStudents['total'],
                        'verified' => $totalStreamOneSecVerifiedStudents['total'],
                    ],
                    'senior-secondary' => [
                        'total' => $totalStreamOneSrStudents['total'],
                        'unpaid' => $totalStreamOneSrUnpaidStudents['total'],
                        'paid' => $totalStreamOneSrPaidStudents['total'],
                        'approved' => $totalStreamOneSrApprovedStudents['total'],
                        'verified' => $totalStreamOneSrVerifiedStudents['total'],
                    ],
                    'total' => [
                        'total' => (int) $totalStreamOneSecStudents['total'] + (int) $totalStreamOneSrStudents['total'],
                        'unpaid' => (int) $totalStreamOneSecUnpaidStudents['total'] + (int) $totalStreamOneSrUnpaidStudents['total'],
                        'paid' => (int) $totalStreamOneSecPaidStudents['total'] + (int) $totalStreamOneSrPaidStudents['total'],
                        'approved' => (int) $totalStreamOneSecApprovedStudents['total'] + (int) $totalStreamOneSrApprovedStudents['total'],
                        'verified' => (int) $totalStreamOneSecVerifiedStudents['total'] + (int) $totalStreamOneSrVerifiedStudents['total'],
                    ],
                ],
                'stream-1-block-2' => [
                    'secondary' => [
                        'total' => $totalStreamOneBlockTwoSecStudents['total'],
                        'unpaid' => $totalStreamOneBlockTwoSecUnpaidStudents['total'],
                        'paid' => $totalStreamOneBlockTwoSecPaidStudents['total'],
                        'approved' => $totalStreamOneBlockTwoSecApprovedStudents['total'],
                        'verified' => $totalStreamOneBlockTwoSecVerifiedStudents['total'],
                    ],
                    'senior-secondary' => [
                        'total' => $totalStreamOneBlockTwoSrStudents['total'],
                        'unpaid' => $totalStreamOneBlockTwoSrUnpaidStudents['total'],
                        'paid' => $totalStreamOneBlockTwoSrPaidStudents['total'],
                        'approved' => $totalStreamOneBlockTwoSrApprovedStudents['total'],
                        'verified' => $totalStreamOneBlockTwoSrVerifiedStudents['total'],
                    ],
                    'total' => [
                        'total' => (int) $totalStreamOneBlockTwoSecStudents['total'] + (int) $totalStreamOneBlockTwoSrStudents['total'],
                        'unpaid' => (int) $totalStreamOneBlockTwoSecUnpaidStudents['total'] + (int) $totalStreamOneBlockTwoSrUnpaidStudents['total'],
                        'paid' => (int) $totalStreamOneBlockTwoSecPaidStudents['total'] + (int) $totalStreamOneBlockTwoSrPaidStudents['total'],
                        'approved' => (int) $totalStreamOneBlockTwoSecApprovedStudents['total'] + (int) $totalStreamOneBlockTwoSrApprovedStudents['total'],
                        'verified' => (int) $totalStreamOneBlockTwoSecVerifiedStudents['total'] + (int) $totalStreamOneBlockTwoSrVerifiedStudents['total'],
                    ],
                ],
                'stream-2' => [
                    'secondary' => [
                        'total' => $totalStreamTwoSecStudents['total'],
                        'unpaid' => $totalStreamTwoSecUnpaidStudents['total'],
                        'paid' => $totalStreamTwoSecPaidStudents['total'],
                        'approved' => $totalStreamTwoSecApprovedStudents['total'],
                        'verified' => $totalStreamTwoSecVerifiedStudents['total'],
                    ],
                    'senior-secondary' => [
                        'total' => $totalStreamTwoSrStudents['total'],
                        'unpaid' => $totalStreamTwoSrUnpaidStudents['total'],
                        'paid' => $totalStreamTwoSrPaidStudents['total'],
                        'approved' => $totalStreamTwoSrApprovedStudents['total'],
                        'verified' => $totalStreamTwoSrVerifiedStudents['total'],
                    ],
                    'total' => [
                        'total' => (int) $totalStreamTwoSecStudents['total'] + (int) $totalStreamTwoSrStudents['total'],
                        'unpaid' => (int) $totalStreamTwoSecUnpaidStudents['total'] + (int) $totalStreamTwoSrUnpaidStudents['total'],
                        'paid' => (int) $totalStreamTwoSecPaidStudents['total'] + (int) $totalStreamTwoSrPaidStudents['total'],
                        'approved' => (int) $totalStreamTwoSecApprovedStudents['total'] + (int) $totalStreamTwoSrApprovedStudents['total'],
                        'verified' => (int) $totalStreamTwoSecVerifiedStudents['total'] + (int) $totalStreamTwoSrVerifiedStudents['total'],
                    ],
                ],
                'on-demand' => [
                    'secondary' => [
                        'total' => $totalOnDemandSecStudents['total'],
                        'unpaid' => $totalOnDemandSecUnpaidStudents['total'],
                        'paid' => $totalOnDemandSecPaidStudents['total'],
                        'approved' => $totalOnDemandSecApprovedStudents['total'],
                        'verified' => $totalOnDemandSecVerifiedStudents['total'],
                    ],
                    'senior-secondary' => [
                        'total' => $totalOnDemandSrStudents['total'],
                        'unpaid' => $totalOnDemandSrUnpaidStudents['total'],
                        'paid' => $totalOnDemandSrPaidStudents['total'],
                        'approved' => $totalOnDemandSrApprovedStudents['total'],
                        'verified' => $totalOnDemandSrVerifiedStudents['total'],
                    ],
                    'total' => [
                        'total' => (int) $totalOnDemandSecStudents['total'] + (int) $totalOnDemandSrStudents['total'],
                        'unpaid' => (int) $totalOnDemandSecUnpaidStudents['total'] + (int) $totalOnDemandSrUnpaidStudents['total'],
                        'paid' => (int) $totalOnDemandSecPaidStudents['total'] + (int) $totalOnDemandSrPaidStudents['total'],
                        'approved' => (int) $totalOnDemandSecApprovedStudents['total'] + (int) $totalOnDemandSrApprovedStudents['total'],
                        'verified' => (int) $totalOnDemandSecVerifiedStudents['total'] + (int) $totalOnDemandSrVerifiedStudents['total'],
                    ],
                ],
                'grand-total' => [
                    'total' => $totalStudents['total'],
                    'unpaid' => $totalUnpaidStudents['total'],
                    'paid' => $totalPaidStudents['total'],
                    'approved' => $totalApprovedStudents['total'],
                    'verified' => $totalVerifiedStudents['total'],
                ],
            ],
        ]);
    }

    public function actionExamCenter()
    {
        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnectionModel == null || empty($userConnectionModel['public_exam_center_code'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $publicExamCenterModel = \common\models\PublicExamCenter::findByCode($userConnectionModel['public_exam_center_code'], [
            'examYear' => Yii::$app->params['examYear'],
        ]);
        $searchModel = new \common\models\search\PublicSubExamCenterSearch;
        $searchModel->public_exam_center_id = $publicExamCenterModel['id'];
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('public-exam-center', [
            'publicExamCenterModel' => $publicExamCenterModel,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionQrCode()
    {
        $accessToken = Yii::$app->user->identity->access_token;
        if (empty($accessToken)) {
            $accessToken = Yii::$app->getSecurity()->generateRandomString();
            $userModel = \common\models\User::findById(Yii::$app->user->id, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
            if ($userModel == null) {
                throw new \components\exceptions\AppException("Forbidden access.");
            }
            $userModel->access_token = $accessToken;
            $userModel->save(true, ['access_token']);
        }

        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnectionModel == null || empty($userConnectionModel['public_exam_center_code'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $examCenterCode = $userConnectionModel['public_exam_center_code'];

        $qrParams = \yii\helpers\Json::encode([
            'token' => $accessToken,
            'examCenterCode' => $examCenterCode,
        ]);

        $qrcode = Yii::$app->get('qrcode');
        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', $qrcode->getContentType());
        return $qrcode->setText($qrParams)
            ->setSize(500)
            ->setMargin(5)
            ->writeString();
    }

}
