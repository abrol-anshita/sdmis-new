<?php

namespace console\controllers;

use Yii;
/**
 * Description of StudyCenterController
 *
 * @author Pawan Kumar
 */
class StudyCenterController extends \yii\console\Controller
{
    public function actionIndex()
    {
        $query = "SELECT *  FROM registration_study_centers";
        $students = Yii::$app->remotedb->createCommand($query)->queryAll();
        if (!empty($students)) {
            $studentDataList = [];
            foreach ($studentDataList as $studentData) {
                $studentDataList[]['id'] = $studentData['id'];
                $studentDataList[]['guid'] = \components\Helper::GUIDv4();
                $studentDataList[]['student_id'] = $studentData['registration_id'];
                $studentDataList[]['study_center_id'] = $studentData['study_center_id'];
                $studentDataList[]['preference'] = $studentData['preference'];
                $studentDataList[]['modified_on'] = strtotime($studentData['modified_on']);
                $studentDataList[]['created_on'] = strtotime($studentData['created_on']);
            }

            $studentArr = array_chunk($studentDataList, 50);
            foreach ($studentArr as $stdData) {
                Yii::$app->db->createCommand()->batchInsert('student_study_center', ['id', 'guid', 'student_id', 'study_center_id', 'perference', 'modified_on', 'created_on'], $stdData)->execute();
            }
        }
    }

}
