<?php
namespace common\components\workers;

use components\Helper;
use common\models\Course;
use common\models\Medium;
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
        $mediumList = $this->_mediumList();
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            if (($handle = fopen($this->filePath, "r")) !== FALSE) {
                while (($studyCenterData = fgetcsv($handle, 1000, ",")) !== false)
                {
                    if ($row == 1) { // skip first column name row
                        $row++;
//                        \common\models\StudyCenter::checkTemplate($studyCenterData);
                        continue;
                    }
                    
//                    print"<pre>";var_dump($studyCenterData);die;
                    
                    $ncCode = trim($studyCenterData[24]);
                    if(strlen($ncCode) == 5){
                        $code = '0'.$ncCode;
                    }else{
                        $code = $ncCode;
                    }
                    
                    $regCode = trim($studyCenterData[2]);
                    if(strlen($regCode) < 2){
                        $regionalCenterCode = '10'.$regCode;
                    }else{
                        $regionalCenterCode = "1".$regCode;
                    }
                    
                    $scStateCode = \common\models\location\State::getStateCodeByName(trim($studyCenterData[49]));
                    if (empty($scStateCode)) {
                        $errors[] = "No state code found with state name: {$studyCenterData[49]} .";
                        $failedRecords++;
                        continue;
                    }
                    
                    $stateCode = $scStateCode;
                    $countryCode = substr($stateCode, 0, 2);
                    
                    $scDistrictCode = \common\models\location\District::getDistrictCodeByName(trim($studyCenterData[48]));
                    if (empty($scDistrictCode)) {
                        $errors[] = "No district code found with district name: {$studyCenterData[48]} .";
                        $failedRecords++;
                        continue;
                    }
                    $districtCode = $scDistrictCode;
                    
                    $studyCenterName = $studyCenterData[44];
                    $isScience = strtolower(trim($studyCenterData[10])) == 'y' ? 'Y' : 'N';
                    $isJail = strtolower(trim($studyCenterData[12])) == 'y' ? 'Y' : 'N';
                    
                    $scType = trim($studyCenterData[23]);
                    if($scType == 'A'){
                        $type = 1;
                    }else if($scType == 'B'){
                        $type = 2;
                    }else if($scType == 'C'){
                        $type = 3;
                    }
                    
                    $school = $studyCenterData[44];
                    $address1 = $studyCenterData[45];
                    $address2 = $studyCenterData[46];
                    $address3 = $studyCenterData[47];
                    $pincode = $studyCenterData[50];
                    $phoneNo = $studyCenterData[51];
                    $stdCode = $studyCenterData[57];
                    $email = $studyCenterData[58];
                    
                    $scGenderFor = strtolower(trim($studyCenterData[64]));
                    if($scGenderFor == 'boy'){
                        $genderFor = 'BOY';
                    }else if($scGenderFor == 'girl'){
                        $genderFor = 'GIRL';
                    }else if($scGenderFor == 'both'){
                        $genderFor = 'BOTH';
                    }

                    $townName = $studyCenterData[93];
                    $isDisabled = strtolower(trim($studyCenterData[20])) == 'y' ? 1 : 0;
                    $isArmy = strtolower(trim($studyCenterData[19])) == 'y' ? 1 : 0;
                    $commandId = !empty($studyCenterData[115]) ? $studyCenterData[115] : 0;
                    
                    $scCourseCode = strtolower(trim($studyCenterData[62]));
                    
                    if($scCourseCode == 'both'){
                        $courseCode = Course::SECONDARY.','.Course::SENIOR_SECONDARY;
                    }else if($scCourseCode == 'secondary'){
                        $courseCode = Course::SECONDARY;
                    }elseif ($scCourseCode == 'sr.secondary') {
                        $courseCode = Course::SENIOR_SECONDARY;
                    }
                    
                    if (empty($courseCode)) {
                        $errors[] = "No course code found with course name: {$scCourseCode} .";
                        $failedRecords++;
                        continue;
                    }
                    
                    $scMediumCode = strtolower(trim($studyCenterData[63]));
                    if($scMediumCode == 'both'){
                        $mediumCode = Medium::HINDI.','.Medium::ENGLISH;
                    }else {
                        $mediumCode = Medium::getMediumCodeByName($scMediumCode);
                    }
                    
                    if (empty($mediumCode)) {
                        $errors[] = "No medium code found with medium name: {$scMediumCode} .";
                        $failedRecords++;
                        continue;
                    }
                    
                    $seats = $studyCenterData[25];
                    if(!empty($seats) && !is_int($seats)){
                        $errors[] = "No of seats should be integer: {$studyCenterData[25]} .";
                        $failedRecords++;
                        continue;
                    }
                    
                    $isActive = strtolower(trim($studyCenterData[116])) == 'y' ? 1 : 0;
                    $isDeleted = 0;

                    if (empty($code) && empty($regionalCenterCode) && empty($districtCode) && empty($mediumCode) && 
                            empty($courseCode)) {
                        $errors[] = "Regional Center Code,District Code,Study Center Code , Course Code , Study Medium Code cannot be blank ";
                        $failedRecords++;
                        continue;
                    }

                    if (strlen($code) < 6 || strlen($code) > 6) {
                        $errors[] = "code should be of 6 characters : {$code} .";
                        $failedRecords++;
                        continue;
                    }
                    
                    if (empty($studyCenterName)) {
                        $errors[] = "Name can not be empty for code: {$code} .";
                        $failedRecords++;
                        continue;
                    }
                    
                    if (empty($address1)) {
                        $errors[] = "Please fill atleast one address for code: {$code} .";
                        $failedRecords++;
                        continue;
                    }

                    if (!in_array($genderFor, ['BOY', 'GIRL', 'BOTH'])) {
                        $errors[] = "Invalid Gender data it should be 1- Boy, 2- Girl, 3- Both.";
                        $failedRecords++;
                        continue;
                    }
                    
                    // check  if district exist or not in districtModel List
                    if (empty(array_key_exists($districtCode, $districtList))) {
                        $errors[] = "District code : {$district} doesn\'t exist.";
                        $failedRecords++;
                        continue;
                    }
                    // check  if regional center code exist or not in regional center model List
                    if (empty(array_key_exists($regionalCenterCode, $regionalList))) {
                        $errors[] = "Regional Center code : {$regionalCenter} doesn\'t exist.";
                        $failedRecords++;
                        continue;
                    }
                    $mediumCodes = explode(',', $mediumCode);
                    foreach ($mediumCodes as $mediumCode) {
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
                    $studyCenterModel = \common\models\StudyCenter::findByCode($code, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                    ]);

                    if ($studyCenterModel === NULL) {
                        $studyCenterModel = new \common\models\StudyCenter;
                        $studyCenterModel->isNewRecord = TRUE;
                        $studyCenterModel->code = $code;
                    }
                    $studyCenterModel->is_army = $isArmy;
                    $studyCenterModel->command_id = $commandId;
                    $studyCenterModel->is_disabled = $isDisabled;
                    $studyCenterModel->regional_center_code = $regionalCenterCode;
                    $studyCenterModel->country_code = $countryCode;
                    $studyCenterModel->state_code = $stateCode;
                    $studyCenterModel->district_code = $districtCode;
                    $studyCenterModel->name = $studyCenterName;
                    $studyCenterModel->is_science = $isScience;
                    $studyCenterModel->jail = $isJail;
                    $studyCenterModel->type = $type;
                    $studyCenterModel->school = $school;
                    $studyCenterModel->address1 = $address1;
                    $studyCenterModel->address2 = $address2;
                    $studyCenterModel->address3 = $address3;
                    $studyCenterModel->pincode = $pincode;
                    $studyCenterModel->phone_no = $phoneNo;
                    $studyCenterModel->std_code = $stdCode;
                    $studyCenterModel->email = $email;
                    $studyCenterModel->gender_for = $genderFor;
                    $studyCenterModel->town_name = $townName;
                    $studyCenterModel->is_active = $isActive;
                    $studyCenterModel->is_deleted = $isDeleted;
                    $studyCenterModel->course_code = $courseCode;
                    $studyCenterModel->study_medium_code = $mediumCodes;
//                    if($studyCenterModel->validate()){
//                        print"<pre>";var_dump($studyCenterModel);die;
//                    }else{
//                        print"<pre>";var_dump($studyCenterModel->getErrors());die;
//                    }
                    if ($studyCenterModel->validate() && $studyCenterModel->save()) {
                        if(!empty($seats)){
                            $studyCenterSeatModel = new \common\models\StudyCenterSeat;
                            $studyCenterSeatModel->saveStudyCenterSeat($studyCenterModel->id, $seats);
                        }
                    }else{
                        $errors[] = 'NCCODE--'.$code.'--'.Helper::convertModelErrorsToString($studyCenterModel->getErrors());
                        $failedRecords++;
                    }
                    $successRecords++;
                }
                $transaction->commit();
            }
        }
        catch (Exception $ex) {
            $errors[] = "Error raise during saving due to following reason : {$ex->getMessage()}.";
            $failedRecords++;
            $transaction->rollback();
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
            'selectCols' => ['code', 'name'],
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
            $districtList[$district['code']] = $district['name']; //substr((string) $district['code'], -2);
        }
        return $districtList;
    }

    private function _regionalList()
    {
        $params = [
            'selectCols' => ['code', 'name'],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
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
            'selectCols' => ['code'],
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
        $courseList = \yii\helpers\ArrayHelper::getColumn($courseModel,'code'); 
        return $courseList;
    }

    private function _mediumList()
    {
        $params = [
            'selectCols' => ['code'],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultFormat' => 'array',
            'resultCount' => 'all',
        ];

        // study medium list
        $mediumModel = \common\models\Medium::getMediumList($params);
        if ($mediumModel == NULL) {
            return [
                'errors' => ['Study Medium List not found.'],
                'failedRecords' => 0,
                'successRecords' => 0
            ];
        }
        $mediumList = \yii\helpers\ArrayHelper::getColumn($mediumModel, 'code');
        return $mediumList;
    }

}
