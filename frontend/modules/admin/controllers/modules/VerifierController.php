<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
use common\models\caching\ModelCache;
use common\models\search\StudentSearch;
/**
 * Description of VerifierController
 *
 * @author Pawan Kumar
 */
class VerifierController extends \frontend\modules\admin\controllers\AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasVerifierUser()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        $searchModel = new StudentSearch;
        $dataProvider = $searchModel->searchForVerifier(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionVerifyDocument($guid)
    {
        $model = \common\models\Student::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $queryParams = [
            'joinMedia' => TRUE,
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $documentModel = \common\models\StudentDocument::findByStudentId($model['id'], $queryParams);

        return $this->render('verify-document', ['model' => $model, 'documents' => $documentModel]);
    }

}
