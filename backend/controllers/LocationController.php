<?php

namespace backend\controllers;

use Yii;
use backend\controllers\AdminController;
use common\models\AuthItem;

/**
 * Description of LocationController
 *
 * @author Ravi Sikarwar
 */
class LocationController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::LOCATION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        return parent::beforeAction($action);
    }
    /**
     * List country 
     * @return type
     */
    public function actionCountry()
    {
        if (!Yii::$app->user->can(AuthItem::LOCATION_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\location\Country;
        $searchModel = new \common\models\location\CountrySearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('country/index', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Create Country
     * @return type
     */
    public function actionAddCountry()
    {
        if (!Yii::$app->user->can(AuthItem::LOCATION_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\location\Country;
        if (\Yii::$app->request->isPost) {
            $model->created_by = \Yii::$app->user->id;
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Country has been created successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['location/country']));
            }
            else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('country/create', ['model' => $model]);
    }

    /**
     * Update country based on guid
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionUpdateCountry($guid)
    {
        if (!Yii::$app->user->can(AuthItem::LOCATION_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $params['isDeleted'] = \common\models\caching\ModelCache::IS_DELETED_NO;
        $params['resultFormat'] = \common\models\caching\ModelCache::RETURN_TYPE_OBJECT;
        $model = $this->findCountryModel($guid, $params);
      
        if (\Yii::$app->request->isPost) {
              $model->modified_by = \Yii::$app->user->id;
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Country has been updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['location/country']));
            }
            else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('country/create', ['model' => $model]);
    }

    /**
     * List States
     * @return type
     */
    public function actionState()
    {
        if (!Yii::$app->user->can(AuthItem::LOCATION_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\location\State;
        $searchModel = new \common\models\location\StateSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('state/index', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Create State
     * @return type
     */
    public function actionAddState()
    {
        if (!Yii::$app->user->can(AuthItem::LOCATION_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\location\State;
        if (\Yii::$app->request->isPost) {
            $model->created_by = \Yii::$app->user->id;
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('State has been created successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['location/state']));
            }
            else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('state/create', ['model' => $model]);
    }

    /**
     * Update state based on guid
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionUpdateState($guid)
    {
        if (!Yii::$app->user->can(AuthItem::LOCATION_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $params['isDeleted'] = \common\models\caching\ModelCache::IS_DELETED_NO;
        $params['resultFormat'] = \common\models\caching\ModelCache::RETURN_TYPE_OBJECT;
        $model = $this->findStateModel($guid, $params);
        if (\Yii::$app->request->isPost) {
            $model->modified_by = \Yii::$app->user->id;
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('State has been updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['location/state']));
            }
            else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('state/create', ['model' => $model]);
    }

    /**
     * List Distrcits
     * @return type
     */
    public function actionDistrict()
    {
        if (!Yii::$app->user->can(AuthItem::LOCATION_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\location\District;
        $searchModel = new \common\models\location\DistrictSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('district/index', [
                    'model' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Create District
     * @return type
     */
    public function actionAddDistrict()
    {
        if (!Yii::$app->user->can(AuthItem::LOCATION_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\location\District;
        if (\Yii::$app->request->isPost) {
            $model->created_by = \Yii::$app->user->id;
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('District has been created successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['location/district']));
            }
            else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('district/create', ['model' => $model]);
    }

    /**
     * Update district based on guid
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionUpdateDistrict($guid)
    {
        if (!Yii::$app->user->can(AuthItem::LOCATION_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $params['isDeleted'] = \common\models\caching\ModelCache::IS_DELETED_NO;
        $params['resultFormat'] = \common\models\caching\ModelCache::RETURN_TYPE_OBJECT;
        $model = $this->findDistrictModel($guid, $params);
        if (\Yii::$app->request->isPost) {
            $model->modified_by = \Yii::$app->user->id;
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('District has been updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['location/district']));
            }
            else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('district/create', ['model' => $model]);
    }

    /**
     * Delete country based on its guid
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    function actionDelete($guid, $type)
    {
        if (!Yii::$app->user->can(AuthItem::LOCATION_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = $this->_findModelByType($guid, $type);
            $model->is_deleted = \common\models\caching\ModelCache::IS_DELETED_YES;
            $model->modified_by = \Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);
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
    public function actionStatus($guid, $type)
    {
        if (!Yii::$app->user->can(AuthItem::LOCATION_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = $this->_findModelByType($guid, $type);
            $status = ($model->is_active == \common\models\caching\ModelCache::IS_ACTIVE_YES) ? \common\models\caching\ModelCache::IS_ACTIVE_NO : \common\models\caching\ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->modified_by = \Yii::$app->user->id;
            $model->save(TRUE, ['is_active', 'modified_by']);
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
            throw new \components\exceptions\AppException("Oops! Look like you trying to access country doesn't exist or deleted.");
        }
    }

    /**
     * Finds the state model based on guid.
     * @param string $guid
     * @return object
     * @throws \components\exceptions\AppException
     */
    protected function findStateModel($guid, $params = [])
    {
        if (($model = \common\models\location\State::findByGuid($guid, $params)) !== NULL) {
            return $model;
        }
        else {
            throw new \components\exceptions\AppException("Oops! Look like you trying to access state doesn't exist or deleted.");
        }
    }

      /**
     * Finds the state model based on guid.
     * @param string $guid
     * @return object
     * @throws \components\exceptions\AppException
     */
    protected function findDistrictModel($guid, $params = [])
    {
        if (($model = \common\models\location\District::findByGuid($guid, $params)) !== NULL) {
            return $model;
        }
        else {
            throw new \components\exceptions\AppException("Oops! Look like you trying to access district doesn't exist or deleted.");
        }
    }

    protected function _findModelByType($guid, $type)
    {
        $params['isDeleted'] = \common\models\caching\ModelCache::IS_DELETED_NO;
        $params['resultFormat'] = \common\models\caching\ModelCache::RETURN_TYPE_OBJECT;
        switch ($type) {
            case 'country':
                $model = $this->findCountryModel($guid, $params);
                break;

            case 'state':
                $model = $this->findStateModel($guid, $params);
                break;
            case 'district':
                $model = $this->findDistrictModel($guid, $params);
                break;
            default:
                throw new \components\exceptions\AppException("Oops! Look like you trying to access entity/model doesn't exist or deleted.");
                break;
        }
        return $model;
    }

}
