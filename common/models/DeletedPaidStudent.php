<?php

namespace common\models;

use Yii;
use common\models\base\DeletedPaidStudent as BaseDeletedPaidStudent;

class DeletedPaidStudent extends BaseDeletedPaidStudent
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function beforeSave($insert) 
    {
        $fromData = new \DateTime($this->from_date);
        $toData = new \DateTime($this->to_date);
        if($fromData > $toData){
            throw new \components\exceptions\AppException('from date can not be greater than to date');
        }
        
        return parent::beforeSave($insert);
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

    public static function getDataForRestore($id)
    {
        $deletedPaidStudentData =  self::findById($id);
    	$getDecodedData = json_decode($deletedPaidStudentData['data'], true);
        return $getDecodedData['studentData'];
    }
    
}