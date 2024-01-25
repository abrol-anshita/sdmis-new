<?php

namespace backend\controllers\exam;
use common\models\AuthItem;

use Yii;

/**
 * Description of AttendanceSheetController
 *
 * @author Nitish
 */
class AttendanceSheetController extends \backend\controllers\AdminController
{

    public $regionalCenterCode;
    public $studyCenterCode;

    public function beforeAction($action)
    {
        if(!Yii::$app->user->hasModulePermission(AuthItem::MODULE_ATTENDANCE_SHEET)){
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access')); 
        }
        if (!Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasStudyCenterRole() && !Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if (Yii::$app->user->hasMakerRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->regionalCenterCode = $userConnectionModel['regional_code'];
        }
        if (Yii::$app->user->hasStudyCenterRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $studyCenterModel = \common\models\StudyCenter::findById($userConnectionModel['study_center_id']);
            if ($studyCenterModel == NULL) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->studyCenterCode = $studyCenterModel['code'];
            $this->regionalCenterCode = $studyCenterModel['regional_center_code'];
        }
        return parent::beforeAction($action);
    }

    public function actionPractical()
    {
        if (!Yii::$app->user->can(AuthItem::ATTENDANCE_SHEET_PRACTICAL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $model = new \common\models\search\AttendanceSheetSearch;
        $model->regional_center_code = $this->regionalCenterCode;
        $model->study_center_code = $this->studyCenterCode;

        return $this->render('index', [
                    'searchModel' => $model
        ]);
    }

    public function actionPrintPractical()
    {
        if (!Yii::$app->user->can(AuthItem::ATTENDANCE_SHEET_PRINT_PRACTICAL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $model = new \common\models\search\AttendanceSheetSearch;
        $model->regional_center_code = $this->regionalCenterCode;
        $model->study_center_code = $this->studyCenterCode;

        $requestParams = \Yii::$app->request->queryParams;
        if (!empty($requestParams)) {
            if (!empty($requestParams['AttendanceSheetSearch']['study_center_code'])) {
                $studyCenterModel = \common\models\StudyCenter::findById($requestParams['AttendanceSheetSearch']['study_center_code']);
                $requestParams['AttendanceSheetSearch']['study_center_code'] = $studyCenterModel['code'];
            }
            $records = $model->search($requestParams);

            if (empty($records)) {
                $this->setErrorMessage('No data found');
                return $this->redirect(['practical']);
            }
            return $this->renderPartial('partials/_print', [
                        'records' => $records
            ]);
        }
    }

    public function actionGetStudyCenter()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams) || empty($postParams['regionalCenterCode'])) {
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        $studyCenters = \common\models\StudyCenter::getStudyCenterDropdown([
                    'regionalCenterCode' => $postParams['regionalCenterCode'],
                    'isPracticalCenter' => true
        ]);

        if (empty($studyCenters)) {
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }
        $templates = $this->renderPartial('partials/_drop_down.php', ['data' => $studyCenters, 'prompt' => 'Select Study Center']);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $templates]);
    }

}
