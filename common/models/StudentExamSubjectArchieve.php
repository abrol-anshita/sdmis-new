<?php

namespace common\models;

use Yii;
use common\models\base\StudentExamSubjectArchieve as BaseStudentExamSubjectArchieve;
use common\models\caching\ModelCache;
use common\models\StudentFee;
use common\models\Student;
use common\models\Stream;
use common\models\Block;

/**
 * This is the  description of StudentExamSubjectArchieve model class".
 * 
 * @author Nitish Mallick
 *
 */
class StudentExamSubjectArchieve extends BaseStudentExamSubjectArchieve
{

    public static function primaryKey()
    {
        return ['student_id', 'subject_code'];
    }

    /**
     * @inheritdoc
     */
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
                'attributes' => ['student_id', 'academic_year_code', 'block_code', 'subject_code', 'exam_date']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'student_id' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'student_id' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'exam_date' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        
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

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
        }

        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
        }

        if (isset($params['joinWithSubject']) && in_array($params['joinWithSubject'], ['innerJoin', 'leftJoin', 'rightJoin'])) {
            $modelAQ->{$params['joinWithSubject']}('subject', 'subject.code = student_exam_subject_archieve.subject_code');

            if (isset($params['isPractical'])) {
                $modelAQ->andWhere('subject.is_practical =:isPractical', [':isPractical' => $params['isPractical']]);
            }
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
}
