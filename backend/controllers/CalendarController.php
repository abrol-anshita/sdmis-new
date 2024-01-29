<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers;

use Yii;
use common\models\ExamCenter;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of CalendarController
 *
 * @author Pawan Kumar
 */
class CalendarController extends AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::CALENDAR)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex($guid = NULL, $month = NULL, $year = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::CALENDAR_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \backend\models\CalenderForm;
        if ($guid == NULL && Yii::$app->user->hasAdminUser()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        return $this->render('index', [
            'model' => $model,
            'guid' => $guid,
            'selectedMonth' => $month,
            'selectedYear' => $year
        ]);
    }

    public function actionDone()
    {
        if (!Yii::$app->user->can(AuthItem::CALENDAR_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \backend\models\CalenderForm();
        if (Yii::$app->user->hasExamCenterUser()) {
            $examCenterModel = ExamCenter::findByUserId(Yii::$app->user->id);
            if ($examCenterModel === NULL) {
                throw new \components\exceptions\AppException("Sorry, You are trying to access exam center doesn't exist or deleted");
            }
            $model->exam_center_id = $examCenterModel['id'];
        }
        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
            $sessionParams = [
                'startMonth' => $model->start_month,
                'endMonth' => $model->end_month,
                'days' => $model->days
            ];
            Yii::$app->session->set('calendar', $sessionParams);
            return $this->redirect(\yii\helpers\Url::toRoute(['exam-center/view-calendar']));
        }
    }

    public function actionAllocationDate()
    {
        $guid = Yii::$app->request->post('guid');
        $date = Yii::$app->request->post('date');
        if (empty($guid) || empty($date)) {
            throw new \components\exceptions\AppException('Invalid Request');
        }

        $examCenterModel = ExamCenter::findByGuid($guid);
        if ($examCenterModel === NULL) {
            throw new \components\exceptions\AppException("Sorry, You trying to access exam center doesn't exist or deleted.");
        }

        try {

            $params = [
                'date' => date('Y-m-d', strtotime($date)),
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ];
            $model = \common\models\ExamCenterCalendar::findByExamCenterId($examCenterModel['id'], $params);
            if ($model !== NULL) {
                $model->delete();
                return \components\Helper::outputJsonResponse(['success' => 1, 'isNewRecord' => 0]);
            }
            $model = new \common\models\ExamCenterCalendar;
            $model->isNewRecord = TRUE;
            $model->exam_center_id = $examCenterModel['id'];
            $model->date = date('Y-m-d', strtotime($date));
            $model->created_by = Yii::$app->user->id;
            $model->save();
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return \components\Helper::outputJsonResponse(['success' => 1, 'isNewRecord' => 1]);
    }
}
