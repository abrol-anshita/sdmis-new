<?php

namespace frontend\modules\admin\controllers\location;

use Yii;
use frontend\modules\admin\controllers\AdminController;
use common\models\location\CountrySearch;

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
        $model = new \common\models\location\Country;
        $searchModel = new CountrySearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Create Country
     * @return type
     */
    public function actionCreate()
    {
        $model = new \common\models\location\Country;
        if (\Yii::$app->request->isPost) {
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                \Yii::$app->session->setFlash('success', 'Country has been created successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['location/country/index']));
            }
            else {
                $error = \yii\helpers\Html::errorSummary($model, ['header' => '']);
                \Yii::$app->session->setFlash('error', $error);
            }
        }
        return $this->render('create', ['model' => $model]);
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
     * Update status of country model
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionStatus($guid)
    {
        try {
            $params['isDeleted'] = \common\models\location\Country::RECORD_DELETED_NO;
            $params['resultFormat'] = 'object';
            $model = $this->findCountryModel($guid,$params);
            $status = ($model->is_active == \common\models\location\Country::STATUS_ACTIVE) ? \common\models\location\Country::STATUS_INACTIVE : \common\models\location\Country::STATUS_ACTIVE;
            $model->is_active = $status;
            $model->save(['is_active']);
            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            echo '<pre>';
            print_r($ex->getMessage());
            die;
            //throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    /**
     * Finds the country model based on guid.
     * @param string $guid
     * @return object
     * @throws \components\exceptions\AppException
     */
    protected function findCountryModel($guid, $params = [])
    {
        if (($model = \common\models\location\Country::findByGuid($guid, $params)) !== NULL) {
            return $model;
        }
        else {
            throw new \components\exceptions\AppException('Oops! Look like you trying to access model doesn\'t exist.');
        }
    }

}
