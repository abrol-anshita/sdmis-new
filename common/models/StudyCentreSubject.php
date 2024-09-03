<?php

namespace common\models;

use Yii;
use common\models\base\StudyCentreSubject as BaseStudyCentreSubject;

/**
 * This is the model class for table "study_centre_subject".
 *
 * @property int $id
 * @property string $guid
 * @property int $study_center_id
 * @property int $subject_code
 * @property int $is_active
 * @property int $is_deleted
 * @property int|null $created_on
 * @property int|null $created_by
 *
 * @property StudyCenter $studyCenter
 * @property Subject $subjectCode
 */
class StudyCentreSubject extends BaseStudyCentreSubject
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [ 'created_on'],
                    
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['study_center_id','subject_code']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'study_center_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'study_center_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                    ]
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
            $modelAQ->andWhere(self::tableName() . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['studyCenterId'])) {
            $modelAQ->andWhere($tableName.'.study_center_id =:studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
        }

        if (isset($params['joinWithSubject'])) {
            $modelAQ->{$params['joinWithSubject']}('subject', $tableName.'.subject_code = subject.code');
        }


        
        // echo $modelAQ->createCommand()->getRawSql();

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);

    }

    public static function findById($id, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByStudyCenterId($studyCenterId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCenterId' => $studyCenterId], $params));
    }   
    
    
}
