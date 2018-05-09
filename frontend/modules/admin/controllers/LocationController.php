<?php

namespace frontend\modules\admin\controllers\location;

use Yii;
use frontend\modules\admin\controllers\AdminController;

/**
 * Description of LocationController
 *
 * @author Ravi Sikarwar
 */
class LocationController extends AdminController
{
    /**
     * List country 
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
    
     public function actionCountry()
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

    public function actionState()
    {
        $model = new \common\models\location\State;
        $searchModel = new \common\models\location\StateSearch();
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
        $model->created_by = \Yii::$app->user->id;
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
     * Update country based on guid
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionUpdate($guid)
    {

        $params['isDeleted'] = \common\models\location\Country::RECORD_DELETED_NO;
        $params['resultFormat'] = 'object';
        $model = $this->findCountryModel($guid, $params);
        $model->modified_by = \Yii::$app->user->id;
        if (\Yii::$app->request->isPost) {
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                \Yii::$app->session->setFlash('success', 'Country has been updated successfully.');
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
     * Delete country based on its guid
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    function actionDelete($guid)
    {
        try {
            $params['resultFormat'] = 'object';
            $model = $this->findCountryModel($guid, $params);
            $model->is_deleted = \common\models\location\Country::RECORD_DELETED_YES;
            $model->save(['is_deleted']);
            return \components\Helper::outputJsonResponse(['success' => 1]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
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
            $model = $this->findCountryModel($guid, $params);
            $status = ($model->is_active == \common\models\location\Country::STATUS_ACTIVE) ? \common\models\location\Country::STATUS_INACTIVE : \common\models\location\Country::STATUS_ACTIVE;
            $model->is_active = $status;
            $model->save(['is_active']);
            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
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
