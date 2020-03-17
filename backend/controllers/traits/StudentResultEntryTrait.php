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
        if (Yii::$app->request->isPost) {
            $request = Yii::$app->request->post();
            $subjects = $request['StudentResultForm']['subjects'];
            $overallResult = $request['StudentResultForm']['result'];
            if ($student->is_result == 0) {
               $transaction = \Yii::$app->db->beginTransaction();
                try {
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
        }
        return $this->render('obe_result_entry', [
                    'model' => $model,
                    'student' => $student
        ]);
    }

}
