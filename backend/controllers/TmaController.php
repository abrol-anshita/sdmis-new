<?php

namespace backend\controllers;

use Yii;
use common\models\Student;
use common\models\StudentSubject;
use common\models\search\StudentActivitySearch;
use common\models\caching\ModelCache;

/**
 * Description of TmaController
 *
 * @author Anshita Abrol
 */
class TmaController extends AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminRole()) {
            //throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new \common\models\search\TmaSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionUpdateTmaMarks(){
        $messages = '';
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $postParams = Yii::$app->request->post();
        if (!isset($postParams['subjectCode']) || empty($postParams['subjectCode'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        if (!isset($postParams['studentId']) || empty($postParams['studentId'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        if (!isset($postParams['tmaMarks']) || empty($postParams['tmaMarks'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $tmaMarks = $postParams['tmaMarks'];
        if ($tmaMarks < 0 ) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Marks cannnot be negative'));
        }
        
        $studentId = $postParams['studentId'];
        $subjectCode = $postParams['subjectCode'];
        
        $params = [
            'resultCount' => ModelCache::RETURN_ONE,
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'subjectCode' => $subjectCode
        ];
         
        $studentSubject = \common\models\StudentSubject::findByStudentId($studentId, $params);
        if(!empty($studentSubject)){
            $studentSubject->tma_marks = $tmaMarks;
            $studentSubject->modified_by = Yii::$app->user->id;
            $studentSubject->save();
        }
        return \components\Helper::outputJsonResponse(['success' => 1, 'failedMessages' => $messages]);
    }

}
