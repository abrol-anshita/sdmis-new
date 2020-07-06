<?php

namespace common\models;

use Yii;
use common\models\base\PublicExamCenter as BasePublicExamCenter;

/**
 * Description of PublicExamCenter
 *
 * @author Pawan Kumar
 */
class PublicExamCenter extends BasePublicExamCenter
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
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['code', 'fax', 'mobile', 'name', 'address1', 'address2', 'address3', 'address4', 'email', 'head_name', 'head_desig']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'code' => 'cleanEncodeUTF8',
                        'fax' => 'cleanEncodeUTF8',
                        'mobile' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'address1' => 'cleanEncodeUTF8',
                        'address2' => 'cleanEncodeUTF8',
                        'address3' => 'cleanEncodeUTF8',
                        'address4' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'head_name' => 'cleanEncodeUTF8',
                        'head_desig' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'code' => 'cleanEncodeUTF8',
                        'fax' => 'cleanEncodeUTF8',
                        'mobile' => 'cleanEncodeUTF8',
                        'name' => 'cleanEncodeUTF8',
                        'address1' => 'cleanEncodeUTF8',
                        'address2' => 'cleanEncodeUTF8',
                        'address3' => 'cleanEncodeUTF8',
                        'address4' => 'cleanEncodeUTF8',
                        'email' => 'cleanEncodeUTF8',
                        'head_name' => 'cleanEncodeUTF8',
                        'head_desig' => 'cleanEncodeUTF8',
                    ]
                ]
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

        if (isset($params['code'])) {
            $modelAQ->andWhere($tableName . '.code =:code', [':code' => $params['code']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['regionalCode'])) {
            $modelAQ->andWhere($tableName . '.regional_code =:regionalCode', [':regionalCode' => $params['regionalCode']]);
        }
        
        if (isset($params['examYear'])) {
            $modelAQ->andWhere($tableName . '.exam_year =:examYear', [':examYear' => $params['examYear']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByCode($code, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['code' => $code], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function findByRegionalCode($regionalCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['regionalCode' => $regionalCode], $params));
    }
    
    public static function getExamCenterDropdown($params = [])
    {
        $queryParams = [
            'selectCols' => [
                'public_exam_center.code', 'public_exam_center.name'
            ],
            'status' => caching\ModelCache::IS_ACTIVE_YES,
            'isDeleted' => caching\ModelCache::IS_DELETED_NO,
            'resultCount' => caching\ModelCache::RETURN_ALL,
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
    
    public static function getRegionalCenter($code)
    {
        $model = self::find()->where(['code' => $code])->one();
        return $model->regionalCode->name;
    }

}
