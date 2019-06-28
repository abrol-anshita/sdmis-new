<?php

namespace backend\controllers\ai;

use Yii;
use common\models\caching\ModelCache;

/**
 * Description of CenterRegistrationController
 *
 * @author Amit Handa
 */
class CenterRegistrationController extends \backend\controllers\AdminController
{

    /**
     * before-action
     * @param type $action
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    /**
     * summary
     * @return type
     */
    public function actionIndex()
    {
        $model = new \common\models\search\CenterRegistrationSearch;
        $dataProvider = $model->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $model,
                    'dataProvider' => $dataProvider
        ]);
    }

    /**
     * view data
     * @param type $guid
     * @return type
     */
    public function actionView($guid)
    {
        $model = $this->__validateModel(['guid' => $guid], TRUE);
        return $this->render('view', ['model' => $model]);
    }
    
    
    private function __validateModel($params = [], $isObject = FALSE)
    {
        $model = NULL;
        $queryParams = [];
        if ($isObject) {
            $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        }
        if (isset($params['guid']) && $params['guid']) {
            $model = \common\models\CenterRegistration::findByGuid($params['guid'], $queryParams);
        }

        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        return $model;
    }
}
