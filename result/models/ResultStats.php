<?php

namespace result\models;

use Yii;
use common\models\base\ResultStats as BaseResultStats;

/**
 * Description of ResultStats
 *
 * @author Pawan Kumar
 */
class ResultStats extends BaseResultStats
{

    const EXAM_TYPE_PUBLIC = 1;
    const EXAM_TYPE_ONDEMAND = 2;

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
    
    public function afterSave($insert, $changedAttributes)
    {
        if ($insert) {
            \common\models\BeanstalkJob::createUploadResultJob([
                'resultData' => [
                    'id' => $this->id
                ]
            ]);
        }
        return parent::afterSave($insert, $changedAttributes);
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
        
        if (isset($params['guid'])) {
            $modelAQ->andWhere(self::tableName() . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['examType'])) {
            $modelAQ->andWhere(self::tableName() . '.exam_type =:examType', [':examType' => $params['examType']]);
        }


        if (isset($params['mediaId'])) {
            $modelAQ->andWhere(self::tableName() . '.media_id =:mediaId', [':mediaId' => $params['mediaId']]);
        }

        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByMediaId($mediaId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['mediaId' => $mediaId], $params));
    }

    public function saveResult($data)
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $model = new ResultStats;
            $model->isNewRecord = TRUE;
            $model->setAttributes($data);
            $model->save();
            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
        return true;
    }
    
    public static function getRecentlyUploadedStats($resultType)
    {
        return self::findByParams([
                    'examType' => $resultType,
                    'orderBy' => ['id' => SORT_DESC],
                    'limit' => 1
        ]);
    }

}
