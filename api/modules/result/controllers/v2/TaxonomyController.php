<?php

namespace api\modules\result\controllers\v2;

use Yii;
use common\models\caching\ModelCache;
use common\models\location\District;
use Exception;
use result\models\ResultSetting;

class TaxonomyController extends \api\modules\result\controllers\TaxonomyController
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
                'orderBy' => 'state.name',
                'resultCount' => ModelCache::RETURN_ALL
            ]);
            // print_r($districts);die;
            $stateList = [];
            $prevStateCode = null;
            $stateData = [];
            foreach ($districts as $district) {
                $found = false;
                if ($prevStateCode !== $district['state_code']) {
                    if (isset($stateData['state_name'])) {
                        $stateList[] = $stateData;
                        $stateData = [];
                    }
                    $stateData = [
                        'state_code' => $district['state_code'],
                        'state_name' => $district['state_name'],
                        'districts' => [
                            [
                                'dist_code' => $district['code'],
                                'dist_name' => $district['name']
                            ]
                        ]
                    ];
                    $prevStateCode = $district['state_code'];
                    continue;
                }
                $stateData['districts'][] = [
                    'dist_code' => $district['code'],
                    'dist_name' => $district['name']
                ];
            }
            $stateList[] = $stateData;
            // print_r($stateList);die;
            
            return $this->successResponse(
                $this->statusCode,
                [
                    'stateList' => $stateList,
                    'year' => [date('Y', strtotime('-2 years')), date('Y', strtotime('-1 years')), date('Y')],
                    'month' => [ 1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'],
                    "message" => "Data found successfully"
                ]
            );
        } catch (Exception $e) {
            return $this->failedResponse('ERR002', $e->getMessage());
        }
    }

    public function actionSettings()
    {
        try {
            $settings = ResultSetting::findByTypes([
                ResultSetting::TYPE_PUBLIC_EXAM,
                ResultSetting::TYPE_ODE,
                ResultSetting::TYPE_OBE,
                ResultSetting::TYPE_PREVIOUS_EXAM_RESULT,
                ResultSetting::TYPE_BLP,
                ResultSetting::TYPE_ULLAS,
                ResultSetting::TYPE_VOCATIONAL,
                ResultSetting::TYPE_UFM
            ], [
                'selectCols' => ['result_setting.type', 'result_setting.search_result_heading','result_setting.result_detail_heading1', 'result_setting.result_detail_heading2', 'result_setting.display_order', 'result_setting.exam_year', 'result_setting.content'],
                'orderBy' => 'display_order',
                'resultCount' => ModelCache::RETURN_ALL
            ]);
            
            return $this->successResponse(
                $this->statusCode,
                [
                    "settings" => $settings,
                    "message" => "Data found successfully"
                ]
            );
        } catch (Exception $e) {
            return $this->failedResponse('ERR002', $e->getMessage());
        }
    }

    public function actionNotifications()
    {
        $newsEventModels = \common\models\MstEvent::findCurrentNews(\common\models\MstEvent::RESULT_NOTIFICATION);

        $newsDetails = [];
        foreach ($newsEventModels as $nk => $newsEventModel) {
            $newsDetails[$nk] = [
                'guid' => $newsEventModel['guid'],
                'name' => $newsEventModel['name'],
                'external_link' => $newsEventModel['external_link'],
                'cdn_path' => (!empty($newsEventModel['cdn_path'])) ? Yii::$app->amazons3->getPrivateMediaUrl($newsEventModel['cdn_path']): '',
                'modified_on' => date('D M Y h:i:s A', $newsEventModel['modified_on'])
            ];
        }
        // print_r($newsDetails);die;
        // print_r($subjectModels);die;

        if (count($newsDetails) > 0) {
            return $this->successResponse(
                $this->statusCode,
                [
                    'notifications' => $newsDetails,
                ]
            );
        }

        return $this->failedResponse('ERR120', 'No Notifcation found');
    }

}
