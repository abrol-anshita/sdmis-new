<?php

namespace backend\controllers\report;

use Yii;
use common\models\AuthItem;

/**
 * Description of AccountController
 *
 * @author Pawan
 */
class AccountController extends \backend\controllers\AdminController
{

    public $regionalCode = NULL;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::ACCOUNT_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        // if (!Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAccountantRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        if (Yii::$app->user->hasMakerRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $this->regionalCode = $userConnectionModel['regional_code'];
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::ACCOUNT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\report\AccountSearchForm;
        if ($this->regionalCode !== NULL) {
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'model' => $model,
                    'accounts' => $dataProvider]);
    }

    public function actionRegistration()
    {
        if (!Yii::$app->user->can(AuthItem::ACCOUNT_REGISTRATION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\report\RegistrationSearchForm;
        $dataProvider = $model->search(Yii::$app->request->queryParams);

        return $this->render('registration', [
                    'model' => $model,
                    'reports' => $dataProvider]);
    }

    public function actionExamFee()
    {
        if (!Yii::$app->user->can(AuthItem::ACCOUNT_EXAM_FEE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\report\ExamFeeSearchForm;
        $dataProvider = $model->search(Yii::$app->request->queryParams);

        return $this->render('exam-fee', [
                    'model' => $model,
                    'reports' => $dataProvider]);
    }

    public function actionEservice()
    {
        if (!Yii::$app->user->can(AuthItem::ACCOUNT_ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\report\EserviceSearchForm;
        $dataProvider = $model->search(Yii::$app->request->queryParams);

        return $this->render('eservice', [
                    'model' => $model,
                    'reports' => $dataProvider]);
    }

    public function actionRecheck()
    {
        if (!Yii::$app->user->can(AuthItem::ACCOUNT_RECHECK)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\report\RecheckSearchForm;
        $dataProvider = $model->search(Yii::$app->request->queryParams);

        return $this->render('recheck', [
                    'model' => $model,
                    'reports' => $dataProvider]);
        
    }
    
    public function actionTmaFee()
    {
        if (!Yii::$app->user->can(AuthItem::ACCOUNT_TMA_FEE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \common\models\report\TmaFeeSearchForm;
        $dataProvider = $model->search(Yii::$app->request->queryParams);

        return $this->render('tma-fee', [
                    'model' => $model,
                    'reports' => $dataProvider]);
        
    }

}
