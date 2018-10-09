<?php

namespace frontend\modules\admin\controllers\exam;

use Yii;

/**
 * Description of PublicExamCenterController
 *
 * @author Nitish Mallick
 */
class PublicExamCenterController extends \frontend\modules\admin\controllers\AdminController
{

    private $publicExamCenterCode;

    use \frontend\modules\admin\controllers\traits\StudentAttendanceTrait;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasPublicExamCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnectionModel == NULL || empty($userConnectionModel['public_exam_center_code'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->publicExamCenterCode = $userConnectionModel['public_exam_center_code'];
        return parent::beforeAction($action);
    }

    public function actionCalendar()
    {
        $params = [];
        $params['publicExamCenterCode'] = $this->publicExamCenterCode;
        $subExamCenterList = \common\models\PublicSubExamCenter::getExamCenterCodeDropdown($params);
        return $this->render('calendar', [
            'subExamCenterList' => $subExamCenterList,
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
                'publicExamCenterCode' => $postData['publicExamCenterCode']
            ];

            if (!empty($postData['subExamCenterCode'])) {
                $params['publicSubExamCenterCode'] = $postData['subExamCenterCode'];
            }
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $dateSheetData = \common\models\PublicExamDatesheetDetail::getExamCenterDatesheet($params);
            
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
