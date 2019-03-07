<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers\traits;

use Yii;
use common\models\Student;
use common\models\StudentSubject;
use common\models\search\StudentActivitySearch;
use common\models\caching\ModelCache;

/**
 *
 * @author Anshita
 */
trait StudentTmaTrait
{
    public function actionTmaList()
    {
        $searchModel = new \common\models\search\TmaSearch();
        $searchModel->regional_code = $this->regionalCode;
        $searchModel->study_center_id = $this->studyCenterId;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('tma_list', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionUpdateTmaMarks(){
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
           if(Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRcExaminationRole()){
                $studentSubject->tma_revised_marks = $tmaMarks;
                if(!isset($studentSubject->tma_marks) || empty($studentSubject->tma_marks)){
                    $studentSubject->tma_marks = $tmaMarks;
                }
            }
            else{
                $studentSubject->tma_marks = $tmaMarks;
            }
            $studentSubject->modified_by = Yii::$app->user->id;
            $studentSubject->save();
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }
}