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
        if (Yii::$app->request->isPost) {
            $request = Yii::$app->request->post();
            $subjects = $request['StudentResultForm']['subjects'];
            if ($student->exam_result == 0) {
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
                    $student->exam_result = 1;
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
