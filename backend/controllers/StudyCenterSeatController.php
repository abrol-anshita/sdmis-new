<?php

namespace backend\controllers;

use Yii;
use common\models\StudyCenter;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of StudyCenterSeatController
 *
 * @author Nitish Mallick
 */
class StudyCenterSeatController extends AdminController
{
    protected $regionalCode = NULL;
    public function beforeAction($action)
    {
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasRegionalCenterRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasStudyCenterAccrediationRole()){
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDY_CENTRE_SEAT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRegionalCenterRole()){
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->regionalCode = $userConnectionModel['regional_code'];
        }
       
        return parent::beforeAction($action);
    }

    // public function beforeAction($action)
    // {
    //     if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasMakerRole()) {
    //         throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
    //     }

    //     return parent::beforeAction($action);
    // }

    public function actionIndex($studyCenterId)
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_SEAT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $studyCenterModel = $this->findByModel($studyCenterId, null);
        $searchModel = new \common\models\search\StudyCenterSeatSearch;
        $searchModel->study_center_id = $studyCenterId;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSave($studyCenterId, $streamCode, $blockCode, $academicYearCode)
    {
        if (!Yii::$app->user->can(AuthItem::STUDY_CENTRE_SEAT_UPDATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if(empty($studyCenterId) || empty($streamCode) || empty($blockCode) || empty($academicYearCode) ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }  
        $model = \common\models\StudyCenterSeat::findByStudyCenterId($studyCenterId, [
            'streamCode' => $streamCode,
            'blockCode' => $blockCode,
            'academicYearCode' => $academicYearCode,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if ($model->load($postParms) && $model->validate()) {
                if($model->seats_available < ($model->seats_consumed + $model->preference1)){
                    throw new \components\exceptions\AppException('Seats availabe can not be less than sum of seats consumed and preference 1');
                }
                $model->save();
                $this->setSuccessMessage('Study Center Seat saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['index', 'studyCenterId' => $studyCenterId]));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model, 'studyCenterId' => $studyCenterId]);
    }

    public function findByModel($id, $guid)
    {
        $model = null;
        if (!empty($guid)) {
            $model = StudyCenter::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        } elseif(!empty($id)) {
            $model = StudyCenter::findById($id, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        }

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access Study center doesn't exists or deleted.");
        }
        $this->__validateAccess($model);
        return $model;
    }

    private function __validateAccess($model)
    {
        if (Yii::$app->user->hasAdminRole() || Yii::$app->user->hasSubAdminRole() || Yii::$app->user->hasStudyCenterAccrediationRole()) {
            return true;
        }

        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnection == NULL || empty($userConnection['regional_code']) || $model->regional_code != $userConnection['regional_code']) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        }

    }
}
