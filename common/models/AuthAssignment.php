<?php

namespace common\models;


use Yii;
use common\models\base\AuthAssignment As BaseAuthAssignment;
use common\models\caching\ModelCache;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "AuthAssignment".
 * 
 *@author Pawan Kumar
 */
class AuthAssignment extends BaseAuthAssignment
{

    const ROLE_ADMINISTRATOR = 'Administrator';
    const ROLE_SUBSCRIBER = 'Subscriber';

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
                'attributes' => ['item_name','user_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'item_name' => 'cleanEncodeUTF8',
                        'user_id' => 'cleanEncodeUTF8',
                        
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'item_name' => 'cleanEncodeUTF8',
                        'user_id' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }

    private static function findByParams($options = [])
    {
        $tableName = self::tableName();
        
        $modelAQ = static::find();
        
        //Table columns to return in results, string or array
        if(isset($options['selectCols']) && !empty($options['selectCols'])) {
            $modelAQ->select($options['selectCols']);
        }
        else {
            $modelAQ->select($tableName.'.*');
        }        

        if(isset($options['itemName'])) {
            $modelAQ->andWhere($tableName.'.item_name = :itemName', [':itemName' => $options['itemName']]);
        }

        if(isset($options['userId'])) {
            $modelAQ->andWhere($tableName.'.user_id = :userId', [':userId' => $options['userId']]);
        }

        return (new caching\ModelCache(self::className(), $options))->getOrSetByParams($modelAQ, $options);
    }

    public static function findByRoleId($roleId, $params =[])
    {
        $params['itemName'] = $roleId;
        return self::findByParams($params);
    }
    public static function findByUserId($userId, $params =[])
    {
        $params['userId'] = $userId;
        $params['selectCols'] = array('item_name');
        $params['resultCount']= ModelCache::RETURN_ALL;
        $roles = self::findByParams($params);
        $roles = implode(', ',(ArrayHelper::getColumn($roles, 'item_name')));
        return $roles;
    }
    
}
