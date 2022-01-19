<?php

namespace common\models;

use Yii;
use common\models\base\SubjectExpertDocument as BaseSubjectExpertDocument;

class SubjectExpertDocument extends BaseSubjectExpertDocument
{
    const TYPE_PHOTO = 1;
    const TYPE_AADHAAR = 2;
    const TYPE_DOCUMENT = 3;
    const TYPE_EMPLOYMENT = 4;
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ],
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

        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName . '.type =:type', [':type' => $params['type']]);
        }

        if (isset($params['joinMedia'])) {
            $modelAQ->{$params['joinMedia']}('media', 'media.id = subject_expert_document.media_id');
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

    public static function getType()
    {
        return [
            self::TYPE_PHOTO => 'Photo',
            self::TYPE_AADHAAR => 'Aadhaar',
            self::TYPE_DOCUMENT => 'Highest Qualification Document',
            self::TYPE_EMPLOYMENT => 'Employment Document',
        ];
    }

    public static function getTypeName($id)
    {
        $data = self::getType();
        if (array_key_exists($id, $data)) {
            return $data[$id];
        }
        return 'Invalid Value';
    }
}