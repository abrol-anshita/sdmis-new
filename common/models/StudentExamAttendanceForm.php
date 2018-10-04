<?php

namespace common\models;

use Yii;
use yii\base\Model;
use common\models\StudentExamAttendance;
use common\models\caching\ModelCache;

/**
 * StudentExamAttendanceForm form
 */
class StudentExamAttendanceForm extends Model
{

    public $enrollmentNo;
    public $attendance;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['attendance', 'enrollmentNo'], 'required'],
            [['enrollmentNo'], 'integer'],
            ['enrollmentNo', 'exist',
                'targetClass' => '\common\models\Student',
                'targetAttribute' => ['enrollmentNo' => 'enrollment_no'],
                'filter' => ['is_active' => ModelCache::IS_ACTIVE_YES],
                'message' => 'There is no student with this Enrollment No.'
            ],
        ];
    }

    /**
     * Update Student Data
     * @param type $data
     * @return boolean
     */
    public function save($data = [], $isApiRequest = false)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            
            $models = [];
            for ($i = 1; $i <= count($data); $i++) {
                $models[] = new StudentExamAttendanceForm();
            }
            
            if (Model::loadMultiple($models, $data) && Model::validateMultiple($models)) {
                foreach ($models as $model) {
                    
                    $attendanceModel = StudentExamAttendance::findByEnrollmentNo($model['enrollmentNo'], [
                                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                                'examDate' => date('Y-m-d')
                    ]);
                    
                    if (empty($attendanceModel)) {
                        continue;
                    }
                    
                    if($attendanceModel->attendance !== NULL){
                        continue;
                    }
                    $attendanceModel->attendance = $model['attendance'];
                    $attendanceModel->qr_attendance = StudentExamAttendance::IS_QR_ATTENDANCE_NO;
                    if ($isApiRequest) {
                        $attendanceModel->qr_attendance = StudentExamAttendance::IS_QR_ATTENDANCE_YES;
                    }

                    $attendanceModel->save(TRUE, ['attendance', 'qr_attendance']);
                }
                $transaction->commit();
                return true;
            }
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            return false;
        }
    }

}
