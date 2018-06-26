<?php

namespace common\models;

use Yii;
use common\models\base\ExamCenter as BaseExamCenter;

/**
 * Description of ExamCenter
 *
 * @author Pawan Kumar
 */
class ExamCenter extends BaseExamCenter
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

        if (isset($params['regionalCode'])) {
            $modelAQ->andWhere($tableName . '.regional_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
        }

        if (isset($params['examCenterCode'])) {
            $modelAQ->andWhere($tableName . '.exam_center_code =:examCenterCode', [':examCenterCode' => $params['examCenterCode']]);
        }

        if (isset($params['userId'])) {
            $modelAQ->andWhere($tableName . '.user_id =:userId', [':userId' => $params['userId']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }

    public static function findByIdAndGuid($id, $guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id, 'guid' => $guid], $params));
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByUserId($userId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['userId' => $userId], $params));
    }
    
     public static function getExamCenterDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'exam_center.code', 'exam_center.name'
            ],
            'status' => \common\models\caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO,
            'resultCount' => 'all',
        ];
        $examCenterModel = self::findByParams(\yii\helpers\ArrayHelper::merge($queryParams, $params));
        $list = [];
        if ($examCenterModel !== NULL) {
            foreach ($examCenterModel as $examCenter) {
                $list[$examCenter['code']] = $examCenter['name'];
            }
        }
       
        return $list;
    }

}
