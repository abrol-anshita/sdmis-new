<?php

namespace backend\controllers;

use Yii;
use common\models\Permission;
use common\models\LogStudentProfile;
use common\models\caching\ModelCache;
use Exception;
use common\models\AuthItem;

/**
 * Description of TejasviniController
 *
 * @author Jasbeer
 */
class TejasviniController extends AdminController
{
    public function beforeAction($action)
    {
        // if (!Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->hasModulePermission(AuthItem::TEJASVINI)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::TEJASVINI_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\LogStudentProfileSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionExport()
    {       
        if (!Yii::$app->user->can(AuthItem::TEJAVINI_EXPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        ini_set('memory_limit', '-1');
        set_time_limit(-1);
        $searchModel = new \common\models\search\LogStudentProfileSearch();

        $exportData = $searchModel->search(\Yii::$app->request->queryParams, true);
        // echo '<pre>'; print_r($exportData);die;
        $headerFields = [
            'S.No.', 'Tejasvini ID', 'Name', 'Application No', 'Email', 'Mobile No', 'Status', 'Error'
        ];

        $delimiter = ",";
        $filename = "log_student_profile_tejasvini_" . time() . ".csv";


        //create a file pointer
        $fileObj = fopen('php://memory', 'w');
        fputcsv($fileObj, $headerFields, $delimiter);
        $i = 0;
        foreach ($exportData as $data) {
            $export = [
                'id' => ++$i,
                'tejasvini_id' => $data['id'],
                'name' => $data['student_name'],
                'application_no' => $data['application_no'],
                'email' => $data['email'],
                'mobile_no' => $data['mobile_no'],
                'status' => LogStudentProfile::getStatusName($data['status']),
                'error' => $data['error'],
            ];
            fputcsv($fileObj, $export, $delimiter);
        }

        fseek($fileObj, 0);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '";');

        //output all remaining data on a file pointer
        fpassthru($fileObj);
        exit();
    }

    public function actionSyncData()
    {
        if (!Yii::$app->user->can(AuthItem::TEJASVINI_SYNC_DATA)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $resp = LogStudentProfile::syncData();
            if (!$resp) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Some error in data sync'));
            }
            return $this->redirect(\yii\helpers\Url::toRoute(['tejasvini/index']));
        } catch (Exception $e) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Error: ' . $e->getMessage()));
        }
    }

    public function actionGetData()
    {
        try {
            $resp = LogStudentProfile::getDataTejasvini();
            if (!$resp) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Some error in geting data'));
            }
            return $this->redirect(\yii\helpers\Url::toRoute(['tejasvini/index']));
        } catch (Exception $e) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Error: ' . $e->getMessage()));
        }
    }
}
