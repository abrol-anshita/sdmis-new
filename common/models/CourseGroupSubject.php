<?php

namespace common\models;

use Yii;
use common\models\base\CourseGroupSubject as BaseCourseGroupSubject;

/**
 * Description of CourseGroupSubject
 *
 * @author Azam
 */
class CourseGroupSubject extends BaseCourseGroupSubject
{
    const SECONDARY_COURSE_GROUP_AA = 17;
    const SECONDARY_COURSE_GROUP_AB = 18;
    const SECONDARY_COURSE_GROUP_B = 1000;
    const SENIOR_SECONDARY_CG_AA = 20;
    const SENIOR_SECONDARY_CG_AB = 21;
    const SENIOR_SECONDARY_CG_B = 2000;
    const SENIOR_SECONDARY_CG_C = 2001;
    const SENIOR_SECONDARY_CG_D = 2002;
    const SENIOR_SECONDARY_CG_E = 2003;
    const SENIOR_SECONDARY_CG_F = 2004;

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
            ]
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
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.course_group_id =:id', [':id' => $params['id']]);
        }
        
        if (isset($params['courseGroupId'])) {
            $modelAQ->andWhere($tableName.'.course_group_id =:courseGroupId', [':courseGroupId' => $params['courseGroupId']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByCourseGroupId($courseGroupId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['courseGroupId' => $courseGroupId], $params));
    }
    
    public static function getCourseGroupSubjectDropdown($courseGroup = NULL)
    {
        
        $courseGroupSubjectModel =  self::find()
                ->select('course_group_subject.*, subject.name')
                ->leftJoin('subject', 'subject.code = course_group_subject.subject_code')
                ->where('course_group_subject.course_group_id=:courseGroupId', [':courseGroupId' => $courseGroup])
                ->orderBy(['subject.name' => SORT_ASC])
                ->asArray()
                ->all();
        $list = [];
        if ($courseGroupSubjectModel !== NULL) {
            foreach ($courseGroupSubjectModel as $value) {
                $list[$value['subject_code']] = $value['name']. '-'. $value['subject_code'];
            }
        }
       
        return $list;
       
    }
    
    public static function getCode($subjectCode = NULL)
    {
        $data = self::find()->where(['subject_code' => $subjectCode])->one();
        if(!empty($data)){
            return $data->course_group_id;
        }
        
        return 0;
    }
    
    public static function getSubjectsByCourseGroupId($courseGroupId = NULL)
    {
        $params = [
            'resultCount' => 'all',
            'selectCols' => 'subject_code',
            'courseGroupId' => $courseGroupId
        ];
        $subjects = self::findByParams($params);
        $list = [];
        foreach ($subjects as $key => $value) {
            $list[] = $value['subject_code'];
        }
        
        return $list;
    }
}
