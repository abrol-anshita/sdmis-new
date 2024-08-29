<?php

namespace common\models;

use Yii;
use common\models\base\StudentResult As BaseStudentResult;

/**
 * Description of StudentPreviousSubject
 *
 * @author Pawan Kumar
 */
class StudentResult extends BaseStudentResult
{

    const GRADE_A = 1;
    const GRADE_B = 2;
    const GRADE_C = 3;
    const GRADE_D = 4;
    const GRADE_E = 5;
    const GRADE_ABSENT = 6;
    
    const TALENT1_CODE = 3195;
    const TALENT2_CODE = 3199;
    const VIRTUE1_CODE = 3197;
    const VIRTUE2_CODE = 3198;
    const VIRTUE3_CODE = 3196;

    const TALENT_POETRY = 1;
    const TALENT_SINGING = 2;
    const TALENT_DANCE = 3;
    const TALENT_INSTRUMENTAL_MUSIC  = 4;
    const TALENT_ACTING = 5;
    const TALENT_MIMICRY = 6;
    const TALENT_CREATIVITY = 7;
    const TALENT_PAINTING = 8;
    const TALENT_OTHERS = 9;
    
    const VIRTUE_CLEANLINESS = 1;
    const VIRTUE_RESPECT = 2;
    const VIRTUE_COOPERATION = 3;
    const VIRTUE_DISCIPLINE = 4;
    const VIRTUE_PATRIOTISM = 5;
    const VIRTUE_TOLERANCE = 6;
    const VIRTUE_COURAGE = 7;
    const VIRTUE_DEDICATION = 8;
    const VIRTUE_GRATITUDE = 9;
    const VIRTUE_SELF_RELIANCE = 10;
    const VIRTUE_RESPONSITBILTY = 11;
    const VIRTUE_ORDERLINESS = 12;
    const VIRTUE_SELF_RESPECT = 13;
    const VIRTUE_SERVICE = 14;
    const VIRTUE_SIMPLICITY = 15;
    const VIRTUE_OTHERS = 16;
    
    public $regional_code;
    public $rcName;
    public $enrollment_no;
    public $ai_code;
    public $course_code;
    public $course;
    public $subjects_grade;
    public $guid;
    public $stuName;
    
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
                'attributes' => ['academic_year_code','student_id','subject_code','other_name','grade','status']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'other_name' => 'cleanEncodeUTF8',
                        'grade' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'other_name' => 'cleanEncodeUTF8',
                        'grade' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }

    public static function getGradeDropDown()
    {
        return [
            self::GRADE_A => 'A',
            self::GRADE_B => 'B',
            self::GRADE_C => 'C',
            self::GRADE_D => 'D',
            self::GRADE_E => 'E',
            self::GRADE_ABSENT => 'Absent'
        ];
    }
    
    public static function getResultDropDown()
    {
        return [
            Student::IS_RESULT_PASS => 'P-Pass',
            Student::IS_RESULT_PART_PASS => 'PP-Part Pass',
            Student::IS_RESULT_FAIL => 'R-Reappear',
            Student::IS_RESULT_ABSENT => 'Ab-Absent',
        ];
    }
    
    public static function getTalentDropDown()
    {
        return [
            self::TALENT_POETRY => 'Poetry',
            self::TALENT_SINGING => 'Singing',
            self::TALENT_DANCE => 'Dance',
            self::TALENT_INSTRUMENTAL_MUSIC  => 'Instrumental Music',
            self::TALENT_ACTING =>'Acting',
            self::TALENT_MIMICRY => 'Mimicry',
            self::TALENT_CREATIVITY => 'Creativity',
            self::TALENT_PAINTING => 'Painting',
            self::TALENT_OTHERS => 'Others'
        ];
    }

     public static function getVirtueDropDown()
    {
        return [
            self::VIRTUE_CLEANLINESS => 'Cleanliness',
            self::VIRTUE_RESPECT => 'Respect for Elders',
            self::VIRTUE_COOPERATION => 'Co-operation',
            self::VIRTUE_DISCIPLINE  => 'Discipline',
            self::VIRTUE_PATRIOTISM =>'Patriotism',
            self::VIRTUE_TOLERANCE => 'Tolerance',
            self::VIRTUE_COURAGE => 'Courage',
            self::VIRTUE_DEDICATION => 'Dedication',
            self::VIRTUE_GRATITUDE => 'Gratitude',
            self::VIRTUE_SELF_RELIANCE => 'Self Reliance',
            self::VIRTUE_RESPONSITBILTY => 'Sense of Responsibilty',
            self::VIRTUE_ORDERLINESS => 'Orderliness',
            self::VIRTUE_SELF_RESPECT => 'Self Respect',
            self::VIRTUE_SERVICE => 'Service',
            self::VIRTUE_SIMPLICITY => "Simplicity",
            self::VIRTUE_OTHERS => 'Others'
        ];
    }
    
    public static function getTalentSubjectCodes()
    {
        return [
            self::TALENT1_CODE, self::TALENT2_CODE
        ];
    }
    
    public static function getVirtueSubjectCodes()
    {
        return [
            self::VIRTUE1_CODE, self::VIRTUE2_CODE, self::VIRTUE3_CODE
        ];
    }
    
//    public static function primaryKey()
//    {
//        return [
//            'student_id', 'subject_code'
//        ];
//    }
    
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

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['createdOn'])) {
            $modelAQ->andWhere(['>=', $tableName . '.created_on', $params['createdOn']]);
        }

        //echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

}
