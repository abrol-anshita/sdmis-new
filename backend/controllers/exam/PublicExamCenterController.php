<?php

namespace backend\controllers\exam;

use Yii;

/**
 * Description of PublicExamCenterController
 *
 * @author Nitish Mallick
 */
class PublicExamCenterController extends \backend\controllers\AdminController
{

    private $publicExamCenterCode;
    private $publicExamCenterId;

    protected $userConnectionModel;
    protected $publicExamCenterModel;

    use \backend\controllers\traits\StudentAttendanceTrait;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasPublicExamCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnectionModel == NULL || empty($userConnectionModel['public_exam_center_code'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $this->userConnectionModel = $userConnectionModel;

        $this->publicExamCenterCode = $userConnectionModel['public_exam_center_code'];
        
        $publicExamCenterModel = \common\models\PublicExamCenter::findByCode($this->publicExamCenterCode, [
            'examYear' => Yii::$app->params['examYear']
        ]);
        if(empty($publicExamCenterModel)){
            throw new \components\exceptions\AppException('Invalid Public exam center code');
        }

        $this->publicExamCenterId = $publicExamCenterModel['id'];
        $this->publicExamCenterModel = $publicExamCenterModel;
        return parent::beforeAction($action);
    }

    public function actionCalendar()
    {
        $params = [];
        $params['publicExamCenterId'] = $this->publicExamCenterId;
        $subExamCenterList = \common\models\PublicSubExamCenter::getExamCenterCodeDropdown($params);
        return $this->render('calendar', [
            'subExamCenterList' => $subExamCenterList,
            'publicExamCenterId' => $this->publicExamCenterId,
            'publicExamCenterCode' => $this->publicExamCenterCode
        ]);
    }

    public function actionGetCalendarDetails()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if(empty($postData) || empty($postData['publicExamCenterCode'])){
                throw new \components\exceptions\AppException('Invalid Arguments');
            }

            $params = [
                'publicExamCenterId' => $postData['publicExamCenterCode']
            ];

            if (!empty($postData['subExamCenterCode'])) {
                $publicSubExamCenter = \common\models\PublicSubExamCenter::findByCode($postData['subExamCenterCode'], [
                    'publicExamCenterId' => $postData['publicExamCenterCode']
                ]);
                $params['publicSubExamCenterId'] = $publicSubExamCenter['id'];
            }
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $dateSheetData = \common\models\PublicExamCenterAttendanceSummary::getExamCenterDatesheet($params);
            
            $year = (int) date("Y");
            $month = (int) date("n");
            if (!empty($postData['month'])) {
                $month = (int)$postData['month'];
            }
            $prevMonth = $month - 1;
            $nextMonth = $month + 1;
            $calendar = $this->renderPartial('partials/_calendar', [
                'month' => $month,
                'year' => $year,
                'nextMonth' => $nextMonth,
                'prevMonth' => $prevMonth,
                'dateSheetData' => $dateSheetData
            ]);

            return [
                'status' => 1,
                'calendar' => $calendar
            ];
        }
    }

}
