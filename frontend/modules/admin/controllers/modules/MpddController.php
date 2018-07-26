<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
use common\models\caching\ModelCache;
use frontend\modules\admin\controllers\common\StudentController;

/* Description of MpddController
 *
 * @author Ravi Sikarwar
 */

class MpddController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasMPDDRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->role = \common\models\Role::ROLE_MPDD;
        return parent::beforeAction($action);
    }

    public function actionUpdateBookStatus($guid) {

        $studentModel = \frontend\modules\admin\models\StudentBooksForm::getStudent($guid);

        $success = 1;
        if (\Yii::$app->request->isPost) {
            $studentModel->load(\Yii::$app->request->post());
            
            if ($studentModel->validate() && $studentModel->save()) {
                return \components\Helper::outputJsonResponse(['success' => 1]);
            }
            $errors = $studentModel->errors;
            return \components\Helper::outputJsonResponse(['success' => 0, 'errors' => $errors]);
        }
        $htmlTemplate = $this->renderAjax('partials/_book_modal.php', [ 'model' => $studentModel]);

        return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $htmlTemplate]);
    }
}
