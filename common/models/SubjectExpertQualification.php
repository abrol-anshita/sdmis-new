<?php

namespace common\models;

use Yii;
use common\models\base\SubjectExpertQualification as BaseSubjectExpertQualification;

class SubjectExpertQualification extends BaseSubjectExpertQualification
{
    const DIVISION_FIRST = 1;
    const DIVISION_SECOND = 2;
    const DIVISION_THIRD = 3;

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
                'attributes' => [
                        'subject' ,
                        'remarks' ,
                ]
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'subject' => 'cleanEncodeUTF8',
                        'remarks'  => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'subject' => 'cleanEncodeUTF8',
                        'remarks'  => 'cleanEncodeUTF8',
                    ]
                ]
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
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['subjectExpertId'])) {
            $modelAQ->andWhere($tableName.'.subject_expert_id =:subjectExpertId', [':subjectExpertId' => $params['subjectExpertId']]);
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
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

    public static function getDivisionDropdown()
    {
        return [
            self::DIVISION_FIRST => 'First',
            self::DIVISION_SECOND => 'Second',
            self::DIVISION_THIRD => 'Third'
        ];
    }

}