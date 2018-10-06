<?php

namespace frontend\modules\admin\controllers\exam;

use Yii;

/**
 * Description of PublicExamCenterController
 *
 * @author Nitish Mallick
 */
class PublicExamCenterController extends \frontend\modules\admin\controllers\AdminController
{

    private $publicExamCenterCode;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasPublicExamCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnectionModel == NULL || empty($userConnectionModel['public_exam_center_code'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->publicExamCenterCode = $userConnectionModel['public_exam_center_code'];
        return parent::beforeAction($action);
    }
    
    public function actionSubCenter()
    {
        $searchModel = new \common\models\search\PublicSubExamCenterSearch;
        $searchModel->public_exam_center_code = $this->publicExamCenterCode;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionCalendar()
    {
        $postData = Yii::$app->request->post();
        $params = [
            'parentCenterNo' => $this->publicExamCenterCode
        ];
        if(!empty($postData) && empty($postData['subCenterCode'])){
            $params['subCenterNo'] = $postData['subCenterCode'];
        }
        
        $dateSheetData = \common\models\Datesheet::getExamCenterDatesheet($params);
//        print"<pre>";var_dump($dateSheetData);die;
        return $this->render('_calendar', [
            'month' => 10,
            'year' => 2018,
            'dateSheetData' => $dateSheetData
            
        ]);
    }
}
