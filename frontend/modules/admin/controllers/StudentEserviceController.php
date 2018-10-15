<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\StudentEservice;
use common\models\caching\ModelCache;
use common\models\Permission;

/**
 * Description of StudentEserviceController
 *
 * @author Anshita
 */
class StudentEserviceController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::STUDENT_ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new \common\models\search\StudentEserviceSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::STUDENT_ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        try {
            $model = $this->findByModel($guid);
            debug($model);exit;
            $status = ($model->status == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->status = $status;
            $model->save(TRUE, ['status']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    private function findByModel($guid)
    {
        $model = StudentEservice::findByGuid($guid, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Oops! You are trying to access course doesn't exist or deleted.");
        }
        return $model;
    }
    
    
    public function actionPrintForm($guid)
    {
       $paymentDetails = \common\models\StudentEservice::getTransactionDetails($guid);
       return $this->renderPartial('print-receipt', ['paymentDetails' => $paymentDetails]);
    }

}
