<?php

namespace common\models;

use Yii;
use common\models\base\BleapStudentLog as BaseBleapStudentLog;

/**
 * @author Jasbeer Singh
 */
class BleapStudentLog extends BaseBleapStudentLog
{
    const TYPE_PULL = 'pull';
    const TYPE_PUSH = 'push';
    const SOURCE_BLEAP = 'bleap';
    const SOURCE_VIRTUAL = 'virtual';
    
    public static function primaryKey()
    {
        return [
            'id'
        ];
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['request', 'response']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'request' => 'cleanEncodeUTF8',
                        'response' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'request' => 'cleanEncodeUTF8',
                        'response' => 'cleanEncodeUTF8',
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
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
        if($rawSql == 'SELECT `student_activity`.* FROM `student_activity`'){
            throw new \components\exceptions\AppException('StudentActivity Model parameter empty case.');
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
}
