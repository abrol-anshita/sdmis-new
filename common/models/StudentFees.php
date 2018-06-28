<?php

namespace common\models;

use Yii;
use common\models\base\StudentFees as BaseStudentFees;

class StudentFees extends BaseStudentFees {

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
        ];
    }

    private static function findByParams($params = []) {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['streamCode'])) {
            $modelAQ->andWhere($tableName . '.stream_code =:streamCode', [':streamCode' => $params['streamCode']]);
        }

        if (isset($params['module'])) {
            $modelAQ->andWhere($tableName . '.module =:module', [':module' => $params['module']]);
        }

        if (isset($params['status'])) {
            $modelAQ->andWhere($tableName . '.status =:status', [':status' => $params['status']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByStudentId($studentId, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function calculateFees() {
        $fees = \common\models\Fees::findByKeys([
                    'academicYearCode' => \common\models\AcademicYear::getActiveAcademicYearCode(),
                    'streamCode' => Yii::$app->student->identity->stream_code,
                    'courseCode' => Yii::$app->student->identity->course_code
        ]);

        if (empty($fees)) {
            throw new \components\exceptions\AppException('Fees Not found !!');
        }

        $feeDetail = \common\models\FeeDetail::findByFeeId($fees['id'], [
                    'resultCount' => 'all'
        ]);

        $subjects = \common\models\StudentSubject::getStudentSubject(Yii::$app->student->identity->id);

        $previousTocSubjects = \common\models\StudentPreviousSubject::findByKeys(Yii::$app->student->identity->id, [
                    'selectCols' => 'student_previous_subject.subject_code, student_previous_subject.subject_name',
                    'resultCount' => 'all',
                    'isToc' => 1
        ]);

        if (empty($subjects)) {
            throw new \components\exceptions\AppException('Subjects Not found !!');
        }

        $mainSubjectsCount = count($subjects);
        $previousTocSubjectsCount = count($previousTocSubjects);
        $list = [];

        if (Yii::$app->student->identity->stream_code == 1 && Yii::$app->student->identity->course_code == 1) {
            
        } elseif (Yii::$app->student->identity->stream_code == 1 && Yii::$app->student->identity->course_code == 2) {
            
        } elseif (Yii::$app->student->identity->stream_code == 2 && Yii::$app->student->identity->course_code == 1) {
            
        } elseif (Yii::$app->student->identity->stream_code == 2 && Yii::$app->student->identity->course_code == 2) {
            
        } elseif (Yii::$app->student->identity->stream_code == 3 && Yii::$app->student->identity->course_code == 1) {
            foreach ($feeDetail as $value) {
                if ($value['fee_type_id'] == 'registration_fee_per_subject') {
                    $list[$value['fee_type_id']]['registrationFees'] = ($value['amount'] * $mainSubjectsCount);
                }
                
                if ($value['fee_type_id'] == 'exam_fee_per_subject') {
                    $list[$value['fee_type_id']]['examFees'] = ($value['amount'] * $mainSubjectsCount);
                }
                
                if ($value['fee_type_id'] == 'practical_fee_per_subject') {
                    $list[$value['fee_type_id']]['practicalFees'] = ($value['amount'] * $mainSubjectsCount);
                }
                
                if ($value['fee_type_id'] == 'toc_fee_per_subject') {
                    $list[$value['fee_type_id']]['tocFees'] = ($value['amount'] * $previousTocSubjectsCount);
                }
            }
//            print"<pre>";
//            print_r($feeDetail);
//            die;
        } elseif (Yii::$app->student->identity->stream_code == 4 && Yii::$app->student->identity->course_code == 2) {
            
        }
    }

}
