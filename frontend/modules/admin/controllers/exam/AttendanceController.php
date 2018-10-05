<?php

namespace frontend\modules\admin\controllers\exam;

use Yii;

/**
 * Description of AttendanceController
 *
 * @author Pawan
 */
class AttendanceController extends \frontend\modules\admin\controllers\AdminController
{

    private $publicExamCenterCode;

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
    
    public function actionIndex()
    {
        $searchModel = new \common\models\search\StudentExamAttendanceSearch;
        $searchModel->exam_center_code = $this->publicExamCenterCode;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'publicExamCenterCode' => $this->publicExamCenterCode
        ]);
    }
    
    public function actionMarked()
    {
        if (!Yii::$app->request->isPost) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['attendance'])) {
            $this->setErrorMessage("Student attendance data cannot be empty.");
            return $this->redirect(\yii\helpers\Url::toRoute(['exam/attendance']));
        }

        $studentList = [];
        foreach ($postParams['attendance'] as $enrollment => $status) {
            $studentList[]= [
                'enrollmentNo' => $enrollment,
                'attendance' => $status,
            ];
        }

        $model = new \common\models\StudentExamAttendanceForm;
        if (!$model->save($studentList)) {
            $this->setErrorMessage("Sorry, Student attendance cannot be updated please try again.");
        }
        else {
            $this->setSuccessMessage("Success! Student attendance marked successfully.");
        }

        return $this->redirect(\yii\helpers\Url::toRoute(['exam/attendance']));
    }

}
