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

        try {
            $errors = [];
            $successRecords = 0;
            $failedRecords = 0;

            if (($handle = fopen($this->filePath, "r")) !== FALSE) {
                while (($data = fgetcsv($handle, 1000, ",")) !== false)
                {
                    $transaction = \Yii::$app->db->beginTransaction();
                    if ($row == 1) { // skip first column name row
                        $row++;
                        continue;
                    }

                    $regionalCenterCode = $data[2];
                    $isScience = $data[9];
                    $jail = $data[12];
                    $type = $data[21];
                    $studyCenterCode = $data[22];
                    $seatAvailable = $data[23];
                    $seatConsumed = $data[85];
                    $school = $data[42];
                    $address1 = $data[43];
                    $address1 = $data[44];
                    $address1 = $data[45];
                    $districtCode = $data[46];
                    $stateCode = $data[47];
                    $pinCode = $data[48];
                    $phone = $data[49];
                    $stdCode = $data[55];
                    $email = $data[56];
                    $courseCode = $data[59];
                    $studyMediumCode = $data[60];
                    $gender = $data[61];
                    $townName = $data[90];

                    if (empty($regionalCenterCode)) {
                        $errors[] = "Regional center code cannot be blank ";
                        $failedRecords++;
                        continue;
                    }
                    if (empty($studyCenterCode)) {
                        $errors[] = "Study center code cannot be blank ";
                        $failedRecords++;
                        continue;
                    }


                    // find if study center code exist
                    $params = [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                    ];
                    $studyCenterModel = \common\models\base\StudyCenter::findByCode($studyCenterCode, $params);
                    if ($studyCenterModel === NULL) {
                        $studyCenterModel->isNewRecord = TRUE;
                        $studyCenterModel->code = $studyCenterCode;
                    }

                    // find if district exist or not
                    $districtModel = \common\models\location\District::findByCode($districtCode, ['existOnly' => TRUE]);

                    if (!$districtModel) {
                        $errors[] = "District code : {$districtCode} doesnot find into system..";
                        $failedRecords++;
                        continue;
                    }
                    
                    $regionalCenterModel = \common\models\RegionalCenter::find();
                     
                    $countryCode = substr($districtCode, 0, 3);
                    $stateCode = substr($countryCode, 0, 2);

                    $studyCenterModel->regional_center_code = $regionalCenterCode;
                    $studyCenterModel->country_code = $countryCode;
                    $studyCenterModel->state_code = $stateCode;
                    $studyCenterModel->district_code = $districtCode;
                    $studyCenterModel->course_code = $courseCode;
                    $studyCenterModel->study_medium_code = $studyMediumCode;
                    $studyCenterModel->name = $name;
                    $studyCenterModel->is_science = $regionalCenterCode;
                    $studyCenterModel->jail = $regionalCenterCode;
                    $studyCenterModel->type = $regionalCenterCode;
                    $studyCenterModel->school = $regionalCenterCode;
                    $studyCenterModel->address1 = $regionalCenterCode;
                    $studyCenterModel->address2 = $regionalCenterCode;
                    $studyCenterModel->address3 = $regionalCenterCode;
                    $studyCenterModel->pincode = $regionalCenterCode;
                    $studyCenterModel->pincode = $regionalCenterCode;
                    $studyCenterModel->phone_no = $regionalCenterCode;
                    $studyCenterModel->std_code = $regionalCenterCode;
                    $studyCenterModel->email = $regionalCenterCode;
                    $studyCenterModel->gender_for = $regionalCenterCode;
                    $studyCenterModel->town_name = $regionalCenterCode;

                    if ($studyCenterModel->save()) {

                        $studyCenterCourse = new \common\models\StudyCenterCourse();
                        $studyCenterCourse->isNewRecord = TRUE;
                        $studyCenterCourse->course_code = TRUE;
                        $studyCenterCourse->study_center_code = $studyCenterModel->code;

                        if ($studyCenterCourse->save()) {

                            $studyCenterMedium = new \common\models\StudyCenterMedium();
                            $studyCenterMedium->isNewRecord = TRUE;
                            $studyCenterMedium->study_medium_code = TRUE;
                            $studyCenterMedium->study_center_code = $studyCenterModel->code;
                            if ($studyCenterMedium->save()) {

                                $studyCenterSeat = new \common\models\StudyCenterSeat;
                                $studyCenterSeat->isNewRecord = TRUE;
                                $studyCenterSeat->study_center_code = $studyCenterModel->code;
                                $studyCenterSeat->stream_code = TRUE;
                                $studyCenterSeat->block_code = TRUE;
                                $studyCenterSeat->seats_available = TRUE;
                                $studyCenterSeat->seats_consumed = TRUE;
                                $studyCenterSeat->academic_year_code = TRUE;

                                if ($studyCenterSeat->save()) {
                                    $transaction->commit();
                                }
                            }
                        }
                    }
                    else {

                        $errors[] = "Student Entollment : '$student[enrollment_no]' while saving data raise error.";
                        $failedRecords++;
                        continue;
                    }
                }
            }
        }
        catch (Exception $ex) {
            // continue
        }
        return [
            'errors' => $errors,
            'failedRecords' => $failedRecords,
            'successRecords' => $successRecords
        ];
    }

}
