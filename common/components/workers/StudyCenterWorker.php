<?php
namespace common\components\workers;

use components\Helper;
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
                    
                    print"<pre>";var_dump($studyCenterData);die;
                    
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
                    
                    $stateCode = $studyCenterData[49];
                    
                    $countryCode = substr($stateCode, 0, 2);
                    $districtCode = $studyCenterData[48];
                    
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
                    $isDisabled = strtolower($studyCenterData[20]) == 'y' ? 1 : 0;
                    $isArmy = strtolower($studyCenterData[19]) == 'y' ? 1 : 0;
                    $commandId = $studyCenterData[115];
                    
                    $courseCode = $studyCenterData[62];
                    $mediumCode = $studyCenterData[63];
                    
                    $seats = 0;
                    $isActive = $studyCenterData[116];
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
                    if ($studyCenterModel->validate() && $studyCenterModel->save()) {
                        if(!empty($seats)){
                            $studyCenterSeatModel = new \common\models\StudyCenterSeat;
                            $studyCenterSeatModel->saveStudyCenterSeat($studyCenterModel->id, $seats);
                        }
                    }else{
                        $errors[] = Helper::convertModelErrorsToString($studyCenterModel->getErrors());
                    }
                    $transaction->commit();
                    $successRecords++;
                }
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
