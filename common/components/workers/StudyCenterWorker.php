<?php
namespace common\components\workers;

/**
 * Description of StudyCenterWorker
 *
 * @author Ravi Sikarwar
 */
class StudyCenterWorker
{

    private $filePath;

    public function __construct($filePath)
    {
        $this->filePath = $filePath;
    }

    public function import()
    {
        $row = 1;
        $errors = [];
        $successRecords = 0;
        $failedRecords = 0;

        $districtList = $this->_districtList();
        
        $regionalList = $this->_regionalList();
       
        $courseList = $this->_courseList();
         echo '<pre>';print_r($courseList);die;
        $mediumList = $this->_mediumList();

        if (($handle = fopen($this->filePath, "r")) !== FALSE) {
            while (($studyCenterData = fgetcsv($handle, 1000, ",")) !== false)
            {
                $transaction = \Yii::$app->db->beginTransaction();
                try {

                    if ($row == 1) { // skip first column name row
                        $row++;
                        continue;
                    }

                    $name = $studyCenterData[6];
                    $regionalCenter = (strlen($studyCenterData[3] < 2)) ? '10' . $studyCenterData[3] : '1' . $studyCenterData[3]; //$studyCenterData[2];
                    $studyCenterName = $studyCenterData[6];
                    $isScience = $studyCenterData[11];
                    $jail = $studyCenterData[13];
                    $type = $studyCenterData[22];
                    $studyCenterCode = $studyCenterData[23];
                    $school = $studyCenterData[43];
                    $address1 = $studyCenterData[44];
                    $address2 = $studyCenterData[45];
                    $address3 = $studyCenterData[46];
                    $district = $studyCenterData[47];
                    $state = $studyCenterData[48];
                    $pincode = $studyCenterData[49];
                    $phone = $studyCenterData[50];
                    $stdcode = $studyCenterData[56];
                    $email = $studyCenterData[57];
                    $courseCode = $studyCenterData[61];
                    $studyMediumCode = $studyCenterData[62];
                    $gender = $studyCenterData[63];
                    $townname = $studyCenterData[92];

                    if (empty($regionalCenter) && empty($district) && empty($studyCenterCode) && empty($courseCode) && empty($studyMediumCode)) {
                        $errors[] = "Regional Center Code,District Code,Study Center Code , Course Code , Study Medium Code cannot be blank ";
                        $failedRecords++;
                        continue;
                    }
                    // check  if district exist or not in districtModel List
                    if (empty(array_search($district, $districtList))) {
                        $errors[] = "District code : {$district} doesn\'t exist.";
                        $failedRecords++;
                        continue;
                    }
                    // check  if regional center code exist or not in regional center model List
                    if (empty(array_search($regionalCenter, $regionalList))) {
                        $errors[] = "Regional Center code : {$regionalCenter} doesn\'t exist.";
                        $failedRecords++;
                        continue;
                    }

                    $districtCode = array_search($district, $districtList);
                    $stateCode = substr((string) $districtCode, 0, -2);
                    $countryCode = substr((string) $stateCode, 0, -2);
                    $regionalCenterCode = array_search($regionalCenter, $regionalList);

                    // check  if regional center code exist or not in regional center model List
                    $studyMediumCode = explode(',', $studyMediumCode);
                    foreach ($studyMediumCode as $mediumCode) {
                        if (!in_array($mediumCode, $mediumList)) {
                            $errors[] = "Study Medium  code : {$mediumCode} doesn\'t exist.";
                            $failedRecords++;
                            continue;
                        }
                    }
                    // check if course center code exist or not in courses model
                    $courseCode = explode(',', $courseCode);
                    foreach ($courseCode as $course) {
                        if (!in_array($course, $courseList)) {
                            $errors[] = "Couse code : {$course} doesn\'t exist.";
                            $failedRecords++;
                            continue;
                        }
                    }

                    // find if study center code exist
                    $params = [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                    ];
                    $studyCenterModel = \common\models\StudyCenter::findByCode($studyCenterCode, $params);
                    if ($studyCenterModel === NULL) {
                        $studyCenterModel = new \common\models\StudyCenter;
                        $studyCenterModel->isNewRecord = TRUE;
                        $studyCenterModel->code = $studyCenterCode;
                    }

                    $studyCenterModel->regional_center_code = $regionalCenterCode;
                    $studyCenterModel->country_code = $countryCode;
                    $studyCenterModel->state_code = $stateCode;
                    $studyCenterModel->district_code = $districtCode;
                    $studyCenterModel->name = $name;
                    $studyCenterModel->is_science = $isScience;
                    $studyCenterModel->jail = $jail;
                    $studyCenterModel->type = $type;
                    $studyCenterModel->school = $school;
                    $studyCenterModel->address1 = $address1;
                    $studyCenterModel->address2 = $address2;
                    $studyCenterModel->address3 = $address3;
                    $studyCenterModel->pincode = $pincode;
                    $studyCenterModel->phone_no = $phone;
                    $studyCenterModel->std_code = $stdcode;
                    $studyCenterModel->email = $email;
                    $studyCenterModel->gender_for = $gender;
                    $studyCenterModel->town_name = $townname;
                    if ($studyCenterModel->save()) {

                        // save into study center course table
                        $studyCenterCourseModel = new \common\models\StudyCenterCourse;
                        if (!$studyCenterCourseModel->saveStudyCenterCode($studyCenterCode, $courseCode)) {
                            $transaction->rollBack();
                        }

                        // save into study medium table
                        $studyCenterMediumModel = new \common\models\StudyCenterMedium();
                        if (!$studyCenterMediumModel->saveStudyCenterMedium($studyCenterCode, $studyMediumCode)) {
                            $transaction->rollBack();
                        }
                    }

                    $transaction->commit();
                    $successRecords++;
                }
                catch (Exception $ex) {
                    $errors[] = "Error raise during saving due to following reason : {$ex->getMessage()}.";
                    $failedRecords++;
                    $transaction->rollback();
                }
            }
        }
        return [
            'errors' => $errors,
            'failedRecords' => $failedRecords,
            'successRecords' => $successRecords
        ];
    }

    private function _districtList()
    {
        $params = [
            'selectCols' => 'code',
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultFormat' => 'array',
            'resultCount' => 'all',
        ];
        // get all district code list
        $districtModel = \common\models\location\District::getDitsrictList($params);
        if ($districtModel == NULL) {
            return [
                'errors' => ['District List not found.'],
                'failedRecords' => 0,
                'successRecords' => 0
            ];
        }

        $districtList = [];
        foreach ($districtModel as $district) {
            $districtList[$district['code']] = substr((string) $district['code'], -2);
        }
        return $districtList;
    }

    private function _regionalList()
    {
        $params = [
            'selectCols' => ['code','name'],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultFormat' => 'array',
            'resultCount' => 'all',
        ];

        // get all Regional center code list
        $regionalCenterModel = \common\models\Regional::getRegionalCenterList($params);
        if ($regionalCenterModel == NULL) {
            return [
                'errors' => ['Regional Center List not found.'],
                'failedRecords' => 0,
                'successRecords' => 0
            ];
        }

        $regionalList = [];
        foreach ($regionalCenterModel as $regional) {
            $regionalList[$regional['code']] = $regional['name'];
        }
        return $regionalList;
    }

    private function _courseList()
    {
        $params = [
            'selectCols' => ['code','name'],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultFormat' => 'array',
            'resultCount' => 'all',
        ];
        // get all  center code list
        $courseModel = \common\models\Course::getCoursesList($params);
        if ($courseModel == NULL) {
            return [
                'errors' => ['Courses List not found.'],
                'failedRecords' => 0,
                'successRecords' => 0
            ];
        }
        $courseList = [];
        foreach ($courseModel as $course) {
            $courseList[$course['code']] = $course['name'];
        }
        return $courseList;
    }

    private function _mediumList()
    {
        $params = [
            'selectCols' => ['name','code'],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultFormat' => 'array',
            'resultCount' => 'all',
        ];

        // study medium list
        $mediumModel = \common\models\Medium::getMediumList($findParams);
        if ($mediumModel == NULL) {
            return [
                'errors' => ['Study Medium List not found.'],
                'failedRecords' => 0,
                'successRecords' => 0
            ];
        }
        $mediumList = [];
        foreach ($mediumModel as $medium) {
            $mediumList[$medium['code']] = $medium['name'];
        }
        return $mediumList;
    }

}
