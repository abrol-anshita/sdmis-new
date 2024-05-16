<?php

namespace backend\controllers\report;

use Yii;
use backend\controllers\AdminController;
use common\models\report\TmaReports;
use common\models\AuthItem;

class TmaReportController extends AdminController
{

    public function beforeAction($action)
	{
	    if (!Yii::$app->user->hasModulePermission(AuthItem::TMA_REPORT)) {
	        throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
	    }

        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasRegionalCenterRole() && !Yii::$app->user->hasRcExaminationRole()) {
	    //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
	    // }

	    return parent::beforeAction($action);
	}

    public function actionTmaRecievedRcAi()
    {
        if (!Yii::$app->user->can(AuthItem::TMA_RECIEVED_RC_AI)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $queryParams = Yii::$app->request->queryParams;
        $model = new TmaReports;
        $dataProvider = $model->searchTmaAiReport($queryParams);
        return $this->render('tma-ai-marks-not-uploaded', [
                    'model' => $model,
                    'reports' => $dataProvider
        ]);
    }

    public function actionRegionWiseTmaReport()
    {
        if (!Yii::$app->user->can(AuthItem::REGION_WISE_TMA_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $queryParams = Yii::$app->request->queryParams;
        $model = new TmaReports;
        $dataProvider = $model->searchTmaTotalReport($queryParams);
        return $this->render('tma-rc-ai-drilldown', [
            'model' => $model,
            'reports' => $dataProvider
]);
    }
}