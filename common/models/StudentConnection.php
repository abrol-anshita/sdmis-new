<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models;

use Yii;
use common\models\base\StudentConnection as BaseStudentConnection;
/**
 * Description of StudentConnection
 *
 * @author Pawan Kumar
 */
class StudentConnection extends BaseStudentConnection
{
    public function behaviors()
    {
        return [
            
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['student_id', 'message_log_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'student_id' => 'cleanEncodeUTF8',
                        'message_log_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'student_id' => 'cleanEncodeUTF8',
                        'message_log_id' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere(self::tableName() . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere(self::tableName() . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['messageLogId'])) {
            $modelAQ->andWhere(self::tableName() . '.message_log_id =:messageLogId', [':messageLogId' => $params['messageLogId']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public function saveConnection($data)
    {
        try {
            $model = new StudentConnection;
            $model->isNewRecord = TRUE;
            $model->setAttributes($data);
            if (!$model->save()) {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->errors));
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }

        $model->id;
    }
    
    public static function findByStudentId($studentId, $params =[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

}
