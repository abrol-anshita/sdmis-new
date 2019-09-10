<?php

namespace common\models\search;

use Yii;
use yii\base\Model;

/**
 * Description of AttendanceSheetSearch
 *
 * @author Nitish
 */
class AttendanceSheetSearch extends Model
{

    public $regional_center_code;
    public $study_center_code;
    public $date;
    public $type;
    public $course_code;
    public $subject_code;

    const TYPE_Theory = 1;
    const TYPE_Practical = 2;
    const ATTENDANCE_SHEET_URL = "https://examsapi.nios.ac.in/v1/student/get-attendance";

    public function rules()
    {
        return [
            [['regional_center_code', 'study_center_code', 'type', 'course_code', 'subject_code'], 'integer'],
            [['date'], 'string'],
        ];
    }

    public function search($params)
    {
        $this->load($params);
        if ($this->type == self::TYPE_Practical) {
            $params = $this->toArray();
            return $this->__practicalAttendanceData($params);
        }
    }

    protected function __practicalAttendanceData($params)
    {
        $records = [];
        $params = http_build_query($params);
        $apiData = $this->getData(self::ATTENDANCE_SHEET_URL, $params);
        if (empty($apiData)) {
            return $records;
        }
        $apiData = \yii\helpers\Json::decode($apiData);
        if (empty($apiData['data'])) {
            return $records;
        }
        $apiData = $apiData['data'];
        foreach ($apiData as $examCenterCode => $values) {
            foreach ($values as $value) {
                $value['photo'] = \common\models\StudentDocument::getStudentPhotoForPublicExamAttendance([
                            'enrollmentNo' => $value['enrollmentNo'],
                            'courseCode' => $value['course'] == 'Secondary' ? \common\models\Course::SECONDARY : \common\models\Course::SENIOR_SECONDARY
                ]);
                $records[$examCenterCode][$value['startDate']][] = $value;
            }
        }
        return $records;
    }

    public function getData($url, $params = "")
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $params,
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        }
        else {
            if (!empty($response)) {
                return $response;
            }
            return false;
        }
    }
    
    public static function getMedium($mediumCode)
    {
        if(empty($mediumCode)){
            return '';
        }
        
        if(in_array($mediumCode, ['1', '2', '12'])){
            return 'Hindi/English';
        }
        $mediumModel = \common\models\Medium::findByCode($mediumCode);
        if(!empty($mediumModel)){
            return $mediumModel['name'];
        }
        return 'Invalid Medium';
    }

}
