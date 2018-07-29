<?php

namespace frontend\modules\admin\controllers;

use Yii;
/**
 * Description of HomeController
 *
 * @author Pawan Kumar
 */
class HomeController extends AdminController
{

    public function actionIndex()
    {
        $params = [];
        if (Yii::$app->user->hasRegionalCenterRole() ||
                Yii::$app->user->hasMakerRole() ||
                Yii::$app->user->hasVerifierRole()) {

            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $params['regionalCode'] = $userConnectionModel['regional_code'];
        }
        
        if (Yii::$app->user->hasOnDemandMakerRole() || Yii::$app->user->hasOnDemandCheckerRole()) {
            $params['inStreamCode'] = [
                \common\models\Stream::STREAM_3ID,
                \common\models\Stream::STREAM_4ID
            ];
        }

        if (Yii::$app->user->hasStudyCenterRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $params['studyCenterId'] = $userConnectionModel['study_center_id'];
        }

        $totalStudents = \common\models\Student::getTotalStudents($params);

        $secondaryGraph = $this->getLastTenDaysRegistration(\common\models\Course::SECONDARY, $params);
        $srSecondaryGraph = $this->getLastTenDaysRegistration(\common\models\Course::SENIOR_SECONDARY, $params);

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
        
        
        return $this->render('index.php', [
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
                        ]
                    ],
                    'srSecondary' => [
                        'total' => $totalSrStudents,
                        'paid' => $totalSrPaidStudents,
                        'unpaid' => $totalSrUnpaidStudents,
                        'graph' => [
                            'xLabels' => \yii\helpers\Json::encode($secondaryGraph['xLabels']),
                            'graphData' => \yii\helpers\Json::encode($secondaryGraph['graphData']),
                        ]
                    ]
        ]);
    }

    private function getLastTenDaysRegistration($courseCode, $params = [])
    {
        $queryParams = [
            'days' => 10,
            'courseCode' => $courseCode,
            'groupBy' => 'createdDate',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];

        $LastSevenStudents = \common\models\Student::getStudentGraphData(\yii\helpers\ArrayHelper::merge($queryParams, $params));

        $list = $daysArr = [];
        $sevenDaysArr = \components\Helper::getDaysDates(10);
        foreach ($sevenDaysArr as $days) {
            $daysArr[$days] = date('d M', strtotime($days));
            $list[$days] = 0;
        }

        $xLabels = array_values($daysArr);
        if ($LastSevenStudents !== NULL) {
            foreach ($LastSevenStudents as $student) {
                if (isset($daysArr[$student['createdDate']])) {
                    $list[$student['createdDate']] = $student['total'];
                }
            }
        }
        $graphData = array_values($list);
        return [
            'xLabels' => $xLabels,
            'graphData' => $graphData
        ];
    }
}
