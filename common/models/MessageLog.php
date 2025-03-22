<?php

namespace common\models;

use Yii;
use common\models\base\MessageLog as BaseMessageLog;

class MessageLog extends BaseMessageLog
{
    const TYPE_EMAIL = 'email';
    const TYPE_MESSAGE = 'message';
    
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
                'attributes' => ['type', 'subject', 'message']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'type' => 'cleanEncodeUTF8',
                        'subject' => 'cleanEncodeUTF8',
                        'message' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'type' => 'cleanEncodeUTF8',
                        'subject' => 'cleanEncodeUTF8',
                        'message' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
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
        
        if (isset($params['type'])) {
            $modelAQ->andWhere(self::tableName() . '.type =:type', [':type' => $params['type']]);
        }

        if (isset($params['createdBy'])) {
            $modelAQ->andWhere(self::tableName() . '.created_by =:createdBy', [':createdBy' => $params['createdBy']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public function saveMessage($data, $returnModel = false)
    {
        try {
            $model = new MessageLog;
            $model->isNewRecord = TRUE;
            $model->setAttributes($data);
            if (!$model->save()) {
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->errors));
            }
            
            return $returnModel ? $model : $model->id;
        }
        catch (\Exception $ex) {
            throw $ex;
        }
    }

    public static function getTypeDropdown()
    {
        return [
            self::TYPE_EMAIL => 'Email',
            self::TYPE_MESSAGE => 'Message',
            
        ];
    }

}
