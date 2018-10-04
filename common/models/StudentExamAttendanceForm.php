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
    public $errors = [];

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
    public function save($data = [], $isApiRequest = FALSE)
    {
        $models = [];
        for ($i = 1; $i <= count($data); $i++) {
            $models[] = $this;
        }

        if (Model::loadMultiple($models, ['StudentExamAttendanceForm' => $data]) && Model::validateMultiple($models)) {

            $transaction = Yii::$app->db->beginTransaction();
            try {
                foreach ($models as $model) {

                    $attendanceModel = StudentExamAttendance::findByEnrollmentNo($model['enrollmentNo'], [
                                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                                'examDate' => date('Y-m-d')
                    ]);

                    if (empty($attendanceModel) || !empty($attendanceModel->attendance)) {
                        continue;
                    }
                    
                    if (!\yii\helpers\ArrayHelper::isIn(ucfirst(strtolower($model['attendance'])), [
                                StudentExamAttendance::ATTENDNACE_TYPE_PRESENT,
                                StudentExamAttendance::ATTENDNACE_TYPE_ABSENT,
                                StudentExamAttendance::ATTENDNACE_TYPE_UNFAIR,
                            ])) {

                        continue;
                    }

                    $attendanceModel->attendance = ucfirst(strtolower($model['attendance']));
                    $attendanceModel->qr_attendance = StudentExamAttendance::IS_QR_ATTENDANCE_NO;
                    if ($isApiRequest) {
                        $attendanceModel->qr_attendance = StudentExamAttendance::IS_QR_ATTENDANCE_YES;
                    }
                    if (!$attendanceModel->save(TRUE, ['attendance', 'qr_attendance'])) {
                        $this->errors[] = "Enrollment -" . $model['enrollmentNo'] . 'not synced.';
                    }
                }
                $transaction->commit();
            }
            catch (\Exception $ex) {
                $transaction->rollBack();
                return FALSE;
            }
            return TRUE;
        }
        return FALSE;
    }

}
