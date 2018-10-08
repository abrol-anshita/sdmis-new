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
        $postData = Yii::$app->request->post();
        $params = [
            'publicExamCenterCode' => $this->publicExamCenterCode
        ];
        if (!empty($postData) && empty($postData['publicSubExamCenterCode'])) {
            $params['publicSubExamCenterCode'] = $postData['publicSubExamCenterCode'];
        }

        $dateSheetData = \common\models\PublicExamDatesheetDetail::getExamCenterDatesheet($params);
        $month = (int) date("n");
        $year = (int) date("Y");
        $prevMonth = $month - 1;
        $nextMonth = $month + 1;
        if (!empty($postData['nextMonth'])) {
            $month = $postData['nextMonth'];
            $prevMonth = $month - 1;
            $nextMonth = $month + 1;
        }
        if (!empty($postData['prevMonth'])) {
            $month = $postData['prevMonth'];
            $prevMonth = $month - 1;
            $nextMonth = $month + 1;
        }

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
