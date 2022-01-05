<?php

namespace common\models;

use Yii;
use common\models\base\Tma as BaseTma;

/**
 * Description of Tma
 *
 * @author Hp
 */
class Tma extends BaseTma
{
    const IS_VERIFIED_NO = 0;
    const IS_VERIFIED_YES = 1;

    
    
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['created_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        return parent::afterSave($insert, $changedAttributes);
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
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName.'.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        if (isset($params['isVerified'])) {
            $modelAQ->andWhere($tableName.'.is_verified =:isVerified', [':isVerified' => $params['isVerified']]);
        }
        
        if (isset($params['joinStudentSubject'])) {
            $modelAQ->innerJoin('student_subject', 'student_subject.subject_code = tma.subject_code ');
            
            if (isset($params['studentId'])) {
                $modelAQ->andWhere('student_subject.student_id =:studentId', [':studentId' => $params['studentId']]);
            }
        }
        //echo $modelAQ->createCommand()->getRawSql();exit;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findBySubjectCode($subjectCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }

    public static function getStatusDropdown()
    {
        return [
            
            self::IS_VERIFIED_NO => 'PENDING',
            self::IS_VERIFIED_YES => 'VERIFIED',
            
        ];
    }

    public static function getAllTmaPapers( $params = [])
    {
        
        return self::findByParams(\yii\helpers\ArrayHelper::merge([
            'resultCount' => 'all',
            'resultFormat' => 'object',
            'joinStudentSubject' =>true
        ], $params));
    }
    
}
