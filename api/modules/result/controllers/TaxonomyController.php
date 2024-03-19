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
                // 'stateCode' => 9107,
                'orderBy' => 'district.state_code',
                'resultCount' => ModelCache::RETURN_ALL
            ]);
            // print_r($districts);die;
            $stateList = [];
            $prevStateCode = null;
            $stateData = [];
            foreach ($districts as $district) {
                $found = false;
                if ($prevStateCode !== $district['state_code']) {
                    if (isset($stateData['name'])) {
                        $stateList[] = $stateData;
                        $stateData = [];
                    }
                    $stateData = [
                        'name' => $district['state_name'],
                        'districts' => [$district['name']]
                    ];
                    $prevStateCode = $district['state_code'];
                    continue;
                }
                $stateData['districts'][] = $district['name'];
            }
            $stateList[] = $stateData;
            // print_r($stateList);die;
            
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
