<?php

namespace frontend\modules\admin\controllers\traits;

use Yii;

/**
 *
 * @author Anshita
 */
trait StudentExportTrait {

    public function actionExportStudent() {

        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        ini_set("memory_limit", "-1");
        set_time_limit(0);
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $fields = $postParams;
            unset($fields['_csrf']);
            unset($fields['button']);
            $model = new \common\models\search\StudentSearch;
            $searchParams = \Yii::$app->request->queryParams;
            $searchParams['selectCols'] = array_keys($fields);
            $students = $model->search($searchParams, TRUE);
            $this->exportStudentData($fields, $students);
        }

        return $this->render('export_student');
    }

    private function exportStudentData($fields, $students) {
        try {

            $output = "";
            $headerFields = array_values($fields);
            $dataFields = array_keys($fields);
            $output .= 'Sr No.,';
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";
            $i = 1;
            foreach ($students as $student) {
                $output .= '"' . $i . '",';
                for ($f = 0; $f < count($dataFields); $f++) {
                    $temp[$dataFields[$f]] = $student[$dataFields[$f]];
                    if ($dataFields[$f] == 'state_code') {
                        $temp[$dataFields[$f]] = $student->stateCode->name;
                    }
                    if ($dataFields[$f] == 'district_code') {
                        $temp[$dataFields[$f]] = $student->districtCode->name;
                    }
                    if ($dataFields[$f] == 'course_code') {
                        $temp[$dataFields[$f]] = $student->courseCode->name;
                    }
                    if ($dataFields[$f] == 'cros_state_code') {
                        $temp[$dataFields[$f]] = $student->crosStateCode->name;
                    }
                    if ($dataFields[$f] == 'cros_district_code') {
                        $temp[$dataFields[$f]] = $student->crosDistrictCode->name;
                    }
                    if ($dataFields[$f] == 'social_class_id') {
                        $temp[$dataFields[$f]] = $student->socialClassId->name;
                    }
                    if ($dataFields[$f] == 'study_center_id') {
                        $temp[$dataFields[$f]] = !isset($student->studyCenter->code) ? '' : $student->studyCenter->code;
                    }
                     if ($dataFields[$f] == 'is_exserviceman') {
                        $temp[$dataFields[$f]] = !isset($student->isExserviceman->name) ? '' : $student->isExserviceman->name;
                    }
                    $output .= '"' . $temp[$dataFields[$f]] . '",';
                }
                $output .= "\r\n";
                $i++;
            }

            $filename = "students_" . time() . '.csv';
            header('Content0-type: text/csv');
            header('Content-Disposition: attachment; filename=' . $filename);
            print $output;
            exit;
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

}
