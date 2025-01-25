<?php

namespace backend\controllers\traits;

use Yii;
use common\models\AuthItem;

/**
 *
 * @author Anshita
 */
trait StudentExportTrait
{

    public function actionExportStudent()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_EXPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        ini_set("memory_limit", "-1");
        set_time_limit(0);
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $fields = $postParams;

            unset($fields['_csrf']);
            unset($fields['button']);
            $fields['student.id'] = 'Id';

            $student_fields = $fields;
            if (isset($student_fields['subjects'])) {
                unset($student_fields['subjects']);
            }
            $model = new \common\models\search\StudentSearch;
            $searchParams = \Yii::$app->request->queryParams;
            $searchParams['selectCols'] = array_keys($student_fields);
            $students = $model->search($searchParams, TRUE);
            $this->exportStudentData($fields, $student_fields, $students);
        }

        return $this->render('export_student');
    }

    private function exportStudentData($fields, $student_fields, $students)
    {
        try {
            $states = \common\models\location\State::getStateDropdown();
            $districts = \common\models\location\District::getDistrictDropdown();
            $list_types = \common\models\ListType::getAllLists();
            $identity_types = \frontend\models\RegistrationForm::getIdentityType();
            $courses = \common\models\Course::getCourseDropdown();
            $countries =  \common\models\location\Country::getCountryDropdown();
            $regionals = \common\models\Regional::getRegionalCenterDropdown();
            $study_centers = \common\models\StudyCenter::getStudyCenterDropdown([
                'groupByCode' => TRUE,
                'selectCols' => [
                    'study_center.id',
                    'study_center.code'
                ]
            ]);
            $mediums = \common\models\Medium::getStudyMediumDropdown();
            $boards = \common\models\Board::getBoardDropdown();
            $statusList = \common\models\Student::getStatusDropdown();
            $list_type_fields = [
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
            ];
            $output = "";
            unset($student_fields['student.id']);
            $headerFields = array_values($student_fields);
            if (isset($fields['subjects'])) {
                $headerFields = array_merge($headerFields, array('Subject 1', 'Subject 2', 'Subject 3', 'Subject 4', 'Subject 5', 'Additional Subject 1', 'Additional Subject 2'));
                unset($fields['subjects']);
                $fields['subjects'] = 'Subjects';
            }
            $dataFields = array_keys($fields);
            $output .= 'Sr No.,';

            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";
            $i = 1;

            if (in_array('subjects', $dataFields)) {
                foreach ($students as $student) {
                    $studentIds[] = $student['id'];
                }
                $studentSubjects = \common\models\StudentSubject::getAllStudentSubject($studentIds);
            }

            foreach ($students as $student) {
                $output .= '"' . $i . '",';
                $temp = array();
                for ($f = 0; $f < count($dataFields); $f++) {

                    if ($dataFields[$f] != 'subjects' && $dataFields[$f] != 'student.id') {
                        $temp[$dataFields[$f]] = $student[$dataFields[$f]];
                    }

                    if ($dataFields[$f] == 'country_code') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $countries[$student[$dataFields[$f]]] : '';
                    }
                    if ($dataFields[$f] == 'state_code') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $states[$student[$dataFields[$f]]] : '';
                    }
                    if ($dataFields[$f] == 'district_code') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $districts[$student[$dataFields[$f]]] : '';
                    }
                    if ($dataFields[$f] == 'course_code') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $courses[$student[$dataFields[$f]]] : '';
                    }
                    if ($dataFields[$f] == 'cros_country_code') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $countries[$student[$dataFields[$f]]] : '';
                    }
                    if ($dataFields[$f] == 'cros_state_code') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $states[$student[$dataFields[$f]]] : '';
                    }
                    if ($dataFields[$f] == 'cros_district_code') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $districts[$student[$dataFields[$f]]] : '';
                    }
                    if (in_array($dataFields[$f], $list_type_fields)) {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $list_types[$student[$dataFields[$f]]] : '';
                    }
                    if ($dataFields[$f] == 'study_center_id') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $study_centers[$student[$dataFields[$f]]] : '';
                    }
                    if ($dataFields[$f] == 'previous_board') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $boards[$student[$dataFields[$f]]] : '';
                    }
                    if ($dataFields[$f] == 'application_status') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $statusList[$student[$dataFields[$f]]] : '';
                    }
                    if ($dataFields[$f] == 'regional_code') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $regionals[$student[$dataFields[$f]]] : '';
                    }
                    if ($dataFields[$f] == 'medium_code') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $mediums[$student[$dataFields[$f]]] : '';
                    }
                    if ($dataFields[$f] == 'identity_type') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? $identity_types[$student[$dataFields[$f]]] : '';
                    }
                    if ($dataFields[$f] == 'date_of_birth') {
                        $temp[$dataFields[$f]] = !empty($student[$dataFields[$f]]) ? date('d-m-Y', strtotime($student[$dataFields[$f]])) : '';
                    }

                    if ($dataFields[$f] == 'subjects' && isset($studentSubjects[$student['id']])) {
                        foreach ($studentSubjects[$student['id']] as $subject) {
                            $i++;
                            $temp['subject' . $i] = $subject;
                        }
                    }
                }
                foreach ($temp as $val) {
                    $output .= '"' . $val . '",';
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

    public function actionDownloadAddress()
    {
        $postData = Yii::$app->request->post();
        if (empty($postData) | empty($postData['studentIds'])) {
            throw new \components\exceptions\AppException('Please select students to download address');
        }
        $states = \common\models\location\State::getStateDropdown();
        $districts = \common\models\location\District::getDistrictDropdown();
        $studentIds = explode(',', $postData['studentIds']);
        $addressList = [];
        $headerFields = [
            'Sl. No.',
            'Reference No',
            'Enrollment No',
            'Student Name',
            'Father Name',
            'Mother Name',
            'House/Door/Flat No',
            'Street/Locality/Area Name',
            'Village/Ward No/Landmark',
            'State/UT',
            'District',
            'Pincode',
            'Telephone'
        ];
        $output = "";
        try {
            foreach ($studentIds as $key => $studentId) {
                $address = \common\models\StudentAddress::getStudentAddress($studentId);
                if (!empty($address) && !empty($address['correspondenceAddress'])) {
                    $studentModel = \common\models\Student::findById($studentId);
                    $address['correspondenceAddress']['reference_no'] = $studentModel['reference_no'];
                    $address['correspondenceAddress']['enrollment_no'] = $studentModel['enrollment_no'];
                    $address['correspondenceAddress']['name'] = $studentModel['name'];
                    $address['correspondenceAddress']['father_name'] = $studentModel['father_name'];
                    $address['correspondenceAddress']['mother_name'] = $studentModel['mother_name'];
                    $addressList[] = $address['correspondenceAddress'];
                }
            }
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";
            $i = 1;
            foreach ($addressList as $key => $value) {
                $output .= '"' . $i++ . '",';
                $output .= '"' . $value['reference_no'] . '",';
                $output .= '"' . $value['enrollment_no'] . '",';
                $output .= '"' . $value['name'] . '",';
                $output .= '"' . $value['father_name'] . '",';
                $output .= '"' . $value['mother_name'] . '",';
                $output .= '"' . $value['house_number'] . '",';
                $output .= '"' . $value['street'] . '",';
                $output .= '"' . $value['village'] . '",';
                $output .= '"' . $states[$value['state_code']] . '",';
                $output .= '"' . $districts[$value['district_code']] . '",';
                $output .= '"' . $value['pincode'] . '",';
                $output .= '"' . $value['std_code'] . '-' . $value['telephone'] . '",';
                $output .= "\r\n";
            }
            $filename = "student_address_" . time() . '.csv';
            header('Content0-type: text/csv');
            header('Content-Disposition: attachment; filename=' . $filename);
            print $output;
            exit;
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
}
