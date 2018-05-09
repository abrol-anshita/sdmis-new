<?php

namespace frontend\modules\admin\controllers;

use Yii;
use frontend\modules\admin\controllers\AdminController;

/**
 * Description of LocationController
 *
 * @author Ravi Sikarwar
 */
class LocationController extends AdminController
{

    public function actionIndex()
    {
        $this->render('index');
    }

    /**
     * List country 
     * @return type
     */
    public function actionCountry()
    {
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
        $model = new \common\models\location\Country;
        $model->created_by = \Yii::$app->user->id;
        if (\Yii::$app->request->isPost) {
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                \Yii::$app->session->setFlash('success', 'Country has been created successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['location/country']));
            }
            else {
                $error = \yii\helpers\Html::errorSummary($model, ['header' => '']);
                \Yii::$app->session->setFlash('error', $error);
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

        $params['isDeleted'] = \common\models\location\Country::RECORD_DELETED_NO;
        $params['resultFormat'] = 'object';
        $model = $this->findCountryModel($guid, $params);
        $model->modified_by = \Yii::$app->user->id;
        if (\Yii::$app->request->isPost) {
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                \Yii::$app->session->setFlash('success', 'Country has been updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['location/country']));
            }
            else {
                $error = \yii\helpers\Html::errorSummary($model, ['header' => '']);
                \Yii::$app->session->setFlash('error', $error);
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
        $model = new \common\models\location\State;
        $searchModel = new \common\models\location\StateSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('state/index ', [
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
        $model = new \common\models\location\State;
        $model->created_by = \Yii::$app->user->id;
        if (\Yii::$app->request->isPost) {
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                \Yii::$app->session->setFlash('success', 'State has been created successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['location/state']));
            }
            else {
                $error = \yii\helpers\Html::errorSummary($model, ['header' => '']);
                \Yii::$app->session->setFlash('error', $error);
            }
        }
        return $this->render('state/create', ['model' => $model]);
    }

    /**
     * Update country based on guid
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionUpdateState($guid)
    {

        $params['isDeleted'] = \common\models\location\State::RECORD_DELETED_NO;
        $params['resultFormat'] = 'object';
        $model = $this->findCountryModel($guid, $params);
        $model->modified_by = \Yii::$app->user->id;
        if (\Yii::$app->request->isPost) {
            if ($model->load(\Yii::$app->request->post()) && $model->validate() && $model->save()) {
                \Yii::$app->session->setFlash('success', 'State has been updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['location/state']));
            }
            else {
                $error = \yii\helpers\Html::errorSummary($model, ['header' => '']);
                \Yii::$app->session->setFlash('error', $error);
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
        $this->render('district');
    }

    /**
     * Delete country based on its guid
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    function actionDelete($guid, $type)
    {
        try {
            $model = $this->_findModelByType($guid, $type);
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
    public function actionStatus($guid, $type)
    {
        try {
            $model = $this->_findModelByType($guid, $type);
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
            throw new \components\exceptions\AppException('Oops! Look like you trying to access model doesn\'t exist.');
        }
    }

    protected function _findModelByType($guid, $type)
    {
        $params['isDeleted'] = \common\models\location\Country::RECORD_DELETED_NO;
        $params['resultFormat'] = 'object';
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
                throw new \components\exceptions\AppException('Oops! Look like you trying to access model doesn\'t exist.');
                break;
        }
        return $model;
    }

}
