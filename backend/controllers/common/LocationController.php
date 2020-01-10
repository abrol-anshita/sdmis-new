<?php

namespace backend\controllers\common;

use Yii;
/**
 * Description of LocationController
 *
 * @author Pawan Kumar
 */
class LocationController extends \backend\controllers\AdminController
{

    public function behaviors()
    {
        $controllerBehaviors = [
            'ajax' => [
                'class' => \components\filters\AjaxFilter::className(),
                'only' => ['get-state', 'get-district']
            ]
        ];

        return \yii\helpers\ArrayHelper::merge($controllerBehaviors, parent::behaviors());
    }

    public function actionGetState()
    {
        $countryCode = Yii::$app->request->post('countrycode');
        $regionalCode = Yii::$app->request->post('regionalCode');
        if (empty($countryCode) && empty($regionalCode)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $params = [];
        if(!empty($regionalCode)){
            $reqionalModel = \common\models\Regional::findByCode($regionalCode);
            $countryCode = $reqionalModel['country_code'];
            $params['code'] = $reqionalModel['state_code'];
        }
        $params['countryCode'] = $countryCode;
        $stateModel = \common\models\location\State::getStateDropdown($params);
        
        $template = $this->renderPartial('/common/location/_dropdown.php', ['dropdownArr' => $stateModel, 'prompt' => 'Select State']);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionGetDistrict()
    {
        $stateCode = Yii::$app->request->post('statecode');
        if (empty($stateCode)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $districtModel = \common\models\location\District::getDistrictDropdown(['stateCode' => $stateCode]);

        $template = $this->renderPartial('/common/location/_dropdown.php', ['dropdownArr' => $districtModel, 'prompt' => 'Select District']);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

}
