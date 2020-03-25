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
use common\models\StudentResult;

/**
 *
 * @author Anshita
 */
trait StudentResultEntryTrait
{

    public function actionResultEntry($guid)
    {
        $model = new \backend\models\StudentResultForm();
        $stdParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $student = Student::findByGuid($guid, $stdParams);
        $studentId = $student->id;
        $selectedGrades = array();
        $records = StudentResult::findByStudentId($studentId, [
            'resultCount' => ModelCache::RETURN_ALL,
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if(!empty($records)){
            $selectedGrades = \yii\helpers\ArrayHelper::map($records, 'subject_code', 'grade');
        }
        $result = $student->is_result;
        if (Yii::$app->request->isPost) {
            $request = Yii::$app->request->post();
            $subjects = $request['StudentResultForm']['subjects'];
            $overallResult = $request['StudentResultForm']['result'];
            $transaction = \Yii::$app->db->beginTransaction();
             try {
                 if(!empty($records)){
                     foreach ($records as $record) {
                         $record->delete();
                     }
                 }
                 foreach ($subjects as $key => $val) {
                     $result = new StudentResult;
                     $result->student_id = $student['id'];
                     $result->subject_code = $key;
                     $result->grade = $val;
                     $result->academic_year_code = \common\models\AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
                     $result->save();
                 }
                 $student = \common\models\Student::findByGuid($guid, $stdParams);

                 $student->is_result = $overallResult;
                 $student->modified_by = Yii::$app->user->id;
                 $student->save();
                 $transaction->commit();
                 Yii::$app->session->setFlash('success', 'Result Entered successfully.');
                 return $this->redirect(['index']);
             }
             catch (\Exception $ex) {
                 $transaction->rollBack();
                 throw new \components\exceptions\AppException($ex->getMessage());
             }
        }
        return $this->render('obe_result_entry', [
                    'model' => $model,
                    'student' => $student,
                    'result' => $result,
                    'selectedGrades' => $selectedGrades
        ]);
    }

    public function actionResultSummary(){
          try {
            $model = new \common\models\search\StudentResultSearch;
            $model->regional_code = $this->regionalCode;
            $model->study_center_id = $this->studyCenterId;
            $requestParams = \Yii::$app->request->queryParams;
            $dataProvider = $model->search($requestParams); 
            
            return $this->render('result-summary' , [
                        'searchModel' => $model,
                        'dataProvider' => $dataProvider
            ]);
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionResultDetails($guid)
    {
        $model = $this->findByModel($guid);
        return $this->render('result-details', [
                    'model' => $model
        ]);
    }
}
