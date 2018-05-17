<?php

namespace common\models\location;

use Yii;
use common\models\base\District AS BaseDistrict;

/**
 * Description of District
 *
 * @author Ravi Sikarwar
 */
class District extends BaseDistrict
{

    public static function primaryKey()
    {
        return ['code', 'guid'];
    }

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
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function attributeLabels()
    {
        $baseAttr = parent::attributeLabels();
        $myArrs = [
            'state_code' => 'State',
            'regional_center_code' => 'Regional Center',
            'name' => 'District Name',
            'code' => 'District Code',
        ];
        return \yii\helpers\ArrayHelper::merge($baseAttr, $myArrs);
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select('district.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere('district.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere('district.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['status'])) {
            $modelAQ->andWhere('district.is_active = :status', [':status' => $params['status']]);
        }

        if (isset($params['isDeleted'])) {
            $modelAQ->andWhere('district.is_deleted = :isDeleted', [':isDeleted' => $params['isDeleted']]);
        }

        return (new \common\models\caching\ModelCache())->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

}
