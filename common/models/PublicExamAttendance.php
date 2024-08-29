<?php

namespace common\models;

use Yii;
use common\models\base\PublicExamAttendance as BasePublicExamAttendance;
use common\models\caching\ModelCache;
use common\models\PublicExamDatesheetDetail;

class PublicExamAttendance extends BasePublicExamAttendance
{

    const IS_QR_ATTENDANCE_YES = 1;
    const IS_QR_ATTENDANCE_NO = 0;
    const ATTENDNACE_TYPE_PRESENT = 'Present';
    const ATTENDNACE_TYPE_ABSENT = 'Absent';
    const ATTENDNACE_TYPE_UNFAIR = 'Unfair';
    const ATTENDANCE_RECORD_LIMIT = 100;
    
    const TYPE_UNFAIR_IMPERSONATION = 1;
    const TYPE_UNFAIR_PHOTO = 2;
    const TYPE_UNFAIR_MEANS = 3;
    const TYPE_UNFAIR_OTHER = 4;
    
    const OCTOBER_EXAM = 10;
    const APRIL_EXAM = 4;

    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['exam_year', 'exam_month','academic_year_code','enrollment_no','exam_type','public_exam_center_code','public_sub_exam_center_code','course_code','stream_code','subject_code','exam_date','time_slot','qr_attendance','study_center_code']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'exam_year' => 'cleanEncodeUTF8',
                        'exam_month' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'enrollment_no' => 'cleanEncodeUTF8',
                        'exam_type' => 'cleanEncodeUTF8',
                        'public_exam_center_code' => 'cleanEncodeUTF8',
                        'public_sub_exam_center_code' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'stream_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8',
                        'time_slot' => 'cleanEncodeUTF8',
                        'qr_attendance' => 'cleanEncodeUTF8',
                        'study_center_code' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'exam_year' => 'cleanEncodeUTF8',
                        'exam_month' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'enrollment_no' => 'cleanEncodeUTF8',
                        'exam_type' => 'cleanEncodeUTF8',
                        'public_exam_center_code' => 'cleanEncodeUTF8',
                        'public_sub_exam_center_code' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'stream_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8',
                        'time_slot' => 'cleanEncodeUTF8',
                        'qr_attendance' => 'cleanEncodeUTF8',
                        'study_center_code' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }
        
        if (isset($params['joinStudent'])) {
            $modelAQ->{$params['joinStudent']}('student', 'student.enrollment_no = public_exam_attendance.enrollment_no');

            if (isset($params['gender'])) {
                $modelAQ->andWhere(['IN', 'student.gender', $params['gender']]);
            }
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['enrollmentNo'])) {
            $modelAQ->andWhere($tableName . '.enrollment_no =:enrollmentNo', [':enrollmentNo' => $params['enrollmentNo']]);
        }

        if (isset($params['examDate'])) {
            $modelAQ->andWhere($tableName . '.exam_date =:examDate', [':examDate' => $params['examDate']]);
        }
        
        if (isset($params['examMonth'])) {
            $modelAQ->andWhere($tableName . '.exam_month =:examMonth', [':examMonth' => $params['examMonth']]);
        }
        
        if (isset($params['examYear'])) {
            $modelAQ->andWhere($tableName . '.exam_year =:examYear', [':examYear' => $params['examYear']]);
        }

        //////////////////////// PLEASE DO NOT USE THIS 2 CONDITIONS //////////////////////

        if (isset($params['parentExamCenter'])) {
            $modelAQ->andWhere($tableName . '.public_exam_center_code =:publicExamCenterCode', [':publicExamCenterCode' => $params['parentExamCenter']]);
        }

        if (isset($params['examCenterCode'])) {
            $modelAQ->andWhere($tableName . '.public_sub_exam_center_code =:publicSubExamCenterCode', [':publicSubExamCenterCode' => $params['publicSubExamCenterCode']]);
        }
        ///////////////////////

        if (isset($params['publicExamCenterCode'])) {
            $modelAQ->andWhere($tableName . '.public_exam_center_code =:publicExamCenterCode', [':publicExamCenterCode' => $params['publicExamCenterCode']]);
        }

        if (isset($params['publicSubExamCenterCode'])) {
            $modelAQ->andWhere($tableName . '.public_sub_exam_center_code =:publicSubExamCenterCode', [':publicSubExamCenterCode' => $params['publicSubExamCenterCode']]);
        }

        if (isset($params['attendanceIsNull'])) {
            $modelAQ->andWhere($tableName . '.attendance IS NULL');
        }

        if (isset($params['attendance'])) {
            $modelAQ->andWhere($tableName . '.attendance =:attendance', [':attendance' => $params['attendance']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByEnrollmentNo($enrollmentNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['enrollmentNo' => $enrollmentNo], $params));
    }

    public static function findByParentExamCenterCode($parentExamCenter, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicExamCenterCode' => $parentExamCenter], $params));
    }

    public static function findByExamCenterCode($examCenterCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicExamCenterCode' => $examCenterCode], $params));
    }

    public static function findBySubExamCenterCode($examCenterCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['publicSubExamCenterCode' => $examCenterCode], $params));
    }

    /**
     * Update Student Data
     * @param type $data
     * @return boolean
     */
    public static function UpdateAttendanceData($data = [])
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            foreach ($data as $key => $value) {
                $model = self::findByEnrollmentNo($value['enrollmentNo'], [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);
                if ($model == NULL || empty($model)) {
                    continue;
                }

                $model->attendance = $value['attendance'];
                $model->qr_attendance = self::IS_QR_ATTENDANCE_YES;
                $model->save(true, ['attendance', 'qr_attendance']);
            }
            $transaction->commit();
            return true;
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            return false;
        }
    }

    public static function FreezeAttendance($params)
    {
        $publicExamCenterCode = $params['publicExamCenterCode'];
        $examDate = $params['examDate'];

        $query = "SELECT at.public_exam_center_code exam_center_code, 
            at.public_sub_exam_center_code sub_center_code, d.id datesheet_id,
            COUNT(at.id) total_students,
            COUNT(CASE WHEN attendance = 'Present' THEN at.id END) total_present,
            COUNT(CASE WHEN attendance = 'Absent' THEN at.id END) total_absent,
            COUNT(CASE WHEN attendance = 'Unfair' THEN at.id END) total_unfair, 
            COUNT(CASE WHEN qr_attendance = 1 THEN at.id END) total_qr 
            FROM public_exam_attendance `at`, public_exam_datesheet d
            WHERE d.is_overseas = at.is_overseas
            AND d.theory_exam_date = at.exam_date
            AND d.subject_code = at.subject_code 
            AND at.exam_date = '{$examDate}'
            AND at.public_exam_center_code = {$publicExamCenterCode}
            GROUP BY at.public_exam_center_code, at.public_sub_exam_center_code, d.id";
    
        $data = Yii::$app->db->createCommand($query)->queryAll();
        
        if (empty($data)) {
            return false;
        }
        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            foreach ($data as $value) {
                
                $publicSubExamCenter = PublicSubExamCenter::findByCode($value['sub_center_code'], [
                    'publicExamCenterId' => $params['publicExamCenterId']
                ]);
                
                $dateSheetDetailModel = PublicExamCenterAttendanceSummary::findByPublicExamCenterId($params['publicExamCenterId'], [
                            'publicSubExamCenterId' => $publicSubExamCenter['id'],
                            'publicExamDatesheetId' => $value['datesheet_id'],
                            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                
                if (empty($dateSheetDetailModel) || ($dateSheetDetailModel->attendance_flag == PublicExamDatesheetDetail::ATTENDANCE_STATUS_FREEZED_YES)) {
                    continue;
                }

                $dateSheetDetailModel->attendance_flag = PublicExamDatesheetDetail::ATTENDANCE_STATUS_FREEZED_YES;
                $dateSheetDetailModel->total_students = $value['total_students'];
                $dateSheetDetailModel->total_present = $value['total_present'];
                $dateSheetDetailModel->total_absent = $value['total_absent'];
                $dateSheetDetailModel->total_unfair = $value['total_unfair'];
                $dateSheetDetailModel->total_qr_attendance = $value['total_qr'];
                $dateSheetDetailModel->save(TRUE, ['attendance_flag', 'total_students', 'total_present', 'total_absent', 'total_unfair', 'total_qr_attendance']);
            }
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            return FALSE;
        }
        return TRUE;
    }

}
