<?php

namespace backend\controllers;

use Yii;
use common\models\Permission;
use common\models\AcademicYear;
use common\models\caching\ModelCache;

/**
 * Description of StudyCenterSeatController
 *
 * @author Nitish Mallick
 */
class StudyCenterSeatController extends AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex($studyCenterId)
    {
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
}
