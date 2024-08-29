<?php

namespace common\models;

use Yii;

use common\models\base\LibraryUsers as BaseLibraryUsers;
use common\models\caching\ModelCache;
use yii\helpers\ArrayHelper;


/**
 * Description of LibraryUsers
 *
 * @author Jaspreet
 */
class LibraryUsers extends BaseLibraryUsers
{

    const PAY_STATUS_PAID = 1;
    const PAY_STATUS_UNPAID = 0;
    const APPLICATION_STATUS_PENDING = 0; // 1
    const APPLICATION_STATUS_APPROVED = 1; // 2
    const APPLICATION_STATUS_REJECTED = 2; // 3
    const APPLICATION_STATUS_DOC_REQUIRED = 3; //4
    

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on', 'modified_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['gender', 'first_name', 'last_name',  'email',  'age_group','state_code','profession','institute_name','class','board','organization','designation']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'gender' => 'cleanEncodeUTF8',
                        'first_name' => 'cleanEncodeUTF8',
                        'last_name' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'age_group' => 'cleanEncodeUTF8',
                        'state_code' => 'cleanEncodeUTF8',
                        'profession' => 'cleanEncodeUTF8',
                        'institute_name' => 'cleanEncodeUTF8',
                        'class' => 'cleanEncodeUTF8',
                        'board' => 'cleanEncodeUTF8',
                        'organization' => 'cleanEncodeUTF8',
                        'designation' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'gender' => 'cleanEncodeUTF8',
                        'first_name' => 'cleanEncodeUTF8',
                        'last_name' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'age_group' => 'cleanEncodeUTF8',
                        'state_code' => 'cleanEncodeUTF8',
                        'profession' => 'cleanEncodeUTF8',
                        'institute_name' => 'cleanEncodeUTF8',
                        'class' => 'cleanEncodeUTF8',
                        'board' => 'cleanEncodeUTF8',
                        'organization' => 'cleanEncodeUTF8',
                        'designation' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id]);
    }
    
    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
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

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (!empty($params['email'])) {
            $modelAQ->andWhere($tableName . '.email =:email', [':email' => $params['email']]);
        }
        
        if (isset($params['first_name'])) {
            $modelAQ->andWhere(['like', $tableName.'.first_name', $params['first_name']]);
        }
        
        
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return LibraryUsers::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return LibraryUsers::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByEmailId($email, $params = [])
    {
        return LibraryUsers::findByParams(\yii\helpers\ArrayHelper::merge(['email' => $email], $params));
    }

    public static function findByKeys($params = [])
    {
        return LibraryUsers::findByParams($params);
    }

    
    
    

}
