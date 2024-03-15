<?php

namespace api\modules\result\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\location\District;
use Exception;

class TaxonomyController extends BaseApiController
{
    public function beforeAction($action)
    {
        $noAuthenticationActions = [
            'list'
        ];
        if (in_array($action->id, $noAuthenticationActions)) {
            $this->roleDetails = FALSE;
            $this->basicAuthorization = false;
        }
        if (\Yii::$app->params['applicationEnv'] != 'PROD') {
            $this->encryption = false;
        }
        return parent::beforeAction($action);
    }

    public function actionList()
    {
        try {
            $districts = District::getDitsrictList([
                'selectCols' => ['district.*', 'state.name as state_name'],
                'joinState' => 'innerJoin',
                'resultCount' => ModelCache::RETURN_ALL
            ]);
            $stateList = [];
            foreach ($districts as $district) {
                if (isset($stateList[$district['state_name']])) {
                    $stateList[$district['state_name']]['districts'][] = $district['name'];
                    continue;
                }
                $stateList[$district['state_name']]['districts'] = [$district['name']];
            }
            return $this->successResponse(
                $this->statusCode,
                [
                    'stateList' => $stateList,
                    'year' => [date('Y', strtotime('-2 years')), date('Y', strtotime('-1 years')), date('Y')],
                    'month' => ['July', 'September'],
                    "message" => "Data found successfully"
                ]
            );
        } catch (Exception $e) {
            return $this->failedResponse('ERR002', $e->getMessage());
        }
    }
}
