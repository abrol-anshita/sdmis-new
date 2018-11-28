<?php

namespace backend\controllers\report;

use Yii;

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
        if (!Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasAccountantRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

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
        $model = new \common\models\report\AccountSearchForm;
        if ($this->regionalCode !== NULL) {
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'model' => $model,
                    'accounts' => $dataProvider]);
    }

}
