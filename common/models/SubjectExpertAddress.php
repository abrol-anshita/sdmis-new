<?php

namespace common\models;

use Yii;
use common\models\base\SubjectExpertAddress as BaseSubjectExpertAddress;

class SubjectExpertAddress extends BaseSubjectExpertAddress
{
    const ADDRESS_TYPE_PERMANENT = 1;
    const ADDRESS_TYPE_CORRESPONDENCE = 2;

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
                'attributes' => ['address1' ,
                        'address2' ,
                        'address3' ,
                        'district_code',
                        'state_code',
                        'country_code',
                        'pincode'
                ]
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'address1' => 'cleanEncodeUTF8',
                        'address2'  => 'cleanEncodeUTF8',
                        'address3' => 'cleanEncodeUTF8',
                        'district_code'  => 'cleanEncodeUTF8',
                        'state_code' => 'cleanEncodeUTF8',
                        'country_code'  => 'cleanEncodeUTF8',
                        'pincode'  => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'address1' => 'cleanEncodeUTF8',
                        'address2'  => 'cleanEncodeUTF8',
                        'address3' => 'cleanEncodeUTF8',
                        'district_code'  => 'cleanEncodeUTF8',
                        'state_code' => 'cleanEncodeUTF8',
                        'country_code'  => 'cleanEncodeUTF8',
                        'pincode'  => 'cleanEncodeUTF8',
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

        if (isset($params['subjectExpertId'])) {
            $modelAQ->andWhere($tableName.'.subject_expert_id =:subjectExpertId', [':subjectExpertId' => $params['subjectExpertId']]);
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName . '.address_type =:type', [':type' => $params['type']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findBySubjectExpertId($subjectExpertId, $params = [])
    {
        return self:: findByParams(\yii\helpers\ArrayHelper::merge(['subjectExpertId' => $subjectExpertId], $params));
    }
}