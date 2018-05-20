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

        $findParams = [
            'selectCols' => 'code',
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultFormat' => 'array',
            'resultCount' => 'all',
        ];
        // get all district code list
        $districtModel = [991112]; //\common\models\location\District::getDitsrictList($findParams);
        if ($districtModel == NULL) {
            return [
                'errors' => ['District List not found.'],
                'failedRecords' => 0,
                'successRecords' => 0
            ];
        }

        // get all Regional center code list
        $regionalCenterModel = [16]; //\common\models\RegionalCenter::getRegionalCenterList($findParams);
        if ($regionalCenterModel == NULL) {
            return [
                'errors' => ['Regional Center List not found.'],
                'failedRecords' => 0,
                'successRecords' => 0
            ];
        }

        // get all  center code list
        $courseModel = [1001]; //\common\models\Course::getCoursesList($findParams);
        if ($courseModel == NULL) {
            return [
                'errors' => ['Courses List not found.'],
                'failedRecords' => 0,
                'successRecords' => 0
            ];
        }

        // study medium list
        $mediumModel = [2, 3]; //\common\models\Medium::getMediumList($findParams);
        if ($mediumModel == NULL) {
            return [
                'errors' => ['Study Medium List not found.'],
                'failedRecords' => 0,
                'successRecords' => 0
            ];
        }

        if (($handle = fopen($this->filePath, "r")) !== FALSE) {
            while (($data = fgetcsv($handle, 1000, ",")) !== false)
            {
                $transaction = \Yii::$app->db->beginTransaction();
                try {

                    if ($row == 1) { // skip first column name row
                        $row++;
                        continue;
                    }

                    $name = $data[5];
                    $regionalCenterCode = $data[2];
                    $studyCenterName = $data[5];
                    $isScience = $data[9];
                    $jail = $data[12];
                    $type = $data[21];
                    $studyCenterCode = $data[22];
                    $seatAvailable = $data[23];
                    $seatConsumed = $data[85];
                    $school = $data[42];
                    $address1 = $data[43];
                    $address2 = $data[44];
                    $address3 = $data[45];
                    $districtCode = $data[46];
                    $stateCode = $data[47];
                    $pinCode = $data[48];
                    $phone = $data[49];
                    $stdCode = $data[55];
                    $email = $data[56];
                    $courseCode = $data[60];
                    $studyMediumCode = $data[61];
                    $gender = $data[62];
                    $townName = $data[91];



                    if (empty($regionalCenterCode) && empty($districtCode) && empty($studyCenterCode) && empty($courseCode) && empty($studyMediumCode)) {
                        $errors[] = "Regional Center Code,District Code,Study Center Code , Course Code , Study Medium Code cannot be blank ";
                        $failedRecords++;
                        continue;
                    }
                    // check  if district exist or not in districtModel List
                    if (!in_array($districtCode, $districtModel)) {
                        $errors[] = "District code : {$districtCode} doesn\'t exist.";
                        $failedRecords++;
                        continue;
                    }
                    // check  if regional center code exist or not in regional center model List
                    if (!in_array($regionalCenterCode, $regionalCenterModel)) {
                        $errors[] = "Regional Center code : {$regionalCenterCode} doesn\'t exist.";
                        $failedRecords++;
                        continue;
                    }

                    // check  if regional center code exist or not in regional center model List
                    $studyMediumCode = explode(',', $studyMediumCode);
                    foreach ($studyMediumCode as $mediumCode) {
                        if (!in_array($mediumCode, $mediumModel)) {
                            $errors[] = "Study Medium  code : {$mediumCode} doesn\'t exist.";
                            $failedRecords++;
                            continue;
                        }
                    }
                    // check if course center code exist or not in courses model
                    $courseCode = explode(',', $courseCode);
                    foreach ($courseCode as $course) {
                        if (!in_array($course, $courseModel)) {
                            $errors[] = "Study Medium  code : {$course} doesn\'t exist.";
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

                    $countryCode = substr($districtCode, 0, 3);
                    $stateCode = substr($countryCode, 0, 2);

                    $studyCenterModel->regional_center_code = $regionalCenterCode;
                    $studyCenterModel->country_code = 91; //$countryCode;
                    $studyCenterModel->state_code = 9196; //$stateCode;
                    $studyCenterModel->district_code = 9112501; //$districtCode;
                    $studyCenterModel->name = $name;
                    $studyCenterModel->is_science = $isScience;
                    $studyCenterModel->jail = $jail;
                    $studyCenterModel->type = $type;
                    $studyCenterModel->school = $school;
                    $studyCenterModel->address1 = $address1;
                    $studyCenterModel->address2 = $address2;
                    $studyCenterModel->address3 = $address3;
                    $studyCenterModel->pincode = $pinCode;
                    $studyCenterModel->phone_no = $phone;
                    $studyCenterModel->std_code = $stdCode;
                    $studyCenterModel->email = $email;
                    $studyCenterModel->gender_for = $gender;
                    $studyCenterModel->town_name = $townName;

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

                        // save into study center seat
                        $studyCenterSeatModel = new \common\models\StudyCenterSeat();
                        $seatArrtributes['studyCenterCode'] = $studyCenterCode;
                        $seatArrtributes['streamCode'] = NULL;
                        $seatArrtributes['seatsAvailable'] = $seatAvailable;
                        $seatArrtributes['seatsConsumed'] = $seatConsumed;
                        $seatArrtributes['academicYearCode'] = NULL;
                        $seatArrtributes['blockCode'] = NULL;
                        if (!$studyCenterSeatModel->saveStudyCenterSeat($studyCenterCode, $seatArrtributes)) {
                            $transaction->rollBack();
                        }
                    }

                    $transaction->commit();
                    $successRecords++;
                }
                catch (Exception $ex) {
                    $errors[] = "error raise during saving due to following reason : {$ex->getMessages()}.";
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

}
