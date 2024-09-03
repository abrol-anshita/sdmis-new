<?php

namespace common\models;

use Yii;
use common\models\base\ExaminationPaper as BaseExaminationPaper;

/**
 * Description of ExaminationPaper
 *
 * @author Pawan Kumar
 */
class ExaminationPaper extends BaseExaminationPaper
{

    const IS_VERIFIED_NO = 0;
    const IS_VERIFIED_YES = 1;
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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['filecontent', 'filename','course_code','subject_code','date','is_verified']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'filecontent' => 'cleanEncodeUTF8',
                        'filename' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'date' => 'cleanEncodeUTF8',
                        'is_verified' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'filecontent' => 'cleanEncodeUTF8',
                        'filename' => 'cleanEncodeUTF8',
                        'course_code' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'date' => 'cleanEncodeUTF8',
                        'is_verified' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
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
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName.'.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }
        
        if (isset($params['courseCode'])) {
            $modelAQ->andWhere($tableName.'.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }
        
        if (isset($params['date'])) {
            $modelAQ->andWhere($tableName.'.date =:date', [':date' => $params['date']]);
        }
        
        if (isset($params['isVerified'])) {
            $modelAQ->andWhere($tableName.'.is_verified =:isVerified', [':isVerified' => $params['isVerified']]);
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
    
    public static function findBySubjectId($subjectId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectId], $params));
    }
    
    public static function findByCourseCode($courseCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['courseCode' => $courseCode], $params));
    }
    
}
