<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
namespace backend\controllers\report;

Use Yii;
use common\models\Permission;
use common\models\AuthItem;
/**
 * Description of NotificationController
 *
 * @author Pankaj
 */
class NotificationController extends \backend\controllers\AdminController
{
    private $regionalCenterCode;
    public function beforeAction($action)
    {
        if(!Yii::$app->user->hasModulePermission(AuthItem::NOTIFACTION_REPORT)){
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasMakerRole()) {
            $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if (!Yii::$app->user->hasAdminRole() && ($userConnection == NULL || empty($userConnection['regional_code']))) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $this->regionalCenterCode = $userConnection['regional_code'];
        }
        return parent::beforeAction($action);
    }

    public function actionPcpCentre()
    {
        if (!Yii::$app->user->can(AuthItem::NOTIFICATION_PCP_CENTRE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \backend\models\NotificationForm;
        $params = [];
        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasMakerRole()) {
                $params['code'] = $this->regionalCenterCode;
        }
        $regionalCentres = \common\models\Regional::getRegionalCenterDropdown($params);
        $academicYears = \common\models\AcademicYear::getAcademicYearsForFilter();
        $blockCodes = \common\models\Block::getBlockStreamDropdown(['streamCode' => \common\models\Stream::STREAM_1CODE]);
        return $this->render('index', [
                    'action' => \yii\helpers\Url::toRoute(['report/notification/pcp-centre-print']),
                    'searchModel' => $searchModel,
                    'regionalCentres' => $regionalCentres,
                    'academicYears' => $academicYears,
                    'blockCodes' => $blockCodes
        ]);
    }

    public function actionPcpCentrePrint()
    {
        if (!Yii::$app->user->can(AuthItem::NOTIFICATION_PCP_CENTRE_PRINT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        
        $this->layout = FALSE;
        $searchModel = new \backend\models\NotificationForm;
        return $this->render('@common/views/report/notification/pcp-print', [
                    'searchModel' => $searchModel,
                    'reportData' => $searchModel->searchPcpCentre(\Yii::$app->request->queryParams),
        ]);
    }

}
