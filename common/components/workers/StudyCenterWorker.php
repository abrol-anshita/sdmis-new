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
        $mediumList = $this->_mediumList();
        
        if (($handle = fopen($this->filePath, "r")) !== FALSE) {
            while (($studyCenterData = fgetcsv($handle, 1000, ",")) !== false)
            {
//                $transaction = \Yii::$app->db->beginTransaction();
                try {

//                    if ($row == 1) { // skip first column name row
                        $row++;
//                        continue;
//                    }
                    
//                    print"<pre>";
//                    print_r($studyCenterData);die;
                    
                    $id = $studyCenterData[0];
                    $regionalCenter = (strlen($studyCenterData[26]) < 2) ? '10' . $studyCenterData[26] : '1' . $studyCenterData[26]; //$studyCenterData[2];
                    $studyCenterName = empty($studyCenterData[15]) ? 'Name '.$row : $studyCenterData[15];
                    $isScience = $studyCenterData[17] == 1 ? 'Y' : 'N';
                    $isArmy = $studyCenterData[33];
                    $isDisabled = $studyCenterData[34];
                    $jail = $studyCenterData[35] == 1 ? 'Y' : 'N';
                    $type = $studyCenterData[7];
                    $studyCenterCode = $studyCenterData[8];
                    $school = $studyCenterData[15];
                    $address1 = $studyCenterData[9];
                    $address2 = $studyCenterData[10];
                    $address3 = $studyCenterData[11];
                    $state = \common\models\location\State::getStateCodeByName($studyCenterData[129]);
                    $district = \common\models\location\District::getDistrictCodeByName($studyCenterData[130]);
//                    echo $row.'- '.$state. '---  '. $district. '<br/>';die;
                    $pincode = $studyCenterData[14];
                    $phone = $studyCenterData[61];
                    $stdcode = $studyCenterData[67];
                    $email = $studyCenterData[68];
                    if($studyCenterData[72] == 'BOTH'){
                        $courseCode = '1,2';
                    }else if($studyCenterData[72] == 'SECONDARY'){
                        $courseCode = '1';
                    }else{
                        $courseCode = '2';
                    }
                    $studyMediumCode = '';
                    if($studyCenterData[16] == 1){
                        $gender = 'BOY';
                    }else if($studyCenterData[16] == 2){
                        $gender = 'GIRL';
                    }else{
                        $gender = 'BOTH';
                    }
                    $seats = $studyCenterData[20];
                    $townname = $studyCenterData[97];

//                    if (empty($regionalCenter) && empty($district) && empty($studyCenterCode) && empty($courseCode)) {
//                        $errors[] = "Regional Center Code,District Code,Study Center Code , Course Code , Study Medium Code cannot be blank ";
//                        $failedRecords++;
//                        continue;
//                    }
////                    print"<pre>";
////                    print_r($regionalList);die;
//                    // check  if district exist or not in districtModel List
//                    if (empty(array_key_exists($district, $districtList))) {
//                        $errors[] = "District code : {$district} doesn\'t exist.";
//                        $failedRecords++;
//                        continue;
//                    }
//                    // check  if regional center code exist or not in regional center model List
//                    if (empty(array_key_exists($regionalCenter, $regionalList))) {
//                        $errors[] = "Regional Center code : {$regionalCenter} doesn\'t exist.";
//                        $failedRecords++;
//                        continue;
//                    }

//                    $districtCode = array_search($district, $districtList);
//                    $stateCode = substr((string) $districtCode, 0, -2);
//                    $countryCode = substr((string) $state, 0, -2);
//                    $regionalCenterCode = array_search($regionalCenter, $regionalList);
//                    var_dump($districtCode, $stateCode, $countryCode, $regionalCenterCode);die;
                    // check  if regional center code exist or not in regional center model List
//                    $studyMediumCode = explode(',', $studyMediumCode);
//                    foreach ($studyMediumCode as $mediumCode) {
//                        if (!in_array($mediumCode, $mediumList)) {
//                            $errors[] = "Study Medium  code : {$mediumCode} doesn\'t exist.";
//                            $failedRecords++;
//                            continue;
//                        }
//                    }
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
                    $studyCenterModel = \common\models\StudyCenter::findByCode($studyCenterCode, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                    ]);
                    if(!empty($studyCenterModel->id)){
                        continue;
                    }
                    if ($studyCenterModel === NULL) {
                        $studyCenterModel = new \common\models\StudyCenter;
                        $studyCenterModel->isNewRecord = TRUE;
                        $studyCenterModel->code = $studyCenterCode;
                    }
                    $studyCenterModel->is_army = $isArmy;
                    $studyCenterModel->is_disabled = $isDisabled;
                    $studyCenterModel->id = $id;
                    $studyCenterModel->regional_center_code = $regionalCenter;
                    $studyCenterModel->country_code = 91;
                    $studyCenterModel->state_code = $state;
                    $studyCenterModel->district_code = $district;
                    $studyCenterModel->name = $studyCenterName;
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
//                    print"<pre>";var_dump($courseCode, $seats);die;
//                    if($studyCenterModel->validate()){
//                        print"<pre>";var_dump($isArmy,$isDisabled, $studyCenterModel);die;
//                    }else{
//                        print"<pre>";var_dump($studyCenterModel->getErrors());die;
//                    }
                    if ($studyCenterModel->save()) {
//                    
                        // save into study center course table
                        $studyCenterCourseModel = new \common\models\StudyCenterCourse;
                        if (!$studyCenterCourseModel->saveStudyCenterCode($studyCenterModel->id, $courseCode)) {
//                            $transaction->rollBack();
                        }
                        
                        $studyCenterSeatModel = new \common\models\StudyCenterSeat;
                        if (!$studyCenterSeatModel->saveStudyCenterSeat($studyCenterModel->id, $seats)) {
//                            $transaction->rollBack();
                        }

                        // save into study medium table
//                        $studyCenterMediumModel = new \common\models\StudyCenterMedium();
//                        if (!$studyCenterMediumModel->saveStudyCenterMedium($studyCenterModel->id, $studyMediumCode)) {
//                            $transaction->rollBack();
//                        }
                    }

//                    $transaction->commit();
                    $successRecords++;
                }
                catch (Exception $ex) {
                    $errors[] = "Error raise during saving due to following reason : {$ex->getMessage()}.";
                    $failedRecords++;
//                    $transaction->rollback();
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
