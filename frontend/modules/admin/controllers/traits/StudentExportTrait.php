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
            $list_types = \common\models\ListType::getAllLists();
            $identity_types = \frontend\models\RegistrationForm::getIdentityType();
            $list_type_fields = array(
                                    'social_class_id',
                                    'is_exserviceman',
                                    'disability_id',
                                    'disadvantage_group_id',
                                    'orphan_id',
                                    'mother_tongue_id',
                                    'nationality_id',
                                    'religion_id',
                                    'previous_qualification_id',
                                    'part_admission',
                                    'father_educational_qualification_id',
                                    'mother_educational_qualification_id',
                                    'residence_place_id',
                                    'geographical_area_id',
                                    'employment_id',
                                    'extra_curricular_id',
                                    'annual_family_income_id',
                                    'economically_backward_class_id',
                                    );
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
                    if ($dataFields[$f] == 'country_code') {
                        $temp[$dataFields[$f]] =  !isset($student->countryCode->name) ? '' : $student->countryCode->name;
                    }
                    if ($dataFields[$f] == 'state_code') {
                        $temp[$dataFields[$f]] = !isset($student->stateCode->name) ? '' :$student->stateCode->name;
                    }
                    if ($dataFields[$f] == 'district_code') {
                        $temp[$dataFields[$f]] = !isset($student->districtCode->name) ? '' : $student->districtCode->name;
                    }
                    if ($dataFields[$f] == 'course_code') {
                        $temp[$dataFields[$f]] = !isset($student->courseCode->name) ? '' : $student->courseCode->name;
                    }
                    if ($dataFields[$f] == 'cros_country_code') {
                        $temp[$dataFields[$f]] = !isset($student->crosCountryCode->name) ? '' : $student->crosCountryCode->name;
                    }
                    if ($dataFields[$f] == 'cros_state_code') {
                        $temp[$dataFields[$f]] = !isset($student->crosStateCode->name) ? '' : $student->crosStateCode->name;
                    }
                    if ($dataFields[$f] == 'cros_district_code') {
                        $temp[$dataFields[$f]] = !isset($student->crosDistrictCode->name) ? '' : $student->crosDistrictCode->name;
                    }
                    if (in_array($dataFields[$f], $list_type_fields)) {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]])? $list_types[$student[$dataFields[$f]]]: '';
                    }
                    if ($dataFields[$f] == 'study_center_id') {
                        $temp[$dataFields[$f]] = !isset($student->studyCenter->code) ? '' : $student->studyCenter->code;
                    }
                    if ($dataFields[$f] == 'previous_board') {
                        $temp[$dataFields[$f]] = !isset($student->previousBoard->name) ? '' : $student->previousBoard->name;
                    }
                    if ($dataFields[$f] == 'application_status') {
                        $temp[$dataFields[$f]] = \common\models\Student::getApplicationStatusNameById($student[$dataFields[$f]]);
                    }
                    if ($dataFields[$f] == 'regional_code') {
                        $temp[$dataFields[$f]] = !isset($student->regionalCode->name) ? '' : $student->regionalCode->name;
                    }
                    if ($dataFields[$f] == 'medium_code') {
                        $temp[$dataFields[$f]] = !isset($student->mediumCode->name) ? '' : $student->mediumCode->name;
                    }
                    if ($dataFields[$f] == 'identity_type') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]])? $identity_types[$student[$dataFields[$f]]]: '';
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
