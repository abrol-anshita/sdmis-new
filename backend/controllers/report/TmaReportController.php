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
	    if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasRegionalCenterRole() && !Yii::$app->user->hasRcExaminationRole() && !Yii::$app->user->hasModulePermission(AuthItem::TMA_REPORT)) {
	        throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
	    }

	    return parent::beforeAction($action);
	}

    public function actionTmaRecievedRcAi()
    {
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
        $queryParams = Yii::$app->request->queryParams;
        $model = new TmaReports;
        $dataProvider = $model->searchTmaTotalReport($queryParams);
        return $this->render('tma-rc-ai-drilldown', [
            'model' => $model,
            'reports' => $dataProvider
]);
    }
}