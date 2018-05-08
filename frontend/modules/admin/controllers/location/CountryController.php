<?php

namespace frontend\modules\admin\controllers\location;

use Yii;
use frontend\modules\admin\controllers\AdminController;

/**
 * Description of CountryController
 *
 * @author Ravi Sikarwar
 */
class CountryController extends AdminController
{

    /**
     * 
     * @return type
     */
    public function actionIndex()
    {
        $searchModel = new \common\models\Country;
        $searchModel->schoolId = $this->schoolId;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * 
     */
    public function actionCreate()
    {
        
    }

    /**
     * 
     * @param type $guid
     */
    public function actionUpdate($guid)
    {
        
    }

    /**
     * 
     * @param type $guid
     */
    public function actionDelete($guid)
    {
        
    }

    /**
     * 
     * @param type $guid
     */
    public function actionStatus($guid)
    {
        
    }

    /**
     * Finds the country model based on guid.
     * @param string $guid
     * @return object
     * @throws \components\exceptions\AppException
     */
    protected function findModel($guid)
    {
        
    }

}
