<?php

namespace common\models;

use Yii;
use common\models\base\StudentParentChild as BaseStudentParentChild;

/**
 * This is the model class for table "StudentParentChild".
 *
 * @property string $student_id
 * @property int $parent_id
 * @property int $child_id
 * @property int $created_on
 * 
 */
class StudentParentChild extends BaseStudentParentChild
{

    const TYPE_UPGRADE_STUDENT = 1;
    const TYPE_RE_REGISTER_STUDENT = 2;
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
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
            $modelAQ->select($tableName.'.*');
        }
        
        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName.'.student_id =:studentId', [':studentId' => $params['studentId']]);
        }
        
        if (isset($params['childId'])) {
            $modelAQ->andWhere($tableName.'.child_id =:childId', [':childId' => $params['childId']]);
        }
        
        if (isset($params['parentId'])) {
            $modelAQ->andWhere($tableName.'.parent_id =:parentId', [':parentId' => $params['parentId']]);
        }
        
        if (isset($params['joinStudent'])) {
            $modelAQ->innerJoin('student', 'student_parent_child.student_id = student.id');
        }

        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName.'.type =:type', [':type' => $params['type']]);
        }

        //echo $modelAQ->createCommand()->getRawSql();

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);

    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function findByChildId($childId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['childId' => $childId], $params));
    }
    
    public static function findByParentId($parentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['parentId' => $parentId], $params));
    }
    
}
